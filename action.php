<?php
session_start();
$ip_add = getenv("REMOTE_ADDR");
include "db.php";
if(isset($_POST["category"])){
	$category_query = "SELECT * FROM categories";
	$run_query = mysqli_query($con,$category_query) or die(mysqli_error($con));
		echo "<ul class='filter-options'>";
	if(mysqli_num_rows($run_query) > 0){
		while($row = mysqli_fetch_array($run_query)){
			$cid = $row["cat_id"];
			$cat_name = $row["cat_title"];
				echo "<li><a href='#shop-products' class='category' cid='$cid'>".htmlspecialchars($cat_name, ENT_QUOTES, 'UTF-8')."</a></li>";
		}
	}
		echo "</ul>";
}
if(isset($_POST["brand"])){
	$brand_query = "SELECT * FROM brands";
	$run_query = mysqli_query($con,$brand_query);
		echo "<ul class='filter-options'>";
	if(mysqli_num_rows($run_query) > 0){
		while($row = mysqli_fetch_array($run_query)){
			$bid = $row["brand_id"];
			$brand_name = $row["brand_title"];
				echo "<li><a href='#shop-products' class='selectBrand' bid='$bid'>".htmlspecialchars($brand_name, ENT_QUOTES, 'UTF-8')."</a></li>";
		}
	}
		echo "</ul>";
}
if(isset($_POST["page"])){
	$sql = "SELECT * FROM products";
	$run_query = mysqli_query($con,$sql);
	$count = mysqli_num_rows($run_query);
	$pageno = ceil($count/9);
	for($i=1;$i<=$pageno;$i++){
		echo "
			<li><a href='#' page='$i' id='page'>$i</a></li>
		";
	}
}
if(isset($_POST["getProduct"])){
	$limit = 9;
	if(isset($_POST["setPage"])){
		$pageno = max(1, (int)($_POST["pageNumber"] ?? 1));
		$start = ($pageno * $limit) - $limit;
	}else{
		$start = 0;
	}
	$product_query = "SELECT * FROM products LIMIT $start,$limit";
	$run_query = mysqli_query($con,$product_query);
	if(mysqli_num_rows($run_query) > 0){
		while($row = mysqli_fetch_array($run_query)){
			$pro_id    = $row['product_id'];
			$pro_cat   = $row['product_cat'];
			$pro_brand = $row['product_brand'];
			$pro_title = htmlspecialchars($row['product_title'], ENT_QUOTES, 'UTF-8');
			$pro_price = $row['product_price'];
			$pro_image = rawurlencode($row['product_image']);
			echo "
				<article class='product-card'>
					<div class='product-image-wrap'><span class='product-tag'>CURATED FIND</span><img src='product_images/$pro_image' alt='$pro_title' loading='lazy'></div>
					<div class='product-card-body'><p class='product-category'>Everyday favourite</p><h3>$pro_title</h3><div class='product-card-bottom'><span class='product-price'>".CURRENCY." ".number_format((float)$pro_price, 2)."</span><button type='button' pid='$pro_id' class='add-to-cart'>Add to bag <span aria-hidden='true'>+</span></button></div></div>
				</article>
			";
		}
	}else {
		echo "<div class='product-empty'><strong>No products here just yet</strong>Try another category or come back soon.</div>";
	}
}
if(isset($_POST["get_seleted_Category"]) || isset($_POST["selectBrand"]) || isset($_POST["search"])){
	if(isset($_POST["get_seleted_Category"])){
		$id = (int)($_POST["cat_id"] ?? 0);
		$stmt = mysqli_prepare($con, "SELECT * FROM products WHERE product_cat = ?");
		mysqli_stmt_bind_param($stmt, "i", $id);
	}else if(isset($_POST["selectBrand"])){
		$id = (int)($_POST["brand_id"] ?? 0);
		$stmt = mysqli_prepare($con, "SELECT * FROM products WHERE product_brand = ?");
		mysqli_stmt_bind_param($stmt, "i", $id);
	}else {
		$keyword = "%" . trim((string)($_POST["keyword"] ?? "")) . "%";
		$stmt = mysqli_prepare($con, "SELECT * FROM products WHERE product_keywords LIKE ? OR product_title LIKE ?");
		mysqli_stmt_bind_param($stmt, "ss", $keyword, $keyword);
	}
	mysqli_stmt_execute($stmt);
	$run_query = mysqli_stmt_get_result($stmt);
	while($row=mysqli_fetch_array($run_query)){
			$pro_id    = $row['product_id'];
			$pro_cat   = $row['product_cat'];
			$pro_brand = $row['product_brand'];
			$pro_title = htmlspecialchars($row['product_title'], ENT_QUOTES, 'UTF-8');
			$pro_price = $row['product_price'];
			$pro_image = rawurlencode($row['product_image']);
			echo "
				<article class='product-card'>
					<div class='product-image-wrap'><span class='product-tag'>CURATED FIND</span><img src='product_images/$pro_image' alt='$pro_title' loading='lazy'></div>
					<div class='product-card-body'><p class='product-category'>Everyday favourite</p><h3>$pro_title</h3><div class='product-card-bottom'><span class='product-price'>".CURRENCY." ".number_format((float)$pro_price, 2)."</span><button type='button' pid='$pro_id' class='add-to-cart'>Add to bag <span aria-hidden='true'>+</span></button></div></div>
				</article>
			";
		}
		if (mysqli_num_rows($run_query) === 0) {
		echo "<div class='product-empty'><strong>No matches found</strong>Try a different search or browse another category.</div>";
	}
	mysqli_stmt_close($stmt);
	}
	


	if(isset($_POST["addToCart"])){
		

		$p_id = (int)($_POST["proId"] ?? 0);
		

		if(isset($_SESSION["uid"])){

		$user_id = $_SESSION["uid"];

		$sql = "SELECT * FROM cart WHERE p_id = '$p_id' AND user_id = '$user_id'";
		$run_query = mysqli_query($con,$sql);
		$count = mysqli_num_rows($run_query);
		if($count > 0){
			echo "
				<div class='alert alert-warning'>
						<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
						<b>Product is already added into the cart Continue Shopping..!</b>
				</div>
			";//not in video
		} else {
			$sql = "INSERT INTO `cart`
			(`p_id`, `ip_add`, `user_id`, `qty`) 
			VALUES ('$p_id','$ip_add','$user_id','1')";
			if(mysqli_query($con,$sql)){
				echo "
					<div class='alert alert-success'>
						<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
						<b>Product is Added..!</b>
					</div>
				";
			}
		}
		}else{
			$sql = "SELECT id FROM cart WHERE ip_add = '$ip_add' AND p_id = '$p_id' AND user_id = -1";
			$query = mysqli_query($con,$sql);
			if (mysqli_num_rows($query) > 0) {
				echo "
					<div class='alert alert-warning'>
							<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
							<b>Product is already added into the cart Continue Shopping..!</b>
					</div>";
					exit();
			}
			$sql = "INSERT INTO `cart`
			(`p_id`, `ip_add`, `user_id`, `qty`) 
			VALUES ('$p_id','$ip_add','-1','1')";
			if (mysqli_query($con,$sql)) {
				echo "
					<div class='alert alert-success'>
						<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
						<b>Your product is Added Successfully..!</b>
					</div>
				";
				exit();
			}
			
		}
		
		
		
		
	}

