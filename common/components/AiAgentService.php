<?php

namespace common\components;

use Yii;

/**
 * Agent loop for the admin AI assistant (Gate modules).
 *
 * Live mode: sends the question and the tool list (AiTools) to the Claude Messages API, runs each tool the model
 * asks for, sends the results back, and repeats until the model gives a final answer. Calls go straight to the API
 * with PHP cURL, so no Composer package is needed.
 *
 * Mock mode: used when no API key is set. No AI model is called; a few keywords pick a tool and the result is
 * written out in plain English. This lets the whole flow (page, access check, tools, log) be tested without a key.
 *
 * Optional settings (put them in common/config/params-local.php or main-local.php, never in git):
 *   aiAssistantEnabled  bool    false by default: the assistant is hidden (404) until this is true
 *   aiApiKey            string  Claude API key; empty = mock mode
 *   aiModel             string  default claude-opus-5-5
 *   aiEffort            string  low|medium|high|xhigh|max, default low (simple look-ups)
 *   aiFallbacks         bool    default true: ask the API to retry on another model if a request is refused
 *   aiMaskPlates        bool    default true (see AiTools)
 *   aiIncludeNames      bool    default false (see AiTools)
 *   aiRateLimit         int     questions per user per 10 minutes, default 20 (used by the controller)
 */
class AiAgentService
{
    const API_URL       = 'https://api.anthropic.com/v1/messages';
    const API_VERSION   = '2023-06-01';
    const FALLBACK_BETA = 'server-side-fallback-2026-07-01';
    const MAX_TURNS     = 6;
    const MAX_TOKENS    = 4096;

    const SYSTEM_PROMPT = 'You are the Gate assistant for the Alfriston Camping admin team. You answer questions about the campsite gate: '
        . 'number-plate (ANPR) reads, who is on site, staff and emergency vehicles, Gate Settings and overstay alerts. '
        . 'Use the tools to look things up. Never guess or invent numbers, plates, names or dates; if the tools do not give the answer, say so. '
        . 'You can only read data. You cannot open gates, switch emergency mode, change settings or send emails; if asked, tell the admin to use the Gate pages. '
        . 'Times are Europe/London. Number plates may be partly masked on purpose; do not try to reveal or guess the hidden characters. '
        . 'Keep answers short, plain and in English.';

    public static function flagEnabled(): bool
    {
        return !empty(Yii::$app->params['aiAssistantEnabled']);
    }

    public function isMock(): bool
    {
        return $this->apiKey() === '';
    }

    /**
     * @return array{status:string,answer:string,error:?string,tools:string[],mode:string,input_tokens:?int,output_tokens:?int,duration_ms:int}
     *         status: ok | error | refused
     */
    public function ask(string $question): array
    {
        $t0 = microtime(true);
        $mock = $this->isMock();
        $res = $mock ? $this->askMock($question) : $this->askLive($question);
        $res['mode'] = $mock ? 'mock' : 'live';
        $res['duration_ms'] = (int)round((microtime(true) - $t0) * 1000);
        return $res;
    }

    // ---- live mode ------------------------------------------------------------------------------------------

    private function askLive(string $question): array
    {
        $messages = [['role' => 'user', 'content' => $question]];
        $used = [];
        $tokensIn = 0;
        $tokensOut = 0;

        for ($turn = 0; $turn < self::MAX_TURNS; $turn++) {
            list($code, $data, $curlError) = $this->post($this->requestBody($messages));
            if ($code !== 200 || $data === null) {
                return $this->result('error', $this->describeError($code, $data, $curlError), $used, $tokensIn, $tokensOut, $this->errorCode($code, $data));
            }
            $tokensIn  += (int)($data['usage']['input_tokens'] ?? 0);
            $tokensOut += (int)($data['usage']['output_tokens'] ?? 0);

            $stop = (string)($data['stop_reason'] ?? '');
            $content = $this->fixEmptyInputs((array)($data['content'] ?? []));

            if ($stop === 'refusal') {
                return $this->result('refused', 'The AI model declined to answer this question. Please rephrase it.', $used, $tokensIn, $tokensOut, 'refusal');
            }

            if ($stop === 'tool_use') {
                // Send the assistant turn back exactly as received, then all tool results in ONE user message.
                $messages[] = ['role' => 'assistant', 'content' => $content];
                $results = [];
                foreach ($content as $block) {
                    if (($block['type'] ?? '') !== 'tool_use') {
                        continue;
                    }
                    $name = (string)($block['name'] ?? '');
                    $used[] = $name;
                    $input = is_array($block['input'] ?? null) ? $block['input'] : [];
                    $out = AiTools::run($name, $input);
                    $results[] = [
                        'type'        => 'tool_result',
                        'tool_use_id' => (string)$block['id'],
                        'content'     => (string)json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR),
                        'is_error'    => isset($out['error']),
                    ];
                }
                $messages[] = ['role' => 'user', 'content' => $results];
                continue;
            }

            $text = '';
            foreach ($content as $block) {
                if (($block['type'] ?? '') === 'text') {
                    $text .= (string)$block['text'];
                }
            }
            $text = trim($text);
            if ($stop === 'max_tokens') {
                $text .= "\n\n(The answer was cut short.)";
            }
            if ($text === '') {
                return $this->result('error', 'The AI model returned no answer. Please try again.', $used, $tokensIn, $tokensOut, 'empty answer');
            }
            return $this->result('ok', $text, $used, $tokensIn, $tokensOut, null);
        }

