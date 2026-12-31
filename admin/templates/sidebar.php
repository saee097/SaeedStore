<?php
$adminNavItems = [
	['label' => 'Dashboard', 'href' => 'index.php', 'page' => 'index.php', 'icon' => 'home', 'tone' => 'dashboard'],
	['label' => 'Orders', 'href' => 'customer_orders.php', 'page' => 'customer_orders.php', 'icon' => 'file-text', 'tone' => 'orders'],
	['label' => 'Products', 'href' => 'products.php', 'page' => 'products.php', 'icon' => 'package', 'tone' => 'products'],
	['label' => 'Brands', 'href' => 'brands.php', 'page' => 'brands.php', 'icon' => 'tag', 'tone' => 'brands'],
	['label' => 'Categories', 'href' => 'categories.php', 'page' => 'categories.php', 'icon' => 'grid', 'tone' => 'categories'],
	['label' => 'Customers', 'href' => 'customers.php', 'page' => 'customers.php', 'icon' => 'users', 'tone' => 'customers'],
	['label' => 'Admins', 'href' => 'admins.php', 'page' => 'admins.php', 'icon' => 'user-check', 'tone' => 'admins'],
];
$adminCurrentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
$adminCurrentPage = basename(rtrim((string)$adminCurrentPath, '/'));
?>
<nav class="col-md-2 d-none d-md-block bg-light sidebar" aria-label="Admin navigation">
	<div class="sidebar-sticky">
		<ul class="nav flex-column">
			<?php foreach ($adminNavItems as $item): ?>
				<?php $isCurrentPage = $adminCurrentPage === $item['page'] || ($adminCurrentPage === '' && $item['page'] === 'index.php'); ?>
				<li class="nav-item">
					<a class="nav-link<?php echo $isCurrentPage ? ' active' : ''; ?>" href="<?php echo htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8'); ?>"<?php echo $isCurrentPage ? ' aria-current="page"' : ''; ?>>
						<span class="sidebar-icon-shell sidebar-icon-<?php echo htmlspecialchars($item['tone'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"><span data-feather="<?php echo htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8'); ?>"></span></span>
						<span><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></span>
						<?php if ($isCurrentPage): ?><span class="sr-only"> (current)</span><?php endif; ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</nav>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4 <?php echo isset($sidebarMainClass) ? htmlspecialchars($sidebarMainClass, ENT_QUOTES, 'UTF-8') : ''; ?>">
