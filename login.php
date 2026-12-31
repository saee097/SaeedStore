<?php
session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["email"], $_POST["password"])) {
	http_response_code(405);
	exit;
}

$email = trim((string)$_POST["email"]);
$password = (string)$_POST["password"];
$stmt = mysqli_prepare($con, "SELECT user_id,first_name,password FROM user_info WHERE email=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

$validPassword = false;
if ($user) {
	$storedPassword = (string)$user["password"];
	if (password_verify($password, $storedPassword)) {
		$validPassword = true;
	} elseif (preg_match("/^[a-f0-9]{32}$/i", $storedPassword) && hash_equals(strtolower($storedPassword), md5($password))) {
		$validPassword = true;
		$upgradeHash = password_hash($password, PASSWORD_DEFAULT);
		$upgrade = mysqli_prepare($con, "UPDATE user_info SET password=? WHERE user_id=?");
		mysqli_stmt_bind_param($upgrade, "si", $upgradeHash, $user["user_id"]);
		mysqli_stmt_execute($upgrade);
		mysqli_stmt_close($upgrade);
	}
}

if (!$validPassword) {
	echo '<div class="alert alert-danger" role="alert">The email or password you entered is incorrect.</div>';
	exit;
}

session_regenerate_id(true);
$_SESSION["uid"] = (int)$user["user_id"];
$_SESSION["name"] = $user["first_name"];
$ipAddress = $_SERVER["REMOTE_ADDR"] ?? "";
$cookieProducts = json_decode((string)($_COOKIE["product_list"] ?? "[]"), true);
if (is_array($cookieProducts) && count($cookieProducts) > 0) {
	$guestProducts = array_values(array_unique(array_filter($cookieProducts, static function($id) { return is_int($id) || (is_string($id) && ctype_digit($id)); })));
	if ($guestProducts) {
		$update = mysqli_prepare($con, "UPDATE cart SET user_id=? WHERE ip_add=? AND user_id=-1");
		mysqli_stmt_bind_param($update, "is", $_SESSION["uid"], $ipAddress);
		mysqli_stmt_execute($update);
		mysqli_stmt_close($update);
	}
	setcookie("product_list", "", [
		'expires' => time() - 3600,
		'path' => '/',
		'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
		'httponly' => true,
		'samesite' => 'Lax'
	]);
	echo "cart_login";
	exit;
}

echo "login_success";
?>
