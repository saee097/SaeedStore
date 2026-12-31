<?php 
session_start();
/**
 * ALTER TABLE products ADD product_qty INT(11) NOT NULL AFTER `product_price`;
 	UPDATE `products` SET product_qty = 1000 WHERE 1;

	CREATE TABLE `products` (
 `product_id` int(100) NOT NULL AUTO_INCREMENT,
 `product_cat` int(11) NOT NULL,
 `product_brand` int(100) NOT NULL,
 `product_title` varchar(255) NOT NULL,
 `product_price` int(100) NOT NULL,
 `product_qty` int(11) NOT NULL,
 `product_desc` text NOT NULL,
 `product_image` text NOT NULL,
 `product_keywords` text NOT NULL,
  CONSTRAINT fk_product_cat FOREIGN KEY fk_product_cat (product_cat) REFERENCES categories(cat_id),
    CONSTRAINT fk_product_brand FOREIGN KEY fk_product_brand (product_brand) REFERENCES brands(brand_id),
 PRIMARY KEY (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1
 	
 */
class Products
{
	
	private $con;

	function __construct()
	{
		include_once("Database.php");
		$db = new Database();
		$this->con = $db->connect();
	}

	public function getProducts(){
		$q = $this->con->query("SELECT p.product_id, p.product_title, p.product_price,p.product_qty, p.product_desc, p.product_image, p.product_keywords, c.cat_title, c.cat_id, b.brand_id, b.brand_title FROM products p JOIN categories c ON c.cat_id = p.product_cat JOIN brands b ON b.brand_id = p.product_brand");
		
		$products = [];
		if ($q->num_rows > 0) {
			while($row = $q->fetch_assoc()){
				$products[] = $row;
			}
			//return ['status'=> 202, 'message'=> $ar];
			$_DATA['products'] = $products;
		}

		$categories = [];
		$q = $this->con->query("SELECT * FROM categories");
		if ($q->num_rows > 0) {
			while($row = $q->fetch_assoc()){
				$categories[] = $row;
			}
			//return ['status'=> 202, 'message'=> $ar];
			$_DATA['categories'] = $categories;
		}

		$brands = [];
		$q = $this->con->query("SELECT * FROM brands");
		if ($q->num_rows > 0) {
			while($row = $q->fetch_assoc()){
				$brands[] = $row;
			}
			//return ['status'=> 202, 'message'=> $ar];
			$_DATA['brands'] = $brands;
		}


		return ['status'=> 202, 'message'=> $_DATA];
	}

	public function addProduct($product_name,
								$brand_id,
								$category_id,
								$product_desc,
								$product_qty,
								$product_price,
								$product_keywords,
								$file){


		$fileName = $file['name'];
		$fileNameAr= explode(".", $fileName);
		$extension = end($fileNameAr);
		$ext = strtolower($extension);

		if ($ext == "jpg" || $ext == "jpeg" || $ext == "png") {
			
			//print_r($file['size']);

			if ($file['size'] > (1024 * 2)) {
				
				$uniqueImageName = time()."_".$file['name'];
				if (move_uploaded_file($file['tmp_name'], $_SERVER['DOCUMENT_ROOT']."/KhanStore/product_images/".$uniqueImageName)) {
					
					$q = $this->con->query("INSERT INTO `products`(`product_cat`, `product_brand`, `product_title`, `product_qty`, `product_price`, `product_desc`, `product_image`, `product_keywords`) VALUES ('$category_id', '$brand_id', '$product_name', '$product_qty', '$product_price', '$product_desc', '$uniqueImageName', '$product_keywords')");

					if ($q) {
						return ['status'=> 202, 'message'=> 'Product Added Successfully..!'];
					}else{
						return ['status'=> 303, 'message'=> 'Failed to run query'];
					}

				}else{
					return ['status'=> 303, 'message'=> 'Failed to upload image'];
				}

			}else{
				return ['status'=> 303, 'message'=> 'Large Image ,Max Size allowed 2MB'];
			}

		}else{
			return ['status'=> 303, 'message'=> 'Invalid Image Format [Valid Formats : jpg, jpeg, png]'];
		}

	}


