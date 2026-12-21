<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Helper membaca environment variable secara aman di Docker/Apache/Railway.
 */
if (!function_exists('_ai_env')) {
    function _ai_env($name)
    {
        $val = getenv($name);
        if ($val !== FALSE && trim((string) $val) !== '') {
            return trim((string) $val);
        }
        if (isset($_ENV[$name]) && trim((string) $_ENV[$name]) !== '') {
            return trim((string) $_ENV[$name]);
        }
        if (isset($_SERVER[$name]) && trim((string) $_SERVER[$name]) !== '') {
            return trim((string) $_SERVER[$name]);
        }

        $target = strtoupper(trim((string) $name));
        $all = getenv();
        if (is_array($all)) {
            foreach ($all as $k => $v) {
                if (strtoupper(trim((string) $k)) === $target && trim((string) $v) !== '') {
                    return trim((string) $v);
                }
            }
        }
        foreach (array($_ENV, $_SERVER) as $arr) {
            if (!is_array($arr)) {
                continue;
            }
            foreach ($arr as $k => $v) {
                if (is_string($v) && strtoupper(trim((string) $k)) === $target && trim($v) !== '') {
                    return trim($v);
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
                    $k = strtoupper(trim(substr($entry, 0, $pos)));
                    $v = trim(substr($entry, $pos + 1));
                    if ($k === $target && $v !== '') {
                        return $v;
                    }
                }
            }
        }
        return '';
    }
}

$config['openai_base_url']    = _ai_env('OPENAI_BASE_URL') ?: 'https://aww.zatest11.my.id/v1';
$config['openai_api_key']     = _ai_env('OPENAI_API_KEY');
$openai_models = array(
    'ag/gemini-4-hydrogen-high',
    'ag/gemini-4-hydrogen',
);
if (_ai_env('OPENAI_MODEL') !== '') {
    $custom_models = array_filter(array_map('trim', explode(',', _ai_env('OPENAI_MODEL'))));
    if (!empty($custom_models)) {
        $openai_models = array_values(array_unique(array_merge($custom_models, $openai_models)));
    }
}
$config['openai_models']      = $openai_models;

$config['gemini_api_key']     = _ai_env('GEMINI_API_KEY');
$config['gemini_models']      = array('gemini-2.5-flash', 'gemini-2.0-flash');

$config['groq_api_key']       = _ai_env('GROQ_API_KEY');
$config['groq_endpoint']      = 'https://api.groq.com/openai/v1/chat/completions';
$config['groq_models']        = array('meta-llama/llama-4-scout-17b-16e-instruct');

$config['ai_timeout']         = 30;
$config['ai_max_image_bytes'] = 8388608; // 8MB