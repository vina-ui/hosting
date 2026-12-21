<?php
defined('BASEPATH') or exit('No direct script access allowed');

// API Key diambil dari environment variable (Railway: getenv / $_ENV / $_SERVER)
$openrouter_key = getenv('OPENROUTER_API_KEY');
if (!$openrouter_key && isset($_ENV['OPENROUTER_API_KEY'])) {
    $openrouter_key = $_ENV['OPENROUTER_API_KEY'];
}
if (!$openrouter_key && isset($_SERVER['OPENROUTER_API_KEY'])) {
    $openrouter_key = $_SERVER['OPENROUTER_API_KEY'];
}

$config['openrouter_api_key'] = $openrouter_key ?: '';
$config['ai_model'] = 'nvidia/nemotron-3.5-super-vl:free';
$config['ai_endpoint'] = 'https://openrouter.ai/api/v1/chat/completions';
$config['ai_timeout'] = 25;
$config['ai_max_image_bytes'] = 8388608; // 8MB

$config['ai_models_fallback'] = array(
    'nvidia/nemotron-3.5-super-vl:free',
    'google/gemma-4-31b-it:free',
    'allenai/molmo-2-8b:free'
);