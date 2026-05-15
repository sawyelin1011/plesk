<?php
require_once __DIR__ . '/../config/config.php';

$koneksi = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if ($koneksi->connect_errno) {
	http_response_code(500);
	die('Database connection failed');
}
?>
