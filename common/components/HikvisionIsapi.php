<?php

namespace common\components;

use yii\base\Component;
use yii\base\InvalidConfigException;

/**
 * Hikvision ISAPI client (HTTP + Digest auth) for calling the camera directly from Yii2.
 *
 * Only usable when the Yii2 server can reach the camera (same LAN, or site VPN).
 * Used for: health check / device info, and opening the barrier from the backend.
 * Plate events + automatic opening are handled by GateBridge (HCNetSDK) on site.
 *
 * common/config/main-local.php:
 *   'hikvision' => [
 *       'class'    => common\components\HikvisionIsapi::class,
 *       'baseUrl'  => 'http://192.168.1.64',   // or https://camera.vpn.local
 *       'username' => 'gatebridge',
 *       'password' => '***',
 *   ],
 */
class HikvisionIsapi extends Component
{
    public $baseUrl;
    public $username;
    public $password;
    public $timeout = 5;
    public $verifySsl = false;      // cameras use self-signed certificates
    public $channel = 1;
    public $alarmOutputId = 1;

    public function init()
    {
        parent::init();
        if (!$this->baseUrl || !$this->username) {
            throw new InvalidConfigException('HikvisionIsapi: baseUrl and username are required.');
        }
        $this->baseUrl = rtrim($this->baseUrl, '/');
    }

    /** GET /ISAPI/System/deviceInfo - model, serial, firmware. Good for "is camera online?". */
    public function deviceInfo(): array
    {
        $r = $this->request('GET', '/ISAPI/System/deviceInfo');
        return $r['ok'] ? $this->xmlToArray($r['body']) : [];
    }

    /**
     * PUT /ISAPI/Parking/channels/{id}/barrierGate
     * For entrance/exit ANPR cameras with a barrier-gate output.
     * $mode: open | close | stop | lock | unlock
     */
    public function barrierGate(string $mode = 'open'): array
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
             . '<BarrierGate version="2.0" xmlns="http://www.isapi.org/ver20/XMLSchema">'
             . '<ctrlMode>' . htmlspecialchars($mode) . '</ctrlMode>'
             . '</BarrierGate>';
        return $this->request('PUT', "/ISAPI/Parking/channels/{$this->channel}/barrierGate", $xml);
    }

    /**
     * PUT /ISAPI/System/IO/outputs/{id}/trigger
     * Pulses the relay / alarm output wired to the barrier "open" contact.
     */
    public function triggerAlarmOutput(bool $on = true): array
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
             . '<IOPortData version="2.0" xmlns="http://www.isapi.org/ver20/XMLSchema">'
             . '<outputState>' . ($on ? 'high' : 'low') . '</outputState>'
             . '</IOPortData>';
        return $this->request('PUT', "/ISAPI/System/IO/outputs/{$this->alarmOutputId}/trigger", $xml);
    }

    /** Opens the gate: barrier-gate command first, relay pulse as fallback. */
    public function openGate(): array
    {
        $r = $this->barrierGate('open');
        if ($r['ok']) {
            return $r;
        }
        $r = $this->triggerAlarmOutput(true);
        if ($r['ok']) {
            usleep(1000000);
            $this->triggerAlarmOutput(false);
        }
        return $r;
    }

    /** Raw ISAPI call. Returns ['ok' => bool, 'status' => int, 'body' => string, 'error' => string]. */
    public function request(string $method, string $path, ?string $body = null): array
    {
        $ch = curl_init($this->baseUrl . $path);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPAUTH       => CURLAUTH_DIGEST,
            CURLOPT_USERPWD        => $this->username . ':' . $this->password,
            CURLOPT_CONNECTTIMEOUT => $this->timeout,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => $this->verifySsl,
            CURLOPT_SSL_VERIFYHOST => $this->verifySsl ? 2 : 0,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/xml'],
        ]);
        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }
        $resp   = curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error  = curl_error($ch);
        curl_close($ch);

        $ok = $resp !== false && $status >= 200 && $status < 300;
        if (!$ok) {
            \Yii::warning("ISAPI {$method} {$path} failed: HTTP {$status} {$error} " . substr((string)$resp, 0, 300), __METHOD__);
        }
        return ['ok' => $ok, 'status' => $status, 'body' => (string)$resp, 'error' => $error];
    }

    private function xmlToArray(string $xml): array
    {
        $x = @simplexml_load_string($xml);
        return $x ? json_decode(json_encode($x), true) : [];
    }
}
