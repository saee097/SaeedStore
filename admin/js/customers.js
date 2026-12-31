$(function () {
	var $customerList = $('#customer_list');
	var $drawer = $('#customerDetailsDrawer');
	var lastTrigger = null;
	var pendingDeleteCustomerId = null;

	function escapeHtml(value) {
		return String(value == null ? '' : value).replace(/[&<>"']/g, function (character) {
			return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[character];
		});
	}

	function showMessage(type, message) {
		$('#customer-edit-message').html('<div class="alert alert-' + type + '" role="status"></div>');
		$('#customer-edit-message .alert').text(message);
	}

	function openDrawer($row) {
		lastTrigger = $row;
		var customer = $row.data();
		$('#edit-customer-id').val(customer.customerId);
		$('#edit-customer-first-name').val(customer.firstName);
		$('#edit-customer-last-name').val(customer.lastName);
		$('#edit-customer-email').val(customer.email);
		$('#edit-customer-mobile').val(customer.mobile);
		$('#edit-customer-address1').val(customer.address1);
		$('#edit-customer-address2').val(customer.address2);
		$('#customer-drawer-order-count').text(customer.orderCount || 0);
		$('#customer-drawer-record-id').text('Customer account  ·  #' + customer.customerId);
		$('#customerDrawerTitle').text('Customer details');
		$('#customer-password-field').hide();
		$('#new-customer-password').prop('required', false).val('');
		$drawer.find('[type="submit"]').text('Save changes');
		$('#customer-edit-drawer-message').empty();
		$drawer.addClass('is-open').attr('aria-hidden', 'false');
		$('#customer-drawer-backdrop').addClass('is-open').attr('aria-hidden', 'false');
		$('body').addClass('customer-drawer-open');
		$('#edit-customer-first-name').trigger('focus');
	}

	function closeDrawer() {
		$drawer.removeClass('is-open').attr('aria-hidden', 'true');
		$('#customer-drawer-backdrop').removeClass('is-open').attr('aria-hidden', 'true');
		$('body').removeClass('customer-drawer-open');
		if (lastTrigger && lastTrigger.length) lastTrigger.trigger('focus');
	}

	function getCustomers() {
		$.ajax({
			url: '../admin/classes/Customers.php',
			method: 'POST',
			dataType: 'json',
			data: {GET_CUSTOMERS: 1},
			success: function (response) {
				if (response.status !== 202 || !Array.isArray(response.message)) {
					$customerList.html('<tr><td colspan="6" class="admin-empty-row"></td></tr>');
					$customerList.find('td').text(response.message || 'No customer accounts found.');
					return;
				}
				if (!response.message.length) {
					$customerList.html('<tr><td colspan="6" class="admin-empty-row">No customer accounts found.</td></tr>');
					return;
				}
				var html = '';
				$.each(response.message, function (index, customer) {
					var address = escapeHtml(customer.address1);
					if (customer.address2) address += '<br>' + escapeHtml(customer.address2);
					html += '<tr class="customer-detail-row" tabindex="0" role="button" aria-label="View details for ' + escapeHtml(customer.first_name + ' ' + customer.last_name) + '"' +
						' data-customer-id="' + escapeHtml(customer.user_id) + '" data-first-name="' + escapeHtml(customer.first_name) + '" data-last-name="' + escapeHtml(customer.last_name) + '"' +
						' data-email="' + escapeHtml(customer.email) + '" data-mobile="' + escapeHtml(customer.mobile) + '" data-address1="' + escapeHtml(customer.address1) + '" data-address2="' + escapeHtml(customer.address2) + '" data-order-count="' + escapeHtml(customer.order_count || 0) + '">' +
						'<td class="admin-row-number">' + (index + 1) + '</td>' +
						'<td class="admin-name-cell">' + escapeHtml(customer.first_name + ' ' + customer.last_name) + '</td>' +
						'<td>' + escapeHtml(customer.email) + '</td>' +
						'<td>' + escapeHtml(customer.mobile) + '</td>' +
						'<td>' + (address || '—') + '</td>' +
						'<td><button type="button" class="btn btn-sm btn-outline-secondary customer-edit-btn">View details</button></td>' +
						'</tr>';
				});
				$customerList.html(html);
			},
			error: function () {
				$customerList.html('<tr><td colspan="6" class="admin-empty-row">Could not load customer accounts.</td></tr>');
			}
		});
	}

	$customerList.on('click', '.customer-detail-row', function (event) {
		if (!$(event.target).closest('button').length) openDrawer($(this));
	});
	$customerList.on('click', '.customer-edit-btn', function () { openDrawer($(this).closest('.customer-detail-row')); });
	$customerList.on('keydown', '.customer-detail-row', function (event) {
		if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openDrawer($(this)); }
	});
	$('#customer-drawer-close, #customer-drawer-backdrop').on('click', closeDrawer);
	$('#customer-drawer-delete').on('click', function () {
		pendingDeleteCustomerId = $('#edit-customer-id').val();
		$('#delete-customer-name').text($('#edit-customer-first-name').val() + ' ' + $('#edit-customer-last-name').val());
		$('#delete-customer-message').text('');
		var orderCount = Number(lastTrigger && lastTrigger.data('orderCount')) || 0;
		$('#delete-customer-description').text(orderCount > 0 ? 'This customer has ' + orderCount + ' order record(s). Keep the account to preserve order history.' : 'This customer account will be permanently removed.');
		$('#confirm-delete-customer').prop('disabled', orderCount > 0);
		$('#deleteCustomerConfirmModal').modal('show');
	});
	$('#confirm-delete-customer').on('click', function () {
		if (!pendingDeleteCustomerId) return;
		var $button = $(this);
		$button.prop('disabled', true).text('Deleting...');
		$.ajax({
			url: '../admin/classes/Customers.php',
			method: 'POST',
			dataType: 'json',
			data: {DELETE_CUSTOMER: 1, customer_id: pendingDeleteCustomerId, csrf_token: $('#edit-customer-form [name="csrf_token"]').val()},
			success: function (response) {
				if (response.status === 202) {
					$('#deleteCustomerConfirmModal').modal('hide');
					closeDrawer();
					showMessage('success', response.message || 'Customer deleted.');
					getCustomers();
				} else $('#delete-customer-message').text(response.message || 'The customer could not be deleted.');
			},
			error: function (xhr) {
				var response = xhr.responseJSON;
				$('#delete-customer-message').text(response && response.message ? response.message : 'The delete request failed (HTTP ' + (xhr.status || 'network') + ').');
			},
			complete: function () { $button.prop('disabled', false).text('Delete customer'); }
		});
	});
	$('#deleteCustomerConfirmModal').on('hidden.bs.modal', function () {
		pendingDeleteCustomerId = null;
		$('#delete-customer-message').text('');
		$('#confirm-delete-customer').prop('disabled', false).text('Delete customer');
	});
	$(document).on('keydown', function (event) {
		if (event.key === 'Escape' && $drawer.hasClass('is-open')) closeDrawer();
	});

	$('#edit-customer-form').on('submit', function (event) {
		event.preventDefault();
		var $form = $(this);
		var $submit = $form.find('[type="submit"]');
		$submit.prop('disabled', true).text('Saving…');
		$.ajax({
			url: '../admin/classes/Customers.php',
			method: 'POST',
			dataType: 'json',
		data: $form.serialize() + '&UPDATE_CUSTOMER=1',
			success: function (response) {
				if (response.status === 202) {
					closeDrawer();
					showMessage('success', response.message);
					getCustomers();
				} else {
					$('#customer-edit-drawer-message').html('<div class="alert alert-danger" role="alert"></div>');
					$('#customer-edit-drawer-message .alert').text(response.message || 'The customer could not be updated.');
				}
			},
			error: function () {
				$('#customer-edit-drawer-message').html('<div class="alert alert-danger" role="alert">The customer could not be updated. Please try again.</div>');
			},
		complete: function () { $submit.prop('disabled', false).text('Save changes'); }
		});
	});

	$('#add-customer-form').on('submit', function (event) {
		event.preventDefault();
		var $form = $(this);
		var $submit = $form.find('[type="submit"]');
		$submit.prop('disabled', true).text('Creating…');
		$.ajax({
			url: '../admin/classes/Customers.php',
			method: 'POST',
			dataType: 'json',
			data: $form.serialize() + '&CREATE_CUSTOMER=1',
			success: function (response) {
				if (response.status === 202) {
					$('#addCustomerModal').modal('hide');
					$form[0].reset();
					showMessage('success', response.message);
					getCustomers();
				} else {
					$('#customer-add-message').html('<div class="alert alert-danger" role="alert"></div>');
					$('#customer-add-message .alert').text(response.message || 'The customer could not be created.');
				}
			},
			error: function () {
				$('#customer-add-message').html('<div class="alert alert-danger" role="alert">The customer could not be created. Please try again.</div>');
			},
			complete: function () { $submit.prop('disabled', false).text('Create customer'); }
		});
	});

	getCustomers();
});
