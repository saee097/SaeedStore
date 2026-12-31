<?php
session_start();
if (isset($_SESSION["uid"])) {
	header("Location: profile.php");
	exit;
}
if (!isset($_GET["register"])) {
	header("Location: customer_registration.php?register=1");
	exit;
}
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#f7f6f2">
	<title>Create an account | Saeed Store</title>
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
	<main class="auth-main auth-register">
		<section class="auth-story" aria-labelledby="auth-story-title">
			<span class="eyebrow">A LITTLE MORE PERSONAL</span>
			<h1 id="auth-story-title">Make room for<br><em>the everyday finds.</em></h1>
			<p>Create your account for easier shopping, a personal order history, and a smoother checkout.</p>
			<div class="auth-story-art" aria-hidden="true"><span>&#10022;</span><div></div><i></i></div>
			<small>THOUGHTFUL FINDS FOR EVERYDAY LIVING</small>
		</section>
		<section class="auth-card-wrap" aria-labelledby="register-title">
			<div class="auth-card">
				<span class="eyebrow">YOUR SAEED STORE ACCOUNT</span>
				<h2 id="register-title">Create your account</h2>
				<p class="auth-intro">A few details and you are ready to explore.</p>
				<div id="signup_msg" class="auth-feedback" role="alert" aria-live="polite" tabindex="-1"></div>
				<form id="signup_form" novalidate>
					<div class="auth-fields-two">
						<div class="auth-field"><label for="f_name">First name</label><input type="text" id="f_name" name="f_name" class="form-control" autocomplete="given-name" maxlength="50" pattern="[A-Za-z ]+" required></div>
						<div class="auth-field"><label for="l_name">Last name</label><input type="text" id="l_name" name="l_name" class="form-control" autocomplete="family-name" maxlength="50" pattern="[A-Za-z ]+" required></div>
					</div>
					<div class="auth-field"><label for="email">Email address</label><input type="email" id="email" name="email" class="form-control" autocomplete="email" autocapitalize="none" spellcheck="false" maxlength="100" placeholder="you@example.com" required></div>
					<div class="auth-field"><label for="password">Password</label><div class="auth-password-field"><input type="password" id="password" name="password" class="form-control" autocomplete="new-password" minlength="12" aria-describedby="password-hint password-strength-label" required><button class="password-toggle" type="button" data-password-toggle="password" aria-label="Show password" aria-pressed="false">Show</button></div><span class="field-hint" id="password-hint">Use at least 12 characters. A longer, unique passphrase is easier to remember.</span><div class="password-strength" aria-live="polite"><span class="password-strength-track"><span id="password-strength-meter"></span></span><span id="password-strength-label">Password strength</span></div></div>
					<div class="auth-field"><label for="repassword">Confirm password</label><div class="auth-password-field"><input type="password" id="repassword" name="repassword" class="form-control" autocomplete="new-password" minlength="12" required><button class="password-toggle" type="button" data-password-toggle="repassword" aria-label="Show confirm password" aria-pressed="false">Show</button></div><span class="field-hint" id="password-match" aria-live="polite"></span></div>
					<div class="auth-field"><label for="mobile">Mobile number</label><input type="tel" id="mobile" name="mobile" class="form-control" autocomplete="tel-national" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" placeholder="10 digit number" aria-describedby="mobile-hint" required><span class="field-hint" id="mobile-hint">Enter 10 digits without spaces or symbols.</span></div>
					<div class="auth-field"><label for="address1">Address line 1</label><input type="text" id="address1" name="address1" class="form-control" autocomplete="address-line1" maxlength="300" required></div>
					<div class="auth-field"><label for="address2">Address line 2 <span class="optional-label">(optional)</span></label><input type="text" id="address2" name="address2" class="form-control" autocomplete="address-line2" maxlength="11"><span class="field-hint">Apartment or unit, up to 11 characters.</span></div>
					<button type="submit" class="button button-primary button-block auth-submit"><span class="button-label">Create account</span><span aria-hidden="true">&rarr;</span></button>
				</form>
				<p class="auth-switch">Already have an account? <a href="login_form.php">Sign in</a></p>
			</div>
			<div class="auth-assurance"><span aria-hidden="true">&#10022;</span> Your account keeps orders and bag together.</div>
		</section>
	</main>
	<footer class="auth-footer"><span>&copy; <?php echo date('Y'); ?> Saeed Store</span><span>Thoughtful finds for everyday living</span></footer>
	<div class="wait overlay" aria-hidden="true"><div class="loader" role="status" aria-label="Creating account"></div></div>
</body>
</html>
