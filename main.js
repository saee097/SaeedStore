$(document).ready(function(){
	cat();
	brand();
	product();
	//cat() is a funtion fetching category record from database whenever page is load
	function cat(){
		$.ajax({
			url	:	"action.php",
			method:	"POST",
			data	:	{category:1},
			success	:	function(data){
				$("#get_category").html(data);
				
			}
		})
	}
	//brand() is a funtion fetching brand record from database whenever page is load
	function brand(){
		$.ajax({
			url	:	"action.php",
			method:	"POST",
			data	:	{brand:1},
			success	:	function(data){
				$("#get_brand").html(data);
			}
		})
	}
	//product() is a funtion fetching product record from database whenever page is load
		function product(){
		$.ajax({
			url	:	"action.php",
			method:	"POST",
			data	:	{getProduct:1},
			success	:	function(data){
				$("#get_product").html(data);
			}
		})
	}
	/*	when page is load successfully then there is a list of categories when user click on category we will get category id and 
		according to id we will show products
	*/
	$("body").delegate(".category","click",function(event){
		event.preventDefault();
		$(".filter-list a.active").removeClass("active");
		$(this).addClass("active");
		$("#products-title").text($(this).text());
		$("#get_product").html("<div class='loading-state'><span class='loading-spinner'></span><span>Finding your favourites…</span></div>");
		var cid = $(this).attr('cid');
		
			$.ajax({
			url		:	"action.php",
			method	:	"POST",
			data	:	{get_seleted_Category:1,cat_id:cid},
			success	:	function(data){
				$("#get_product").html(data);
				if($("body").width() < 480){
					$("body").scrollTop(683);
				}
			}
		})
	
	})

	/*	when page is load successfully then there is a list of brands when user click on brand we will get brand id and 
		according to brand id we will show products
	*/
	$("body").delegate(".selectBrand","click",function(event){
		event.preventDefault();
		$(".filter-list a.active").removeClass("active");
		$(this).addClass("active");
		$("#products-title").text($(this).text());
		$("#get_product").html("<div class='loading-state'><span class='loading-spinner'></span><span>Finding your favourites…</span></div>");
		var bid = $(this).attr('bid');
		
			$.ajax({
			url		:	"action.php",
			method	:	"POST",
			data	:	{selectBrand:1,brand_id:bid},
			success	:	function(data){
				$("#get_product").html(data);
				if($("body").width() < 480){
					$("body").scrollTop(683);
				}
			}
		})
	
	})
	/*
		At the top of page there is a search box with search button when user put name of product then we will take the user 
		given string and with the help of sql query we will match user given string to our database keywords column then matched product 
		we will show 
	*/
	function searchProducts(){
		var keyword = $.trim($("#search").val());
		if(keyword !== ""){
			$(".filter-list a.active").removeClass("active");
			$("#products-title").text("Search results");
			$("#get_product").html("<div class='loading-state'><span class='loading-spinner'></span><span>Searching the collection…</span></div>");
			$.ajax({
			url		:	"action.php",
			method	:	"POST",
			data	:	{search:1,keyword:keyword},
			success	:	function(data){ 
				$("#get_product").html(data);
				if($("body").width() < 480){
					$("body").scrollTop(683);
				}
			}
		})
		}
	}
	$("#search_btn").on("click", function(event){
		event.preventDefault();
		searchProducts();
	})
	$(".search-form").on("submit", function(event){
		event.preventDefault();
		searchProducts();
	})
	//end


	/*
		Here #login is login form id and this form is available in index.php page
		from here input data is sent to login.php page
		if you get login_success string from login.php page means user is logged in successfully and window.location is 
		used to redirect user from home page to profile.php page
	*/
	$("#login").on("submit",function(event){
		event.preventDefault();
		var $form = $(this), $button = $form.find(".auth-submit"), $message = $("#e_msg");
		$message.empty().removeClass("is-visible");
		if (!$form[0].checkValidity()) { $form[0].reportValidity(); return; }
		$button.prop("disabled", true).attr("aria-busy", "true").find(".button-label").text("Signing in...");
		$(".overlay").attr("aria-hidden", "false").show();
		$.ajax({url:"login.php",method:"POST",data:$form.serialize(),timeout:15000})
		.done(function(data){
			data = $.trim(data);
			if(data === "login_success"){ window.location.href = "profile.php"; }
			else if(data === "cart_login"){ window.location.href = "cart.php"; }
			else { $message.html(data).addClass("is-visible").trigger("focus"); }
		})
		.fail(function(){ $message.html('<div class="alert alert-danger" role="alert">We could not sign you in right now. Check your connection and try again.</div>').addClass("is-visible").trigger("focus"); })
		.always(function(){ $(".overlay").attr("aria-hidden", "true").hide(); $button.prop("disabled", false).removeAttr("aria-busy").find(".button-label").text("Sign in"); });
	})
	//end

	//Get User Information before checkout
	$("#signup_form").on("submit",function(event){
		event.preventDefault();
		var $form = $(this), $button = $form.find(".auth-submit"), $message = $("#signup_msg");
		$message.empty().removeClass("is-visible");
		if (!$form[0].checkValidity()) { $form[0].reportValidity(); return; }
		if ($("#password").val() !== $("#repassword").val()) { $("#repassword").get(0).setCustomValidity("Passwords do not match."); $("#repassword").get(0).reportValidity(); return; }
		$button.prop("disabled", true).attr("aria-busy", "true").find(".button-label").text("Creating account...");
		$(".overlay").attr("aria-hidden", "false").show();
		$.ajax({url:"register.php",method:"POST",data:$form.serialize(),timeout:20000})
		.done(function(data){
			data = $.trim(data);
			if (data === "register_success") { window.location.href = "cart.php"; }
			else { $message.html(data).addClass("is-visible").trigger("focus"); }
		})
		.fail(function(){ $message.html('<div class="alert alert-danger" role="alert">We could not create your account right now. Check your connection and try again.</div>').addClass("is-visible").trigger("focus"); })
		.always(function(){ $(".overlay").attr("aria-hidden", "true").hide(); $button.prop("disabled", false).removeAttr("aria-busy").find(".button-label").text("Create account"); });
	})
	$("[data-password-toggle]").on("click", function(){
		var $toggle = $(this), $input = $("#" + $toggle.attr("data-password-toggle")), reveal = $input.attr("type") === "password";
		$input.attr("type", reveal ? "text" : "password");
		$toggle.text(reveal ? "Hide" : "Show").attr("aria-label", (reveal ? "Hide " : "Show ") + ($input.attr("id") === "repassword" ? "confirm password" : "password")).attr("aria-pressed", reveal ? "true" : "false");
		$input.trigger("focus");
	});
	$("#repassword").on("input", function(){
		var $field = $(this), $hint = $("#password-match");
		$field.get(0).setCustomValidity("");
		if (!$field.val()) { $hint.text("").removeClass("is-match is-error"); return; }
		var matches = $field.val() === $("#password").val();
		$hint.text(matches ? "Passwords match." : "Passwords do not match.").toggleClass("is-match", matches).toggleClass("is-error", !matches);
		if (!matches) $field.get(0).setCustomValidity("Passwords do not match.");
	});
	$("#password").on("input", function(){
		if ($("#repassword").val()) $("#repassword").trigger("input");
		var value = $(this).val(), score = 0;
		if (value.length >= 12) score++;
		if (value.length >= 16) score++;
		if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++;
		if (/\d/.test(value) && /[^A-Za-z0-9]/.test(value)) score++;
		var labels = ["Password strength", "Needs more length", "Getting stronger", "Good", "Strong"];
		$("#password-strength-meter").css("width", (score * 25) + "%").attr("data-strength", score);
		$("#password-strength-label").text(value ? labels[score] : labels[0]);
	});
	//Get User Information before checkout end here

	//Add Product into Cart
	$("body").delegate(".add-to-cart","click",function(event){
		var pid = $(this).attr("pid");
		event.preventDefault();
		$(".overlay").show();
		$.ajax({
			url : "action.php",
			method : "POST",
			data : {addToCart:1,proId:pid},
			success : function(data){
				count_item();
				getCartItem();
				$('#product_msg').html(data);
				$('.overlay').hide();
			}
		})
	})
	//Add Product into Cart End Here
	//Count user cart items funtion
	count_item();
	function count_item(){
		$.ajax({
			url : "action.php",
			method : "POST",
			data : {count_item:1},
			success : function(data){
				$(".badge").html(data);
			}
		})
	}
	//Count user cart items funtion end

	//Fetch Cart item from Database to dropdown menu
	getCartItem();
	function getCartItem(){
		$.ajax({
			url : "action.php",
			method : "POST",
			data : {Common:1,getCartItem:1},
			success : function(data){
				$("#cart_product").html(data);
			}
		})
	}

	//Fetch Cart item from Database to dropdown menu

	/*
		Whenever user change qty we will immediate update their total amount by using keyup funtion
		but whenever user put something(such as ?''"",.()''etc) other than number then we will make qty=1
		if user put qty 0 or less than 0 then we will again make it 1 qty=1
		('.total').each() this is loop funtion repeat for class .total and in every repetation we will perform sum operation of class .total value 
		and then show the result into class .net_total
	*/
	$("body").delegate(".qty","input",function(event){
		event.preventDefault();
		var row = $(this).parent().parent();
		var price = row.find('.price').val();
		var qty = row.find('.qty').val();
		if (isNaN(qty) || qty === "") {
			qty = 1;
		};
		if (qty < 1) {
			qty = 1;
		};
		$(this).val(qty);
		var total = price * qty;
		row.find('.total').val(total);
		var net_total=0;
		$('.total').each(function(){
			net_total += ($(this).val()-0);
		})
		var currencyLabel = (typeof CURRENCY !== "undefined") ? CURRENCY : "€";
		$('.net_total').text(currencyLabel+" "+net_total.toFixed(2));

	})
	//Change Quantity end here 

	/*
		whenever user click on .remove class we will take product id of that row 
		and send it to action.php to perform product removal operation
	*/
	$("body").delegate(".remove","click",function(event){
		var remove = $(this).parent().parent().parent();
		var remove_id = remove.find(".remove").attr("remove_id");
		$.ajax({
			url	:	"action.php",
			method	:	"POST",
			data	:	{removeItemFromCart:1,rid:remove_id},
			success	:	function(data){
				$("#cart_msg").html(data);
				checkOutDetails();
				count_item();
				getCartItem();
			}
		})
	})
	/*
		whenever user click on .update class we will take product id of that row 
		and send it to action.php to perform product qty updation operation
	*/
	$("body").delegate(".update","click",function(event){
		var update = $(this).parent().parent().parent();
		var update_id = update.find(".update").attr("update_id");
		var qty = update.find(".qty").val();
		$.ajax({
			url	:	"action.php",
			method	:	"POST",
			data	:	{updateCartItem:1,update_id:update_id,qty:qty},
			success	:	function(data){
				$("#cart_msg").html(data);
				checkOutDetails();
					count_item();
					getCartItem();
			}
		})


	})
	checkOutDetails();
	net_total();
	/*
		checkOutDetails() function work for two purposes
		First it will enable php isset($_POST["Common"]) in action.php page and inside that
		there is two isset funtion which is isset($_POST["getCartItem"]) and another one is isset($_POST["checkOutDetials"])
		getCartItem is used to show the cart item into dropdown menu 
		checkOutDetails is used to show cart item into Cart.php page
	*/
	function checkOutDetails(){
	 $('.overlay').show();
		$.ajax({
			url : "action.php",
			method : "POST",
			data : {Common:1,checkOutDetails:1},
			success : function(data){
				$('.overlay').hide();
				$("#cart_checkout").html($.trim(data) ? data : '<div class="cart-empty"><span class="cart-empty-icon">&#9827;</span><strong>Your bag is taking a little breather</strong><p>Explore the collection and add something you love.</p><a class="button button-dark" href="index.php">Discover the collection <span aria-hidden="true">→</span></a></div>');
				net_total();
			},
			error : function(){
				$('.overlay').hide();
				$("#cart_checkout").html('<div class="product-empty"><strong>Your bag could not load</strong>Please refresh the page or try again shortly.</div>');
			}
		})
	}
	/*
		net_total function is used to calcuate total amount of cart item
	*/
	function net_total(){
		var net_total = 0;
		$('.qty').each(function(){
			var row = $(this).parent().parent();
			var price  = row.find('.price').val();
			var total = price * $(this).val()-0;
			row.find('.total').val(total);
		})
		$('.total').each(function(){
			net_total += ($(this).val()-0);
		})
		var currencyLabel = (typeof CURRENCY !== "undefined") ? CURRENCY : "€";
		$('.net_total').text(currencyLabel+" "+net_total.toFixed(2));
	}

	//remove product from cart

	page();
	function page(){
		$.ajax({
			url	:	"action.php",
			method	:	"POST",
			data	:	{page:1},
			success	:	function(data){
				$("#pageno").html(data);
			}
		})
	}
	$("body").delegate("#page","click",function(){
		var pn = $(this).attr("page");
		$.ajax({
			url	:	"action.php",
			method	:	"POST",
			data	:	{getProduct:1,setPage:1,pageNumber:pn},
			success	:	function(data){
				$("#get_product").html(data);
			}
		})
	})
})




















