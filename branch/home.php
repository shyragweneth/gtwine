<?php include 'header.php'; ?>
<body>
	<?php include 'sidebar.php'; ?>
	<div class="page">
		<?php include 'top_nav.php'; ?>
		<div class="breadcrumb-holder">
	        <div class="container-fluid">
	          	<ul class="breadcrumb">
	            	<li class="breadcrumb-item"><a href="home.php">Home</a></li>
	          	</ul>
	        </div>
	    </div>
	    <section>
	        <div class="container-fluid">
		        <!-- Page Header-->
		        <header> 
		        	<h1 class="h3 display">Dashboard</h1>
		        </header>
	        </div>
	        <section class="dashboard-counts section-padding">
		        <div class="container-fluid">
					<div class="row">
					<!-- Count item widget-->

						<?php
							include 'dbcon.php';

							$branch_id = $_SESSION['branch'];
							$count_users = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(branchUser_id) FROM tbl_branchuser WHERE branch_id='$branch_id' AND status='Active'"));
							$count_stockin = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(request_id) FROM tbl_stockrequest WHERE branch_id='$branch_id' AND status='Pending'"));
							$count_sales = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total) FROM tbl_paymenthead WHERE branch_id='$branch_id' AND (status='Sales' OR status='Paid')"));
							$count_inventory = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(branchInventory_quantity) FROM tbl_branchinventory WHERE branch_id='$branch_id'"));
						?>


						<div class="col-xl-3 col-md-4 col-6">
						  <div class="wrapper count-title d-flex">
						    <div class="icon"><i class="icon-padnote"></i></div>
						    <div class="name"><strong class="text-uppercase">Total Liquor</strong><span></span>
						      <div class="count-number"><?php echo $count_inventory[0]; ?></div>
						    </div>
						  </div>
						</div>

						<div class="col-xl-3 col-md-4 col-6">
						  <div class="wrapper count-title d-flex">
						    <div class="icon"><i class="icon-bill"></i></div>
						    <div class="name"><strong class="text-uppercase">Sales</strong><span></span>
						      <div class="count-number"><?php echo number_format($count_sales[0], 2); ?></div>
						    </div>
						  </div>
						</div>

						<div class="col-xl-3 col-md-4 col-6">
						  <div class="wrapper count-title d-flex">
						    <div class="icon"><i class="fa fa-cubes"></i></div>
						    <div class="name"><strong class="text-uppercase">Stock-in Request</strong><span></span>
						      <div class="count-number"><?php echo $count_stockin[0]; ?></div>
						    </div>
						  </div>
						</div>

						<div class="col-xl-3 col-md-4 col-6">
						  <div class="wrapper count-title d-flex">
						    <div class="icon"><i class="fa fa-users"></i></div>
						    <div class="name"><strong class="text-uppercase">Users</strong><span></span>
						      <div class="count-number"><?php echo $count_users[0]; ?></div>
						    </div>
						  </div>
						</div>
					</div>
				</div>
			</section>
	    </section>
	    <?php include 'footer.php'; ?>
	</div>
	<?php include 'script.php'; ?>
</body>
</html>
