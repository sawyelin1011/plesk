<?php
include 'anti.php';
require_once __DIR__ . '/../includes/konak.php';



if (!isset($_POST['username'])) {
	echo "you dont send username";
	die();

}

$username = anti_injection($_POST['username']);
if ($username == "") {

	echo "Empty Password";
	die();

}


if (!isset($_POST['password'])) {
	echo "you dont send Password";
	die();

}

$password = anti_injection($_POST['password']);
if ($password == "") {

	echo "Empty Password";
	die();

}



if (strpos($username, '@') == true) {
	$data = mysqli_query($koneksi, "SELECT * FROM user WHERE email='" . $username . "' ");


} else {

	$data = mysqli_query($koneksi, "SELECT * FROM user WHERE username='" . $username . "' ");

}

$cek = mysqli_num_rows($data);
if ($cek > 0) {
	$user = mysqli_fetch_array($data);
	$hashpassword = $user['password'];
	if (password_verify($password, $hashpassword)) {
		$credit = $user['credit'];
		telebot($username . " logout");


	} else {
		telebot($username . " logout");

	}

} else {
	echo "Failed Username/Email Un registered";
	die();

}

echo "Failed You Dont Send Anything";


function telebot2($message)
{
	$token = env_get('APIBRIDGE_LOGOUT_TELEGRAM_BOT_TOKEN', env_get('APIBRIDGE_TELEGRAM_BOT_TOKEN', TELEGRAM_BOT_TOKEN));
	$chatid = env_get('APIBRIDGE_LOGOUT_TELEGRAM_CHAT_ID_1', env_get('APIBRIDGE_TELEGRAM_CHAT_ID', TELEGRAM_CHAT_ID));
	if ($token === '' || $chatid === '') {
		return false;
	}
	$context = null;
	$url = 'https://api.telegram.org/bot' . $token . '/sendMessage?chat_id=' . urlencode($chatid) . '&text=' . urlencode($message);
	$result = file_get_contents($url, false, $context);
	if ($result === false) {
		/* Handle error */
	}
	return $result;
}

function telebot($message)
{
	$token = env_get('APIBRIDGE_LOGOUT_TELEGRAM_BOT_TOKEN', env_get('APIBRIDGE_TELEGRAM_BOT_TOKEN', TELEGRAM_BOT_TOKEN));
	$chatid = env_get('APIBRIDGE_LOGOUT_TELEGRAM_CHAT_ID_2', env_get('APIBRIDGE_TELEGRAM_CHAT_ID', TELEGRAM_CHAT_ID));
	if ($token === '' || $chatid === '') {
		return false;
	}
	$context = null;
	$url = 'https://api.telegram.org/bot' . $token . '/sendMessage?chat_id=' . urlencode($chatid) . '&text=' . urlencode($message);
	$result = file_get_contents($url, false, $context);
	if ($result === false) {
		/* Handle error */
	}
	return $result;
}
?>