	public function editProductWithImage($pid,
										$product_name,
										$brand_id,
										$category_id,
										$product_desc,
										$product_qty,
										$product_price,
										$product_keywords,
										$file){


		$fileName = $file['name'];
		$fileNameAr= explode(".", $fileName);
		$extension = end($fileNameAr);
		$ext = strtolower($extension);

		if ($ext == "jpg" || $ext == "jpeg" || $ext == "png") {
			
			//print_r($file['size']);

			if ($file['size'] > (1024 * 2)) {
				
				$uniqueImageName = time()."_".$file['name'];
				if (move_uploaded_file($file['tmp_name'], $_SERVER['DOCUMENT_ROOT']."/KhanStore/product_images/".$uniqueImageName)) {
					
					$q = $this->con->query("UPDATE `products` SET 
										`product_cat` = '$category_id', 
										`product_brand` = '$brand_id', 
										`product_title` = '$product_name', 
										`product_qty` = '$product_qty', 
										`product_price` = '$product_price', 
										`product_desc` = '$product_desc', 
										`product_image` = '$uniqueImageName', 
										`product_keywords` = '$product_keywords'
										WHERE product_id = '$pid'");

					if ($q) {
						return ['status'=> 202, 'message'=> 'Product Modified Successfully..!'];
					}else{
						return ['status'=> 303, 'message'=> 'Failed to run query'];
					}

				}else{
					return ['status'=> 303, 'message'=> 'Failed to upload image'];
				}

			}else{
				return ['status'=> 303, 'message'=> 'Large Image ,Max Size allowed 2MB'];
			}

		}else{
			return ['status'=> 303, 'message'=> 'Invalid Image Format [Valid Formats : jpg, jpeg, png]'];
		}

	}

	public function editProductWithoutImage($pid,
										$product_name,
										$brand_id,
										$category_id,
										$product_desc,
										$product_qty,
										$product_price,
										$product_keywords){

		if ($pid != null) {
			$q = $this->con->query("UPDATE `products` SET 
										`product_cat` = '$category_id', 
										`product_brand` = '$brand_id', 
										`product_title` = '$product_name', 
										`product_qty` = '$product_qty', 
										`product_price` = '$product_price', 
										`product_desc` = '$product_desc',
										`product_keywords` = '$product_keywords'
										WHERE product_id = '$pid'");

			if ($q) {
				return ['status'=> 202, 'message'=> 'Product updated Successfully'];
			}else{
				return ['status'=> 303, 'message'=> 'Failed to run query'];
			}
			
		}else{
			return ['status'=> 303, 'message'=> 'Invalid product id'];
		}
		
	}


	public function getBrands(){
		$q = $this->con->query("SELECT b.brand_id, b.brand_title, COUNT(p.product_id) AS product_count, GROUP_CONCAT(p.product_title ORDER BY p.product_title SEPARATOR '|||') AS product_names FROM brands b LEFT JOIN products p ON p.product_brand = b.brand_id GROUP BY b.brand_id, b.brand_title ORDER BY b.brand_title");
		$ar = [];
		if ($q->num_rows > 0) {
			while ($row = $q->fetch_assoc()) {
				$ar[] = $row;
			}
		}
		return ['status'=> 202, 'message'=> $ar];
	}

	public function addCategory($name){
		$name = trim((string)$name);
		if ($name === '' || strlen($name) > 100) return ['status'=>303, 'message'=>'Enter a category name up to 100 characters.'];
		$check = $this->con->prepare('SELECT cat_id FROM categories WHERE LOWER(TRIM(cat_title)) = LOWER(?) LIMIT 1');
		if (!$check) return ['status'=>303, 'message'=>'Unable to validate the category name. Please try again.'];
		$check->bind_param('s', $name);
		if (!$check->execute()) { $check->close(); return ['status'=>303, 'message'=>'Unable to validate the category name. Please try again.']; }
		$existingId = null;
		$check->bind_result($existingId);
		if ($check->fetch()) { $check->close(); return ['status'=>303, 'message'=>'A category with this name already exists.']; }
		$check->close();
		$insert = $this->con->prepare('INSERT INTO categories (cat_title) VALUES (?)');
		if (!$insert) return ['status'=>303, 'message'=>'Unable to add this category. Please try again.'];
		$insert->bind_param('s', $name);
		$success = $insert->execute();
		$insert->close();
		return $success ? ['status'=>202, 'message'=>'Category added.'] : ['status'=>303, 'message'=>'Unable to add this category. Please try again.'];
	}

	public function getCategories(){
		$q = $this->con->query("SELECT c.cat_id, c.cat_title, COUNT(p.product_id) AS product_count, GROUP_CONCAT(p.product_title ORDER BY p.product_title SEPARATOR '|||') AS product_names FROM categories c LEFT JOIN products p ON p.product_cat = c.cat_id GROUP BY c.cat_id, c.cat_title ORDER BY c.cat_title");
		$ar = [];
		if ($q->num_rows > 0) {
			while ($row = $q->fetch_assoc()) {
				$ar[] = $row;
			}
		}
		return ['status'=> 202, 'message'=> $ar];
	}

	public function deleteProduct($pid = null){
		if ($pid != null) {
			$q = $this->con->query("DELETE FROM products WHERE product_id = '$pid'");
			if ($q) {
				return ['status'=> 202, 'message'=> 'Product removed from stocks'];
			}else{
				return ['status'=> 202, 'message'=> 'Failed to run query'];
			}
			
		}else{
			return ['status'=> 303, 'message'=>'Invalid product id'];
		}

	}

	public function deleteCategory($cid = null, $targetCategoryId = null){
		$categoryId = (int)$cid;
		$targetId = (int)$targetCategoryId;
		if ($categoryId < 1) return ['status'=>303, 'message'=>'Invalid category.'];
		if ($targetId === $categoryId) return ['status'=>303, 'message'=>'Choose a different category for these products.'];
		$this->con->begin_transaction();
		try {
			$category = $this->con->prepare('SELECT cat_id FROM categories WHERE cat_id = ? FOR UPDATE');
			$category->bind_param('i', $categoryId);
			$category->execute();
			$foundCategory = null;
			$category->bind_result($foundCategory);
			if (!$category->fetch()) { $category->close(); $this->con->rollback(); return ['status'=>303, 'message'=>'Category not found. Refresh the catalogue and try again.']; }
			$category->close();

			$count = $this->con->prepare('SELECT COUNT(*) FROM products WHERE product_cat = ?');
			$count->bind_param('i', $categoryId);
			$count->execute();
			$productCount = 0;
			$count->bind_result($productCount);
			$count->fetch();
			$count->close();
			if ((int)$productCount > 0) {
				if ($targetId < 1) { $this->con->rollback(); return ['status'=>303, 'message'=>'Choose a destination category to move the '.$productCount.' assigned product(s) before deleting this category.']; }
				$target = $this->con->prepare('SELECT cat_id FROM categories WHERE cat_id = ? FOR UPDATE');
				$target->bind_param('i', $targetId);
				$target->execute();
				$foundTarget = null;
				$target->bind_result($foundTarget);
				if (!$target->fetch()) { $target->close(); $this->con->rollback(); return ['status'=>303, 'message'=>'The destination category no longer exists. Refresh the catalogue and try again.']; }
				$target->close();
				$move = $this->con->prepare('UPDATE products SET product_cat = ? WHERE product_cat = ?');
				$move->bind_param('ii', $targetId, $categoryId);
				if (!$move->execute()) { $move->close(); $this->con->rollback(); return ['status'=>303, 'message'=>'Products could not be moved. No changes were made.']; }
				$move->close();
			}

			$delete = $this->con->prepare('DELETE FROM categories WHERE cat_id = ?');
			$delete->bind_param('i', $categoryId);
			if (!$delete->execute() || $delete->affected_rows !== 1) { $delete->close(); $this->con->rollback(); return ['status'=>303, 'message'=>'Category could not be deleted. No changes were made.']; }
			$delete->close();
			$this->con->commit();
			return ['status'=>202, 'message'=>((int)$productCount > 0 ? $productCount.' product(s) moved and category deleted.' : 'Category deleted.')];
		} catch (Throwable $error) {
			$this->con->rollback();
			return ['status'=>303, 'message'=>'Category could not be deleted. No changes were made.'];
		}
	}
	
	

	public function updateCategory($post = null){
		$categoryId = isset($post['cat_id']) ? (int)$post['cat_id'] : 0;
		$title = isset($post['e_cat_title']) ? trim($post['e_cat_title']) : '';
		if ($categoryId < 1 || $title === '' || strlen($title) > 100) return ['status'=>303, 'message'=>'Enter a category name up to 100 characters.'];
		$check = $this->con->prepare('SELECT cat_id FROM categories WHERE cat_title = ? AND cat_id <> ? LIMIT 1');
		$check->bind_param('si', $title, $categoryId);
		$check->execute();
		$duplicateId = null;
		$check->bind_result($duplicateId);
		if ($check->fetch()) { $check->close(); return ['status'=>303, 'message'=>'A category with this name already exists.']; }
		$check->close();
		$update = $this->con->prepare('UPDATE categories SET cat_title = ? WHERE cat_id = ?');
		$update->bind_param('si', $title, $categoryId);
		if (!$update->execute()) return ['status'=>303, 'message'=>'Unable to update the category.'];
		if ($update->affected_rows === 0) {
			$exists = $this->con->prepare('SELECT cat_id FROM categories WHERE cat_id = ? LIMIT 1');
			$exists->bind_param('i', $categoryId);
			$exists->execute();
			$existingId = null;
			$exists->bind_result($existingId);
			if (!$exists->fetch()) { $exists->close(); return ['status'=>303, 'message'=>'Category not found.']; }
			$exists->close();
		}
		return ['status'=>202, 'message'=>'Category updated.'];

	}

	public function addBrand($name){
		$q = $this->con->query("SELECT * FROM brands WHERE brand_title = '$name' LIMIT 1");
		if ($q->num_rows > 0) {
			return ['status'=> 303, 'message'=> 'Brand already exists'];
		}else{
			$q = $this->con->query("INSERT INTO brands (brand_title) VALUES ('$name')");
			if ($q) {
				return ['status'=> 202, 'message'=> 'New Brand added Successfully'];
			}else{
				return ['status'=> 303, 'message'=> 'Failed to run query'];
			}
		}
	}

	public function deleteBrand($bid = null){
		$brandId = (int)$bid;
		if ($brandId < 1) return ['status'=>303, 'message'=>'Invalid brand.'];
		$check = $this->con->prepare('SELECT product_id FROM products WHERE product_brand = ? LIMIT 1');
		$check->bind_param('i', $brandId);
		$check->execute();
		$check->store_result();
		$hasProducts = $check->num_rows > 0;
		$check->close();
		if ($hasProducts) return ['status'=>303, 'message'=>'This brand still has products. Move or remove those products before deleting it.'];
		$delete = $this->con->prepare('DELETE FROM brands WHERE brand_id = ?');
		$delete->bind_param('i', $brandId);
		if (!$delete->execute()) return ['status'=>303, 'message'=>'Unable to delete this brand.'];
		if ($delete->affected_rows === 0) return ['status'=>303, 'message'=>'Brand not found.'];
		return ['status'=>202, 'message'=>'Brand deleted.'];

	}
	
	

	public function updateBrand($post = null){
		$brandId = isset($post['brand_id']) ? (int)$post['brand_id'] : 0;
		$title = isset($post['e_brand_title']) ? trim($post['e_brand_title']) : '';
		if ($brandId < 1 || $title === '' || strlen($title) > 100) return ['status'=>303, 'message'=>'Enter a brand name up to 100 characters.'];
		$check = $this->con->prepare('SELECT brand_id FROM brands WHERE brand_title = ? AND brand_id <> ? LIMIT 1');
		$check->bind_param('si', $title, $brandId);
		$check->execute();
		$duplicateId = null;
		$check->bind_result($duplicateId);
		if ($check->fetch()) { $check->close(); return ['status'=>303, 'message'=>'A brand with this name already exists.']; }
		$check->close();
		$update = $this->con->prepare('UPDATE brands SET brand_title = ? WHERE brand_id = ?');
		$update->bind_param('si', $title, $brandId);
		if (!$update->execute()) return ['status'=>303, 'message'=>'Unable to update the brand.'];
		if ($update->affected_rows === 0) {
			$exists = $this->con->prepare('SELECT brand_id FROM brands WHERE brand_id = ? LIMIT 1');
			$exists->bind_param('i', $brandId);
			$exists->execute();
			$existingId = null;
			$exists->bind_result($existingId);
			if (!$exists->fetch()) { $exists->close(); return ['status'=>303, 'message'=>'Brand not found.']; }
			$exists->close();
		}
		return ['status'=>202, 'message'=>'Brand updated.'];

	}

	

}


if (isset($_POST['GET_PRODUCT'])) {
	if (isset($_SESSION['admin_id'])) {
		$p = new Products();
		echo json_encode($p->getProducts());
		exit();
	}
}


if (isset($_POST['add_product'])) {

	extract($_POST);
	if (!empty($product_name) 
	&& !empty($brand_id) 
	&& !empty($category_id)
	&& !empty($product_desc)
	&& !empty($product_qty)
	&& !empty($product_price)
	&& !empty($product_keywords)
	&& !empty($_FILES['product_image']['name'])) {
		

		$p = new Products();
		$result = $p->addProduct($product_name,
								$brand_id,
								$category_id,
								$product_desc,
								$product_qty,
								$product_price,
								$product_keywords,
								$_FILES['product_image']);
		
		header("Content-type: application/json");
		echo json_encode($result);
		http_response_code($result['status']);
		exit();


	}else{
		echo json_encode(['status'=> 303, 'message'=> 'Empty fields']);
		exit();
	}



	
}


if (isset($_POST['edit_product'])) {

	extract($_POST);
	if (!empty($pid)
	&& !empty($e_product_name) 
	&& !empty($e_brand_id) 
	&& !empty($e_category_id)
	&& !empty($e_product_desc)
	&& !empty($e_product_qty)
	&& !empty($e_product_price)
	&& !empty($e_product_keywords) ) {
		
		$p = new Products();

		if (isset($_FILES['e_product_image']['name']) 
			&& !empty($_FILES['e_product_image']['name'])) {
			$result = $p->editProductWithImage($pid,
								$e_product_name,
								$e_brand_id,
								$e_category_id,
								$e_product_desc,
								$e_product_qty,
								$e_product_price,
								$e_product_keywords,
								$_FILES['e_product_image']);
		}else{
			$result = $p->editProductWithoutImage($pid,
								$e_product_name,
								$e_brand_id,
								$e_category_id,
								$e_product_desc,
								$e_product_qty,
								$e_product_price,
								$e_product_keywords);
		}

		echo json_encode($result);
		exit();


	}else{
		echo json_encode(['status'=> 303, 'message'=> 'Empty fields']);
		exit();
	}



	
}

if (isset($_POST['GET_BRAND'])) {
	$p = new Products();
	echo json_encode($p->getBrands());
	exit();
	
}

if (isset($_POST['add_category'])) {
	$csrfToken = (string)($_POST['csrf_token'] ?? '');
	if (isset($_SESSION['admin_id']) && !empty($_SESSION['catalogue_csrf']) && hash_equals($_SESSION['catalogue_csrf'], $csrfToken)) {
		$p = new Products();
		echo json_encode($p->addCategory($_POST['cat_title'] ?? ''));
	} else {
		echo json_encode(['status'=>303, 'message'=>!isset($_SESSION['admin_id']) ? 'Admin session required. Sign in and try again.' : 'The request expired. Reload the page and try again.']);
	}
	exit();
}

if (isset($_POST['GET_CATEGORIES'])) {
	$p = new Products();
	echo json_encode($p->getCategories());
	exit();
	
}

if (isset($_POST['DELETE_PRODUCT'])) {
	$p = new Products();
	if (isset($_SESSION['admin_id'])) {
		if(!empty($_POST['pid'])){
			$pid = $_POST['pid'];
			echo json_encode($p->deleteProduct($pid));
			exit();
		}else{
			echo json_encode(['status'=> 303, 'message'=> 'Invalid product id']);
			exit();
		}
	}else{
		echo json_encode(['status'=> 303, 'message'=> 'Invalid Session']);
	}


}


if (isset($_POST['DELETE_CATEGORY'])) {
	$csrfToken = (string)($_POST['csrf_token'] ?? '');
	if (isset($_SESSION['admin_id']) && !empty($_SESSION['catalogue_csrf']) && hash_equals($_SESSION['catalogue_csrf'], $csrfToken) && !empty($_POST['cid'])) {
		$p = new Products();
		echo json_encode($p->deleteCategory($_POST['cid'], $_POST['target_category_id'] ?? null));
		exit();
	}else{
		echo json_encode(['status'=> 303, 'message'=> !isset($_SESSION['admin_id']) ? 'Admin session required.' : 'The request expired or the category is invalid. Reload and try again.']);
		exit();
	}
}

if (isset($_POST['edit_category'])) {
	$csrfToken = (string)($_POST['csrf_token'] ?? '');
	if (isset($_SESSION['admin_id']) && !empty($_SESSION['catalogue_csrf']) && hash_equals($_SESSION['catalogue_csrf'], $csrfToken) && !empty($_POST['cat_id'])) {
		$p = new Products();
		echo json_encode($p->updateCategory($_POST));
		exit();
	}else{
		echo json_encode(['status'=> 303, 'message'=> !isset($_SESSION['admin_id']) ? 'Admin session required.' : 'The request expired or the category is invalid. Reload and try again.']);
		exit();
	}
}

if (isset($_POST['add_brand'])) {
	if (isset($_SESSION['admin_id'])) {
		$brand_title = $_POST['brand_title'];
		if (!empty($brand_title)) {
			$p = new Products();
			echo json_encode($p->addBrand($brand_title));
		}else{
			echo json_encode(['status'=> 303, 'message'=> 'Empty fields']);
		}
	}else{
		echo json_encode(['status'=> 303, 'message'=> 'Session Error']);
	}
}

if (isset($_POST['DELETE_BRAND'])) {
	$csrfToken = (string)($_POST['csrf_token'] ?? '');
	if (isset($_SESSION['admin_id']) && !empty($_SESSION['catalogue_csrf']) && hash_equals($_SESSION['catalogue_csrf'], $csrfToken) && !empty($_POST['bid'])) {
		$p = new Products();
		echo json_encode($p->deleteBrand($_POST['bid']));
		exit();
	}else{
		echo json_encode(['status'=> 303, 'message'=> !isset($_SESSION['admin_id']) ? 'Admin session required.' : 'The request expired or the brand is invalid. Reload and try again.']);
		exit();
	}
}

if (isset($_POST['edit_brand'])) {
	$csrfToken = (string)($_POST['csrf_token'] ?? '');
	if (isset($_SESSION['admin_id']) && !empty($_SESSION['catalogue_csrf']) && hash_equals($_SESSION['catalogue_csrf'], $csrfToken) && !empty($_POST['brand_id'])) {
		$p = new Products();
		echo json_encode($p->updateBrand($_POST));
		exit();
	}else{
		echo json_encode(['status'=> 303, 'message'=> !isset($_SESSION['admin_id']) ? 'Admin session required.' : 'The request expired or the brand is invalid. Reload and try again.']);
		exit();
	}
}

?>
