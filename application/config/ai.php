<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Helper membaca environment variable secara aman di Docker/Apache/Railway.
 */
if (!function_exists('_ai_env')) {
    function _ai_env($name)
    {
        $val = getenv($name);
        if ($val !== FALSE && $val !== '') {
            return $val;
        }
        if (isset($_ENV[$name]) && $_ENV[$name] !== '') {
            return $_ENV[$name];
        }
        if (isset($_SERVER[$name]) && $_SERVER[$name] !== '') {
            return $_SERVER[$name];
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
    array_unshift($openai_models, _ai_env('OPENAI_MODEL'));
    $openai_models = array_values(array_unique($openai_models));
}
$config['openai_models']      = $openai_models;

$config['gemini_api_key']     = _ai_env('GEMINI_API_KEY');
$config['gemini_models']      = array('gemini-2.5-flash', 'gemini-2.0-flash');

$config['groq_api_key']       = _ai_env('GROQ_API_KEY');
$config['groq_endpoint']      = 'https://api.groq.com/openai/v1/chat/completions';
$config['groq_models']        = array('meta-llama/llama-4-scout-17b-16e-instruct');

$config['openrouter_api_key'] = _ai_env('OPENROUTER_API_KEY');
$config['ai_model']           = _ai_env('OPENROUTER_MODEL') ?: 'google/gemma-4-26b-a4b-it:free';
$config['ai_endpoint']        = 'https://openrouter.ai/api/v1/chat/completions';
$config['ai_timeout']         = 30;
$config['ai_max_image_bytes'] = 8388608; // 8MB

$or_models = array(
    'google/gemma-4-26b-a4b-it:free',
    'google/gemma-4-31b-it:free',
    'nvidia/nemotron-3.5-super-vl:free',
    'nvidia/nemotron-3-nano-omni-30b-a3b-reasoning:free',
    'openrouter/free',
);
if (_ai_env('OPENROUTER_MODEL') !== '') {
    array_unshift($or_models, _ai_env('OPENROUTER_MODEL'));
    $or_models = array_values(array_unique($or_models));
}
$config['ai_models_fallback'] = $or_models;