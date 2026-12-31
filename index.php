<?php
require "config/constants.php";
session_start();
if (isset($_SESSION["uid"])) {
	header("location:profile.php");
	exit;
}
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#f7f6f2">
	<meta name="description" content="Discover everyday essentials and thoughtful finds at Saeed Store.">
	<title>Saeed Store — Good things, thoughtfully found</title>
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="style.css">
	<script src="js/jquery2.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script>const CURRENCY = <?php echo json_encode(CURRENCY, JSON_UNESCAPED_UNICODE); ?>;</script>
	<script src="main.js" defer></script>
</head>
<body class="storefront-page">
	<div class="announcement-bar"><span>Thoughtful finds for everyday living</span><span class="announcement-note">Easy browsing · Friendly service · Secure checkout</span></div>
	<header class="site-header">
		<div class="site-header-inner">
			<a class="brand-lockup" href="index.php" aria-label="Saeed Store home"><span class="brand-mark">S</span><span>Saeed<span class="brand-light">Store</span><small>GOOD THINGS, WELL FOUND</small></span></a>
			<form class="search-form" role="search" onsubmit="return false">
				<label class="sr-only" for="search">Search products</label>
				<span class="search-icon" aria-hidden="true">⌕</span>
				<input type="search" class="form-control" id="search" placeholder="Search for something you love" autocomplete="off">
				<button type="submit" class="search-submit" id="search_btn" aria-label="Search">Search</button>
			</form>
			<div class="header-actions">
				<div class="dropdown action-dropdown">
					<a href="#account-menu" class="header-action dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="action-icon" aria-hidden="true">♙</span><span class="action-copy"><small>Welcome</small><strong>Sign in</strong></span></a>
					<div class="dropdown-menu account-menu" id="account-menu">
						<div class="dropdown-heading"><strong>Welcome back</strong><span>Sign in to view your orders and saved items.</span></div>
						<form id="login" onsubmit="return false">
							<label for="email">Email address</label><input type="email" class="form-control" name="email" id="email" placeholder="you@example.com" autocomplete="email" required>
							<label for="password">Password</label><input type="password" class="form-control" name="password" id="password" placeholder="Your password" autocomplete="current-password" required>
							<div id="e_msg" aria-live="polite"></div>
							<button type="submit" class="button button-primary button-block">Sign in</button>
						</form>
						<p class="account-create">New to Saeed Store? <a href="customer_registration.php?register=1">Create an account</a></p>
					</div>
				</div>
			<a class="header-action cart-action" href="cart.php" aria-label="Open shopping cart"><span class="action-icon" aria-hidden="true">♧</span><span class="action-copy"><small>Your selection</small><strong>Cart <span class="badge">0</span></strong></span></a>
			</div>
		</div>
		<nav class="store-nav" aria-label="Main navigation"><div class="store-nav-inner"><a class="nav-link active" href="index.php">Discover</a><a class="nav-link" href="#shop-products">Shop all</a><a class="nav-link" href="#get_category">Categories</a><a class="nav-link" href="#get_brand">Brands</a><span class="nav-note">A little something for every day</span></div></nav>
	</header>
	<main class="store-main">
		<section class="hero-banner" aria-labelledby="hero-title">
			<div class="hero-copy"><span class="eyebrow">THE EVERYDAY EDIT</span><h1 id="hero-title">Good things,<br><em>thoughtfully found.</em></h1><p>Discover practical favourites and little upgrades for the way you live.</p><a class="button button-dark" href="#shop-products">Explore the collection <span aria-hidden="true">→</span></a><div class="hero-meta"><span>Curated for you</span><span>New finds, everyday</span></div></div>
			<div class="hero-art" aria-hidden="true"><div class="hero-sun"></div><div class="hero-orbit"></div><div class="hero-shape hero-shape-one"></div><div class="hero-shape hero-shape-two"></div><div class="hero-stamp">FIND YOUR<br>FAVOURITE</div><span class="hero-spark spark-one">✳</span><span class="hero-spark spark-two">✳</span></div>
		</section>
		<div class="service-strip" aria-label="Store benefits"><div><span class="service-icon">✦</span><span><strong>Thoughtfully picked</strong><small>Everyday favourites</small></span></div><div><span class="service-icon">↗</span><span><strong>Simple shopping</strong><small>Find what you need</small></span></div><div><span class="service-icon">♡</span><span><strong>Here to help</strong><small>Friendly support</small></span></div></div>
		<div class="shop-layout" id="shop-products">
			<aside class="shop-sidebar" aria-label="Product filters"><div class="sidebar-heading"><span class="eyebrow">MAKE IT YOURS</span><h2>Browse</h2><p>Find the right fit for your day.</p></div><div class="filter-section"><h3>Categories</h3><div id="get_category" class="filter-list" aria-live="polite"></div></div><div class="filter-section"><h3>Brands</h3><div id="get_brand" class="filter-list" aria-live="polite"></div></div><div class="help-card"><span>Need a hand?</span><strong>We’re happy to help <span aria-hidden="true">✦</span></strong></div></aside>
			<section class="product-section" aria-labelledby="products-title"><div class="section-heading"><div><span class="eyebrow">A GOOD PLACE TO START</span><h2 id="products-title">The collection</h2><p>Useful pieces. Thoughtful details. A little joy in the everyday.</p></div><span class="results-note">Explore our favourites <span aria-hidden="true">✳</span></span></div><div id="product_msg" aria-live="polite"></div><div id="get_product" class="product-grid" aria-live="polite"><div class="loading-state"><span class="loading-spinner"></span><span>Finding your favourites…</span></div></div><nav class="pagination-wrap" aria-label="Product pages"><ul class="pagination" id="pageno"></ul></nav></section>
		</div>
	</main>
	<footer class="site-footer"><a class="brand-lockup footer-brand" href="index.php"><span class="brand-mark">S</span><span>Saeed<span class="brand-light">Store</span><small>GOOD THINGS, WELL FOUND</small></span></a><p>Thoughtful finds for everyday living.</p><span>© <?php echo date('Y'); ?> Saeed Store</span></footer>
	<div class="wait overlay" aria-live="polite" aria-label="Loading"><div class="loader"></div></div>
</body>
</html>
