<?php include 'header.php'; ?>
<body>
	<?php include 'sidebar.php'; ?>
	<div class="page">
		<?php include 'top_nav.php'; ?>
		<div class="breadcrumb-holder">
	        <div class="container-fluid">
	          	<ul class="breadcrumb">
	            	<li class="breadcrumb-item"><a href="product.php">Stock In Request</a></li>
	          	</ul>
	        </div>
	    </div>
	    <section>
	        <div class="container-fluid">
		        <!-- Page Header-->
		        <header> 
		        	<h1 class="h3 display">Stock In</h1>
		        </header>
		        <div class="row">
		        	<div class="col-sm-12 card">
		        		<div class="card">
			        		<br>	
	                        <h6>Request Table</h6>
	                        <div class="table-responsive">
                            <table id="datatable" class="datatable table table-stripped ">
                                <thead>
                                    <tr>
                                        <th>Branch</th>
                                        <th>Product</th>
                                        <th>Category</th>
                                        <th>Date Requested</th>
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
    getDataStockRequest();
});

function getDataStockRequest(){
    $("#datatable").DataTable().destroy();
    $("#datatable").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataStockRequest.php",
            "dataSrc":"data"
        },
        "columns":[
            {
                "data" : "branch"
            },
            {
                "data" : "product"
            },
            {
                "data" : "category"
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
    $result = mysqli_query($conn,"SELECT * FROM tbl_stockrequest WHERE status='Pending' ORDER BY request_id DESC");
    while($row = mysqli_fetch_array($result)){
        include 'modals/approveStockModal.php';
    }
?>