        return $this->result('error', 'The assistant needed too many steps. Please ask a simpler question.', $used, $tokensIn, $tokensOut, 'too many steps');
    }

    private function requestBody(array $messages): array
    {
        $effort = (string)(Yii::$app->params['aiEffort'] ?? 'low');
        if (!in_array($effort, ['low', 'medium', 'high', 'xhigh', 'max'], true)) {
            $effort = 'low';
        }
        $body = [
            'model'         => (string)(Yii::$app->params['aiModel'] ?? 'claude-opus-5-5'),
            'max_tokens'    => self::MAX_TOKENS,
            'system'        => self::SYSTEM_PROMPT,
            'tools'         => AiTools::definitions(),
            'messages'      => $messages,
            'output_config' => ['effort' => $effort],
        ];
        if ($this->fallbacksOn()) {
            $body['fallbacks'] = 'default';
        }
        return $body;
    }

    /** @return array{0:int,1:?array,2:string} [http status, decoded body or null, curl error] */
    private function post(array $body): array
    {
        if (!function_exists('curl_init')) {
            return [0, null, 'The PHP cURL extension is not installed.'];
        }
        $json = json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
        if ($json === false) {
            return [0, null, 'Could not build the request.'];
        }

        $headers = ['content-type: application/json', 'x-api-key: ' . $this->apiKey(), 'anthropic-version: ' . self::API_VERSION];
        $url = self::API_URL;
        if ($this->fallbacksOn()) {
            $headers[] = 'anthropic-beta: ' . self::FALLBACK_BETA;
            $url .= '?beta=true';
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_POSTFIELDS     => $json,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT        => 90,
        ]);
        $raw = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = $raw === false ? curl_error($ch) : '';
        curl_close($ch);

        $data = is_string($raw) ? json_decode($raw, true) : null;
        return [$code, is_array($data) ? $data : null, $curlError];
    }

    /** A tool_use block with no arguments decodes to [], which would be sent back as a JSON list; the API wants an object. */
    private function fixEmptyInputs(array $content): array
    {
        foreach ($content as $i => $block) {
            if (($block['type'] ?? '') === 'tool_use' && empty($block['input'])) {
                $content[$i]['input'] = new \stdClass();
            }
        }
        return $content;
    }

    private function describeError(int $code, ?array $data, string $curlError): string
    {
        $detail = (string)($data['error']['message'] ?? $curlError);
        Yii::error('AI request failed: HTTP ' . $code . ' ' . mb_substr($detail, 0, 300), __METHOD__); // never log the key

        if ($code === 0) {
            return 'Could not reach the AI provider. Please try again later.';
        }
        if ($code === 401 || $code === 403) {
            return 'The AI provider did not accept the API key. Ask the developer to check it.';
        }
        if ($code === 429) {
            return 'The AI provider is busy or the usage limit was reached. Please try again shortly.';
        }
        if ($code >= 500) {
            return 'The AI provider is unavailable right now. Please try again shortly.';
        }
        return 'The AI request was not accepted (HTTP ' . $code . '). Ask the developer to check the log.';
    }

    private function errorCode(int $code, ?array $data): string
    {
        return mb_substr('HTTP ' . $code . ' ' . (string)($data['error']['type'] ?? ''), 0, 120);
    }

    // ---- mock mode ------------------------------------------------------------------------------------------

    private function askMock(string $question): array
    {
        $q = strtolower($question);
        $tool = null;
        $args = [];

        $has = function (string $re) use ($q): bool {
            return (bool)preg_match($re, $q);
        };

        // Order matters: the most specific topics first. A real AI model (API key set) does not use these keywords.
        if ($has('/overstay|over stay/')) {
            $tool = 'list_overstays';
        } elseif ($has('/online|offline|connected|bridge|gate pc|\bpc\b|device|last seen|check.?in/')
            || ($has('/emergency/') && !$has('/vehicle|gaadi|gadi|registered|list/'))) {
            $tool = 'gate_devices';
        } elseif ($has('/command|open gate|opened by|\bpending\b|\bfailed\b|\bsent\b/')) {
            $tool = 'gate_commands';
            $args['limit'] = 10;
            if ($has('/\bfailed\b/')) {
                $args['status'] = 'failed';
            } elseif ($has('/\bpending\b/')) {
                $args['status'] = 'pending';
            }
        } elseif ($has('/setting|window|grace|policy|allowed|timing/')) {
            $tool = 'get_settings';
        } elseif ($has('/staff|emergency|supplier|contractor|vehicle|registered/') && !$has('/on site|onsite|inside/')) {
            $tool = 'list_staff_vehicles';
        } elseif ($has('/denied|refused|event|recent|last read|\breads?\b/')) {
            $tool = 'recent_events';
            $args['limit'] = 10;
            if ($has('/denied|refused/')) {
                $args['decision'] = 'denied';
            }
        } elseif ($has('/on site|onsite|inside|right now|andar|site par|site pe/')) {
            $tool = 'on_site_now';
        } elseif ($has('/stat|count|how many|number|total|today|\baaj\b|kitn|arriv|expect|\bmiss|\blate\b|leav|depart|manual/')) {
            $tool = 'gate_stats';
        }

        if ($tool === null) {
            return $this->result('ok', $this->mockPrefix() . "In mock mode I only understand a few keywords. Try:\n"
                . "- How many vehicles are on site now?\n- Show today's gate numbers\n- Any denied reads recently?\n"
                . "- Is the gate PC online? / Is emergency mode on?\n- Show recent gate commands (or failed commands)\n"
                . "- Are there open overstay alerts?\n- What are the current gate settings?\n- Which staff vehicles are registered?\n\n"
                . "Once an AI key is connected, any gate question in your own words will work.", [], null, null, null);
        }

        $out = AiTools::run($tool, $args);
        return $this->result('ok', $this->mockPrefix() . $this->mockFormat($tool, $out), [$tool], null, null, null);
    }

    private function mockPrefix(): string
    {
        return "[Mock mode: no AI model was used. This is a plain read-out of the data.]\n\n";
    }

    private function mockFormat(string $tool, array $r): string
    {
        if (isset($r['error'])) {
            return 'The lookup failed: ' . $r['error'];
        }
        $L = [];
        switch ($tool) {
            case 'gate_stats':
                $L[] = 'Gate numbers for ' . $r['today'] . ' (as of ' . $r['generated_at'] . '):';
                $L[] = '- On site: ' . $r['on_site'] . ' vehicles (' . $r['on_site_guests'] . ' guests, ' . $r['on_site_dogs'] . ' dogs)';
                $L[] = '- Arrived today: ' . $r['arrived'] . ', still expected: ' . $r['expected'] . ', missed: ' . $r['missed'] . ', late: ' . $r['late'];
                $L[] = '- Denied reads today: ' . $r['denied'] . ', leaving today: ' . $r['leaving_today'] . ', departed: ' . $r['departed'];
                $L[] = '- Staff / emergency / supplier on site: ' . $r['staff_on_site'] . ' / ' . $r['emergency_on_site'] . ' / ' . $r['supplier_on_site'];
                $L[] = '- Manual gate opens today: ' . $r['manual'] . ' (waiting ' . $r['manual_waiting'] . ', failed ' . $r['manual_failed'] . ')';
                break;
            case 'on_site_now':
                $L[] = $r['vehicles_on_site'] . ' vehicles on site (' . $r['guests_on_site'] . ' guests, ' . $r['dogs_on_site'] . ' dogs), as of ' . $r['as_of'] . '.';
                foreach (array_slice($r['vehicles'], 0, 8) as $v) {
                    $L[] = '- ' . $v['plate'] . ', ' . $v['category'] . ', arrived ' . $v['since'];
                }
                if ($r['vehicles_on_site'] > 8) {
                    $L[] = '(showing the 8 most recent)';
                }
                break;
            case 'recent_events':
                $L[] = $r['count'] . ' recent reads:';
                foreach ($r['events'] as $e) {
                    $L[] = '- ' . $e['read_at'] . ' ' . $e['direction'] . ' ' . $e['plate'] . ' ' . $e['decision'] . ($e['reason'] !== '' ? ' (' . $e['reason'] . ')' : '');
                }
                break;
            case 'get_settings':
                $L[] = 'Current gate settings (' . $r['time_zone'] . '):';
                $L[] = '- Entry allowed from ' . $r['entry_allowed_from_time'] . ' until ' . $r['entry_allowed_until_time'];
                $L[] = '- Extra hours to leave: ' . $r['extra_hours_to_leave'] . ', exit policy: ' . $r['exit_policy'];
                $L[] = '- Overstay alerts: ' . $this->onOff($r['overstay_alerts_on']) . ', guest emails: ' . $this->onOff($r['guest_emails_on']);
                break;
            case 'list_staff_vehicles':
                $L[] = $r['total'] . ' vehicles registered (showing ' . $r['showing'] . '):';
                foreach ($r['vehicles'] as $v) {
                    $L[] = '- ' . $v['plate'] . ', ' . $v['category'] . ', valid ' . ($v['valid_from'] ?: 'any time') . ' to ' . ($v['valid_to'] ?: 'no end') . ($v['active'] ? '' : ' (off)');
                }
                break;
            case 'gate_devices':
                $L[] = ($r['any_gate_pc_offline'] ? 'A gate PC is OFFLINE.' : 'All active gate PCs are online.')
                    . ' Emergency mode: ' . ($r['any_emergency_mode_on'] ? 'ON' : 'off') . '.';
                foreach ($r['devices'] as $d) {
                    $line = '- ' . $d['name'] . ': ' . (!$d['active'] ? 'switched off' : ($d['online'] ? 'online' : 'OFFLINE'))
                        . ', last check-in ' . ($d['last_check_in'] ?: 'never')
                        . ($d['minutes_since_check_in'] !== null ? ' (' . $d['minutes_since_check_in'] . ' min ago)' : '')
                        . ', emergency ' . ($d['emergency_mode_on'] ? 'ON' : 'off');
                    if (!empty($d['emergency_switched_on_by'])) {
                        $line .= ' (by ' . $d['emergency_switched_on_by'] . ($d['emergency_reason'] !== '' ? ': ' . $d['emergency_reason'] : '') . ')';
                    }
                    $L[] = $line;
                }
                $L[] = $r['online_means'];
                break;
            case 'gate_commands':
                $c = $r['last_24_hours'];
                $L[] = 'Gate commands in the last 24 hours: done ' . $c['done'] . ', failed ' . $c['failed'] . ', pending ' . $c['pending'] . ', sent ' . $c['sent'] . '.';
                foreach ($r['commands'] as $m) {
                    $L[] = '- #' . $m['id'] . ' ' . $m['created_at'] . ' ' . $m['command'] . ' ' . $m['gate'] . ' gate: ' . $m['status']
                        . ($m['reason'] !== '' ? ', reason: ' . $m['reason'] : '') . ($m['result'] !== '' ? ', result: ' . $m['result'] : '');
                }
                break;
            case 'list_overstays':
                $L[] = $r['total'] . ' overstay alerts with status "' . $r['status_filter'] . '" (showing ' . $r['showing'] . '):';
                foreach ($r['overstays'] as $o) {
                    $L[] = '- #' . $o['id'] . ' booking ' . $o['booking_id'] . ', plate ' . $o['plate'] . ', detected ' . $o['detected_at'] . ', ' . $o['status'];
                }
                break;
        }
        return implode("\n", $L);
    }

    private function onOff($v): string
    {
        return $v === null ? 'not set (default)' : ($v ? 'on' : 'off');
    }

    // ---- small helpers --------------------------------------------------------------------------------------

    private function result(string $status, string $answer, array $tools, ?int $in, ?int $out, ?string $error): array
    {
        return [
            'status'        => $status,
            'answer'        => $answer,
            'error'         => $error,
            'tools'         => array_values(array_unique($tools)),
            'input_tokens'  => $in,
            'output_tokens' => $out,
        ];
    }

    private function apiKey(): string
    {
        return trim((string)(Yii::$app->params['aiApiKey'] ?? ''));
    }

    private function fallbacksOn(): bool
    {
        return !array_key_exists('aiFallbacks', Yii::$app->params) || !empty(Yii::$app->params['aiFallbacks']);
    }
}
