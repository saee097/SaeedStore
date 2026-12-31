<?php
require "config/constants.php";
session_start();
if (!isset($_SESSION["uid"])) {
	header("location:index.php");
	exit;
}
require "db.php";
$userId = (int)$_SESSION["uid"];
$stmt = mysqli_prepare($con, "SELECT o.order_id,o.qty,o.trx_id,o.p_status,o.product_id,p.product_title,p.product_price,p.product_image FROM orders o JOIN products p ON p.product_id=o.product_id WHERE o.user_id=? ORDER BY o.order_id DESC");
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);
$customerName = htmlspecialchars($_SESSION["name"] ?? "there", ENT_QUOTES, "UTF-8");
function orderText($value) { return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8"); }
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#f7f6f2">
	<title>Your orders — Saeed Store</title>
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="style.css">
</head>
<body class="storefront-page orders-page">
	<div class="announcement-bar"><span>Thoughtful finds for everyday living</span><span class="announcement-note">Your orders, all in one place</span></div>
	<header class="site-header"><div class="site-header-inner"><a class="brand-lockup" href="profile.php"><span class="brand-mark">S</span><span>Saeed<span class="brand-light">Store</span><small>GOOD THINGS, WELL FOUND</small></span></a><div class="header-actions"><div class="dropdown action-dropdown"><a href="#account-menu" class="header-action dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="action-icon" aria-hidden="true">♙</span><span class="action-copy"><small>Good to see you</small><strong><?php echo $customerName; ?></strong></span></a><div class="dropdown-menu account-menu" id="account-menu"><div class="dropdown-heading"><strong>Hello, <?php echo $customerName; ?></strong></div><a class="account-link" href="profile.php">Continue shopping <span>→</span></a><a class="account-link" href="cart.php">Shopping bag <span>→</span></a><a class="account-link" href="logout.php">Sign out <span>→</span></a></div></div><a class="header-action" href="cart.php"><span class="action-icon" aria-hidden="true">♧</span><span class="action-copy"><small>Your selection</small><strong>Cart</strong></span></a></div></div><nav class="store-nav" aria-label="Main navigation"><div class="store-nav-inner"><a class="nav-link" href="profile.php">Discover</a><a class="nav-link active" href="customer_order.php">Your orders</a><a class="nav-link" href="cart.php">Shopping bag</a><span class="nav-note">Welcome back, <?php echo $customerName; ?></span></div></nav></header>
	<main class="store-main orders-main"><div class="orders-heading"><span class="eyebrow">YOUR SAEED STORE ACCOUNT</span><h1>Your orders</h1><p>Everything you’ve picked up from us, all together.</p></div>
		<?php if ($orders && mysqli_num_rows($orders) > 0): ?><div class="order-list"><?php while ($order = mysqli_fetch_assoc($orders)): ?><article class="order-card"><img src="product_images/<?php echo rawurlencode($order['product_image']); ?>" alt="<?php echo orderText($order['product_title']); ?>" loading="lazy"><div class="order-card-main"><span class="eyebrow">ORDER #<?php echo orderText($order['order_id']); ?></span><h2><?php echo orderText($order['product_title']); ?></h2><p><?php echo (int)$order['qty']; ?> item<?php echo (int)$order['qty'] === 1 ? '' : 's'; ?> · <?php echo CURRENCY; ?> <?php echo number_format((float)$order['product_price'] * (int)$order['qty'], 2); ?></p></div><div class="order-card-status"><span class="status-pill"><?php echo orderText($order['p_status'] ?: 'Processing'); ?></span><small>Reference <?php echo orderText($order['trx_id']); ?></small></div></article><?php endwhile; ?></div><?php else: ?><section class="orders-empty"><span class="cart-empty-icon">✳</span><h2>Your next favourite is out there</h2><p>Your order history will show up here after your first purchase.</p><a href="profile.php" class="button button-dark">Explore the collection <span aria-hidden="true">→</span></a></section><?php endif; ?>
	</main>
	<footer class="site-footer"><a class="brand-lockup footer-brand" href="profile.php"><span class="brand-mark">S</span><span>Saeed<span class="brand-light">Store</span><small>GOOD THINGS, WELL FOUND</small></span></a><p>Thoughtful finds for everyday living.</p><span>© <?php echo date('Y'); ?> Saeed Store</span></footer>
</body>
</html>
<?php mysqli_stmt_close($stmt); ?>
