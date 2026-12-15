<?php

namespace common\components;

use Yii;

class Mailchimp
{
    private $apiKey;
    private $server;
    private $audienceId;
    private $baseUrl;
    private $replyTo;
    private $fromName;

    public function __construct()
    {
        $config = Yii::$app->params['mailchimp'];

        $this->apiKey = $config['apiKey'];
        $this->server = $config['server'];
        $this->audienceId = $config['audienceId'];

        $this->replyTo = $config['replyTo'] ?? '';
        $this->fromName = $config['fromName'] ?? '';

        $this->baseUrl =
            'https://' .
            $this->server .
            '.api.mailchimp.com/3.0';
    }


    /**
     * ------------------------------------------------------------
     * Generic Mailchimp API request
     * ------------------------------------------------------------
     */
    public function request(
        $method,
        $endpoint,
        $data = null,
        $timeout = 120
    ) {
        $url = $this->baseUrl . $endpoint;

        return $this->requestUrl(
            $method,
            $url,
            $data,
            $timeout
        );
    }


    /**
     * ------------------------------------------------------------
     * Request external URL
     *
     * Used for Mailchimp batch response_body_url
     * ------------------------------------------------------------
     */
    public function requestUrl(
        $method,
        $url,
        $data = null,
        $timeout = 120
    ) {
        $ch = curl_init($url);

        $headers = [
            'Content-Type: application/json',
        ];

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_CUSTOMREQUEST =>
                strtoupper($method),

            CURLOPT_USERPWD =>
                'anystring:' . $this->apiKey,

            CURLOPT_HTTPAUTH =>
                CURLAUTH_BASIC,

            CURLOPT_HTTPHEADER =>
                $headers,

            CURLOPT_TIMEOUT =>
                $timeout,

            CURLOPT_CONNECTTIMEOUT =>
                30,

            CURLOPT_ENCODING =>
                '',

            CURLOPT_FOLLOWLOCATION =>
                true,
        ]);


        if ($data !== null) {

            curl_setopt(
                $ch,
                CURLOPT_POSTFIELDS,
                json_encode($data)
            );
        }


        $response = curl_exec($ch);

        $httpCode =
            curl_getinfo(
                $ch,
                CURLINFO_HTTP_CODE
            );

        $curlError =
            curl_error($ch);

        curl_close($ch);


        if (
            $response === false ||
            $curlError
        ) {

            throw new \Exception(
                'Mailchimp CURL Error: ' .
                $curlError
            );
        }


        if (
            $httpCode < 200 ||
            $httpCode >= 300
        ) {

            throw new \Exception(
                'Mailchimp API Error (' .
                $httpCode .
                '): ' .
                $response
            );
        }


        /*
         * Mailchimp returns 204 No Content (empty body) on
         * success for several endpoints, e.g. sending a
         * campaign. An empty body is not valid JSON, so
         * treat it as a successful no-data response instead
         * of trying to decode it.
         */
        if (trim((string)$response) === '') {

            return [];
        }


        $decoded =
            json_decode(
                $response,
                true
            );


        if (
            json_last_error() !==
            JSON_ERROR_NONE
        ) {

            throw new \Exception(
                'Invalid JSON response from Mailchimp: ' .
                json_last_error_msg()
            );
        }


        return $decoded;
    }


    /**
     * ------------------------------------------------------------
     * Ping
     * ------------------------------------------------------------
     */
    public function ping()
    {
        return $this->request(
            'GET',
            '/ping'
        );
    }


    /**
     * ------------------------------------------------------------
     * Audience
     * ------------------------------------------------------------
     */
    public function getAudience()
    {
        return $this->request(
            'GET',
            '/lists/' .
            $this->audienceId
        );
    }


    /**
     * ------------------------------------------------------------
     * Subscriber hash
     * ------------------------------------------------------------
     */
    public function getSubscriberHash($email)
    {
        return md5(
            strtolower(
                trim($email)
            )
        );
    }


    /**
     * ------------------------------------------------------------
     * Get member
     * ------------------------------------------------------------
     */
    public function getMember($email)
    {
        $email = trim($email);

        $hash =
            $this->getSubscriberHash(
                $email
            );

        return $this->request(
            'GET',
            '/lists/' .
            $this->audienceId .
            '/members/' .
            $hash
        );
    }


    /**
     * ------------------------------------------------------------
     * Add / update member
     *
     * PUT:
     *
     * New member:
     *     creates member
     *
     * Existing subscribed:
     *     updates member
     *
     * Existing unsubscribed:
     *     resubscribes
     *
     * NOTE:
     * Archived member cannot be restored with this PUT.
     * Use unarchiveMember() first.
     * ------------------------------------------------------------
     */
    public function addOrUpdateMember(
        $email,
        $name = '',
        $status = 'subscribed'
    ) {
        $email = trim($email);

        $hash =
            $this->getSubscriberHash(
                $email
            );

        $mergeFields = [];


        if (
            trim($name) !== ''
        ) {

            $mergeFields['FNAME'] =
                trim($name);
        }


        $data = [
            'email_address' =>
                $email,

            'status_if_new' =>
                $status,

            'status' =>
                $status,

            'merge_fields' =>
                $mergeFields,
        ];


        return $this->request(
            'PUT',
            '/lists/' .
            $this->audienceId .
            '/members/' .
            $hash,
            $data
        );
    }


   

    /**
     * ------------------------------------------------------------
     * Archive member
     *
     * Mailchimp DELETE member = archive
     * ------------------------------------------------------------
     */
    public function archiveMember($email)
    {
        $email = strtolower(trim($email));

        $hash = $this->getSubscriberHash($email);

        try {

            return $this->request(
                'DELETE',
                '/lists/' .
                $this->audienceId .
                '/members/' .
                $hash
            );

        } catch (\Exception $e) {

            $message = $e->getMessage();

            /*
            * Mailchimp can return 405 when the member is already
            * archived, bounced, or pending and therefore cannot
            * be archived.
            *
            * Do not treat this as a fatal sync error.
            */
            if (
                strpos($message, 'This list member cannot be removed') !== false
            ) {

                return [
                    'status' => 'cannot_archive',
                    'message' => $message,
                ];
            }

            throw $e;
        }
    }


    /**
     * ------------------------------------------------------------
     * Unarchive member
     * ------------------------------------------------------------
     */
    public function unarchiveMember($email)
    {
        $email = trim($email);

        $hash =
            $this->getSubscriberHash(
                $email
            );

        return $this->request(
            'POST',
            '/lists/' .
            $this->audienceId .
            '/members/' .
            $hash .
            '/actions/unarchive'
        );
    }


    /**
     * ------------------------------------------------------------
     * Reactivate an archived member
     *
     * IMPORTANT:
     * Mailchimp's v3 API has NO "actions/unarchive" endpoint.
     * unarchiveMember() above hits a route that does not exist,
     * which is why Mailchimp returns 405 Method Not Allowed.
     *
     * Archived contacts also cannot be revived with PUT/PATCH on
     * their own member record (that returns 405 too).
     *
     * The reliable way to bring an archived contact back is to
     * POST to the LIST'S MEMBER COLLECTION endpoint (no hash in
     * the URL). This behaves like an import/re-add and clears
     * the archived state.
     * ------------------------------------------------------------
     */
    public function reactivateMember(
        $email,
        $name = '',
        $status = 'subscribed'
    ) {
        $email = trim($email);

        $mergeFields = [];

        if (
            trim($name) !== ''
        ) {

            $mergeFields['FNAME'] =
                trim($name);
        }

        $data = [
            'email_address' =>
                $email,

            'status' =>
                $status,

            'merge_fields' =>
                $mergeFields,
        ];

        return $this->request(
            'POST',
            '/lists/' .
            $this->audienceId .
            '/members',
            $data
        );
    }


    /**
     * ------------------------------------------------------------
     * Create Mailchimp batch
     *
     * Maximum 500 operations per batch is used by controller.
     * ------------------------------------------------------------
     */
    public function createBatch(
        array $operations
    ) {
        if (
            empty($operations)
        ) {

            throw new \Exception(
                'Cannot create empty Mailchimp batch.'
            );
        }


        return $this->request(
            'POST',
            '/batches',
            [
                'operations' =>
                    $operations
            ],
            180
        );
    }


    /**
     * ------------------------------------------------------------
     * Get batch status
     * ------------------------------------------------------------
     */
    public function getBatchStatus($batchId)
    {
        return $this->request(
            'GET',
            '/batches/' .
            $batchId,
            null,
            120
        );
    }


    /**
     * ------------------------------------------------------------
     * Get batch result file
     *
     * Mailchimp provides response_body_url after batch completion.
     *
     * Result is JSON Lines.
     * ------------------------------------------------------------
     */
    public function getBatchResults(
        $responseBodyUrl
    ) {
        if (
            empty($responseBodyUrl)
        ) {

            return [];
        }


        $ch =
            curl_init(
                $responseBodyUrl
            );


        curl_setopt_array($ch, [

            CURLOPT_RETURNTRANSFER =>
                true,

            CURLOPT_USERPWD =>
                'anystring:' .
                $this->apiKey,

            CURLOPT_HTTPAUTH =>
                CURLAUTH_BASIC,

            CURLOPT_TIMEOUT =>
                180,

            CURLOPT_CONNECTTIMEOUT =>
                30,

            CURLOPT_FOLLOWLOCATION =>
                true,

            CURLOPT_ENCODING =>
                '',
        ]);


        $response =
            curl_exec($ch);


        $httpCode =
            curl_getinfo(
                $ch,
                CURLINFO_HTTP_CODE
            );


        $curlError =
            curl_error($ch);


        curl_close($ch);


        if (
            $response === false ||
            $curlError
        ) {

            throw new \Exception(
                'Batch result CURL Error: ' .
                $curlError
            );
        }


        if (
            $httpCode < 200 ||
            $httpCode >= 300
        ) {

            throw new \Exception(
                'Batch result HTTP Error (' .
                $httpCode .
                '): ' .
                $response
            );
        }


        $results = [];


        /*
         * Mailchimp returns JSON Lines:
         *
         * {"status_code":200,...}
         * {"status_code":400,...}
         */
        $lines =
            preg_split(
                "/\r\n|\n|\r/",
                trim($response)
            );


        foreach ($lines as $line) {

            $line =
                trim($line);


            if (
                $line === ''
            ) {

                continue;
            }


            $decoded =
                json_decode(
                    $line,
                    true
                );


            if (
                json_last_error() ===
                JSON_ERROR_NONE &&
                is_array($decoded)
            ) {

                $results[] =
                    $decoded;
            }
        }


        return $results;
    }


    /**
     * ------------------------------------------------------------
     * Create campaign
     * ------------------------------------------------------------
     */
    public function createCampaign(
        $subject
    ) {
        return $this->request(
            'POST',
            '/campaigns',
            [
                'type' =>
                    'regular',

                'recipients' => [
                    'list_id' =>
                        $this->audienceId,
                ],

                'settings' => [
                    'subject_line' =>
                        $subject,

                    'title' =>
                        $subject,

                    'from_name' =>
                        $this->fromName,

                    'reply_to' =>
                        $this->replyTo,
                ],
            ]
        );
    }


    /**
     * ------------------------------------------------------------
     * Campaign content
     * ------------------------------------------------------------
     */
    public function setCampaignContent(
        $campaignId,
        $html
    ) {
        return $this->request(
            'PUT',
            '/campaigns/' .
            $campaignId .
            '/content',
            [
                'html' =>
                    $html,
            ]
        );
    }


    /**
     * ------------------------------------------------------------
     * Send campaign
     * ------------------------------------------------------------
     */
    public function sendCampaign(
        $campaignId
    ) {
        return $this->request(
            'POST',
            '/campaigns/' .
            $campaignId .
            '/actions/send'
        );
    }


    /**
     * ------------------------------------------------------------
     * Send test
     * ------------------------------------------------------------
     */
    public function sendTest(
        $campaignId,
        $emails
    ) {
        return $this->request(
            'POST',
            '/campaigns/' .
            $campaignId .
            '/actions/test',
            [
                'test_emails' =>
                    $emails,

                'send_type' =>
                    'html',
            ]
        );
    }


    /**
     * ------------------------------------------------------------
     * Campaign
     * ------------------------------------------------------------
     */
    public function getCampaign(
        $campaignId
    ) {
        return $this->request(
            'GET',
            '/campaigns/' .
            $campaignId
        );
    }


    /**
     * ------------------------------------------------------------
     * Update campaign
     * ------------------------------------------------------------
     */
    public function updateCampaign(
        $campaignId,
        array $data
    ) {
        return $this->request(
            'PATCH',
            '/campaigns/' .
            $campaignId,
            $data
        );
    }


    /**
     * ------------------------------------------------------------
     * Campaign report
     * ------------------------------------------------------------
     */
    public function getCampaignReport(
        $campaignId
    ) {
        return $this->request(
            'GET',
            '/reports/' .
            $campaignId
        );
    }


    
}