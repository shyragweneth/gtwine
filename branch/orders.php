<?php include 'header.php'; ?>
<body>
	<?php include 'sidebar.php'; ?>
	<div class="page">
		<?php include 'top_nav.php'; ?>
		<div class="breadcrumb-holder">
	        <div class="container-fluid">
	          	<ul class="breadcrumb">
	            	<li class="breadcrumb-item"><a href="orders.php">Order Approvals</a></li>
	          	</ul>
	        </div>
	    </div>
	    <section>
	        <div class="container-fluid">
		        <!-- Page Header-->
		        <header> 
		        	<h1 class="h3 display">Pending Order Approvals</h1>
		        </header>
		        <div class="row">
		        	<div class="col-sm-12 card">
		        		<div class="card">
			        		<br>	
	                        <h6>Orders from Your Branch Awaiting Approval</h6>
	                        <div class="table-responsive">
                            <table id="datatable" class="datatable table table-stripped ">
                                <thead>
                                    <tr>
                                        <th>Tracking Code</th>
                                        <th>Reservation Code</th>
                                        <th>Customer</th>
                                        <th>Total</th>
                                        <th>Delivery Address</th>
                                        <th>Status</th>
                                        <th>Date</th>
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
    getDataOrders();
});

function getDataOrders(){
    $("#datatable").DataTable().destroy();
    $("#datatable").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataOrderApprovals.php",
            "dataSrc":"data",
            "error": function(xhr, error, code) {
                console.log("AJAX Error:", error, code);
                console.log("Status:", xhr.status);
                console.log("Response:", xhr.responseText);
                alert("Error loading orders.\nStatus: " + xhr.status + "\nCheck browser console for details.");
            }
        },
        "error": function(settings, techNote, message) {
            console.log("DataTables Error:", message);
        },
        "columns":[
            {
                "data" : "tracking_code"
            },
            {
                "data" : "payment_code"
            },
            {
                "data" : "customer_name"
            },
            {
                "data" : "total"
            },
            {
                "data" : "delivery_address"
            },
            {
                "data" : "status"
            },
            {
                "data" : "date_added"
            },
            {
                "data" : "action"
            }
        ]
    });
}

function approveOrder(trackingCode) {
    if(confirm('Are you sure you want to APPROVE this order for shipment?')) {
        $.post('ajax/approveOrder.php', {tracking_code: trackingCode}, function(data){
            if(data == 1){
                alert('Order Approved! Shipment will proceed.');
                getDataOrders();
            } else {
                alert('Failed to approve order. Please try again.');
                getDataOrders();
            }
        });
    }
}

function rejectOrder(trackingCode) {
    if(confirm('Are you sure you want to REJECT this order?')) {
        $.post('ajax/rejectOrder.php', {tracking_code: trackingCode}, function(data){
            if(data == 1){
                alert('Order Rejected. Customer notification sent.');
                getDataOrders();
            } else {
                alert('Failed to reject order. Please try again.');
                getDataOrders();
            }
        });
    }
}

</script>
</body>
</html>
