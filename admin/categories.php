<?php session_start(); if (empty($_SESSION['catalogue_csrf'])) { $_SESSION['catalogue_csrf'] = bin2hex(random_bytes(32)); } ?>
<?php include_once("./templates/top.php"); ?>
<?php include_once("./templates/navbar.php"); ?>
<div class="container-fluid">
  <div class="row">
    
    <?php include "./templates/sidebar.php"; ?>


		<div class="admin-page-heading"><div><span class="admin-eyebrow">SAEED STORE / CATALOGUE</span><h1>Categories</h1><p>Browse product groups and see how inventory is organized.</p></div><button type="button" data-admin-modal-target="#add_category_modal" class="admin-heading-link customer-add-button">+ Add category</button></div>
      
      <div class="table-responsive">
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th>#</th>
              <th>Category</th>
              <th>Products</th>
              <th>Catalogue ID</th>
            </tr>
          </thead>
          <tbody id="category_list">
            <tr><td colspan="4" class="admin-empty-row">Loading categories…</td></tr>
          </tbody>
        </table>
      </div>
		<div class="catalogue-note" id="category-summary">Loading category catalogue…</div>
		<div class="customer-drawer-backdrop" id="category-drawer-backdrop" aria-hidden="true"></div>
		<aside class="customer-drawer catalogue-details-drawer" id="categoryDetailsDrawer" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="category-drawer-title"><form class="customer-drawer-form" id="category-edit-form"><header class="customer-drawer-header"><div><span class="admin-eyebrow">CATEGORY PROFILE</span><h2 id="category-drawer-title">Category details</h2><p>Update the category name and review its catalogue products.</p></div><button type="button" class="customer-drawer-close" id="category-drawer-close" aria-label="Close category details">&times;</button></header><div class="customer-drawer-body"><div class="customer-record-id" id="category-drawer-id"></div><input type="hidden" name="cat_id" id="category-drawer-record-id"><input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['catalogue_csrf'], ENT_QUOTES, 'UTF-8'); ?>"><div class="form-group"><label for="category-drawer-name">Category name</label><input class="form-control" type="text" name="e_cat_title" id="category-drawer-name" maxlength="100" required></div><div class="catalogue-detail-card"><span>Products in catalogue</span><strong id="category-drawer-count">0</strong></div><section class="catalogue-related-section"><h3>Products</h3><ul id="category-drawer-products" class="catalogue-product-list"></ul></section><div class="catalogue-edit-message" id="category-edit-message" role="status" aria-live="polite"></div></div><footer class="customer-drawer-footer"><button type="button" class="btn btn-danger" id="category-delete-button">Delete</button><button type="submit" class="btn btn-primary" id="category-save-button">Save changes</button></footer></form></aside>
    </main>
  </div>
</div>



<div class="modal fade" id="deleteCategoryConfirmModal" tabindex="-1" role="dialog" aria-labelledby="delete-category-title" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title" id="delete-category-title">Delete category?</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
    <div class="modal-body"><p class="delete-product-confirm-copy">You’re about to delete <strong class="delete-product-confirm-name" id="delete-category-name"></strong>. This action cannot be undone.</p><div id="category-product-move-field" class="form-group" hidden><label for="category-product-move-target">Move assigned products to</label><select class="form-control" id="category-product-move-target"><option value="">Choose a destination category</option></select><small class="form-text text-muted" id="category-product-move-help"></small></div><div class="catalogue-edit-message" id="delete-category-message" role="status" aria-live="polite"></div></div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button><button type="button" class="btn btn-danger" id="confirm-delete-category">Delete category</button></div>
  </div></div>
</div>

<!-- Modal -->
<div class="modal fade" id="add_category_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add category</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="add-category-form">
        	<div class="row">
        		<div class="col-12">
        			<div class="form-group">
		        		<label>Category name</label>
		        		<input type="text" name="cat_title" class="form-control" placeholder="Enter category name" maxlength="100" required>
		        	</div>
        		</div>
        		<input type="hidden" name="add_category" value="1">
	        	<input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['catalogue_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
	        	<div class="col-12"><div class="catalogue-edit-message" id="add-category-message" role="status" aria-live="polite"></div></div>
        		<div class="col-12">
	        		<button type="submit" class="btn btn-primary add-category">Add Category</button>
        		</div>
        	</div>
        	
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Modal -->

<?php include_once("./templates/footer.php"); ?>



<script type="text/javascript" src="./js/categories.js"></script>
