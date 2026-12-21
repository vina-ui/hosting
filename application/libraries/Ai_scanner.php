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

        $openai_key     = $this->_cfg_or_env('openai_api_key', 'OPENAI_API_KEY');
        $openai_base    = $this->_cfg_or_env('openai_base_url', 'OPENAI_BASE_URL');
        $gemini_key     = $this->_cfg_or_env('gemini_api_key', 'GEMINI_API_KEY');
        $groq_key       = $this->_cfg_or_env('groq_api_key', 'GROQ_API_KEY');
        $openrouter_key = $this->_cfg_or_env('openrouter_api_key', 'OPENROUTER_API_KEY');

        if (!$openai_key && !$gemini_key && !$groq_key && !$openrouter_key) {
            return array('success' => FALSE, 'error' => 'API key AI belum dikonfigurasi (OPENAI_API_KEY / GEMINI_API_KEY / GROQ_API_KEY / OPENROUTER_API_KEY).');
        }

        $b64      = base64_encode(file_get_contents($file['tmp_name']));
        $data_url = 'data:' . $mime . ';base64,' . $b64;
        $timeout  = max(10, min(35, (int) $this->CI->config->item('ai_timeout', 'ai')));
        $mulai    = microtime(TRUE);
        $galat    = array();
        $teks     = NULL;

        // 0. Prioritas: Custom OpenAI-compatible endpoint (jika OPENAI_API_KEY diisi)
        if ($openai_key && $openai_base && $teks === NULL) {
            $openai_endpoint = rtrim($openai_base, '/') . '/chat/completions';
            $openai_models   = $this->CI->config->item('openai_models', 'ai');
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

        // 1. Prioritas: Google Gemini API langsung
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

        // 2. Groq API langsung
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

        // 3. OpenRouter
        if ($openrouter_key && $teks === NULL) {
            $endpoint = $this->CI->config->item('ai_endpoint', 'ai') ?: 'https://openrouter.ai/api/v1/chat/completions';
            $models   = $this->CI->config->item('ai_models_fallback', 'ai');
            if (!is_array($models) || !$models) {
                $models = array($this->CI->config->item('ai_model', 'ai'));
            }
            $headers = array(
                'HTTP-Referer: ' . rtrim(base_url(), '/'),
                'X-Title: E-Arsip Yonif 203',
            );
            foreach ($models as $m) {
                if ((microtime(TRUE) - $mulai) > 50) {
                    break;
                }
                $disable_reasoning = (strpos($m, 'reasoning') !== FALSE);
                $res = $this->_panggil_openai_compat($endpoint, $openrouter_key, $m, $prompt, $data_url, $timeout, $disable_reasoning, $headers);
                if ($res['ok']) {
                    $teks = $res['text'];
                    break;
                }
                $galat[] = $m . ': ' . $res['error'];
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
        $val = (string) $this->CI->config->item($cfg_key, 'ai');
        if ($val !== '') {
            return $val;
        }
        $val = getenv($env_key);
        if ($val !== FALSE && $val !== '') {
            return $val;
        }
        if (isset($_ENV[$env_key]) && $_ENV[$env_key] !== '') {
            return $_ENV[$env_key];
        }
        if (isset($_SERVER[$env_key]) && $_SERVER[$env_key] !== '') {
            return $_SERVER[$env_key];
        }
        return '';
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
            $txt = $hasil['choices'][0]['message']['content'];
            if (trim((string) $txt) !== '') {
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

        $err = isset($hasil['error']['message']) ? $hasil['error']['message'] : ('HTTP ' . $http_code);
        if (isset($hasil['error']['metadata']['raw'])) {
            $raw = is_string($hasil['error']['metadata']['raw'])
                ? $hasil['error']['metadata']['raw']
                : json_encode($hasil['error']['metadata']['raw']);
            if ($raw !== '') {
                $err .= ' [' . substr($raw, 0, 140) . ']';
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
        $coba = json_decode(trim($teks), TRUE);
        if (is_array($coba)) {
            return $coba;
        }
        if (preg_match('/\{[\s\S]*\}/', $teks, $m)) {
            $coba = json_decode($m[0], TRUE);
            if (is_array($coba)) {
                return $coba;
            }
        }
        return NULL;
    }
}