//Count User cart item
if (isset($_POST["count_item"])) {
	//When user is logged in then we will count number of item in cart by using user session id
	if (isset($_SESSION["uid"])) {
		$sql = "SELECT COUNT(*) AS count_item FROM cart WHERE user_id = $_SESSION[uid]";
	}else{
		//When user is not logged in then we will count number of item in cart by using users unique ip address
		$sql = "SELECT COUNT(*) AS count_item FROM cart WHERE ip_add = '$ip_add' AND user_id < 0";
	}
	
	$query = mysqli_query($con,$sql);
	$row = mysqli_fetch_array($query);
	echo $row["count_item"];
	exit();
}
//Count User cart item

//Get Cart Item From Database to Dropdown menu
if (isset($_POST["Common"])) {

	if (isset($_SESSION["uid"])) {
		//When user is logged in this query will execute
		$sql = "SELECT a.product_id,a.product_title,a.product_price,a.product_image,b.id,b.qty FROM products a,cart b WHERE a.product_id=b.p_id AND b.user_id='$_SESSION[uid]'";
	}else{
		//When user is not logged in this query will execute
		$sql = "SELECT a.product_id,a.product_title,a.product_price,a.product_image,b.id,b.qty FROM products a,cart b WHERE a.product_id=b.p_id AND b.ip_add='$ip_add' AND b.user_id < 0";
	}
	$query = mysqli_query($con,$sql);
	if (isset($_POST["getCartItem"])) {
		//display cart item in dropdown menu
		if (mysqli_num_rows($query) > 0) {
			$n=0;
			while ($row=mysqli_fetch_array($query)) {
				$n++;
				$product_id = $row["product_id"];
				$product_title = $row["product_title"];
				$product_price = $row["product_price"];
				$product_image = $row["product_image"];
				$cart_item_id = $row["id"];
				$qty = $row["qty"];
				echo '
					<div class="row">
						<div class="col-md-3">'.$n.'</div>
						<div class="col-md-3"><img class="img-responsive" src="product_images/'.$product_image.'" /></div>
						<div class="col-md-3">'.$product_title.'</div>
						<div class="col-md-3">'.CURRENCY.''.$product_price.'</div>
					</div>';
				
			}
			?>
				<a style="float:right;" href="cart.php" class="btn btn-warning">Edit&nbsp;&nbsp;<span class="glyphicon glyphicon-edit"></span></a>
			<?php
			exit();
		}
	}
	if (isset($_POST["checkOutDetails"])) {
		if (mysqli_num_rows($query) > 0) {
			//display user cart item with "Ready to checkout" button if user is not login
			echo "<form method='post' action='login_form.php'>";
				$n=0;
				while ($row=mysqli_fetch_array($query)) {
					$n++;
					$product_id = $row["product_id"];
					$product_title = $row["product_title"];
					$product_price = $row["product_price"];
					$product_image = $row["product_image"];
					$cart_item_id = $row["id"];
					$qty = $row["qty"];

						echo
						'<article class="cart-line">
								<input type="hidden" name="product_id[]" value="'.$product_id.'"/>
								<input type="hidden" name="" value="'.$cart_item_id.'"/>
								<div class="cart-item-product"><img src="product_images/'.rawurlencode($product_image).'" alt="'.htmlspecialchars($product_title, ENT_QUOTES, 'UTF-8').'"><span><small>SAEED STORE FIND</small><strong>'.htmlspecialchars($product_title, ENT_QUOTES, 'UTF-8').'</strong><span class="cart-item-price">'.CURRENCY.' '.number_format((float)$product_price, 2).'</span></span></div>
								<div class="cart-quantity"><label class="sr-only" for="qty-'.$cart_item_id.'">Quantity</label><input id="qty-'.$cart_item_id.'" type="number" class="form-control qty" value="'.$qty.'" min="1" step="1" inputmode="numeric"></div>
								<div class="cart-line-price"><span class="currency-value"><span>'.CURRENCY.'</span><input type="number" class="form-control price" value="'.$product_price.'" readonly aria-label="Unit price"></span></div>
								<div class="cart-line-total"><span class="currency-value"><span>'.CURRENCY.'</span><input type="number" class="form-control total" value="'.$product_price.'" readonly aria-label="Line subtotal"></span></div>
								<div class="cart-line-actions"><div class="action-buttons"><button type="button" remove_id="'.$product_id.'" class="cart-icon-button remove" aria-label="Remove '.htmlspecialchars($product_title, ENT_QUOTES, 'UTF-8').'">×</button><button type="button" update_id="'.$product_id.'" class="cart-icon-button update" aria-label="Update quantity">✓</button></div></div>
							</article>';
				}
				
				echo '<div class="cart-summary"><div class="cart-summary-copy"><small>ESTIMATED TOTAL</small><strong class="net_total"></strong><span>Shipping and any applicable taxes are confirmed at checkout.</span></div>';
				if (!isset($_SESSION["uid"])) {
					echo '<button type="submit" name="login_user_with_product" class="button button-primary checkout-button">Continue to checkout <span aria-hidden="true">→</span></button></div></form>';
					
				}else if(isset($_SESSION["uid"])){
					//Paypal checkout form
					echo '
						</div></form>
						<form action="https://www.sandbox.paypal.com/cgi-bin/webscr" method="post">
							<input type="hidden" name="cmd" value="_cart">
							<input type="hidden" name="business" value="shoppingcart@saeedstore.com">
							<input type="hidden" name="upload" value="1">';
							  
							$x=0;
							$sql = "SELECT a.product_id,a.product_title,a.product_price,a.product_image,b.id,b.qty FROM products a,cart b WHERE a.product_id=b.p_id AND b.user_id='$_SESSION[uid]'";
							$query = mysqli_query($con,$sql);
							while($row=mysqli_fetch_array($query)){
								$x++;
								echo  	
									'<input type="hidden" name="item_name_'.$x.'" value="'.$row["product_title"].'">
								  	 <input type="hidden" name="item_number_'.$x.'" value="'.$x.'">
								     <input type="hidden" name="amount_'.$x.'" value="'.$row["product_price"].'">
								     <input type="hidden" name="quantity_'.$x.'" value="'.$row["qty"].'">';
								}
							  
							echo   
								'<input type="hidden" name="return" value="http://localhost/project1/payment_success.php"/>
					                <input type="hidden" name="notify_url" value="http://localhost/SaeedStore/payment_success.php">
									<input type="hidden" name="cancel_return" value="http://localhost/SaeedStore/cancel.php"/>
									<input type="hidden" name="currency_code" value="USD"/>
									<input type="hidden" name="custom" value="'.$_SESSION["uid"].'"/>
									<button type="submit" name="submit" class="button button-primary checkout-button">Continue to PayPal sandbox <span aria-hidden="true">→</span></button>
								</form>';
				}
			}
	}
	
	
}

