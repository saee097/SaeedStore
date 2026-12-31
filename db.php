<?php

require "config/constants.php";

$servername = HOST;
$username = USER;
$password = PASSWORD;
$db = DATABASE_NAME;

mysqli_report(MYSQLI_REPORT_OFF);
$con = @mysqli_connect($servername, $username, $password, $db);

// Check connection
if (!$con) {
	error_log('Store database connection failed: ' . mysqli_connect_error());
	http_response_code(503);
	exit('The store is temporarily unavailable. Please try again shortly.');
}

mysqli_set_charset($con, 'utf8mb4');


?>
