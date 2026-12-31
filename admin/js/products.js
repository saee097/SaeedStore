$(function () {
	var productList = [];
	var $drawer = $('#edit_product_modal');
	var $lastTrigger = null;
	var pendingDeleteProductId = null;

	function escapeHtml(value) {
		return String(value == null ? '' : value).replace(/[&<>"']/g, function (character) {
			return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[character];
		});
	}

	function closeProductDrawer() {
		$drawer.removeClass('is-open').attr('aria-hidden', 'true');
		$('#product-drawer-backdrop').removeClass('is-open').attr('aria-hidden', 'true');
		$('body').removeClass('customer-drawer-open');
		if ($lastTrigger) $lastTrigger.trigger('focus');
	}

	function openProductDrawer(product, $trigger) {
		$lastTrigger = $trigger;
		$('#edit-product-name').val(product.product_title || '');
		$('#edit-product-brand').val(product.brand_id || '');
		$('#edit-product-category').val(product.cat_id || '');
		$('#edit-product-desc').val(product.product_desc || '');
		$('#edit-product-qty').val(product.product_qty || '0');
		$('#edit-product-price').val(product.product_price || '0');
		$('#edit-product-keywords').val(product.product_keywords || '');
		$('#product-edit-message').text('');
		$('#edit-product-image').val('');
		$('.product-drawer-image img').attr('src', '../product_images/' + encodeURIComponent(product.product_image || '1.0x0.jpg'));
		$('.product-drawer-image img').attr('alt', product.product_title || 'Product image');
		$('input[name="pid"]').val(product.product_id);
		$('#product-drawer-title').text(product.product_title || 'Product details');
		$drawer.addClass('is-open').attr('aria-hidden', 'false');
		$('#product-drawer-backdrop').addClass('is-open').attr('aria-hidden', 'false');
		$('body').addClass('customer-drawer-open');
		$('#edit-product-name').trigger('focus');
	}

	function requestProductDelete(productId) {
		pendingDeleteProductId = productId;
		var product = $.grep(productList, function (item) { return String(item.product_id) === String(productId); })[0];
		$('#delete-product-confirm-name').text(product ? product.product_title : 'Selected product');
		$('#delete-product-message').text('');
		$('#deleteProductConfirmModal').modal('show');
	}

	function deleteProduct(productId) {
		$.ajax({
			url: '../admin/classes/Products.php',
			method: 'POST',
			data: {DELETE_PRODUCT: 1, pid: productId},
			dataType: 'json',
			success: function (response) {
				if (response.status === 202) {
					$('#deleteProductConfirmModal').modal('hide');
					if ($drawer.hasClass('is-open')) closeProductDrawer();
					getProducts();
				} else $('#delete-product-message').text(response.message || 'Unable to delete this product.');
			},
			error: function () { $('#delete-product-message').text('Unable to delete this product. Please try again.'); },
			complete: function () { $('#confirm-delete-product').prop('disabled', false).text('Delete product'); }
		});
	}

	function getProducts() {
		$.ajax({
			url: '../admin/classes/Products.php',
			method: 'POST',
			data: {GET_PRODUCT: 1},
			success: function (response) {
				var resp = typeof response === 'string' ? $.parseJSON(response) : response;
				if (resp.status !== 202) return;
				productList = resp.message.products || [];
				var productHTML = '';
			$.each(productList, function (index, product) {
					var productData = escapeHtml(JSON.stringify(product));
					var image = escapeHtml(product.product_image || '');
					productHTML += '<tr class="product-detail-row" tabindex="0" role="button" aria-label="View details for ' + escapeHtml(product.product_title) + '" data-product="' + productData + '">' +
						'<td>' + (index + 1) + '</td>' +
						'<td class="admin-name-cell">' + escapeHtml(product.product_title) + '</td>' +
						'<td><img width="60" height="60" loading="lazy" alt="' + escapeHtml(product.product_title) + '" src="../product_images/' + image + '"></td>' +
						'<td>' + escapeHtml(product.product_price) + '</td>' +
						'<td>' + escapeHtml(product.product_qty) + '</td>' +
						'<td>' + escapeHtml(product.cat_title) + '</td>' +
						'<td>' + escapeHtml(product.brand_title) + '</td></tr>';
				});
				$('#product_list').html(productHTML || '<tr><td colspan="8" class="admin-empty-row">No products found.</td></tr>');

				var categoryHTML = '<option value="">Select Category</option>';
				$.each(resp.message.categories || [], function (index, value) { categoryHTML += '<option value="' + escapeHtml(value.cat_id) + '">' + escapeHtml(value.cat_title) + '</option>'; });
				$('.category_list').html(categoryHTML);
				var brandHTML = '<option value="">Select Brand</option>';
				$.each(resp.message.brands || [], function (index, value) { brandHTML += '<option value="' + escapeHtml(value.brand_id) + '">' + escapeHtml(value.brand_title) + '</option>'; });
				$('.brand_list').html(brandHTML);
			}
		});
	}

	getProducts();
	$('.add-product').on('click', function () {
		var $form = $('#add-product-form');
		$.ajax({url: '../admin/classes/Products.php', method: 'POST', data: new FormData($form[0]), contentType: false, cache: false, processData: false,
			success: function (response) {
				var resp = typeof response === 'string' ? $.parseJSON(response) : response;
				if (resp.status === 202) { $form.trigger('reset'); $('#add_product_modal').modal('hide'); getProducts(); }
				else if (resp.status === 303) alert(resp.message);
			}
		});
	});

	$(document.body).on('click', '.product-detail-row', function (event) {
		if ($(event.target).closest('button').length) return;
		var $row = $(this);
		openProductDrawer(JSON.parse($row.attr('data-product')), $row);
	});
	$(document.body).on('keydown', '.product-detail-row', function (event) {
		if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); var $row = $(this); openProductDrawer(JSON.parse($row.attr('data-product')), $row); }
	});
	$('.submit-edit-product').on('click', function () {
		var $form = $('#edit-product-form');
		var $button = $(this);
		$('#product-edit-message').text('');
		$button.prop('disabled', true).text('Saving...');
		$.ajax({url: '../admin/classes/Products.php', method: 'POST', data: new FormData($form[0]), contentType: false, cache: false, processData: false,
			success: function (response) {
				var resp = typeof response === 'string' ? $.parseJSON(response) : response;
				if (resp.status === 202) { closeProductDrawer(); getProducts(); }
				else $('#product-edit-message').text(resp.message || 'Unable to save this product.');
			},
			error: function () { $('#product-edit-message').text('Unable to save this product. Please try again.'); },
			complete: function () { $button.prop('disabled', false).text('Save changes'); }
		});
	});
	$('#product-drawer-delete').on('click', function () { requestProductDelete($('input[name="pid"]').val()); });
	$('#confirm-delete-product').on('click', function () {
		if (pendingDeleteProductId === null) return;
		var $button = $(this);
		$button.prop('disabled', true).text('Deleting…');
		deleteProduct(pendingDeleteProductId);
	});
	$('#deleteProductConfirmModal').on('hidden.bs.modal', function () {
		pendingDeleteProductId = null;
		$('#delete-product-message').text('');
		$('#confirm-delete-product').prop('disabled', false).text('Delete product');
	});
	$('#product-drawer-close, #product-drawer-backdrop').on('click', closeProductDrawer);
	$(document).on('keydown', function (event) { if (event.key === 'Escape' && $drawer.hasClass('is-open')) closeProductDrawer(); });
});