//Remove Item From cart
if (isset($_POST["removeItemFromCart"])) {
	$remove_id = (int)($_POST["rid"] ?? 0);
	if (isset($_SESSION["uid"])) {
		$sql = "DELETE FROM cart WHERE p_id = '$remove_id' AND user_id = '$_SESSION[uid]'";
	}else{
		$sql = "DELETE FROM cart WHERE p_id = '$remove_id' AND ip_add = '$ip_add'";
	}
	if(mysqli_query($con,$sql)){
		echo "<div class='alert alert-danger'>
						<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
						<b>Product is removed from cart</b>
				</div>";
		exit();
	}
}


//Update Item From cart
if (isset($_POST["updateCartItem"])) {
	$update_id = (int)($_POST["update_id"] ?? 0);
	$qty = max(1, min(99, (int)($_POST["qty"] ?? 1)));
	if (isset($_SESSION["uid"])) {
		$sql = "UPDATE cart SET qty='$qty' WHERE p_id = '$update_id' AND user_id = '$_SESSION[uid]'";
	}else{
		$sql = "UPDATE cart SET qty='$qty' WHERE p_id = '$update_id' AND ip_add = '$ip_add'";
	}
	if(mysqli_query($con,$sql)){
		echo "<div class='alert alert-info'>
						<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
						<b>Product is updated</b>
				</div>";
		exit();
	}
}




?>






