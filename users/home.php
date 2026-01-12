<?php include 'header.php'; ?>
	<?php include 'top_nav.php'; ?>
	<div class="hero-wrap" style="background-image: url('images/bg_2.jpg');" data-stellar-background-ratio="0.5">
		<div class="overlay"></div>
		<div class="container">
			<div class="row no-gutters slider-text align-items-center justify-content-center">
				<div class="col-md-8 ftco-animate d-flex align-items-end">
					<div class="text w-100 text-center">
						<h1 class="mb-4">Good <span>Drink</span> for Good <span>Moments</span>.</h1>
						<p><a href="branch.php" class="btn btn-primary py-2 px-4">Shop Now</a> <!-- <a href="#" class="btn btn-white btn-outline-white py-2 px-4">Read more</a> --></p>
					</div>
				</div>
			</div>
		</div>
    </div>

    <section class="ftco-section ftco-no-pb">
		<div class="container">
			<div class="row">
				<?php

					$get_category = mysqli_query($conn,"SELECT * FROM tbl_category WHERE status='Active'");
					while($row=mysqli_fetch_array($get_category)){

				?>
				<div class="col-lg-2 col-md-4 ">
					<div class="sort w-100 text-center ftco-animate">
						<div class="img" style="background-image: url(../categoryImages/<?php echo $row['category_image']; ?>);"></div>
						<h3><?php echo $row['category_name']; ?></h3>
					</div>
				</div>
				<?php } ?>
			</div>
		</div>
	</section>

	<section class="ftco-section">
		<div class="container">
			<div class="row justify-content-center pb-5">
				<div class="col-md-7 heading-section text-center ftco-animate">
					<span class="subheading">Our Delightful offerings</span>
					<h2>View Our Branches</h2>
				</div>
			</div>
			<div class="row">
				<?php
					$get_branch = mysqli_query($conn,"SELECT * FROM tbl_branch WHERE status='Active'");
					while($row=mysqli_fetch_array($get_branch)){

				?>
				<div class="col-md-3 d-flex">
					<div class="product ftco-animate">
						<div class="img d-flex align-items-center justify-content-center" style="background-image: url(../branchImages/<?php echo $row['branch_image']; ?>);">
							<div class="desc">
								<p class="meta-prod d-flex">
								<!-- <a href="#" class="d-flex align-items-center justify-content-center"><span class="flaticon-shopping-bag"></span></a>
								<a href="#" class="d-flex align-items-center justify-content-center"><span class="flaticon-heart"></span></a> -->
								<a href="singleBranch.php" class="d-flex align-items-center justify-content-center"><span class="flaticon-visibility"></span></a>
								</p>
							</div>
						</div>
						<div class="text text-center">
							<!-- <span class="sale">Sale</span> -->
							<!-- <span class="category"></span> -->
							<h2><?php echo $row['branch_name']; ?></h2>
							<p class="mb-0"><span class="price"><?php echo $row['branch_street']; ?>, <?php echo getBarangay($row['barangay_id']); ?>, <?php echo getCity($row['city_id']); ?></span></p>
						</div>
					</div>
				</div>
				<?php } ?>
			</div>
			<div class="row justify-content-center">
				<div class="col-md-4">
				<a href="branch.php" class="btn btn-primary d-block">View All Products <span class="fa fa-long-arrow-right"></span></a>
				</div>
			</div>
		</div>
	</section>

	<?php include 'footer.php'; ?>
	<?php include 'script.php'; ?>

</body>
</html>