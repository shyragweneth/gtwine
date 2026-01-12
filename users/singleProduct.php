<?php include 'header.php'; ?>
	<?php include 'top_nav.php'; ?>
	<?php
		$branch_id = $_GET['b_id'];
		$product_id = $_GET['p_id'];
		$get_branch = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM tbl_branch WHERE branch_id='$branch_id'"));

		$get_product = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM tbl_product WHERE product_id='$product_id'"));
		$category_id = $get_product['category_id'];

		$get_category = mysqli_fetch_array(mysqli_query($conn,"SELECT category_name FROM tbl_category WHERE category_id='$category_id'"));

		$check_inventory = mysqli_fetch_array(mysqli_query($conn,"SELECT branchInventory_quantity FROM tbl_branchinventory WHERE branch_id='$branch_id' AND product_id='$product_id'"));
	?>
	<input type="hidden" name="b_id" id="b_id" value="<?php echo $branch_id; ?>">
	<input type="hidden" name="p_id" id="p_id" value="<?php echo $product_id; ?>">
	<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      	<div class="overlay"></div>
  		<div class="container">
        	<div class="row no-gutters slider-text align-items-end justify-content-center">
          		<div class="col-md-9 ftco-animate mb-5 text-center">
          			<p class="breadcrumbs mb-0"><span class="mr-2"><a href="home.php">Home <i class="fa fa-chevron-right"></i></a></span> <span><a href="singleBranch.php?id=<?php echo $branch_id; ?>"><?php echo $get_branch['branch_name']; ?> <i class="fa fa-chevron-right"></i></a></span> <span>Products Single <i class="fa fa-chevron-right"></i></span></p>
            		<h2 class="mb-0 bread"><?php echo $get_product['product_name']; ?></h2>
          		</div>
        	</div>
  		</div>
    </section>

    <section class="ftco-section">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 mb-5 ftco-animate">
					<a href="../productImages/<?php echo $get_product['product_image'];?>" class="image-popup prod-img-bg"><img src="../productImages/<?php echo $get_product['product_image'];?>" class="img-fluid" alt="Colorlib Template"></a>
				</div>
				<div class="col-lg-6 product-details pl-md-5 ftco-animate">
					<h3><?php echo $get_product['product_name']; ?></h3>
					<span class="category"><?php echo $get_category[0]; ?></span> / <span class="category"><?php echo $get_product['product_measure']; ?> ml</span>
					<p class="price"><span>₱<?php echo number_format($get_product['product_price'], 2); ?></span></p>
					<p><?php echo $get_product['product_desc']; ?></p>
					<div class="row mt-4">
						<?php
							if($check_inventory[0] == 0){
						?>
						<p style="color: #000;">Out of Stock</p>
						<?php }else{ ?>
						<div class="input-group col-md-6 d-flex mb-3">
							<span class="input-group-btn mr-2">
								<button type="button" class="quantity-left-minus btn"  data-type="minus" data-field="" onclick="minus()">
								<i class="fa fa-minus"></i>
								</button>
							</span>
							<input type="text" id="quantity" name="quantity" class="quantity form-control input-number" value="1" min="1" max="<?php echo $check_inventory[0]; ?>">
							<span class="input-group-btn ml-2">
								<button type="button" class="quantity-right-plus btn" data-type="plus" data-field="" onclick="plus(<?php echo $branch_id; ?>,<?php echo $product_id; ?>)">
								<i class="fa fa-plus"></i>
								</button>
							</span>
						</div>
						<div class="w-100"></div>
						<div class="col-md-12">
							<p style="color: #000;"><?php echo $check_inventory[0]; ?> bottles available</p>
							<p><a class="btn btn-primary py-3 px-5 mr-2" onclick="addToCart()">Add to Cart</a></p>
						</div>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php include 'footer.php'; ?>
	<?php include 'script.php'; ?>

<script type="text/javascript">
	
$(document).ready( function(){

});

function minus(){
	var quantity = $('#quantity').val();
	$.post('ajax/minus.php',{quantity:quantity},function(data){
		$('#quantity').val(data);
	});
}

function plus(){
	var b_id = $('#b_id').val();
	var p_id = $('#p_id').val();
	var quantity = $('#quantity').val();
	$.post('ajax/plus.php',{quantity:quantity,b_id:b_id,p_id:p_id},function(data){
		$('#quantity').val(data);
	});
}

function addToCart(){
	var customer_id = $('#customer_id').val();
	var branch_id = $('#b_id').val();
	var product_id = $('#p_id').val();
	var quantity = $('#quantity').val();
	if(quantity == ''){
		alert('Please Enter Quantity!');
	}else{
		$.post('ajax/addToCart.php',
			{
				customer_id:customer_id,
				branch_id:branch_id,
				product_id:product_id,
				quantity:quantity
			},function(data){
				if(data == 2){
					alert('There is Already in Your Cart in Different Branch!');
					document.location='home.php';
				}else if(data == 1){
					alert('Product Added To Cart Successfully!');
					document.location='singleBranch.php?id='+branch_id+'';
				}else{
					alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
					document.location='home.php';
				}
		});
	}
}




</script>

</body>
</html>