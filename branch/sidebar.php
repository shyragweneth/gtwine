<nav class="side-navbar">
  <div class="side-navbar-wrapper">
    <!-- Sidebar Header    -->
    <div class="sidenav-header d-flex align-items-center justify-content-center">
      <!-- User Info-->
      <div class="sidenav-header-inner text-center">
        <h3 class="h5">GT WINE</h3><span><?php echo getBranchUser($_SESSION['unique']); ?></span>
      </div>
      <!-- Small Brand information, appears on minimized sidebar-->
      <div class="sidenav-header-logo"><a href="index.html" class="brand-small text-center"> <strong>G</strong><strong class="text-primary">T</strong></a></div>
    </div>
    <!-- Sidebar Navigation Menus-->
    <div class="main-menu">
      <h5 class="sidenav-heading">Dashboard</h5>
      <ul id="side-main-menu" class="side-menu list-unstyled">                  
        <li><a href="home.php"> <i class="icon-home"></i>Dashboard</a></li>
        <!-- <li><a href="#"> <i class="fa fa-shopping-cart"></i>Cashiering</a></li> -->
        <li><a href="reservation.php"> <i class="fa fa-shopping-cart"></i>Reservations</a></li>
        <li><a href="inventory.php"> <i class="icon-padnote"></i>Inventory</a></li>
        <li><a href="sales.php"> <i class="icon-bill"></i>Sales</a></li>
        <li><a href="request.php"> <i class="fa fa-exclamation-triangle"></i>Stock Request</a></li>
        <li><a href="users.php"> <i class="fa fa-users"></i>Users</a></li>         
      </ul>
    </div>
  </div>
</nav>