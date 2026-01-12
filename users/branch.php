<?php include 'header.php'; ?>
	<?php include 'top_nav.php'; ?>
	<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      	<div class="overlay"></div>
  		<div class="container">
        	<div class="row no-gutters slider-text align-items-end justify-content-center">
          		<div class="col-md-9 ftco-animate mb-5 text-center">
          			<p class="breadcrumbs mb-0"><span class="mr-2"><a href="home.php">Home <i class="fa fa-chevron-right"></i></a></span></p>
            		<h2 class="mb-0 bread">Branches</h2>
          		</div>
        	</div>
  		</div>
    </section>

    <section class="ftco-section">
	     <div class="container">
	        <div class="row d-flex">
	        	<?php
	        		$query = mysqli_query($conn,"SELECT * FROM tbl_branch WHERE status='Active'");
	        		while($row=mysqli_fetch_array($query)){
	        	?>
		        <div class="col-lg-6 d-flex align-items-stretch ftco-animate">
		          	<div class="blog-entry d-md-flex">
		          		<a href="singleBranch.php?id=<?php echo $row[0]; ?>" class="block-20 img" style="background-image: url('../branchImages/<?php echo $row['branch_image']; ?>');"></a>
			            <div class="text p-4 bg-light">
			              	<div class="meta">
			              		<!-- <p><span class="fa fa-calendar"></span> 23 April 2020</p> -->
			              	</div>
			                <h3 class="heading mb-3"><a href="singleBranch.php?id=<?php echo $row[0]; ?>"><?php echo $row['branch_name']; ?></a></h3>
			                <p><?php echo $row['branch_street']; ?>, <?php echo getBarangay($row['barangay_id']); ?>, <?php echo getCity($row['city_id']); ?></p>
			                <a href="singleBranch.php?id=<?php echo $row[0]; ?>" class="btn-custom">View Branch <span class="fa fa-long-arrow-right"></span></a>
			            </div>
		            </div>
		        </div>
		    	<?php } ?>
	        </div>
	     </div>
    </section>	

	<?php include 'footer.php'; ?>
	<?php include 'script.php'; ?>

</body>
</html>