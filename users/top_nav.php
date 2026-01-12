<div class="wrap">
	<div class="container">
		<div class="row">
			<div class="col-md-6 d-flex align-items-center">
				<p class="mb-0 phone pl-md-2">
					<a href="#" class="mr-2"><span class="fa fa-phone mr-1"></span> +00 1234 567</a> 
					<a href="#"><span class="fa fa-paper-plane mr-1"></span> youremail@email.com</a>
				</p>
			</div>
			<div class="col-md-6 d-flex justify-content-md-end">
				<div class="reg">
					<p class="mb-0">
						<a href="logout.php">Log Out</a>
					</p>
				</div>
			</div>
		</div>
	</div>
</div>

<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
    <div class="container">
		<a class="navbar-brand" href="home.php">GT <span>Wine</span></a>

		<!-- CART -->
		<div class="order-lg-last btn-group">
			<a href="#" class="btn-cart dropdown-toggle dropdown-toggle-split"
			   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<span class="flaticon-shopping-bag"></span>
				<?php
					$customer_id = $_SESSION['id'];
					$get_cart_count = mysqli_fetch_array(
						mysqli_query($conn,"SELECT COUNT(cart_id) 
						FROM tbl_cart 
						WHERE customer_id='$customer_id' 
						AND status='Cart'")
					);
				?>
				<div class="d-flex justify-content-center align-items-center">
					<small><?php echo $get_cart_count[0]; ?></small>
				</div>
			</a>

			<?php if($get_cart_count[0] > 0){ ?>
				<div class="dropdown-menu dropdown-menu-right">
					<?php
						$get_cart = mysqli_query($conn,"SELECT * FROM tbl_cart 
							WHERE customer_id='$customer_id' 
							AND status='Cart'");
						while($cart=mysqli_fetch_array($get_cart)){
							$product_id = $cart['product_id'];
							$get_product = mysqli_fetch_array(
								mysqli_query($conn,"SELECT * FROM tbl_product 
								WHERE product_id='$product_id'")
							);
					?>
						<div class="dropdown-item d-flex align-items-start">
							<div class="img"
								 style="background-image: url(../productImages/<?php 
								 echo $get_product['product_image']; ?>);">
							</div>
							<div class="text pl-3">
								<h4><?php echo $get_product['product_name']; ?></h4>
								<p class="mb-0">
									<span class="price">₱<?php 
									echo number_format($get_product['product_price'],2); ?></span>
									<span class="quantity ml-3">
										Qty: <?php echo $cart['quantity']; ?>
									</span>
								</p>
							</div>
						</div>
					<?php } ?>

					<a class="dropdown-item text-center btn-link d-block w-100" href="cart.php">
						View Cart
					</a>

					<a class="dropdown-item text-center btn-link d-block w-100" href="track_order.php">
						Track Orders
					</a>
				</div>
			<?php } else { ?>
				<div class="dropdown-menu dropdown-menu-right">
					<a class="dropdown-item text-center btn-link d-block w-100" href="#">
						NO ITEMS
					</a>
					<a class="dropdown-item text-center btn-link d-block w-100" href="track_order.php">
						My Orders
					</a>
				</div>
			<?php } ?>
		</div>

		<button class="navbar-toggler" type="button" data-toggle="collapse"
				data-target="#ftco-nav" aria-controls="ftco-nav"
				aria-expanded="false" aria-label="Toggle navigation">
			<span class="oi oi-menu"></span> Menu
		</button>

		<!-- MAIN NAV -->
		<div class="collapse navbar-collapse" id="ftco-nav">
			<ul class="navbar-nav ml-auto">

				<li class="nav-item">
					<a href="home.php" class="nav-link">Home</a>
				</li>

				<li class="nav-item">
					<a href="branch.php" class="nav-link">Branches</a>
				</li>

				<li class="nav-item">
					<a href="category.php" class="nav-link">Categories</a>
				</li>

				<!-- ✅ ORDER TRACKING -->
				<li class="nav-item">
					<a href="track_order.php" class="nav-link">My Orders</a>
				</li>

				<li class="nav-item">
					<a href="contact.html" class="nav-link">Contact</a>
				</li>

			</ul>
		</div>
    </div>
</nav>
<!-- END nav -->
