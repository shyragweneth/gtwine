<?php include 'header.php'; ?>
<body>
	<?php include 'sidebar.php'; ?>
	<div class="page">
		<?php include 'top_nav.php'; ?>
		<div class="breadcrumb-holder">
	        <div class="container-fluid">
	          	<ul class="breadcrumb">
	            	<li class="breadcrumb-item"><a href="inventory.php">Inventory</a></li>
	          	</ul>
	        </div>
	    </div>
	    <section>
	        <div class="container-fluid">
		        <!-- Page Header-->
		        <header> 
		        	<h1 class="h3 display">Inventory</h1>
		        </header>
		        <div class="row">
		        	<div class="col-sm-12 card">
		        		<div class="card">
			        		<br>	
	                        <h6>Inventory Table</h6>
	                        <div class="table-responsive">
                            <table id="datatable" class="datatable table table-stripped ">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Category</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Total</th>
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
    getDataBranchInventory();
});

function getDataBranchInventory(){
    var branch = $('#branch').val();
    $("#datatable").DataTable().destroy();
    $("#datatable").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataBranchInventory.php",
            "type":"POST",
            "dataSrc":"data",
            "data":{branch:branch}
        },
        "columns":[
            {
                "data" : "product"
            },
            {
                "data" : "category"
            },
            {
                "data" : "quantity"
            },
            {
                "data" : "price"
            },
            {
                "data" : "total"
            }
        ]
    });
}

</script>
</body>
</html>
