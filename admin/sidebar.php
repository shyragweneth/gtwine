<nav class="side-navbar">
  <div class="side-navbar-wrapper">
    <!-- Sidebar Header    -->
    <div class="sidenav-header d-flex align-items-center justify-content-center">
      <!-- User Info-->
      <div class="sidenav-header-inner text-center">
        <h3 class="h5">GT WINE</h3><span><?php echo getAdmin($conn, $_SESSION['unique']); ?></span>
      </div>
      <!-- Small Brand information, appears on minimized sidebar-->
      <div class="sidenav-header-logo"><a href="index.html" class="brand-small text-center"> <strong>G</strong><strong class="text-primary">T</strong></a></div>
    </div>
    <!-- Sidebar Navigation Menus-->
    <div class="main-menu">
      <h5 class="sidenav-heading">Dashboard</h5>
      <ul id="side-main-menu" class="side-menu list-unstyled">                  
        <li><a href="home.php"> <i class="icon-home"></i>Dashboard</a></li>
        <li><a href="#masterDataDropDown" aria-expanded="false" data-toggle="collapse"> <i class="fa fa-folder-open"></i>Master Data</a>
          <ul id="masterDataDropDown" class="collapse list-unstyled ">
            <li><a href="city.php">City</a></li>
            <li><a href="barangay.php">Barangay</a></li>
            <li><a href="category.php">Category</a></li>
            <li><a href="product.php">Product</a></li>
            <!-- <li><a href="company.php">Company</a></li> -->
            <li><a href="branch.php">Branch</a></li>
            <li><a href="supplier.php">Supplier</a></li>
          </ul>
        </li>
        <li><a href="#branchesDropDown" aria-expanded="false" data-toggle="collapse"> <i class="icon-list"></i>Branches</a>
          <ul id="branchesDropDown" class="collapse list-unstyled ">
            <?php
              include 'dbcon.php';
              $get_branches = mysqli_query($conn,"SELECT * FROM tbl_branch WHERE status='Active' ORDER BY date_added DESC");
              while($branch = mysqli_fetch_array($get_branches)){
            ?>
            <li><a href="branches.php?id=<?php echo $branch['branch_id']; ?>"><?php echo $branch['branch_name']; ?></a></li>
            <?php } ?>
          </ul>
        </li>
        <li><a href="inventory.php"> <i class="icon-padnote"></i>Inventory</a></li>
        <li><a href="sales.php"> <i class="icon-bill"></i>Sales</a></li>
        <li><a href="stockin.php"> <i class="fa fa-cubes"></i>Stock In</a></li>
        <?php
          include 'dbcon.php';

          $count_request = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(request_id) FROM tbl_stockrequest WHERE status='Pending'"));

          if($count_request[0] > 0){
        ?>
        <li><a href="request.php"> <i class="fa fa-exclamation-triangle"></i>Stock Request <div class="badge badge-danger"><?php echo $count_request[0];?> Request</div></a></li>
        <?php }else{ ?>
        <li><a href="request.php"> <i class="fa fa-exclamation-triangle"></i>Stock Request </a></li>
        <?php } ?>
        <li><a href="#usersDrop" aria-expanded="false" data-toggle="collapse"> <i class="fa fa-users"></i>Users</a>
          <ul id="usersDrop" class="collapse list-unstyled ">
            <li><a href="admins.php">Administrator</a></li>
            <li><a href="branchUsers.php">Branch Users</a></li>
            <li><a href="customers.php">Customers</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>