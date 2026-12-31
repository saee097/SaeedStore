<?php
session_start();

require_once __DIR__ . '/../config/constants.php';
if (APP_ENV !== 'development') {
	http_response_code(404);
	exit('Not found.');
}

$remoteAddress = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($remoteAddress, ['127.0.0.1', '::1'], true)) {
	http_response_code(404);
	exit('Not found.');
}

require_once __DIR__ . '/classes/Database.php';

if (empty($_SESSION['admin_reset_csrf'])) {
	$_SESSION['admin_reset_csrf'] = bin2hex(random_bytes(32));
}

$message = '';
$messageType = 'danger';
$prefillEmail = trim((string)($_GET['email'] ?? ''));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$email = trim((string)($_POST['email'] ?? ''));
	$password = (string)($_POST['password'] ?? '');
	$confirmPassword = (string)($_POST['confirm_password'] ?? '');
	$csrfToken = (string)($_POST['csrf_token'] ?? '');

	if (!hash_equals($_SESSION['admin_reset_csrf'], $csrfToken)) {
		$message = 'This form expired. Reload the page and try again.';
	} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$message = 'Enter a valid admin email address.';
	} elseif (strlen($password) < 10) {
		$message = 'Choose a password with at least 10 characters.';
	} elseif (!hash_equals($password, $confirmPassword)) {
		$message = 'The passwords do not match.';
	} else {
		$db = new Database();
		$con = $db->connect();
		if ($con->connect_error) {
			$message = 'Could not connect to the store database.';
		} else {
			$stmt = $con->prepare('UPDATE admin SET password = ? WHERE email = ?');
			$hash = password_hash($password, PASSWORD_DEFAULT);
			$stmt->bind_param('ss', $hash, $email);
			$stmt->execute();
			if ($stmt->affected_rows > 0) {
				$message = 'Password reset. You can now sign in with your new password.';
				$messageType = 'success';
				$_SESSION['admin_reset_csrf'] = bin2hex(random_bytes(32));
			} else {
				$message = 'No admin account was updated. Check the email and try again.';
			}
			$stmt->close();
			$con->close();
		}
	}
}
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Reset admin password | Saeed Store</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
	<style>
		:root{color-scheme:light;--forest:#263d2c;--sage:#71856b;--paper:#f5f5f0;--ink:#26312a;--muted:#737c72;--line:#e4e8df}
		*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:radial-gradient(ellipse at 85% 15%,#e4ebdd 0,transparent 34%),var(--paper);color:var(--ink);font:15px/1.5 Arial,sans-serif}
		.reset-card{width:min(100%,470px);padding:38px;background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:0 24px 70px rgba(36,53,38,.1)}
		.brand{display:flex;align-items:center;gap:11px;margin-bottom:32px;color:var(--forest);font:700 20px Georgia,serif}.brand-mark{width:38px;height:38px;display:grid;place-items:center;border-radius:50%;background:var(--forest);color:#fff;font-size:20px;font-style:italic}
		.eyebrow{color:#8a7451;font-size:10px;font-weight:700;letter-spacing:.16em;text-transform:uppercase}h1{margin:8px 0;font:500 31px/1.15 Georgia,serif;letter-spacing:-.03em}.intro{margin:0 0 23px;color:var(--muted);font-size:13px}
		label{margin:14px 0 6px;font-size:12px;font-weight:700}.form-control{height:45px;border-color:var(--line);border-radius:7px;box-shadow:none!important}.form-control:focus{border-color:#91a28c}.submit{width:100%;height:46px;margin-top:22px;border:0;border-radius:7px;background:var(--forest);color:#fff;font-weight:700}.submit:hover{background:#395941}.local-note{margin:19px 0 0;padding:11px 12px;border-radius:7px;background:#f3f5ef;color:#687363;font-size:11px}.back{display:block;margin-top:20px;text-align:center;color:#657461;font-size:12px;font-weight:700}
		@media(max-width:520px){.reset-card{padding:27px 21px}h1{font-size:28px}}
	</style>
</head>
<body>
	<main class="reset-card">
		<div class="brand"><span class="brand-mark">S</span><span>Saeed Store <small style="display:block;color:#8b9389;font:600 8px Arial,sans-serif;letter-spacing:.15em">ADMIN RECOVERY</small></span></div>
		<span class="eyebrow">ACCOUNT ACCESS</span>
		<h1>Reset admin password</h1>
		<p class="intro">Enter the admin email and choose a new password to restore access.</p>
		<?php if ($message !== ''): ?><div class="alert alert-<?php echo htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8'); ?>" role="status"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
		<form method="post" action="forgot-password.php" autocomplete="off">
			<input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['admin_reset_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
			<label for="email">Admin email</label><input class="form-control" id="email" name="email" type="email" placeholder="admin@example.com" value="<?php echo htmlspecialchars($prefillEmail, ENT_QUOTES, 'UTF-8'); ?>" autocomplete="email" required>
			<label for="password">New password</label><input class="form-control" id="password" name="password" type="password" minlength="10" autocomplete="new-password" required><small class="form-text text-muted">Use at least 10 characters.</small>
			<label for="confirm_password">Confirm new password</label><input class="form-control" id="confirm_password" name="confirm_password" type="password" minlength="10" autocomplete="new-password" required>
			<button class="submit" type="submit">Reset password</button>
		</form>
		<p class="local-note">This recovery page only works from this computer and is intended for local development.</p>
		<a class="back" href="login.php">Back to admin sign in</a>
	</main>
</body>
</html>
