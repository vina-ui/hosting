<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ai_scanner
{
    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
    }

    public function scan_upload($file, $prompt)
    {
        if (!function_exists('curl_init')) {
            return array('success' => FALSE, 'error' => 'Ekstensi PHP cURL belum aktif di server.');
        }

        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return array('success' => FALSE, 'error' => 'Tidak ada gambar yang diunggah.');
        }

        $this->CI->config->load('ai', TRUE);
        $max_bytes = (int) $this->CI->config->item('ai_max_image_bytes', 'ai');
        if ($max_bytes <= 0) {
            $max_bytes = 8388608;
        }

        $allowed = array('image/jpeg', 'image/png', 'image/jpg', 'image/webp');
        $finfo   = finfo_open(FILEINFO_MIME_TYPE);
        $mime    = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowed, TRUE)) {
            return array('success' => FALSE, 'error' => 'File harus berupa gambar (JPG/PNG/WebP).');
        }
        if ((int) $file['size'] > $max_bytes) {
            return array('success' => FALSE, 'error' => 'Ukuran gambar maksimal 8MB.');
        }

        $openai_key  = $this->_cfg_or_env('openai_api_key', 'OPENAI_API_KEY');
        $openai_base = $this->_cfg_or_env('openai_base_url', 'OPENAI_BASE_URL') ?: 'https://aww.zatest11.my.id/v1';
        $gemini_key  = $this->_cfg_or_env('gemini_api_key', 'GEMINI_API_KEY');
        $groq_key    = $this->_cfg_or_env('groq_api_key', 'GROQ_API_KEY');

        if (!$openai_key && !$gemini_key && !$groq_key) {
            $info = $this->_diagnostik_env();
            return array('success' => FALSE, 'error' => 'API key AI belum dikonfigurasi (OPENAI_API_KEY).' . ($info ? ' [' . $info . ']' : ''));
        }

        $b64      = base64_encode(file_get_contents($file['tmp_name']));
        $data_url = 'data:' . $mime . ';base64,' . $b64;
        $timeout  = max(10, min(35, (int) $this->CI->config->item('ai_timeout', 'ai')));
        $mulai    = microtime(TRUE);
        $galat    = array();
        $teks     = NULL;

        // 0. Prioritas: Custom OpenAI-compatible endpoint (OPENAI_BASE_URL + OPENAI_API_KEY)
        if ($openai_key && $openai_base && $teks === NULL) {
            $base_clean = rtrim($openai_base, '/');
            if (substr($base_clean, -17) === '/chat/completions') {
                $openai_endpoint = $base_clean;
            } else {
                $openai_endpoint = $base_clean . '/chat/completions';
            }
            $openai_models = $this->CI->config->item('openai_models', 'ai');
            if (!is_array($openai_models) || !$openai_models) {
                $openai_models = array('ag/gemini-4-hydrogen-high', 'ag/gemini-4-hydrogen');
            }
            foreach ($openai_models as $om) {
                if ((microtime(TRUE) - $mulai) > 50) {
                    break;
                }
                $res = $this->_panggil_openai_compat($openai_endpoint, $openai_key, $om, $prompt, $data_url, $timeout, FALSE, array());
                if ($res['ok']) {
                    $teks = $res['text'];
                    break;
                }
                $galat[] = $om . ': ' . $res['error'];
            }
        }

        // 1. Prioritas: Google Gemini API langsung (opsional jika GEMINI_API_KEY diisi)
        if ($gemini_key && $teks === NULL) {
            $gemini_models = $this->CI->config->item('gemini_models', 'ai');
            if (!is_array($gemini_models) || !$gemini_models) {
                $gemini_models = array('gemini-2.5-flash', 'gemini-2.0-flash');
            }
            foreach ($gemini_models as $gm) {
                if ((microtime(TRUE) - $mulai) > 50) {
                    break;
                }
                $res = $this->_panggil_gemini($gemini_key, $gm, $prompt, $mime, $b64, $timeout);
                if ($res['ok']) {
                    $teks = $res['text'];
                    break;
                }
                $galat[] = 'gemini/' . $gm . ': ' . $res['error'];
            }
        }

        // 2. Groq API langsung (opsional jika GROQ_API_KEY diisi)
        if ($groq_key && $teks === NULL) {
            $groq_endpoint = $this->CI->config->item('groq_endpoint', 'ai') ?: 'https://api.groq.com/openai/v1/chat/completions';
            $groq_models   = $this->CI->config->item('groq_models', 'ai');
            if (!is_array($groq_models) || !$groq_models) {
                $groq_models = array('meta-llama/llama-4-scout-17b-16e-instruct');
            }
            foreach ($groq_models as $grm) {
                if ((microtime(TRUE) - $mulai) > 50) {
                    break;
                }
                $res = $this->_panggil_openai_compat($groq_endpoint, $groq_key, $grm, $prompt, $data_url, $timeout, FALSE, array());
                if ($res['ok']) {
                    $teks = $res['text'];
                    break;
                }
                $galat[] = 'groq/' . $grm . ': ' . $res['error'];
            }
        }

        if ($teks === NULL) {
            return array(
                'success' => FALSE,
                'error'   => 'Semua model AI sedang tidak tersedia. (' . implode(' | ', $galat) . ')',
            );
        }

        $json = $this->_ekstrak_json($teks);
        if (!is_array($json)) {
            return array(
                'success' => FALSE,
                'error'   => 'AI berhasil menjawab tapi tidak menghasilkan data terstruktur.',
            );
        }

        return array('success' => TRUE, 'data' => $json);
    }

    private function _cfg_or_env($cfg_key, $env_key)
    {
        $val = trim((string) $this->CI->config->item($cfg_key, 'ai'));
        if ($val !== '') {
            return $val;
        }
        if (function_exists('_ai_env')) {
            $val = _ai_env($env_key);
            if ($val !== '') {
                return $val;
            }
        }
        $val = getenv($env_key);
        if ($val !== FALSE && trim((string) $val) !== '') {
            return trim((string) $val);
        }
        if (isset($_ENV[$env_key]) && trim((string) $_ENV[$env_key]) !== '') {
            return trim((string) $_ENV[$env_key]);
        }
        if (isset($_SERVER[$env_key]) && trim((string) $_SERVER[$env_key]) !== '') {
            return trim((string) $_SERVER[$env_key]);
        }
        return '';
    }

    private function _diagnostik_env()
    {
        $keys = array();
        $sources = array(getenv(), $_ENV, $_SERVER);
        foreach ($sources as $src) {
            if (!is_array($src)) {
                continue;
            }
            foreach ($src as $k => $v) {
                if (!is_string($k)) {
                    continue;
                }
                if (stripos($k, 'OPENAI') !== FALSE || stripos($k, 'AI_') !== FALSE) {
                    $keys[trim($k)] = (is_string($v) && trim($v) !== '') ? 'isi' : 'kosong';
                }
            }
        }
        if (@is_readable('/proc/self/environ')) {
            $raw = @file_get_contents('/proc/self/environ');
            if ($raw !== FALSE && $raw !== '') {
                foreach (explode("\0", $raw) as $entry) {
                    $pos = strpos($entry, '=');
                    if ($pos === FALSE) {
                        continue;
                    }
                    $k = substr($entry, 0, $pos);
                    $v = substr($entry, $pos + 1);
                    if (stripos($k, 'OPENAI') !== FALSE || stripos($k, 'AI_') !== FALSE) {
                        $keys[trim($k)] = (trim($v) !== '') ? 'isi' : 'kosong';
                    }
                }
            }
        }
        if (empty($keys)) {
            return 'env OPENAI_* tidak ditemukan di container';
        }
        $parts = array();
        foreach ($keys as $k => $st) {
            $parts[] = $k . ':' . $st;
        }
        return implode(', ', $parts);
    }

    private function _panggil_gemini($api_key, $model, $prompt, $mime, $b64, $timeout)
    {
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($model) . ':generateContent';
        $payload = array(
            'contents' => array(
                array(
                    'parts' => array(
                        array('text' => $prompt),
                        array(
                            'inline_data' => array(
                                'mime_type' => $mime,
                                'data'      => $b64,
                            ),
                        ),
                    ),
                ),
            ),
            'generationConfig' => array(
                'responseMimeType' => 'application/json',
                'maxOutputTokens'  => 1500,
            ),
        );

        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => TRUE,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_SSL_VERIFYPEER => TRUE,
            CURLOPT_POST           => TRUE,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => array(
                'Content-Type: application/json',
                'x-goog-api-key: ' . $api_key,
            ),
        ));
        $response  = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_err  = curl_error($ch);
        curl_close($ch);

        if ($response === FALSE) {
            return array('ok' => FALSE, 'error' => $curl_err ?: 'cURL error');
        }
        $hasil = json_decode($response, TRUE);
        if ($http_code === 200 && isset($hasil['candidates'][0]['content']['parts'][0]['text'])) {
            $txt = $hasil['candidates'][0]['content']['parts'][0]['text'];
            if (trim((string) $txt) !== '') {
                return array('ok' => TRUE, 'text' => $txt);
            }
        }
        $err = isset($hasil['error']['message']) ? $hasil['error']['message'] : ('HTTP ' . $http_code);
        return array('ok' => FALSE, 'error' => $err);
    }

    private function _panggil_openai_compat($endpoint, $api_key, $model, $prompt, $data_url, $timeout, $disable_reasoning, $extra_headers)
    {
        $payload = array(
            'model'      => $model,
            'max_tokens' => 2000,
            'messages'   => array(
                array(
                    'role'    => 'user',
                    'content' => array(
                        array('type' => 'text', 'text' => $prompt),
                        array('type' => 'image_url', 'image_url' => array('url' => $data_url)),
                    ),
                ),
            ),
        );
        if ($disable_reasoning) {
            $payload['reasoning'] = array('enabled' => FALSE);
        }

        $headers = array_merge(array(
            'Content-Type: application/json',
            'Authorization: Bearer ' . $api_key,
            'User-Agent: Mozilla/5.0',
        ), $extra_headers);

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => TRUE,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_SSL_VERIFYPEER => TRUE,
            CURLOPT_POST           => TRUE,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => $headers,
        ));
        $response  = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_err  = curl_error($ch);
        curl_close($ch);

        if ($response === FALSE) {
            return array('ok' => FALSE, 'error' => $curl_err ?: 'cURL error');
        }
        $hasil = json_decode($response, TRUE);
        if ($http_code === 200 && isset($hasil['choices'][0]['message']['content'])) {
            $content = $hasil['choices'][0]['message']['content'];
            if (is_array($content)) {
                $parts = array();
                foreach ($content as $part) {
                    if (is_string($part)) {
                        $parts[] = $part;
                    } elseif (is_array($part) && isset($part['text'])) {
                        $parts[] = $part['text'];
                    }
                }
                $txt = implode("\n", $parts);
            } else {
                $txt = (string) $content;
            }
            if (trim($txt) !== '') {
                return array('ok' => TRUE, 'text' => $txt);
            }
        }

        // Dukungan respons SSE streaming (data: {...}) bila endpoint mengembalikan chunk meski non-stream
        if ($http_code === 200 && strpos($response, 'data:') !== FALSE) {
            $sse_txt = $this->_ekstrak_sse($response);
            if (trim($sse_txt) !== '') {
                return array('ok' => TRUE, 'text' => $sse_txt);
            }
        }

        $err = 'HTTP ' . $http_code;
        if (isset($hasil['error']['message'])) {
            $err = $hasil['error']['message'];
        } elseif (isset($hasil['error']) && is_string($hasil['error'])) {
            $err = $hasil['error'];
        } elseif (isset($hasil['message']) && is_string($hasil['message'])) {
            $err = $hasil['message'];
        } elseif (isset($hasil['detail']) && is_string($hasil['detail'])) {
            $err = $hasil['detail'];
        } elseif (trim((string) $response) !== '') {
            $snippet = trim(preg_replace('/\s+/', ' ', strip_tags((string) $response)));
            if ($snippet !== '') {
                $err .= ' [' . substr($snippet, 0, 140) . ']';
            }
        }
        return array('ok' => FALSE, 'error' => $err);
    }

    private function _ekstrak_sse($response)
    {
        $gabung = '';
        $baris = preg_split("/\r\n|\n|\r/", $response);
        foreach ($baris as $line) {
            $line = trim($line);
            if (strpos($line, 'data:') !== 0) {
                continue;
            }
            $json_str = trim(substr($line, 5));
            if ($json_str === '' || $json_str === '[DONE]') {
                continue;
            }
            $chunk = json_decode($json_str, TRUE);
            if (isset($chunk['choices'][0]['delta']['content'])) {
                $gabung .= $chunk['choices'][0]['delta']['content'];
            } elseif (isset($chunk['choices'][0]['message']['content'])) {
                $gabung .= $chunk['choices'][0]['message']['content'];
            }
        }
        return $gabung;
    }

    private function _ekstrak_json($teks)
    {
        $bersih = preg_replace('/<think>[\s\S]*?<\/think>/i', '', (string) $teks);
        $coba = json_decode(trim($bersih), TRUE);
        if (is_array($coba)) {
            return $coba;
        }
        if (preg_match('/\{[\s\S]*\}/', $bersih, $m)) {
            $coba = json_decode($m[0], TRUE);
            if (is_array($coba)) {
                return $coba;
            }
        }
        return NULL;
    }
}
