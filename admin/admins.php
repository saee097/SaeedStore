<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
	header('Location: login.php');
	exit;
}
if (empty($_SESSION['admin_edit_csrf'])) {
	$_SESSION['admin_edit_csrf'] = bin2hex(random_bytes(32));
}
$flash = $_SESSION['admin_edit_flash'] ?? null;
unset($_SESSION['admin_edit_flash']);

require_once __DIR__ . '/classes/Database.php';
$db = new Database();
$con = $db->connect();
$admins = [];
$loadError = '';
if ($con->connect_error) {
	$loadError = 'Could not connect to the store database.';
} else {
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['admin_action'] ?? '') === 'create_admin') {
		$name = trim((string)($_POST['name'] ?? ''));
		$email = strtolower(trim((string)($_POST['email'] ?? '')));
		$password = (string)($_POST['password'] ?? '');
		$confirmPassword = (string)($_POST['confirm_password'] ?? '');
		$status = (string)($_POST['is_active'] ?? '0');
		$token = (string)($_POST['csrf_token'] ?? '');
		if (!hash_equals($_SESSION['admin_edit_csrf'], $token)) {
			$_SESSION['admin_edit_flash'] = ['type' => 'danger', 'text' => 'Your add-admin form expired. Reload the page and try again.'];
		} elseif ($name === '' || strlen($name) > 50 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100 || strlen($password) < 10 || $password !== $confirmPassword || !in_array($status, ['0', '1'], true)) {
			$_SESSION['admin_edit_flash'] = ['type' => 'danger', 'text' => 'Check the name, email, password, and access status, then try again.'];
		} else {
			$exists = $con->prepare('SELECT id FROM admin WHERE email = ? LIMIT 1');
			$exists->bind_param('s', $email);
			$exists->execute();
			$existingId = null;
			$exists->bind_result($existingId);
			$emailExists = $exists->fetch();
			$exists->close();
			if ($emailExists) {
				$_SESSION['admin_edit_flash'] = ['type' => 'danger', 'text' => 'That email address is already assigned to an admin.'];
			} else {
				$hash = password_hash($password, PASSWORD_DEFAULT);
				$create = $con->prepare('INSERT INTO admin (name, email, password, is_active) VALUES (?, ?, ?, ?)');
				$create->bind_param('ssss', $name, $email, $hash, $status);
				if ($create->execute()) {
					$_SESSION['admin_edit_flash'] = ['type' => 'success', 'text' => $status === '1' ? 'Admin account created and enabled.' : 'Admin account created inactive. Enable it from the account details when ready.'];
					$_SESSION['admin_edit_csrf'] = bin2hex(random_bytes(32));
				} else {
					$_SESSION['admin_edit_flash'] = ['type' => 'danger', 'text' => $create->errno === 1062 ? 'That email address is already assigned to an admin.' : 'The admin account could not be created. Please try again.'];
				}
				$create->close();
			}
		}
		$con->close();
		header('Location: admins.php');
		exit;
	}
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['admin_action'] ?? '') === 'delete_admin') {
		$adminId = filter_var($_POST['admin_id'] ?? null, FILTER_VALIDATE_INT);
		$token = (string)($_POST['csrf_token'] ?? '');
		if (!$adminId || empty($_SESSION['admin_edit_csrf']) || !hash_equals($_SESSION['admin_edit_csrf'], $token)) {
			$_SESSION['admin_edit_flash'] = ['type' => 'danger', 'text' => 'The delete request expired or the admin is invalid. Reload the page and try again.'];
		} elseif ((int)$adminId === (int)$_SESSION['admin_id']) {
			$_SESSION['admin_edit_flash'] = ['type' => 'danger', 'text' => 'You cannot delete the account you are currently using.'];
		} else {
			$countResult = $con->query('SELECT COUNT(*) AS total FROM admin');
			$totalAdmins = $countResult ? (int)$countResult->fetch_assoc()['total'] : 0;
			if ($totalAdmins <= 1) {
				$_SESSION['admin_edit_flash'] = ['type' => 'danger', 'text' => 'The last admin account cannot be deleted.'];
			} else {
				$delete = $con->prepare('DELETE FROM admin WHERE id = ?');
				$delete->bind_param('i', $adminId);
				if ($delete->execute() && $delete->affected_rows === 1) {
					$_SESSION['admin_edit_flash'] = ['type' => 'success', 'text' => 'Admin account deleted.'];
					$_SESSION['admin_edit_csrf'] = bin2hex(random_bytes(32));
				} else {
					$_SESSION['admin_edit_flash'] = ['type' => 'danger', 'text' => 'The admin account could not be deleted.'];
				}
				$delete->close();
			}
		}
		$con->close();
		header('Location: admins.php');
		exit;
	}
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['admin_action'] ?? '') === 'update_admin') {
		$name = trim((string)($_POST['name'] ?? ''));
		$email = trim((string)($_POST['email'] ?? ''));
		$adminId = filter_var($_POST['admin_id'] ?? null, FILTER_VALIDATE_INT);
		$status = (string)($_POST['is_active'] ?? '');
		$token = (string)($_POST['csrf_token'] ?? '');
		if (!hash_equals($_SESSION['admin_edit_csrf'], $token)) {
			$_SESSION['admin_edit_flash'] = ['type' => 'danger', 'text' => 'Your edit form expired. Reload the page and try again.'];
		} elseif (!$adminId || $name === '' || strlen($name) > 100 || strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($status, ['0', '1'], true)) {
			$_SESSION['admin_edit_flash'] = ['type' => 'danger', 'text' => 'Check the name, email, and status, then try again.'];
		} else {
			$currentStatus = null;
			$currentStmt = $con->prepare('SELECT is_active FROM admin WHERE id = ? LIMIT 1');
			$currentStmt->bind_param('i', $adminId);
			$currentStmt->execute();
			$currentStmt->bind_result($currentStatus);
			$currentStmt->fetch();
			$currentStmt->close();
			if ($currentStatus === null) {
				$_SESSION['admin_edit_flash'] = ['type' => 'danger', 'text' => 'The admin account no longer exists.'];
			} elseif ((int)$adminId === (int)$_SESSION['admin_id'] && (string)$currentStatus === '1' && $status === '0') {
				$_SESSION['admin_edit_flash'] = ['type' => 'danger', 'text' => 'You cannot deactivate the account you are currently using.'];
			} else {
				$stmt = $con->prepare('UPDATE admin SET name = ?, email = ?, is_active = ? WHERE id = ?');
				$stmt->bind_param('sssi', $name, $email, $status, $adminId);
				if ($stmt->execute()) {
					$statusMessage = (string)$currentStatus === $status ? 'Admin details saved.' : ($status === '1' ? 'Admin access enabled.' : 'Admin access disabled.');
					$_SESSION['admin_edit_flash'] = ['type' => 'success', 'text' => $statusMessage];
					if ((int)$adminId === (int)$_SESSION['admin_id']) $_SESSION['admin_name'] = $name;
					$_SESSION['admin_edit_csrf'] = bin2hex(random_bytes(32));
				} else {
					$_SESSION['admin_edit_flash'] = ['type' => 'danger', 'text' => $stmt->errno === 1062 ? 'That email is already assigned to another admin.' : 'The admin could not be updated. Please try again.'];
				}
				$stmt->close();
			}
		}
		$con->close();
		header('Location: admins.php');
		exit;
	}
	$result = $con->query('SELECT id, name, email, is_active FROM admin ORDER BY id ASC');
	if ($result) { while ($row = $result->fetch_assoc()) { $admins[] = $row; } }
	$con->close();
}
include __DIR__ . '/templates/top.php';
include __DIR__ . '/templates/navbar.php';
?>
<div class="container-fluid"><div class="row">
	<?php $sidebarMainClass = 'admin-dashboard admin-admins'; include __DIR__ . '/templates/sidebar.php'; ?>
		<div class="admin-page-heading"><div><span class="admin-eyebrow">SAEED STORE / ACCESS</span><h1>Admins</h1><p>Review the accounts that can access store management.</p></div><div class="d-flex align-items-center" style="gap:12px"><span class="admin-count-badge"><?php echo count($admins); ?> accounts</span><button type="button" class="admin-heading-link customer-add-button" data-admin-modal-target="#addAdminModal">+ Add admin</button></div></div>
		<?php if ($loadError !== ''): ?><div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($loadError, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
		<?php if (is_array($flash)): ?><div class="alert alert-<?php echo htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8'); ?>" role="status"><?php echo htmlspecialchars($flash['text'], ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
		<section class="admin-panel"><div class="admin-panel-heading"><div><h2>Other Admins</h2><p>Active admins can sign in. Inactive accounts are blocked at login; use View details to change access.</p></div></div>
			<div class="table-responsive admin-dashboard-table"><table class="table"><thead><tr><th>#</th><th>Name</th><th>Email</th><th>Status</th><th>Action</th></tr></thead><tbody>
			<?php if ($admins): foreach ($admins as $index => $admin): $active = (string)$admin['is_active'] === '1'; ?><tr class="admin-detail-row" tabindex="0" role="button" aria-label="View details for <?php echo htmlspecialchars($admin['name'], ENT_QUOTES, 'UTF-8'); ?>" data-admin-id="<?php echo (int)$admin['id']; ?>" data-admin-name="<?php echo htmlspecialchars($admin['name'], ENT_QUOTES, 'UTF-8'); ?>" data-admin-email="<?php echo htmlspecialchars($admin['email'], ENT_QUOTES, 'UTF-8'); ?>" data-admin-active="<?php echo $active ? '1' : '0'; ?>"><td class="admin-row-number"><?php echo $index + 1; ?></td><td class="admin-name-cell"><?php echo htmlspecialchars($admin['name'], ENT_QUOTES, 'UTF-8'); ?><?php if ((int)$admin['id'] === (int)$_SESSION['admin_id']): ?><span class="admin-you-badge">You</span><?php endif; ?></td><td><?php echo htmlspecialchars($admin['email'], ENT_QUOTES, 'UTF-8'); ?></td><td><span class="admin-status-pill <?php echo $active ? 'is-active' : 'is-inactive'; ?>"><span></span><?php echo $active ? 'Active' : 'Inactive'; ?></span></td><td class="admin-actions-cell"><button type="button" class="btn btn-sm btn-outline-secondary admin-edit-btn">View details</button><a class="admin-reset-link" href="forgot-password.php?email=<?php echo rawurlencode($admin['email']); ?>">Reset password</a></td></tr><?php endforeach; else: ?><tr><td colspan="5" class="admin-empty-row">No admin accounts were found.</td></tr><?php endif; ?>
			</tbody></table></div>
		</section>
		<p class="admin-local-note"><span data-feather="info"></span> Password recovery is available only from this computer in the local development environment.</p>
		<div class="customer-drawer-backdrop" id="admin-drawer-backdrop" aria-hidden="true"></div>
		<aside class="customer-drawer admin-details-drawer" id="adminDetailsDrawer" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="editAdminTitle"><form method="post" action="admins.php" class="customer-drawer-form"><header class="customer-drawer-header"><div><span class="admin-eyebrow">ACCOUNT SETTINGS</span><h2 id="editAdminTitle">Admin details</h2><p>Review and update this administrator account.</p></div><button type="button" class="customer-drawer-close" id="admin-drawer-close" aria-label="Close admin details">&times;</button></header><div class="customer-drawer-body"><input type="hidden" name="admin_action" value="update_admin"><input type="hidden" name="admin_id" id="edit-admin-id"><input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['admin_edit_csrf'], ENT_QUOTES, 'UTF-8'); ?>"><div class="customer-record-id" id="admin-drawer-record-id"></div><label for="edit-admin-name">Name</label><input class="form-control" id="edit-admin-name" name="name" maxlength="100" required><label for="edit-admin-email">Email</label><input class="form-control" id="edit-admin-email" name="email" type="email" maxlength="100" required><label for="edit-admin-status">Access status</label><select class="form-control" id="edit-admin-status" name="is_active" required><option value="1">Active — can sign in</option><option value="0">Inactive — sign-in blocked</option></select><small class="admin-status-help">Changes take effect on the next sign-in. You cannot deactivate the account you are currently using.</small><div class="admin-reset-detail"><span>Password</span><a id="admin-drawer-reset-link" href="#">Reset password</a></div></div><footer class="customer-drawer-footer"><button type="button" class="btn btn-danger" id="admin-drawer-delete">Delete</button><button type="submit" class="btn btn-primary">Save changes</button></footer></form></aside>
</main>
</div></div>
<div class="modal fade" id="addAdminModal" tabindex="-1" role="dialog" aria-labelledby="add-admin-title" aria-hidden="true"><div class="modal-dialog modal-dialog-centered" role="document"><div class="modal-content admin-edit-modal"><form method="post" action="admins.php"><div class="modal-header"><div><span class="admin-eyebrow">ADMIN ACCESS</span><h2 class="modal-title" id="add-admin-title">Add admin</h2><p>Create an account for store management.</p></div><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div><div class="modal-body"><input type="hidden" name="admin_action" value="create_admin"><input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['admin_edit_csrf'], ENT_QUOTES, 'UTF-8'); ?>"><label for="add-admin-name">Name</label><input class="form-control" id="add-admin-name" name="name" maxlength="50" autocomplete="name" required><label for="add-admin-email">Email</label><input class="form-control" id="add-admin-email" name="email" type="email" maxlength="100" autocomplete="email" required><label for="add-admin-password">Temporary password</label><input class="form-control" id="add-admin-password" name="password" type="password" minlength="10" autocomplete="new-password" required><small class="form-text text-muted">Use at least 10 characters.</small><label for="add-admin-confirm-password">Confirm password</label><input class="form-control" id="add-admin-confirm-password" name="confirm_password" type="password" minlength="10" autocomplete="new-password" required><label for="add-admin-status">Initial access status</label><select class="form-control" id="add-admin-status" name="is_active" required><option value="0" selected>Inactive — sign-in blocked</option><option value="1">Active — can sign in</option></select><small class="admin-status-help">New accounts start inactive. Enable access when the account is ready.</small></div><div class="modal-footer"><button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Create admin</button></div></form></div></div></div>
<div class="modal fade" id="deleteAdminConfirmModal" tabindex="-1" role="dialog" aria-labelledby="delete-admin-title" aria-hidden="true"><div class="modal-dialog modal-dialog-centered" role="document"><div class="modal-content admin-edit-modal"><form method="post" action="admins.php"><div class="modal-header"><div><span class="admin-eyebrow">ADMIN ACCESS</span><h2 class="modal-title" id="delete-admin-title">Delete admin?</h2></div><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div><div class="modal-body"><p class="delete-product-confirm-copy">This account will be permanently removed and will no longer be able to sign in.</p><strong class="delete-product-confirm-name" id="delete-admin-name"></strong><input type="hidden" name="admin_action" value="delete_admin"><input type="hidden" name="admin_id" id="delete-admin-id"><input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['admin_edit_csrf'], ENT_QUOTES, 'UTF-8'); ?>"></div><div class="modal-footer"><button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button><button type="submit" class="btn btn-danger" id="confirm-delete-admin">Delete admin</button></div></form></div></div></div>
<?php include __DIR__ . '/templates/footer.php'; ?>
<script>
$(function(){
	var $drawer = $('#adminDetailsDrawer');
	var $lastTrigger = null;
	var currentAdminId = <?php echo (int)$_SESSION['admin_id']; ?>;
	function openAdminDrawer($row){
		$lastTrigger = $row;
		var admin = $row.data();
		$('#edit-admin-id').val(admin.adminId);
		$('#edit-admin-name').val(admin.adminName);
		$('#edit-admin-email').val(admin.adminEmail);
		$('#edit-admin-status').val(String(admin.adminActive));
		$('#admin-drawer-record-id').text('Administrator account  ·  #' + admin.adminId);
		$('#admin-drawer-reset-link').attr('href', 'forgot-password.php?email=' + encodeURIComponent(admin.adminEmail));
		$('#admin-drawer-delete').prop('disabled', Number(admin.adminId) === currentAdminId).attr('title', Number(admin.adminId) === currentAdminId ? 'You cannot delete the account you are using.' : 'Delete this admin account');
		$drawer.addClass('is-open').attr('aria-hidden', 'false');
		$('#admin-drawer-backdrop').addClass('is-open').attr('aria-hidden', 'false');
		$('body').addClass('customer-drawer-open');
		$('#edit-admin-name').trigger('focus');
	}
	function closeAdminDrawer(){
		$drawer.removeClass('is-open').attr('aria-hidden', 'true');
		$('#admin-drawer-backdrop').removeClass('is-open').attr('aria-hidden', 'true');
		$('body').removeClass('customer-drawer-open');
		if($lastTrigger) $lastTrigger.trigger('focus');
	}
	$('.admin-detail-row').on('click', function(event){ if(!$(event.target).closest('a,button').length) openAdminDrawer($(this)); });
	$('.admin-edit-btn').on('click', function(){ openAdminDrawer($(this).closest('.admin-detail-row')); });
	$('.admin-detail-row').on('keydown', function(event){ if(event.key === 'Enter' || event.key === ' '){ event.preventDefault(); openAdminDrawer($(this)); } });
	$('#admin-drawer-close, #admin-drawer-backdrop').on('click', closeAdminDrawer);
	$('#admin-drawer-delete').on('click', function(){
		if (Number($('#edit-admin-id').val()) === currentAdminId) return;
		$('#delete-admin-id').val($('#edit-admin-id').val());
		$('#delete-admin-name').text($('#edit-admin-name').val() + ' · ' + $('#edit-admin-email').val());
		$('#deleteAdminConfirmModal').modal('show');
	});
	$(document).on('keydown', function(event){ if(event.key === 'Escape' && $drawer.hasClass('is-open')) closeAdminDrawer(); });
});
</script>
