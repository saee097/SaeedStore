<?php
session_start();
if (isset($_SESSION["uid"])) {
	header("Location: profile.php");
	exit;
}
if (isset($_POST["login_user_with_product"])) {
	$productList = array_values(array_filter($_POST["product_id"] ?? [], 'ctype_digit'));
	setcookie("product_list", json_encode($productList), [
		'expires' => time() + 86400,
		'path' => '/',
		'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
		'httponly' => true,
		'samesite' => 'Lax'
	]);
}
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#f7f6f2">
	<title>Sign in | Saeed Store</title>
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="style.css">
	<script src="js/jquery2.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="main.js" defer></script>
</head>
<body class="storefront-page auth-page">
	<header class="auth-header">
		<a class="brand-lockup" href="index.php" aria-label="Saeed Store home"><span class="brand-mark" aria-hidden="true">S</span><span>Saeed<span class="brand-light">Store</span><small>GOOD THINGS, WELL FOUND</small></span></a>
		<a href="index.php" class="auth-back"><span aria-hidden="true">&larr;</span> <span>Back to the collection</span></a>
	</header>
	<main class="auth-main">
		<section class="auth-story" aria-labelledby="auth-story-title">
			<span class="eyebrow">A WARM WELCOME</span>
			<h1 id="auth-story-title">Find your way<br><em>back to the good stuff.</em></h1>
			<p>Sign in to manage your bag, pick up where you left off, and keep all your orders in one place.</p>
			<div class="auth-story-art" aria-hidden="true"><span>&#10022;</span><div></div><i></i></div>
			<small>THOUGHTFUL FINDS FOR EVERYDAY LIVING</small>
		</section>
		<section class="auth-card-wrap" aria-labelledby="login-title">
			<div class="auth-card">
				<span class="eyebrow">YOUR SAEED STORE ACCOUNT</span>
				<h2 id="login-title">Welcome back</h2>
				<p class="auth-intro">Sign in with your email and password.</p>
				<div id="e_msg" class="auth-feedback" role="alert" aria-live="polite" tabindex="-1"></div>
				<form id="login" novalidate>
					<div class="auth-field"><label for="email">Email address</label><input type="email" class="form-control" name="email" id="email" placeholder="you@example.com" autocomplete="email" autocapitalize="none" spellcheck="false" required></div>
					<div class="auth-field"><label for="password">Password</label><div class="auth-password-field"><input type="password" class="form-control" name="password" id="password" placeholder="Enter your password" autocomplete="current-password" required><button class="password-toggle" type="button" data-password-toggle="password" aria-label="Show password" aria-pressed="false">Show</button></div></div>
					<button type="submit" class="button button-primary button-block auth-submit"><span class="button-label">Sign in</span><span aria-hidden="true">&rarr;</span></button>
				</form>
				<p class="auth-switch">New to Saeed Store? <a href="customer_registration.php?register=1">Create an account</a></p>
			</div>
			<div class="auth-assurance"><span aria-hidden="true">&#10022;</span> Your account keeps orders and bag together.</div>
		</section>
	</main>
	<footer class="auth-footer"><span>&copy; <?php echo date('Y'); ?> Saeed Store</span><span>Thoughtful finds for everyday living</span></footer>
	<div class="wait overlay" aria-hidden="true"><div class="loader" role="status" aria-label="Signing in"></div></div>
</body>
</html>
