<?php include 'header.php'; ?>
	<?php include 'top_nav.php'; ?>
	<?php
		$branch_id = $_GET['id'];
		$get_branch = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM tbl_branch WHERE branch_id='$branch_id'"));
	?>
	<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      	<div class="overlay"></div>
  		<div class="container">
        	<div class="row no-gutters slider-text align-items-end justify-content-center">
          		<div class="col-md-9 ftco-animate mb-5 text-center">
          			<p class="breadcrumbs mb-0"><span class="mr-2"><a href="home.php">Home <i class="fa fa-chevron-right"></i></a></span> <span>Products <i class="fa fa-chevron-right"></i></span></p>

            		<h2 class="mb-0 bread"><?php echo $get_branch['branch_name']; ?></h2>
          		</div>
        	</div>
  		</div>
    </section>

    <section class="ftco-section">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="row products">
						<?php
							$get_products = mysqli_query($conn,"SELECT * FROM tbl_product WHERE status='Active'");
							while($data=mysqli_fetch_array($get_products)){

								$product = $data['product_id'];
								$category = $data['category_id'];
						?>
						<div class="col-md-4 d-flex">
							<div class="product ftco-animate">
								<div class="img d-flex align-items-center justify-content-center" style="background-image: url(../productImages/<?php echo $data['product_image']; ?>);">
									<div class="desc">
										<p class="meta-prod d-flex">
											<a href="singleProduct.php?b_id=<?php echo $branch_id; ?>&p_id=<?php echo $product; ?>" class="d-flex align-items-center justify-content-center"><span class="flaticon-visibility"></span></a>
										</p>
									</div>
								</div>
								<div class="text text-center">
									<?php
										$get_category = mysqli_fetch_array(mysqli_query($conn,"SELECT category_name FROM tbl_category WHERE category_id='$category'"));
									?>
									<span class="category"><?php echo $get_category[0]; ?></span>
									<h2><?php echo $data['product_name']; ?></h2>
									<span class="price">₱<?php echo number_format($data['product_price'], 2); ?></span>
									<p><?php echo $data['product_measure']; ?> ml.</p>
									<?php
										$check_inventory = mysqli_fetch_array(mysqli_query($conn,"SELECT branchInventory_quantity FROM tbl_branchinventory WHERE branch_id='$branch_id' AND product_id='$product'"));

										if($check_inventory[0] == 0){
									?>
									<p style="color: #000;">Out of Stock</p>
									<?php }else{ ?>
									<p style="color: #000;"><?php echo $check_inventory[0]; ?> Bottles Left</p>
									<?php } ?>
								</div>
							</div>
						</div>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php include 'footer.php'; ?>
	<?php include 'script.php'; ?>

</body>
</html>