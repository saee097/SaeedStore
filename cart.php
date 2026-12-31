<?php
require "config/constants.php";
session_start();
$signedIn = isset($_SESSION["uid"]);
$customerName = htmlspecialchars($_SESSION["name"] ?? "", ENT_QUOTES, "UTF-8");
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#f7f6f2">
	<title>Your shopping bag — Saeed Store</title>
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="style.css">
	<script src="js/jquery2.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script>const CURRENCY = <?php echo json_encode(CURRENCY, JSON_UNESCAPED_UNICODE); ?>;</script>
	<script src="main.js" defer></script>
</head>
<body class="storefront-page cart-page">
	<div class="announcement-bar"><span>Thoughtful finds for everyday living</span><span class="announcement-note">You’re just a step away from something lovely</span></div>
	<header class="site-header"><div class="site-header-inner"><a class="brand-lockup" href="<?php echo $signedIn ? 'profile.php' : 'index.php'; ?>"><span class="brand-mark">S</span><span>Saeed<span class="brand-light">Store</span><small>GOOD THINGS, WELL FOUND</small></span></a><div class="cart-header-message"><span class="eyebrow">YOUR SELECTION</span><strong>A little something for you</strong></div><a class="header-action" href="<?php echo $signedIn ? 'profile.php' : 'index.php'; ?>"><span class="action-icon" aria-hidden="true">←</span><span class="action-copy"><small>Keep browsing</small><strong>Continue shopping</strong></span></a></div><nav class="store-nav" aria-label="Main navigation"><div class="store-nav-inner"><a class="nav-link" href="<?php echo $signedIn ? 'profile.php' : 'index.php'; ?>">Discover</a><a class="nav-link active" href="cart.php">Your bag</a><?php if ($signedIn): ?><a class="nav-link" href="customer_order.php">Your orders</a><span class="nav-note">Welcome back, <?php echo $customerName; ?></span><?php endif; ?></div></nav></header>
	<main class="store-main cart-main"><div class="cart-page-heading"><div><span class="eyebrow">THE GOOD PART</span><h1>Your shopping bag</h1><p>Take a look through your picks before you check out.</p></div><a href="<?php echo $signedIn ? 'profile.php' : 'index.php'; ?>" class="back-to-shop">← <span>Back to the collection</span></a></div><div id="cart_msg" aria-live="polite"></div><section class="cart-panel" aria-label="Items in your shopping bag"><div class="cart-table-head"><span>ITEM</span><span>QUANTITY</span><span>PRICE</span><span>SUBTOTAL</span><span>ACTION</span></div><div id="cart_checkout"><div class="cart-empty"><span class="cart-empty-icon">♧</span><strong>Your bag is taking a little breather</strong><p>Explore the collection and add something you love.</p><a class="button button-dark" href="<?php echo $signedIn ? 'profile.php' : 'index.php'; ?>">Discover the collection <span aria-hidden="true">→</span></a></div></div></section><aside class="cart-reassurance"><span>✦ Thoughtful finds, chosen for you</span><span>↗ Simple, friendly shopping</span><span>♡ Here if you need us</span></aside></main>
	<footer class="site-footer"><a class="brand-lockup footer-brand" href="<?php echo $signedIn ? 'profile.php' : 'index.php'; ?>"><span class="brand-mark">S</span><span>Saeed<span class="brand-light">Store</span><small>GOOD THINGS, WELL FOUND</small></span></a><p>Thoughtful finds for everyday living.</p><span>© <?php echo date('Y'); ?> Saeed Store</span></footer><div class="wait overlay" aria-live="polite" aria-label="Loading"><div class="loader"></div></div>
</body>
</html>
