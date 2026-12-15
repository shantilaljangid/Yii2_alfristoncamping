<?php

namespace console\controllers;

use yii\console\Controller;
use yii;
use common\models\NewsletterContent;

/**
 * Newsletter controller
 */
class NewsletterController extends Controller {



	
    /**
     * =========================================================
     * TEST MAILCHIMP CONNECTION
     * =========================================================
     */
    public function actionTestConnection()
    {
        $mailchimp =
            new \common\components\Mailchimp();

        try {

            $response =
                $mailchimp->ping();

            print_r($response);

        } catch (\Exception $e) {

            echo "\nMailchimp Error:\n";
            echo $e->getMessage();
            echo "\n";
        }
    }

    /**
     * =========================================================
     * TEST AUDIENCE
     * =========================================================
     */
    public function actionTestAudience()
    {
        $mailchimp =
            new \common\components\Mailchimp();

        try {

            $response =
                $mailchimp->getAudience();

            echo "\nAudience Name: " .
                ($response['name'] ?? '');

            echo "\nAudience ID: " .
                ($response['id'] ?? '');

            echo "\nMembers: " .
                ($response['stats']['member_count'] ?? 0);

            echo "\n";

        } catch (\Exception $e) {

            echo "\nMailchimp Error:\n";
            echo $e->getMessage();
            echo "\n";
        }
    }

    /**
     * =========================================================
     * TEST SINGLE SUBSCRIBER
     * =========================================================
     */
    public function actionTestSubscriber()
    {
        $mailchimp =
            new \common\components\Mailchimp();

        $email =
            'shantilal.jangid@dotsquares.com';

        $name =
            'Shanti lal Jangid';

        try {

            $response =
                $mailchimp->addOrUpdateMember(
                    $email,
                    $name,
                    'subscribed'
                );

            echo "\nSubscriber synced successfully.\n";

            echo "Email: " .
                ($response['email_address'] ?? '') .
                "\n";

            echo "Status: " .
                ($response['status'] ?? '') .
                "\n";

        } catch (\Exception $e) {

            echo "\nMailchimp Error:\n";
            echo $e->getMessage();
            echo "\n";
        }
    }

   
    

