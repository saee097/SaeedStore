<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
	header('Location: login.php');
	exit;
}
require_once __DIR__ . '/classes/Database.php';
$db = new Database();
$con = $db->connect();
$stats = ['orders' => 0, 'products' => 0, 'customers' => 0, 'low_stock' => 0];
$statusLabels = $statusValues = $categoryLabels = $categoryValues = $recentOrders = [];
$dashboardError = '';
if ($con->connect_error) {
	$dashboardError = 'The dashboard could not connect to the store database.';
} else {
	$result = $con->query('SELECT COUNT(DISTINCT trx_id) AS total FROM orders');
	if ($result) { $stats['orders'] = (int)($result->fetch_assoc()['total'] ?? 0); }
	$result = $con->query('SELECT COUNT(*) AS total, COALESCE(SUM(product_qty <= 5), 0) AS low_stock FROM products');
	if ($result) { $row = $result->fetch_assoc(); $stats['products'] = (int)$row['total']; $stats['low_stock'] = (int)$row['low_stock']; }
	$result = $con->query('SELECT COUNT(*) AS total FROM user_info');
	if ($result) { $stats['customers'] = (int)($result->fetch_assoc()['total'] ?? 0); }
	$result = $con->query("SELECT COALESCE(NULLIF(p_status, ''), 'Unspecified') AS label, COUNT(*) AS total FROM orders GROUP BY p_status ORDER BY total DESC");
	if ($result) { while ($row = $result->fetch_assoc()) { $statusLabels[] = $row['label']; $statusValues[] = (int)$row['total']; } }
	$result = $con->query("SELECT COALESCE(c.cat_title, 'Uncategorized') AS label, SUM(p.product_qty) AS total FROM products p LEFT JOIN categories c ON c.cat_id = p.product_cat GROUP BY c.cat_id, c.cat_title ORDER BY total DESC LIMIT 6");
	if ($result) { while ($row = $result->fetch_assoc()) { $categoryLabels[] = $row['label']; $categoryValues[] = (int)$row['total']; } }
	$result = $con->query('SELECT o.order_id, o.trx_id, o.qty, o.p_status, p.product_title, u.first_name, u.last_name FROM orders o LEFT JOIN products p ON p.product_id = o.product_id LEFT JOIN user_info u ON u.user_id = o.user_id ORDER BY o.order_id DESC LIMIT 6');
	if ($result) { while ($row = $result->fetch_assoc()) { $recentOrders[] = $row; } }
	$con->close();
}
$chartData = json_encode(['orderStatuses' => ['labels' => $statusLabels, 'values' => $statusValues], 'stockByCategory' => ['labels' => $categoryLabels, 'values' => $categoryValues]], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
include __DIR__ . '/templates/top.php';
include __DIR__ . '/templates/navbar.php';
?>
<div class="container-fluid"><div class="row">
	<?php $sidebarMainClass = 'admin-dashboard'; include __DIR__ . '/templates/sidebar.php'; ?>
		<div class="admin-page-heading"><div><span class="admin-eyebrow">SAEED STORE / OVERVIEW</span><h1>Store dashboard</h1><p>A clear view of orders, customers, and inventory.</p></div><a class="admin-heading-link" href="admins.php"><span data-feather="shield"></span> Manage admins</a></div>
		<?php if ($dashboardError !== ''): ?><div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($dashboardError, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
		<section class="admin-stat-grid" aria-label="Store summary">
			<article class="admin-stat-card"><div class="admin-stat-top"><span>Orders</span><span class="admin-stat-icon" data-feather="shopping-bag"></span></div><strong><?php echo number_format($stats['orders']); ?></strong><small>Unique transactions</small></article>
			<article class="admin-stat-card"><div class="admin-stat-top"><span>Products</span><span class="admin-stat-icon" data-feather="package"></span></div><strong><?php echo number_format($stats['products']); ?></strong><small>Items in your catalog</small></article>
			<article class="admin-stat-card"><div class="admin-stat-top"><span>Customers</span><span class="admin-stat-icon" data-feather="users"></span></div><strong><?php echo number_format($stats['customers']); ?></strong><small>Registered accounts</small></article>
			<article class="admin-stat-card admin-stat-attention"><div class="admin-stat-top"><span>Low stock</span><span class="admin-stat-icon" data-feather="alert-circle"></span></div><strong><?php echo number_format($stats['low_stock']); ?></strong><small>Products with 5 or fewer units</small></article>
		</section>
		<section class="admin-chart-grid" aria-label="Store charts">
			<article class="admin-panel"><div class="admin-panel-heading"><div><h2>Order status</h2><p>Order items grouped by their current status.</p></div></div><div class="admin-chart-wrap"><canvas id="orderStatusChart" aria-label="Order status chart"></canvas><?php if (!$statusValues): ?><p class="admin-empty-chart">No order data yet.</p><?php endif; ?></div></article>
			<article class="admin-panel"><div class="admin-panel-heading"><div><h2>Inventory by category</h2><p>Units currently available across your catalog.</p></div></div><div class="admin-chart-wrap"><canvas id="inventoryChart" aria-label="Inventory by category chart"></canvas><?php if (!$categoryValues): ?><p class="admin-empty-chart">Add products to see inventory here.</p><?php endif; ?></div></article>
		</section>
		<section class="admin-panel admin-recent-panel"><div class="admin-panel-heading"><div><h2>Recent order items</h2><p>Latest recorded items from customer transactions.</p></div><a href="customer_orders.php">View orders <span aria-hidden="true">→</span></a></div>
			<div class="table-responsive admin-dashboard-table"><table class="table"><thead><tr><th>Transaction</th><th>Product</th><th>Customer</th><th>Qty</th><th>Status</th></tr></thead><tbody>
			<?php if ($recentOrders): foreach ($recentOrders as $order): ?><tr><td class="admin-trx"><?php echo htmlspecialchars($order['trx_id'], ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars($order['product_title'] ?: 'Product unavailable', ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars(trim(($order['first_name'] ?? '') . ' ' . ($order['last_name'] ?? '')) ?: 'Guest', ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo number_format((int)$order['qty']); ?></td><td><span class="admin-status-pill"><?php echo htmlspecialchars($order['p_status'] ?: 'Unspecified', ENT_QUOTES, 'UTF-8'); ?></span></td></tr><?php endforeach; else: ?><tr><td colspan="5" class="admin-empty-row">No orders have been recorded yet.</td></tr><?php endif; ?>
			</tbody></table></div>
		</section>
</main>
</div></div>
<script>window.adminDashboardData = <?php echo $chartData ?: '{"orderStatuses":{"labels":[],"values":[]},"stockByCategory":{"labels":[],"values":[]}}'; ?>;</script>
<?php include __DIR__ . '/templates/footer.php'; ?>
