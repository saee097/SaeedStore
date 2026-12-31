<?php
session_start();
require "db.php";

function registrationError($message) {
	echo '<div class="alert alert-warning" role="alert">' . htmlspecialchars($message, ENT_QUOTES, "UTF-8") . '</div>';
	exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
	http_response_code(405);
	exit;
}

$firstName = trim((string)($_POST["f_name"] ?? ""));
$lastName = trim((string)($_POST["l_name"] ?? ""));
$email = trim((string)($_POST["email"] ?? ""));
$password = (string)($_POST["password"] ?? "");
$confirmPassword = (string)($_POST["repassword"] ?? "");
$mobile = trim((string)($_POST["mobile"] ?? ""));
$address1 = trim((string)($_POST["address1"] ?? ""));
$address2 = trim((string)($_POST["address2"] ?? ""));

if ($firstName === "" || $lastName === "" || $email === "" || $password === "" || $confirmPassword === "" || $mobile === "" || $address1 === "") {
	registrationError("Please complete all required fields.");
}
if (!preg_match("/^[a-zA-Z ]+$/", $firstName) || !preg_match("/^[a-zA-Z ]+$/", $lastName)) {
	registrationError("Please enter a valid first and last name.");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
	registrationError("Please enter a valid email address.");
}
if (strlen($password) < 12) {
	registrationError("Choose a password with at least 12 characters.");
}
if (!hash_equals($password, $confirmPassword)) {
	registrationError("Your passwords do not match.");
}
if (!preg_match("/^[0-9]{10}$/", $mobile)) {
	registrationError("Enter a 10-digit mobile number.");
}
if (strlen($address1) > 300 || strlen($address2) > 11) {
	registrationError("Please check the length of your address.");
}

$check = mysqli_prepare($con, "SELECT user_id FROM user_info WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($check, "s", $email);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);
if (mysqli_stmt_num_rows($check) > 0) {
	registrationError("An account already exists for this email. Please sign in instead.");
}
mysqli_stmt_close($check);

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$insert = mysqli_prepare($con, "INSERT INTO user_info (first_name,last_name,email,password,mobile,address1,address2) VALUES (?,?,?,?,?,?,?)");
mysqli_stmt_bind_param($insert, "sssssss", $firstName, $lastName, $email, $passwordHash, $mobile, $address1, $address2);
if (!mysqli_stmt_execute($insert)) {
	registrationError("We couldn’t create your account just now. Please try again.");
}
$userId = mysqli_insert_id($con);
mysqli_stmt_close($insert);

session_regenerate_id(true);
$_SESSION["uid"] = $userId;
$_SESSION["name"] = $firstName;
$ipAddress = $_SERVER["REMOTE_ADDR"] ?? "";
$cartUpdate = mysqli_prepare($con, "UPDATE cart SET user_id = ? WHERE ip_add = ? AND user_id = -1");
mysqli_stmt_bind_param($cartUpdate, "is", $userId, $ipAddress);
mysqli_stmt_execute($cartUpdate);
mysqli_stmt_close($cartUpdate);
echo "register_success";
?>