    public function actionSyncSubscribers()
    {
        $mailchimp = new \common\components\Mailchimp();

        /*
        * =========================================================
        * CONFIGURATION
        * =========================================================
        */

        // Process 500 newsletter records at a time.
        $batchSize = 500;

        // Start from database ID 0.
        $lastId = 0;

        // Retry temporary Mailchimp/API failures.
        $maxRetries = 3;

        echo "\n====================================";
        echo "\nStarting Mailchimp subscriber sync";
        echo "\n====================================\n";


        /*
        * =========================================================
        * PROCESS ALL NEWSLETTER RECORDS
        *
        * IMPORTANT:
        * Do NOT filter status = 1 here.
        *
        * We need both:
        *
        * status = 1 -> subscribe
        * status = 0 -> archive
        * =========================================================
        */

        while (true) {

            /*
            * -----------------------------------------------------
            * Get next 500 records using ID pagination.
            * -----------------------------------------------------
            */
            $newsletter = (new \yii\db\Query())
                ->select([
                    'id',
                    'name',
                    'email',
                    'status',
                ])
                ->from('newsletter')
                ->where([
                    '>',
                    'id',
                    $lastId,
                ])
                ->andWhere([
                    'not',
                    [
                        'email' => null,
                    ],
                ])
                ->andWhere([
                    '<>',
                    'email',
                    '',
                ])
                ->orderBy([
                    'id' => SORT_ASC,
                ])
                ->limit($batchSize)
                ->all();


            /*
            * -----------------------------------------------------
            * No more records.
            * -----------------------------------------------------
            */
            if (empty($newsletter)) {
                break;
            }


            /*
            * -----------------------------------------------------
            * Current batch ID range.
            * -----------------------------------------------------
            */
            $firstId = (int)$newsletter[0]['id'];

            $lastBatchRecord = $newsletter[
                count($newsletter) - 1
            ];

            $currentLastId = (int)$lastBatchRecord['id'];


            echo "\n====================================";
            echo "\nProcessing DB records: "
                . $firstId
                . " - "
                . $currentLastId;

            echo "\nRecords in batch: "
                . count($newsletter);

            echo "\n====================================\n";


            /*
            * =====================================================
            * PROCESS EACH NEWSLETTER SUBSCRIBER
            * =====================================================
            */
            foreach ($newsletter as $subscriber) {

                $subscriberId = (int)$subscriber['id'];

                $email = strtolower(
                    trim($subscriber['email'])
                );

                $name = trim(
                    $subscriber['name'] ?? ''
                );

                $dbStatus = (int)$subscriber['status'];


                /*
                * -------------------------------------------------
                * Validate email
                * -------------------------------------------------
                */
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

                    echo "\nInvalid email: " . $email;

                    $this->markError(
                        $subscriberId,
                        'Invalid email address'
                    );

                    continue;
                }


                echo "\n";
                echo "Processing: " . $email;

                /*
                * -------------------------------------------------
                * Get current Mailchimp member.
                *
                * We need this for both status 1 and status 0.
                * -------------------------------------------------
                */
                $member = null;
                $memberExists = false;
                $mailchimpStatus = null;

                try {

                    $member = $this->callWithRetry(
                        function () use (
                            $mailchimp,
                            $email
                        ) {

                            return $mailchimp->getMember(
                                $email
                            );
                        },
                        $maxRetries
                    );

                    $memberExists = true;

                    $mailchimpStatus =
                        $member['status'] ?? '';

                    echo " -> Mailchimp: "
                        . $mailchimpStatus;

                } catch (\Exception $e) {

                    /*
                    * 404 means member does not exist.
                    */
                    if ($this->isNotFoundError($e)) {

                        $memberExists = false;

                        echo " -> Not found";

                    } else {

                        /*
                        * Real Mailchimp/API error.
                        */
                        echo "\nAPI Error: "
                            . $e->getMessage();

                        $this->markError(
                            $subscriberId,
                            $e->getMessage()
                        );

                        continue;
                    }
                }


                /*
                * =================================================
                * DATABASE STATUS = 1
                *
                * Desired Mailchimp state:
                *
                * SUBSCRIBED
                * =================================================
                */
                if ($dbStatus === 1) {


                    /*
                    * -------------------------------------------------
                    * CASE 1:
                    * Member does not exist in Mailchimp.
                    *
                    * Create as subscribed.
                    * -------------------------------------------------
                    */
                    if (!$memberExists) {

                        echo " -> Creating subscribed";

                        try {

                            $response =
                                $this->callWithRetry(
                                    function () use (
                                        $mailchimp,
                                        $email,
                                        $name
                                    ) {

                                        return
                                            $mailchimp->addOrUpdateMember(
                                                $email,
                                                $name,
                                                'subscribed'
                                            );
                                    },
                                    $maxRetries
                                );


                            $this->markSynced(
                                $subscriberId
                            );

                            echo " -> SUCCESS";

                        } catch (\Exception $e) {

                            $this->markError(
                                $subscriberId,
                                $e->getMessage()
                            );

                            echo " -> ERROR: "
                                . $e->getMessage();
                        }

                    }


                    /*
                    * -------------------------------------------------
                    * CASE 2:
                    * Member exists but is archived.
                    *
                    * IMPORTANT:
                    *
                    * Do NOT use addOrUpdateMember() directly.
                    * First unarchive the Mailchimp member.
                    *
                    * Mailchimp.php already provides:
                    * unarchiveMember()
                    * -------------------------------------------------
                    */
                    elseif ($mailchimpStatus === 'archived') {

                        echo " -> Reactivating archived member";

                        try {

                            /*
                            * NOTE:
                            * Mailchimp has no "unarchive" API action.
                            * reactivateMember() POSTs to the list's
                            * member collection endpoint, which is the
                            * supported way to revive an archived
                            * contact. See Mailchimp.php for details.
                            */
                            $this->callWithRetry(
                                function () use (
                                    $mailchimp,
                                    $email,
                                    $name
                                ) {

                                    return
                                        $mailchimp->reactivateMember(
                                            $email,
                                            $name,
                                            'subscribed'
                                        );
                                },
                                $maxRetries
                            );


                            $this->markSynced(
                                $subscriberId
                            );

                            echo " -> Subscribed -> SUCCESS";

                        } catch (\Exception $e) {

                            $this->markError(
                                $subscriberId,
                                $e->getMessage()
                            );

                            echo " -> ERROR: "
                                . $e->getMessage();
                        }
                    }


                    /*
                    * -------------------------------------------------
                    * CASE 3:
                    * Already subscribed.
                    *
                    * Update name / keep subscribed.
                    * -------------------------------------------------
                    */
                    elseif ($mailchimpStatus === 'subscribed') {

                        try {

                            $this->callWithRetry(
                                function () use (
                                    $mailchimp,
                                    $email,
                                    $name
                                ) {

                                    return
                                        $mailchimp->addOrUpdateMember(
                                            $email,
                                            $name,
                                            'subscribed'
                                        );
                                },
                                $maxRetries
                            );


                            $this->markSynced(
                                $subscriberId
                            );

                            echo " -> Already subscribed -> OK";

                        } catch (\Exception $e) {

                            $this->markError(
                                $subscriberId,
                                $e->getMessage()
                            );

                            echo " -> ERROR: "
                                . $e->getMessage();
                        }
                    }


                    /*
                    * -------------------------------------------------
                    * CASE 4:
                    * Mailchimp member is pending.
                    *
                    * Do not blindly force subscription.
                    * -------------------------------------------------
                    */
                    elseif ($mailchimpStatus === 'pending') {

                        echo " -> Pending";

                        $this->markError(
                            $subscriberId,
                            'Mailchimp member is pending'
                        );
                    }


                    /*
                    * -------------------------------------------------
                    * CASE 5:
                    * Mailchimp member is unsubscribed.
                    *
                    * IMPORTANT:
                    *
                    * Do not automatically resubscribe someone who
                    * unsubscribed from Mailchimp.
                    * -------------------------------------------------
                    */
                    elseif ($mailchimpStatus === 'unsubscribed') {

                        echo " -> Mailchimp unsubscribed";

                        $this->markError(
                            $subscriberId,
                            'Mailchimp member is unsubscribed'
                        );
                    }


                    /*
                    * -------------------------------------------------
                    * CASE 6:
                    * Cleaned email.
                    * -------------------------------------------------
                    */
                    elseif ($mailchimpStatus === 'cleaned') {

                        echo " -> Cleaned";

                        $this->markError(
                            $subscriberId,
                            'Mailchimp member is cleaned'
                        );
                    }


                    /*
                    * -------------------------------------------------
                    * Unknown Mailchimp status.
                    * -------------------------------------------------
                    */
                    else {

                        echo " -> Status not handled";

                        $this->markError(
                            $subscriberId,
                            'Unhandled Mailchimp status: '
                            . $mailchimpStatus
                        );
                    }
                }


                /*
                * =================================================
                * DATABASE STATUS = 0
                *
                * Desired Mailchimp state:
                *
                * ARCHIVED
                * =================================================
                */
                else {

                    /*
                    * -------------------------------------------------
                    * CASE 1:
                    * Member does not exist in Mailchimp.
                    *
                    * Nothing to archive.
                    * -------------------------------------------------
                    */
                    if (!$memberExists) {

                        echo " -> Nothing to archive";

                        $this->markSynced(
                            $subscriberId
                        );
                    }


                    /*
                    * -------------------------------------------------
                    * CASE 2:
                    * Already archived.
                    *
                    * Nothing to do.
                    * -------------------------------------------------
                    */
                    elseif ($mailchimpStatus === 'archived') {

                        echo " -> Already archived";

                        $this->markSynced(
                            $subscriberId
                        );
                    }


                    /*
                    * -------------------------------------------------
                    * CASE 3:
                    * Currently subscribed.
                    *
                    * Archive it.
                    * -------------------------------------------------
                    */
                    elseif ($mailchimpStatus === 'subscribed') {

                        echo " -> Archiving";

                        try {

                            $archiveResponse = $this->callWithRetry(
                                function () use (
                                    $mailchimp,
                                    $email
                                ) {

                                    return $mailchimp->archiveMember(
                                        $email
                                    );
                                },
                                $maxRetries
                            );

                            /*
                            * archiveMember() can return cannot_archive when
                            * Mailchimp says the contact is already archived,
                            * bounced, or pending.
                            */
                            if (
                                isset($archiveResponse['status']) &&
                                $archiveResponse['status'] === 'cannot_archive'
                            ) {

                                echo " -> Mailchimp refused archive";

                                /*
                                * Re-check the member after the archive attempt.
                                */
                                try {

                                    $checkMember = $mailchimp->getMember(
                                        $email
                                    );

                                    $checkStatus =
                                        $checkMember['status'] ?? '';

                                    echo " -> Current status: "
                                        . $checkStatus;

                                    /*
                                    * If Mailchimp is now archived, treat it as
                                    * successfully synchronized.
                                    */
                                    if ($checkStatus === 'archived') {

                                        $this->markSynced(
                                            $subscriberId
                                        );

                                        echo " -> Already archived -> OK";

                                    } else {

                                        $this->markError(
                                            $subscriberId,
                                            'Mailchimp refused archive. Current status: '
                                            . $checkStatus
                                        );

                                        echo " -> NOT ARCHIVED";

                                    }

                                } catch (\Exception $checkException) {

                                    $this->markError(
                                        $subscriberId,
                                        $checkException->getMessage()
                                    );

                                    echo " -> Verification ERROR: "
                                        . $checkException->getMessage();
                                }

                            } else {

                                /*
                                * DELETE succeeded.
                                */
                                $this->markSynced(
                                    $subscriberId
                                );

                                echo " -> ARCHIVED -> SUCCESS";
                            }

                        } catch (\Exception $e) {

                            $this->markError(
                                $subscriberId,
                                $e->getMessage()
                            );

                            echo " -> ERROR: "
                                . $e->getMessage();
                        }
                    }


                    /*
                    * -------------------------------------------------
                    * CASE 4:
                    * Unsubscribed.
                    *
                    * Do not change it.
                    * -------------------------------------------------
                    */
                    elseif ($mailchimpStatus === 'unsubscribed') {

                        echo " -> Already unsubscribed";

                        $this->markSynced(
                            $subscriberId
                        );
                    }


                    /*
                    * -------------------------------------------------
                    * CASE 5:
                    * Cleaned.
                    * -------------------------------------------------
                    */
                    elseif ($mailchimpStatus === 'cleaned') {

                        echo " -> Already cleaned";

                        $this->markSynced(
                            $subscriberId
                        );
                    }


                    /*
                    * -------------------------------------------------
                    * CASE 6:
                    * Pending.
                    * -------------------------------------------------
                    */
                    elseif ($mailchimpStatus === 'pending') {

                        echo " -> Pending, skipped";

                        $this->markSynced(
                            $subscriberId
                        );
                    }


                    /*
                    * -------------------------------------------------
                    * Unknown status.
                    * -------------------------------------------------
                    */
                    else {

                        echo " -> Skipped";

                        $this->markError(
                            $subscriberId,
                            'Unhandled Mailchimp status: '
                            . $mailchimpStatus
                        );
                    }
                }


                /*
                * -----------------------------------------------------
                * Small delay between subscribers.
                *
                * 200ms
                * -----------------------------------------------------
                */
                usleep(200000);
            }


            /*
            * =========================================================
            * MOVE TO NEXT DATABASE BATCH
            * =========================================================
            */
            $lastId = $currentLastId;

            echo "\n\nBatch completed.";

            echo "\nLast processed ID: "
                . $lastId;

            echo "\n";
        }


