<?php include 'header.php'; ?>
<body>
	<?php include 'sidebar.php'; ?>
	<div class="page">
		<?php include 'top_nav.php'; ?>
		<div class="breadcrumb-holder">
	        <div class="container-fluid">
	          	<ul class="breadcrumb">
	            	<li class="breadcrumb-item"><a href="customers.php">Customers</a></li>
	          	</ul>
	        </div>
	    </div>
	    <section>
	        <div class="container-fluid">
		        <!-- Page Header-->
		        <header> 
		        	<h1 class="h3 display">Customers</h1>
		        </header>
		        <div class="row">
		        	<div class="col-sm-12 card">
		        		<div class="card">
			        		<br>	
	                        
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>Pending Users</h6>
                                        <div class="table-responsive">
                                            <table id="datatablePending" class="datatable table table-stripped ">
                                                <thead>
                                                    <tr>
                                                        <th>Customer Name</th>
                                                        <th>Contact Number</th>
                                                        <th>Email</th>
                                                        <th>Date Registered</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Active Users</h6>
                                        <div class="table-responsive">
                                            <table id="datatableActive" class="datatable table table-stripped ">
                                                <thead>
                                                    <tr>
                                                        <th>Customer Name</th>
                                                        <th>Contact Number</th>
                                                        <th>Email</th>
                                                        <th>Date Registered</th>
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
                    </div>
		        </div>
	        </div>
	    </section>
	    <?php include 'footer.php'; ?>
	</div>
	<?php include 'script.php'; ?>
<script type="text/javascript">
    
$(document).ready( function(){

    
    getDataCustomersActive();
    getDataCustomersPending();
});

function getDataCustomersPending(){
    $("#datatablePending").DataTable().destroy();
    $("#datatablePending").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataCustomersPending.php",
            "dataSrc":"data"
        },
        "columns":[
            {
                "data" : "name"
            },
            {
                "data" : "number"
            },
            {
                "data" : "email"
            },
            {
                "data" : "date_added"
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

function getDataCustomersActive(){
    $("#datatableActive").DataTable().destroy();
    $("#datatableActive").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataCustomersActive.php",
            "dataSrc":"data"
        },
        "columns":[
            {
                "data" : "name"
            },
            {
                "data" : "number"
            },
            {
                "data" : "email"
            },
            {
                "data" : "date_added"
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
    
    include 'dbcon.php';

    $result = mysqli_query($conn,"SELECT * FROM tbl_customers WHERE status='Pending' ORDER BY customer_first ASC");
    while($row = mysqli_fetch_array($result)){
        include 'modals/approveCustomerModal.php';
    }


?>
