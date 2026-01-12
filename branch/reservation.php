<?php include 'header.php'; ?>
<body>
	<?php include 'sidebar.php'; ?>
	<div class="page">
		<?php include 'top_nav.php'; ?>
		<div class="breadcrumb-holder">
	        <div class="container-fluid">
	          	<ul class="breadcrumb">
	            	<li class="breadcrumb-item"><a href="reservation.php">Reservations</a></li>
	          	</ul>
	        </div>
	    </div>
	    <section>
	        <div class="container-fluid">
		        <!-- Page Header-->
		        <header> 
		        	<h1 class="h3 display">Reservations <?php echo $_SESSION['branch']; ?></h1>
		        </header>
		        <div class="row">
		        	<div class="col-sm-12 card">
		        		<div class="card">
			        		<br>	
	                        <h6>Reservation Table</h6>
	                        <div class="table-responsive">
                            <table id="datatable" class="datatable table table-stripped ">
                                <thead>
                                    <tr>
                                        <th>Customer</th>
                                        <th>Transaction Code</th>
                                        <th>Cart Total</th>
                                        <th>Date Added</th>
                                        <th>Delivery Details</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                            </div>
	                    </div>
                    </div>
		        </div>
	        </div>
	    </section>
	    <?php include 'footer.php'; ?>
	</div>
	<?php include 'script.php'; ?>
<script type="text/javascript">
    
$(document).ready( function(){
    getDataBranchReservations();
});

function getDataBranchReservations(){
    var branch = $('#branch').val();
    $("#datatable").DataTable().destroy();
    $("#datatable").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataBranchReservations.php",
            "type":"POST",
            "dataSrc":"data",
            "data":{branch:branch}
        },
        "columns":[
            {
                "data" : "customer"
            },
            {
                "data" : "code"
            },
            {
                "data" : "total"
            },
            {
                "data" : "date_added"
            },
            {
                "data" : "pickup"
            },
            {
                "data" : "status"
            },
            {
                "data" : "action"
            }
        ]
    });
}

</script>
</body>
</html>

<?php
    $branch = $_SESSION['branch'];
    $result = mysqli_query($conn, "SELECT * FROM tbl_paymenthead WHERE branch_id='$branch' ORDER BY status DESC");
    while($row=mysqli_fetch_array($result)){
        include 'modals/viewCartModal.php';
        include 'modals/approveCartModal.php';
        include 'modals/deleteCartModal.php';
        include 'modals/pickUpedModal.php';
    }
?>
