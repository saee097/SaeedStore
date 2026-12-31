$(function () {
	var $drawer = $('#categoryDetailsDrawer');
	var lastTrigger = null;
	var categoryCache = [];

	function escapeHtml(value) {
		return String(value == null ? '' : value).replace(/[&<>"']/g, function (character) {
			return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[character];
		});
	}

	function getCategories() {
		$.ajax({
			url: '../admin/classes/Products.php',
			method: 'POST',
			data: {GET_CATEGORIES: 1},
			success: function (response) {
				var result = typeof response === 'string' ? $.parseJSON(response) : response;
				if (result.status !== 202) return;
				categoryCache = result.message || [];
				var html = '';
				$.each(result.message, function (index, category) {
					var data = escapeHtml(JSON.stringify(category));
					html += '<tr class="catalogue-detail-row" tabindex="0" role="button" aria-label="View ' + escapeHtml(category.cat_title) + ' category details" data-category="' + data + '">' +
						'<td class="admin-row-number">' + (index + 1) + '</td>' +
						'<td class="admin-name-cell">' + escapeHtml(category.cat_title) + '</td>' +
						'<td><span class="catalogue-count-pill">' + escapeHtml(category.product_count) + '</span></td>' +
						'<td class="catalogue-id">CAT-' + escapeHtml(category.cat_id) + '</td></tr>';
				});
				$('#category_list').html(html || '<tr><td colspan="4" class="admin-empty-row">No categories found.</td></tr>');
				$('#category-summary').text(result.message.length + (result.message.length === 1 ? ' category' : ' categories') + ' in your catalogue');
			}
		});
	}

	function closeDrawer() {
		$drawer.removeClass('is-open').attr('aria-hidden', 'true');
		$('#category-drawer-backdrop').removeClass('is-open').attr('aria-hidden', 'true');
		$('body').removeClass('customer-drawer-open');
		if (lastTrigger) lastTrigger.trigger('focus');
	}

	function openDrawer($row) {
		lastTrigger = $row;
		var category = JSON.parse($row.attr('data-category'));
		$('#category-drawer-title').text(category.cat_title + ' details');
		$('#category-drawer-record-id').val(category.cat_id);
		$('#category-drawer-name').val(category.cat_title);
		$('#category-edit-message').text('');
		$('#category-drawer-id').text('Category catalogue ID  ·  CAT-' + category.cat_id);
		$('#category-drawer-count').text(category.product_count || 0);
		var products = category.product_names ? category.product_names.split('|||') : [];
		var productItems = products.map(function (name) { return '<li>' + escapeHtml(name) + '</li>'; }).join('');
		$('#category-drawer-products').html(productItems || '<li class="catalogue-no-products">No products are currently assigned to this category.</li>');
		$drawer.addClass('is-open').attr('aria-hidden', 'false');
		$('#category-drawer-backdrop').addClass('is-open').attr('aria-hidden', 'false');
		$('body').addClass('customer-drawer-open');
	}

	$('#category_list').on('click', '.catalogue-detail-row', function () { openDrawer($(this)); });
	$('#category_list').on('keydown', '.catalogue-detail-row', function (event) {
		if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openDrawer($(this)); }
	});
	$('#category-drawer-close, #category-drawer-close-footer, #category-drawer-backdrop').on('click', closeDrawer);
	$(document).on('keydown', function (event) { if (event.key === 'Escape' && $drawer.hasClass('is-open')) closeDrawer(); });
	$('#category-edit-form').on('submit', function (event) {
		event.preventDefault();
		var $button = $('#category-save-button');
		$button.prop('disabled', true).text('Saving...');
		$.ajax({url: '../admin/classes/Products.php', method: 'POST', data: $(this).serialize() + '&edit_category=1', dataType: 'json'})
			.done(function (result) { if (result.status === 202) { getCategories(); closeDrawer(); } else $('#category-edit-message').text(result.message || 'Unable to save this category.'); })
			.fail(function (xhr) {
				var response = xhr.responseJSON;
				$('#category-edit-message').text(response && response.message ? response.message : 'The save request failed (HTTP ' + (xhr.status || 'network') + '). Please try again.');
			})
			.always(function () { $button.prop('disabled', false).text('Save changes'); });
	});
	$('#category-delete-button').on('click', function () {
		var categoryId = String($('#category-drawer-record-id').val());
		var productCount = parseInt($('#category-drawer-count').text(), 10) || 0;
		$('#delete-category-name').text($('#category-drawer-name').val());
		$('#delete-category-message').text('');
		$('#category-product-move-target').html('<option value="">Choose a destination category</option>');
		$.each(categoryCache, function (_, category) {
			if (String(category.cat_id) !== categoryId) $('#category-product-move-target').append($('<option>', {value: category.cat_id, text: category.cat_title}));
		});
		$('#category-product-move-field').prop('hidden', productCount < 1);
		$('#category-product-move-help').text(productCount ? productCount + ' product(s) will be reassigned before this category is removed.' : '');
		$('#confirm-delete-category').text(productCount ? 'Move products & delete' : 'Delete category').prop('disabled', productCount > 0 && $('#category-product-move-target option').length < 2);
		$('#deleteCategoryConfirmModal').modal('show');
	});
	$('#category-product-move-target').on('change', function () {
		$('#confirm-delete-category').prop('disabled', (parseInt($('#category-drawer-count').text(), 10) || 0) > 0 && !$(this).val());
	});
	$('#confirm-delete-category').on('click', function () {
		var $button = $(this);
		$button.prop('disabled', true).text('Deleting...');
		$.ajax({url: '../admin/classes/Products.php', method: 'POST', data: {DELETE_CATEGORY: 1, cid: $('#category-drawer-record-id').val(), target_category_id: $('#category-product-move-target').val(), csrf_token: $('#category-edit-form [name="csrf_token"]').val()}, dataType: 'json'})
			.done(function (result) {
				if (result.status === 202) {
					$('#deleteCategoryConfirmModal').modal('hide');
					closeDrawer();
					getCategories();
				} else {
					$('#delete-category-message').text(result.message || 'Unable to delete this category.');
					$button.prop('disabled', (parseInt($('#category-drawer-count').text(), 10) || 0) > 0 && !$('#category-product-move-target').val()).text((parseInt($('#category-drawer-count').text(), 10) || 0) > 0 ? 'Move products & delete' : 'Delete category');
				}
			})
			.fail(function () { $('#delete-category-message').text('Unable to delete this category. Please try again.'); $button.prop('disabled', false).text((parseInt($('#category-drawer-count').text(), 10) || 0) > 0 ? 'Move products & delete' : 'Delete category'); });
	});

	$('#add-category-form').on('submit', function (event) {
		event.preventDefault();
		var $form = $(this);
		var $button = $form.find('.add-category');
		var $message = $('#add-category-message');
		if (!this.reportValidity()) return;
		$message.text('');
		$button.prop('disabled', true).text('Adding...');
		$.ajax({url: '../admin/classes/Products.php', method: 'POST', data: $form.serialize(), dataType: 'json'})
			.done(function (result) {
				if (result && result.status === 202) {
					$('#add_category_modal').modal('hide');
					$form[0].reset();
					getCategories();
				} else $message.text(result && result.message ? result.message : 'Unable to add this category. Please try again.');
			})
			.fail(function (xhr) {
				var response = xhr.responseJSON;
				$message.text(response && response.message ? response.message : 'The request failed (HTTP ' + (xhr.status || 'network') + '). Please try again.');
			})
			.always(function () { $button.prop('disabled', false).text('Add Category'); });
	});
	$('#add-category-form [name="cat_title"]').on('input', function () { $('#add-category-message').text(''); });
	$('#add_category_modal').on('shown.bs.modal', function () { $(this).find('[name="cat_title"]').trigger('focus'); });
	$('#add_category_modal').on('hidden.bs.modal', function () { $('#add-category-message').text(''); });

	getCategories();
});
