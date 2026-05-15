<?php

require_once __DIR__ . '/../config/config.php';

$trusted = array_filter(array_map('trim', explode(',', env_get('APIBRIDGE_TRUSTED_IDS', ''))));
$conf = [
	'bot_token' => env_get('APIBRIDGE_BOT_TOKEN', ''),
	'only_trusted' => env_bool('APIBRIDGE_ONLY_TRUSTED', true),
	'trusted' => $trusted,
];
