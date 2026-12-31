$(function () {
	var $drawer = $('#brandDetailsDrawer');
	var lastTrigger = null;
	var pendingDeleteBrandId = null;

	function escapeHtml(value) {
		return String(value == null ? '' : value).replace(/[&<>"']/g, function (character) {
			return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[character];
		});
	}

	function getBrands() {
		$.ajax({
			url: '../admin/classes/Products.php',
			method: 'POST',
			data: {GET_BRAND: 1},
			success: function (response) {
				var result = typeof response === 'string' ? $.parseJSON(response) : response;
				if (result.status !== 202) return;
				var html = '';
				$.each(result.message, function (index, brand) {
					var data = escapeHtml(JSON.stringify(brand));
					html += '<tr class="catalogue-detail-row" tabindex="0" role="button" aria-label="View ' + escapeHtml(brand.brand_title) + ' brand details" data-brand="' + data + '">' +
						'<td class="admin-row-number">' + (index + 1) + '</td>' +
						'<td class="admin-name-cell">' + escapeHtml(brand.brand_title) + '</td>' +
						'<td><span class="catalogue-count-pill">' + escapeHtml(brand.product_count) + '</span></td>' +
						'<td class="catalogue-id">BR-' + escapeHtml(brand.brand_id) + '</td></tr>';
				});
				$('#brand_list').html(html || '<tr><td colspan="4" class="admin-empty-row">No brands found.</td></tr>');
				$('#brand-summary').text(result.message.length + (result.message.length === 1 ? ' brand' : ' brands') + ' in your catalogue');
			}
		});
	}

	function closeDrawer() {
		$drawer.removeClass('is-open').attr('aria-hidden', 'true');
		$('#brand-drawer-backdrop').removeClass('is-open').attr('aria-hidden', 'true');
		$('body').removeClass('customer-drawer-open');
		if (lastTrigger) lastTrigger.trigger('focus');
	}

	function openDrawer($row) {
		lastTrigger = $row;
		var brand = JSON.parse($row.attr('data-brand'));
		$('#brand-drawer-title').text(brand.brand_title + ' details');
		$('#brand-drawer-record-id').val(brand.brand_id);
		$('#brand-drawer-name').val(brand.brand_title);
		$('#brand-edit-message').text('');
		$('#brand-drawer-id').text('Brand catalogue ID  ·  BR-' + brand.brand_id);
		$('#brand-drawer-count').text(brand.product_count || 0);
		var products = brand.product_names ? brand.product_names.split('|||') : [];
		var productItems = products.map(function (name) { return '<li>' + escapeHtml(name) + '</li>'; }).join('');
		$('#brand-drawer-products').html(productItems || '<li class="catalogue-no-products">No products are currently assigned to this brand.</li>');
		$drawer.addClass('is-open').attr('aria-hidden', 'false');
		$('#brand-drawer-backdrop').addClass('is-open').attr('aria-hidden', 'false');
		$('body').addClass('customer-drawer-open');
	}

	$('#brand_list').on('click', '.catalogue-detail-row', function () { openDrawer($(this)); });
	$('#brand_list').on('keydown', '.catalogue-detail-row', function (event) {
		if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openDrawer($(this)); }
	});
	$('#brand-drawer-close, #brand-drawer-close-footer, #brand-drawer-backdrop').on('click', closeDrawer);
	$(document).on('keydown', function (event) { if (event.key === 'Escape' && $drawer.hasClass('is-open')) closeDrawer(); });
	$('#brand-delete-button').on('click', function () {
		pendingDeleteBrandId = $('#brand-drawer-record-id').val();
		$('#delete-brand-name').text($('#brand-drawer-name').val());
		$('#delete-brand-message').text('');
		$('#deleteBrandConfirmModal').modal('show');
	});
	$('#confirm-delete-brand').on('click', function () {
		if (!pendingDeleteBrandId) return;
		var $button = $(this);
		$button.prop('disabled', true).text('Deleting...');
		$.ajax({url: '../admin/classes/Products.php', method: 'POST', dataType: 'json', data: {DELETE_BRAND: 1, bid: pendingDeleteBrandId, csrf_token: $('#brand-edit-form [name="csrf_token"]').val()}})
			.done(function (result) {
				if (result.status === 202) { $('#deleteBrandConfirmModal').modal('hide'); closeDrawer(); getBrands(); }
				else $('#delete-brand-message').text(result.message || 'Unable to delete this brand.');
			})
			.fail(function (xhr) {
				var response = xhr.responseJSON;
				$('#delete-brand-message').text(response && response.message ? response.message : 'The delete request failed (HTTP ' + (xhr.status || 'network') + ').');
			})
			.always(function () { $button.prop('disabled', false).text('Delete brand'); });
	});
	$('#brand-edit-form').on('submit', function (event) {
		event.preventDefault();
		var $button = $('#brand-save-button');
		$button.prop('disabled', true).text('Saving...');
		$.ajax({url: '../admin/classes/Products.php', method: 'POST', data: $(this).serialize() + '&edit_brand=1', dataType: 'json'})
			.done(function (result) { if (result.status === 202) { getBrands(); closeDrawer(); } else $('#brand-edit-message').text(result.message || 'Unable to save this brand.'); })
			.fail(function () { $('#brand-edit-message').text('Unable to save this brand. Please try again.'); })
			.always(function () { $button.prop('disabled', false).text('Save changes'); });
	});

	$('.add-brand').on('click', function () {
		$.ajax({
			url: '../admin/classes/Products.php',
			method: 'POST',
			data: $('#add-brand-form').serialize(),
			success: function (response) {
				var result = typeof response === 'string' ? $.parseJSON(response) : response;
				if (result.status === 202) {
					getBrands();
					$('#add-brand-form').trigger('reset');
					$('#add_brand_modal').modal('hide');
				} else if (result.status === 303) alert(result.message);
			}
		});
	});

	getBrands();
});
