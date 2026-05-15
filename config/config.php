<?php

error_reporting(E_ALL);
define('BASE_PATH', dirname(__DIR__));
define('APP_FOLDER', 'simpleadmin');
define('CURRENT_PAGE', basename($_SERVER['REQUEST_URI']));

require_once __DIR__ . '/env.php';
load_dotenv(BASE_PATH . '/.env');

define('DEV_MODE', env_bool('DEV_MODE', env_get('APP_ENV', 'production') !== 'production'));

ini_set('display_errors', DEV_MODE ? 'On' : 'Off');
ini_set('log_errors', 'On');
ini_set('error_log', env_get('PHP_ERROR_LOG', 'php://stderr'));

require_once BASE_PATH . '/lib/MysqliDb/MysqliDb.php';
require_once BASE_PATH . '/helpers/helpers.php';

define('TELEGRAM_BOT_TOKEN', env_get('TELEGRAM_BOT_TOKEN', ''));
define('TELEGRAM_BOT_ENABLED', env_bool('TELEGRAM_BOT_ENABLED', false));
define('TELEGRAM_CHAT_ID', env_get('TELEGRAM_CHAT_ID', ''));

define('TWOCAPTCHA_API_KEY', env_get('TWOCAPTCHA_API_KEY', ''));

define('TWOCAPTCHA_API_URL', env_get('TWOCAPTCHA_API_URL', 'https://api.2captcha.com'));
define('TWOCAPTCHA_CREATE_TASK_URL', TWOCAPTCHA_API_URL . '/createTask');
define('TWOCAPTCHA_GET_RESULT_URL', TWOCAPTCHA_API_URL . '/getTaskResult');

define('DB_HOST', env_get('DB_HOST', 'localhost'));
define('DB_USER', env_get('DB_USER', ''));
define('DB_PASSWORD', env_get('DB_PASSWORD', ''));
define('DB_NAME', env_get('DB_NAME', ''));

define('SMTP_HOST', env_get('SMTP_HOST', ''));
define('SMTP_PORT', env_int('SMTP_PORT', 587));
define('SMTP_USERNAME', env_get('SMTP_USERNAME', ''));
define('SMTP_PASSWORD', env_get('SMTP_PASSWORD', ''));
define('SMTP_FROM_EMAIL', env_get('SMTP_FROM_EMAIL', ''));
define('SMTP_FROM_NAME', env_get('SMTP_FROM_NAME', ''));

/**
 * Get instance of DB object
 */
function getDbInstance()
{
	return new MysqliDb(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
}