        /*
        * =========================================================
        * COMPLETE
        * =========================================================
        */
        echo "\n====================================";
        echo "\nSubscriber synchronization completed.";
        echo "\n====================================\n";
    }

    /**
     * =========================================================
     * Mark subscriber as synced
     * =========================================================
     */
    private function markSynced(
        $subscriberId
    ) {
        Yii::$app->db
            ->createCommand()
            ->update(
                'newsletter',
                [
                    'mailchimp_status' =>
                        'synced',

                    'mailchimp_synced_at' =>
                        date(
                            'Y-m-d H:i:s'
                        ),

                    'mailchimp_error' =>
                        null,
                ],
                [
                    'id' =>
                        $subscriberId,
                ]
            )
            ->execute();
    }

    /**
     * =========================================================
     * Mark subscriber as error
     * =========================================================
     */
    

    private function markError(
        $subscriberId,
        $error
        ) {
            $errorMessage = $this->getReadableMailchimpError($error);

            Yii::$app->db
                ->createCommand()
                ->update(
                    'newsletter',
                    [
                        'mailchimp_status' => 'error',

                        'mailchimp_error' =>
                            mb_substr(
                                $errorMessage,
                                0,
                                1000
                            ),
                    ],
                    [
                        'id' => $subscriberId,
                    ]
                )
                ->execute();
        }


    private function getReadableMailchimpError($error)
    {
        $error = (string)$error;

        /*
        * Try to extract Mailchimp JSON response.
        */
        if (preg_match(
            '/Mailchimp API Error \(\d+\):\s*(\{.*\})$/s',
            $error,
            $matches
        )) {

            $json = json_decode(
                $matches[1],
                true
            );

            if (
                json_last_error() === JSON_ERROR_NONE &&
                is_array($json)
            ) {

                /*
                * Mailchimp normally provides the
                * most useful admin message in "detail".
                */
                if (
                    !empty($json['detail'])
                ) {

                    return trim(
                        $json['detail']
                    );
                }

                /*
                * Fallback to title.
                */
                if (
                    !empty($json['title'])
                ) {

                    return trim(
                        $json['title']
                    );
                }
            }
        }

        /*
        * Fallback for non-JSON errors.
        */
        $error = preg_replace(
            '/^Mailchimp API Error \(\d+\):\s*/',
            '',
            $error
        );

        return trim($error);
    }
    /**
     * =========================================================
     * Retry temporary API failures
     * =========================================================
     */
    private function callWithRetry(
        callable $callback,
        $maxRetries = 3
    ) {
        $attempt = 0;

        while (true) {

            try {

                return $callback();

            } catch (\Exception $e) {

                $attempt++;

                if (
                    $attempt >=
                    $maxRetries
                ) {
                    throw $e;
                }

                /*
                 * 1 sec, 2 sec, etc.
                 */
                $sleep =
                    $attempt;

                sleep($sleep);
            }
        }
    }

    /**
     * =========================================================
     * Check whether exception is 404
     * =========================================================
     */
    private function isNotFoundError(
        \Exception $e
    ) {
        $message =
            $e->getMessage();

        return
            strpos(
                $message,
                '(404)'
            ) !== false ||
            strpos(
                $message,
                ' 404 '
            ) !== false ||
            strpos(
                $message,
                '"status":404'
            ) !== false;
    }

    /**
     * =========================================================
     * BATCH STATUS
     *
     * Useful for checking Mailchimp batch manually.
     * =========================================================
     */
    public function actionBatchStatus(
        $batchId
    ) {
        $mailchimp =
            new \common\components\Mailchimp();

        try {

            $response =
                $mailchimp->getBatchStatus(
                    $batchId
                );

            echo "\n====================================";
            echo "\nMAILCHIMP BATCH STATUS";
            echo "\n====================================";

            echo "\nBatch ID: " .
                ($response['id'] ?? '');

            echo "\nStatus: " .
                ($response['status'] ?? '');

            echo "\nTotal operations: " .
                ($response['total_operations'] ?? 0);

            echo "\nFinished operations: " .
                ($response['finished_operations'] ?? 0);

            echo "\nErrored operations: " .
                ($response['errored_operations'] ?? 0);

            echo "\nSubmitted at: " .
                ($response['submitted_at'] ?? '');

            echo "\nCompleted at: " .
                ($response['completed_at'] ?? '');

            echo "\n";

        } catch (\Exception $e) {

            echo "\nMailchimp Error:\n";
            echo $e->getMessage();
            echo "\n";
        }
    }

    /**
     * =========================================================
     * CREATE CAMPAIGN
     * =========================================================
     */
    public function actionCreateCampaign()
    {
        $mailchimp =
            new \common\components\Mailchimp();

        $newsletterContent =
            NewsletterContent::find()
                ->where([
                    'id' => 3,
                ])
                ->one();

        if (!$newsletterContent) {

            echo "\nNewsletter content not found.\n";

            return;
        }

        try {

            $campaign =
                $mailchimp->createCampaign(
                    $newsletterContent->subject
                );

            $campaignId =
                $campaign['id'];

            echo "\nCampaign created.";
            echo "\nCampaign ID: " .
                $campaignId;

            $html =
                $newsletterContent->content;

            $html =
                str_replace(
                    '{NAME}',
                    '*|FNAME|*',
                    $html
                );

            $html =
                str_replace(
                    '{EMAIL}',
                    '*|EMAIL|*',
                    $html
                );

            $mailchimp->setCampaignContent(
                $campaignId,
                $html
            );

            echo "\nCampaign content added.";
            echo "\nCampaign ready.";
            echo "\n";

        } catch (\Exception $e) {

            echo "\nMailchimp Error:\n";
            echo $e->getMessage();
            echo "\n";
        }
    }

    /**
     * =========================================================
     * TEST CAMPAIGN
     * =========================================================
     */
    public function actionTestCampaign(
        $campaignId
    ) {
        $mailchimp =
            new \common\components\Mailchimp();

        $email =
            'shantilal.jangid@dotsquares.com';

        try {

            $mailchimp->sendTest(
                $campaignId,
                [
                    $email,
                ]
            );

            echo "\nTest email sent successfully.\n";

        } catch (\Exception $e) {

            echo "\nMailchimp Error:\n";
            echo $e->getMessage();
            echo "\n";
        }
    }

    /**
     * =========================================================
     * SEND CAMPAIGN
     * =========================================================
     */
    public function actionSendCampaign(
        $campaignId
    ) {
        $mailchimp =
            new \common\components\Mailchimp();

        try {

            $response =
                $mailchimp->sendCampaign(
                    $campaignId
                );

            echo "\nCampaign sent successfully.\n";

            print_r($response);

        } catch (\Exception $e) {

            echo "\nMailchimp Error:\n";
            echo $e->getMessage();
            echo "\n";
        }
    }

    /**
     * =========================================================
     * CAMPAIGN STATUS
     * =========================================================
     */
    public function actionCampaignStatus(
        $campaignId
    ) {
        $mailchimp =
            new \common\components\Mailchimp();

        try {

            $response =
                $mailchimp->getCampaign(
                    $campaignId
                );

            echo "\nCampaign ID: " .
                ($response['id'] ?? '');

            echo "\nStatus: " .
                ($response['status'] ?? '');

            echo "\nFrom Name: " .
                ($response['settings']['from_name'] ?? '');

            echo "\nReply To: " .
                ($response['settings']['reply_to'] ?? '');

            echo "\nSubject: " .
                ($response['settings']['subject_line'] ?? '');

            echo "\n";

        } catch (\Exception $e) {

            echo "\nMailchimp Error:\n";
            echo $e->getMessage();
            echo "\n";
        }
    }

    /**
     * =========================================================
     * UPDATE CAMPAIGN
     * =========================================================
     */
    public function actionUpdateCampaign(
        $campaignId
    ) {
        $mailchimp =
            new \common\components\Mailchimp();

        try {

            $response =
                $mailchimp->updateCampaign(
                    $campaignId,
                    [
                        'settings' => [
                            'reply_to' =>
                                $_ENV[
                                    'MAILCHIMP_REPLY_TO'
                                ] ?? '',

                            'from_name' =>
                                $_ENV[
                                    'MAILCHIMP_FROM_NAME'
                                ] ??
                                'Alfriston Camping Park',
                        ],
                    ]
                );

            echo "\nCampaign updated successfully.";
            echo "\nCampaign ID: " .
                ($response['id'] ?? '');

            echo "\nFrom Name: " .
                ($response['settings']['from_name'] ?? '');

            echo "\nReply To: " .
                ($response['settings']['reply_to'] ?? '');

            echo "\n";

        } catch (\Exception $e) {

            echo "\nMailchimp Error:\n";
            echo $e->getMessage();
            echo "\n";
        }
    }

    /**
     * =========================================================
     * CAMPAIGN REPORT
     * =========================================================
     */
    public function actionCampaignReport(
        $campaignId
    ) {
        $mailchimp =
            new \common\components\Mailchimp();

        try {

            $response =
                $mailchimp->getCampaignReport(
                    $campaignId
                );

            echo "\n====================================";
            echo "\nMAILCHIMP CAMPAIGN REPORT";
            echo "\n====================================";

            echo "\nCampaign ID: " .
                ($response['id'] ?? 'N/A');

            echo "\nCampaign Title: " .
                ($response['campaign_title'] ?? 'N/A');

            echo "\nSubject: " .
                ($response['subject_line'] ?? 'N/A');

            echo "\nEmails Sent: " .
                ($response['emails_sent'] ?? 0);

            echo "\nEmails Opened: " .
                ($response['opens']['opens_total'] ?? 0);

            echo "\nUnique Opens: " .
                ($response['opens']['unique_opens'] ?? 0);

            echo "\nOpen Rate: " .
                ($response['opens']['open_rate'] ?? 0);

            echo "\nTotal Clicks: " .
                ($response['clicks']['clicks_total'] ?? 0);

            echo "\nUnique Clicks: " .
                ($response['clicks']['unique_clicks'] ?? 0);

            echo "\nClick Rate: " .
                ($response['clicks']['click_rate'] ?? 0);

            echo "\nHard Bounces: " .
                ($response['bounces']['hard_bounces'] ?? 0);

            echo "\nSoft Bounces: " .
                ($response['bounces']['soft_bounces'] ?? 0);

            echo "\nUnsubscribed: " .
                ($response['unsubscribed'] ?? 0);

            echo "\n====================================\n";

        } catch (\Exception $e) {

            echo "\nMailchimp Error:\n";
            echo $e->getMessage();
            echo "\n";
        }
    }



   
	
	// Old 27-08-26 before code
   // public function actionSendbulkemail($fromDate, $toDate) {     
    public function actionIndex($fromDate, $toDate) {     
		
		
		if(isset($fromDate) && isset($toDate)) {
			
			 $NewsletterContentModel = NewsletterContent::find()->where(['id'=>3])->one();  
			 
            // $sql = "select booking_person_email from bookings WHERE visit_date BETWEEN '".$fromDate."' AND '". $toDate. "' and booking_person_email = 'kevin@alfristoncamping.com' group by booking_person_email ";

			// $sql = "select booking_person_email from bookings WHERE visit_date BETWEEN '".$fromDate."' AND '". $toDate. "' and booking_person_email = 'shantilal@yopmail.com' group by booking_person_email ";
			$sql = "select booking_person_email from bookings WHERE visit_date BETWEEN '".$fromDate."' AND '". $toDate. "' 
			group by booking_person_email ";

            $bdata = Yii::$app->db->createCommand($sql)->queryAll();
            foreach($bdata as $data) {
                echo "\n Sending bulkEmail to > ". $data['booking_person_email'];
				
				$sql = "select name, email FROM newsletter where status=1 and email ='".$data['booking_person_email']."'";
				 $ndatas = Yii::$app->db->createCommand($sql)->queryOne();
			
                try {
					if($ndatas)
					{	
						
						$this->sendBulkEmail($ndatas,$NewsletterContentModel);
						echo "\n BulkEmail sent \n";
					}	
						
                } catch (Exception $e) {
                    continue;
                }  
            }
        }
		
    }
	
	 private function sendBulkEmail($newsletter,$NewsletterContentModel) {
       
	 
	    try{
			
			$ndata = str_replace("{NAME}",$newsletter['name'],$NewsletterContentModel->content);
			$edata = str_replace("{EMAIL}",$newsletter['email'],$ndata);


			Yii::$app->mailer->compose(
				['html' => 'newsletter-html'],
				['emailcontent' =>$edata]
			)
			->setFrom(Yii::$app->params['adminEmail'])
			->setTo($newsletter['email'])
			->setSubject($NewsletterContentModel->subject)
			->send(); 
		}catch( phpmailerException $e) {
            throw new phpmailerException('invalid_address');
        }  	
	   
       
    }
	
	 public function actionAllIndex() {
		
		
		//  $newsletter =  Yii::$app->db->createCommand("select name, email FROM newsletter where status=1 and email IN ('kishanlal.laxhar@dotsquares.com','kevin@alfristoncamping.com')")->queryAll();

		$newsletter =  Yii::$app->db->createCommand("select name, email FROM newsletter where status=1 and email IN ('shantilal.jangid@dotsquares.com','shantilal@yopmail.com')")->queryAll();
		 
		// $newsletter =  Yii::$app->db->createCommand("select name, email FROM newsletter where status=1 and email = 'kishanlal.laxhar@dotsquares.com'")->queryAll();
		 
		/*  $newsletter = Yii::$app->db->createCommand()
					->select(['email'])
                    ->from('newsletter')
                    ->where('status like :status', array(':status'=>1))
                    ->queryAll(); */
        $NewsletterContentModel = NewsletterContent::find()->where(['id'=>3])->one();      
		      
        foreach ($newsletter as $value) {
            echo "\n Sending newsletter to ". $value['email'];
			
            try {
              $this->sendNewsletter($value,$NewsletterContentModel);
                echo "\n Newsletter sent \n";
            } catch (Exception $e) {
                continue;
            }  
        }
		
        echo "cron service runnning";
    }
	
	 private function sendNewsletter($newsletter,$NewsletterContentModel) {
       
	  
	    try{
			$ndata = str_replace("{NAME}",$newsletter['name'],$NewsletterContentModel->content);
			$edata = str_replace("{EMAIL}",$newsletter['email'],$ndata);


			 Yii::$app->mailer->compose(
				// ['html' => 'newsletter'],
				['html' => 'newsletter-html'],
				['emailcontent' => $edata]
			)
			->setFrom(Yii::$app->params['adminEmail'])
			->setTo($newsletter['email'])
			->setSubject($NewsletterContentModel->subject)
			->send(); 
		}catch( phpmailerException $e) {
            throw new phpmailerException('invalid_address');
        }  	
	   
       
    }
	
	

}