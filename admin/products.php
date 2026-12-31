<?php session_start(); ?>
<?php include_once("./templates/top.php"); ?>
<?php include_once("./templates/navbar.php"); ?>
<div class="container-fluid">
  <div class="row">
    
    <?php include "./templates/sidebar.php"; ?>

      <div class="admin-page-heading"><div><span class="admin-eyebrow">SAEED STORE / CATALOGUE</span><h1>Products</h1><p>Review inventory details and manage the products in your catalogue.</p></div><button type="button" data-admin-modal-target="#add_product_modal" class="admin-heading-link customer-add-button">+ Add product</button></div>
      
      <div class="table-responsive">
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Image</th>
              <th>Price</th>
              <th>Quantity</th>
              <th>Category</th>
              <th>Brand</th>
            </tr>
          </thead>
          <tbody id="product_list">
            <!-- <tr>
              <td>1</td>
              <td>ABC</td>
              <td>FDGR.JPG</td>
              <td>122</td>
              <td>eLECTRONCS</td>
              <td>aPPLE</td>
              <td><a class="btn btn-sm btn-info"></a><a class="btn btn-sm btn-danger">Delete</a></td>
            </tr> -->
          </tbody>
        </table>
      </div>
    </main>
  </div>
</div>



<!-- Add Product Modal start -->
<div class="modal fade" id="add_product_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Product</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="add-product-form" enctype="multipart/form-data">
        	<div class="row">
        		<div class="col-12">
        			<div class="form-group">
		        		<label>Product Name</label>
		        		<input type="text" name="product_name" class="form-control" placeholder="Enter Product Name">
		        	</div>
        		</div>
        		<div class="col-12">
        			<div class="form-group">
		        		<label>Brand Name</label>
		        		<select class="form-control brand_list" name="brand_id">
		        			<option value="">Select Brand</option>
		        		</select>
		        	</div>
        		</div>
        		<div class="col-12">
        			<div class="form-group">
		        		<label>Category Name</label>
		        		<select class="form-control category_list" name="category_id">
		        			<option value="">Select Category</option>
		        		</select>
		        	</div>
        		</div>
        		<div class="col-12">
        			<div class="form-group">
		        		<label>Product Description</label>
		        		<textarea class="form-control" name="product_desc" placeholder="Enter product desc"></textarea>
		        	</div>
        		</div>
            <div class="col-12">
              <div class="form-group">
                <label>Product Qty</label>
                <input type="number" name="product_qty" class="form-control" placeholder="Enter Product Quantity">
              </div>
            </div>
        		<div class="col-12">
        			<div class="form-group">
		        		<label>Product Price</label>
		        		<input type="number" name="product_price" class="form-control" placeholder="Enter Product Price">
		        	</div>
        		</div>
        		<div class="col-12">
        			<div class="form-group">
		        		<label>Product Keywords <small>(eg: apple, iphone, mobile)</small></label>
		        		<input type="text" name="product_keywords" class="form-control" placeholder="Enter Product Keywords">
		        	</div>
        		</div>
        		<div class="col-12">
        			<div class="form-group">
		        		<label>Product Image <small>(format: jpg, jpeg, png)</small></label>
		        		<input type="file" name="product_image" class="form-control">
		        	</div>
        		</div>
        		<input type="hidden" name="add_product" value="1">
        		<div class="col-12">
        			<button type="button" class="btn btn-primary add-product">Add Product</button>
        		</div>
        	</div>
        	
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Add Product Modal end -->

<!-- Product details drawer -->
<div class="customer-drawer-backdrop" id="product-drawer-backdrop" aria-hidden="true"></div>
<aside class="customer-drawer product-details-drawer" id="edit_product_modal" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="product-drawer-title">
  <form id="edit-product-form" enctype="multipart/form-data" class="customer-drawer-form">
    <header class="customer-drawer-header"><div><span class="admin-eyebrow">CATALOGUE / PRODUCT</span><h2 id="product-drawer-title">Product details</h2><p>Review and update this product listing.</p></div><button type="button" class="customer-drawer-close" id="product-drawer-close" aria-label="Close product details">&times;</button></header>
    <div class="customer-drawer-body">
      <div class="product-drawer-image"><img src="../product_images/1.0x0.jpg" class="img-fluid" alt="Current product image"><span class="product-drawer-image-caption">Current product image</span></div>
      <label for="edit-product-name">Product name</label><input id="edit-product-name" type="text" name="e_product_name" class="form-control" placeholder="Enter product name" required>
      <label for="edit-product-brand">Brand</label><select id="edit-product-brand" class="form-control brand_list" name="e_brand_id" required><option value="">Select brand</option></select>
      <label for="edit-product-category">Category</label><select id="edit-product-category" class="form-control category_list" name="e_category_id" required><option value="">Select category</option></select>
      <label for="edit-product-desc">Description</label><textarea id="edit-product-desc" class="form-control" name="e_product_desc" placeholder="Enter product description" rows="4"></textarea>
      <div class="product-drawer-fields"><div><label for="edit-product-qty">Quantity</label><input id="edit-product-qty" type="number" min="0" name="e_product_qty" class="form-control" required></div><div><label for="edit-product-price">Price</label><input id="edit-product-price" type="number" min="0" step="0.01" name="e_product_price" class="form-control" required></div></div>
      <label for="edit-product-keywords">Keywords</label><input id="edit-product-keywords" type="text" name="e_product_keywords" class="form-control" placeholder="e.g. samsung, mobile">
      <label for="edit-product-image">Replace image <span class="optional-label">(optional)</span></label><input id="edit-product-image" type="file" accept=".jpg,.jpeg,.png" name="e_product_image" class="form-control"><div class="catalogue-edit-message" id="product-edit-message" role="status" aria-live="polite"></div>
      <input type="hidden" name="pid"><input type="hidden" name="edit_product" value="1">
    </div>
    <footer class="customer-drawer-footer"><button type="button" class="btn btn-danger" id="product-drawer-delete">Delete</button><button type="button" class="btn btn-primary submit-edit-product">Save changes</button></footer>
  </form>
</aside>
<div class="modal fade" id="deleteProductConfirmModal" tabindex="-1" role="dialog" aria-labelledby="deleteProductConfirmTitle" aria-hidden="true"><div class="modal-dialog modal-dialog-centered" role="document"><div class="modal-content admin-edit-modal"><div class="modal-header"><div><span class="admin-eyebrow">REMOVE FROM CATALOGUE</span><h2 class="modal-title" id="deleteProductConfirmTitle">Delete product?</h2></div><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div><div class="modal-body"><p class="delete-product-confirm-copy">This product will be permanently removed from your catalogue.</p><strong id="delete-product-confirm-name" class="delete-product-confirm-name"></strong><div class="catalogue-edit-message" id="delete-product-message" role="status" aria-live="polite"></div></div><div class="modal-footer"><button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button><button type="button" class="btn btn-danger" id="confirm-delete-product">Delete product</button></div></div></div></div>

<?php include_once("./templates/footer.php"); ?>



<script type="text/javascript" src="./js/products.js"></script>
