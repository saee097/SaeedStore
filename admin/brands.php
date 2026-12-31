<?php session_start(); if (empty($_SESSION['catalogue_csrf'])) { $_SESSION['catalogue_csrf'] = bin2hex(random_bytes(32)); } ?>
<?php include_once("./templates/top.php"); ?>
<?php include_once("./templates/navbar.php"); ?>
<div class="container-fluid">
  <div class="row">
    
    <?php include "./templates/sidebar.php"; ?>


		<div class="admin-page-heading"><div><span class="admin-eyebrow">SAEED STORE / CATALOGUE</span><h1>Brands</h1><p>Explore the brands represented across your product catalogue.</p></div><button type="button" data-admin-modal-target="#add_brand_modal" class="admin-heading-link customer-add-button">+ Add brand</button></div>
      
      <div class="table-responsive">
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th>#</th>
              <th>Brand</th>
              <th>Products</th>
              <th>Catalogue ID</th>
            </tr>
          </thead>
          <tbody id="brand_list">
            <tr><td colspan="4" class="admin-empty-row">Loading brands…</td></tr>
          </tbody>
        </table>
      </div>
		<div class="catalogue-note" id="brand-summary">Loading brand catalogue…</div>
		<div class="customer-drawer-backdrop" id="brand-drawer-backdrop" aria-hidden="true"></div>
		<aside class="customer-drawer catalogue-details-drawer" id="brandDetailsDrawer" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="brand-drawer-title"><form class="customer-drawer-form" id="brand-edit-form"><header class="customer-drawer-header"><div><span class="admin-eyebrow">BRAND PROFILE</span><h2 id="brand-drawer-title">Brand details</h2><p>Update the brand name and review its catalogue products.</p></div><button type="button" class="customer-drawer-close" id="brand-drawer-close" aria-label="Close brand details">&times;</button></header><div class="customer-drawer-body"><div class="customer-record-id" id="brand-drawer-id"></div><input type="hidden" name="brand_id" id="brand-drawer-record-id"><input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['catalogue_csrf'], ENT_QUOTES, 'UTF-8'); ?>"><div class="form-group"><label for="brand-drawer-name">Brand name</label><input class="form-control" type="text" name="e_brand_title" id="brand-drawer-name" maxlength="100" required></div><div class="catalogue-detail-card"><span>Products in catalogue</span><strong id="brand-drawer-count">0</strong></div><section class="catalogue-related-section"><h3>Products</h3><ul id="brand-drawer-products" class="catalogue-product-list"></ul></section><div class="catalogue-edit-message" id="brand-edit-message" role="status" aria-live="polite"></div></div><footer class="customer-drawer-footer"><button type="button" class="btn btn-danger" id="brand-delete-button">Delete</button><button type="submit" class="btn btn-primary" id="brand-save-button">Save changes</button></footer></form></aside>
    </main>
  </div>
</div>



<div class="modal fade" id="deleteBrandConfirmModal" tabindex="-1" role="dialog" aria-labelledby="delete-brand-title" aria-hidden="true"><div class="modal-dialog modal-dialog-centered" role="document"><div class="modal-content admin-edit-modal"><div class="modal-header"><h2 class="modal-title" id="delete-brand-title">Delete brand?</h2><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div><div class="modal-body"><p class="delete-product-confirm-copy">The brand will be permanently removed. Brands with products assigned to them cannot be deleted.</p><strong class="delete-product-confirm-name" id="delete-brand-name"></strong><div class="catalogue-edit-message" id="delete-brand-message" role="status" aria-live="polite"></div></div><div class="modal-footer"><button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button><button type="button" class="btn btn-danger" id="confirm-delete-brand">Delete brand</button></div></div></div></div>

<!-- Modal -->
<div class="modal fade" id="add_brand_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add brand</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="add-brand-form" enctype="multipart/form-data">
        	<div class="row">
        		<div class="col-12">
        			<div class="form-group">
		        		<label>Brand name</label>
		        		<input type="text" name="brand_title" class="form-control" placeholder="Enter brand name" maxlength="100" required>
		        	</div>
        		</div>
        		<input type="hidden" name="add_brand" value="1">
        		<div class="col-12">
        			<button type="button" class="btn btn-primary add-brand">Add brand</button>
        		</div>
        	</div>
        	
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Modal -->

<?php include_once("./templates/footer.php"); ?>



<script type="text/javascript" src="./js/brands.js"></script>
