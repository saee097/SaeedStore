<?php
require "config/constants.php";
session_start();
if (!isset($_SESSION["uid"])) {
	header("location:index.php");
	exit;
}
$customerName = htmlspecialchars($_SESSION["name"] ?? "there", ENT_QUOTES, "UTF-8");
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#f7f6f2">
	<title>Your Saeed Store — Thoughtful finds</title>
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="style.css">
	<script src="js/jquery2.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script>const CURRENCY = <?php echo json_encode(CURRENCY, JSON_UNESCAPED_UNICODE); ?>;</script>
	<script src="main.js" defer></script>
</head>
<body class="storefront-page">
	<div class="announcement-bar"><span>A little something for every day</span><span class="announcement-note">Thoughtfully picked · Friendly service · Secure checkout</span></div>
	<header class="site-header">
		<div class="site-header-inner">
			<a class="brand-lockup" href="profile.php" aria-label="Saeed Store home"><span class="brand-mark">S</span><span>Saeed<span class="brand-light">Store</span><small>GOOD THINGS, WELL FOUND</small></span></a>
			<form class="search-form" role="search" onsubmit="return false"><label class="sr-only" for="search">Search products</label><span class="search-icon" aria-hidden="true">⌕</span><input type="search" class="form-control" id="search" placeholder="Search for something you love" autocomplete="off"><button type="submit" class="search-submit" id="search_btn">Search</button></form>
			<div class="header-actions"><div class="dropdown action-dropdown"><a href="#account-menu" class="header-action dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="action-icon" aria-hidden="true">♙</span><span class="action-copy"><small>Good to see you</small><strong><?php echo $customerName; ?></strong></span></a><div class="dropdown-menu account-menu" id="account-menu"><div class="dropdown-heading"><strong>Hello, <?php echo $customerName; ?></strong><span>Your account, all in one place.</span></div><a class="account-link" href="customer_order.php">Your orders <span>→</span></a><a class="account-link" href="cart.php">Shopping bag <span>→</span></a><a class="account-link" href="logout.php">Sign out <span>→</span></a></div></div><a class="header-action cart-action" id="cart_container" href="cart.php" aria-label="Open shopping cart"><span class="action-icon" aria-hidden="true">♧</span><span class="action-copy"><small>Your selection</small><strong>Cart <span class="badge">0</span></strong></span></a></div>
		</div>
		<nav class="store-nav" aria-label="Main navigation"><div class="store-nav-inner"><a class="nav-link active" href="profile.php">Discover</a><a class="nav-link" href="#shop-products">Shop all</a><a class="nav-link" href="customer_order.php">Your orders</a><a class="nav-link" href="cart.php">Shopping bag</a><span class="nav-note">Welcome back, <?php echo $customerName; ?></span></div></nav>
	</header>
	<main class="store-main">
		<section class="hero-banner account-hero" aria-labelledby="hero-title"><div class="hero-copy"><span class="eyebrow">A WARM WELCOME BACK</span><h1 id="hero-title">Hello, <em><?php echo $customerName; ?>.</em></h1><p>Pick up where you left off and find something lovely for your everyday.</p><a class="button button-dark" href="#shop-products">Explore the collection <span aria-hidden="true">→</span></a><div class="hero-meta"><span>Your account is ready</span><span>Find your next favourite</span></div></div><div class="hero-art" aria-hidden="true"><div class="hero-sun"></div><div class="hero-orbit"></div><div class="hero-shape hero-shape-one"></div><div class="hero-shape hero-shape-two"></div><div class="hero-stamp">MADE FOR<br>YOUR DAY</div><span class="hero-spark spark-one">✳</span><span class="hero-spark spark-two">✳</span></div></section>
		<div class="service-strip" aria-label="Store benefits"><div><span class="service-icon">✦</span><span><strong>Thoughtfully picked</strong><small>Everyday favourites</small></span></div><div><span class="service-icon">↗</span><span><strong>Easy order tracking</strong><small>See your recent orders</small></span></div><div><span class="service-icon">♡</span><span><strong>Here to help</strong><small>Friendly support</small></span></div></div>
		<div class="shop-layout" id="shop-products"><aside class="shop-sidebar" aria-label="Product filters"><div class="sidebar-heading"><span class="eyebrow">MAKE IT YOURS</span><h2>Browse</h2><p>Find the right fit for your day.</p></div><div class="filter-section"><h3>Categories</h3><div id="get_category" class="filter-list" aria-live="polite"></div></div><div class="filter-section"><h3>Brands</h3><div id="get_brand" class="filter-list" aria-live="polite"></div></div><div class="help-card"><span>Need a hand?</span><strong>We’re happy to help <span aria-hidden="true">✦</span></strong></div></aside><section class="product-section" aria-labelledby="products-title"><div class="section-heading"><div><span class="eyebrow">A GOOD PLACE TO START</span><h2 id="products-title">The collection</h2><p>Useful pieces. Thoughtful details. A little joy in the everyday.</p></div><span class="results-note">Explore our favourites <span aria-hidden="true">✳</span></span></div><div id="product_msg" aria-live="polite"></div><div id="get_product" class="product-grid" aria-live="polite"><div class="loading-state"><span class="loading-spinner"></span><span>Finding your favourites…</span></div></div><nav class="pagination-wrap" aria-label="Product pages"><ul class="pagination" id="pageno"></ul></nav></section></div>
	</main>
	<footer class="site-footer"><a class="brand-lockup footer-brand" href="profile.php"><span class="brand-mark">S</span><span>Saeed<span class="brand-light">Store</span><small>GOOD THINGS, WELL FOUND</small></span></a><p>Thoughtful finds for everyday living.</p><span>© <?php echo date('Y'); ?> Saeed Store</span></footer><div class="wait overlay" aria-live="polite" aria-label="Loading"><div class="loader"></div></div>
</body>
</html>
