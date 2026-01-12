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
		        	<div class="col-md-4">
		        		<div class="card" style="padding: 0px 20px;">
			        		<br>
			        		<h5>Request Stock In</h5>
			        		<hr>
                            <b><label>Product <span style="font-weight: bolder;color: red;">*</span></label></b>
                            <select class="form-control" id="product" name="product" required>
                              <option value="0">--SELECT CATEGORY--</option>
                            </select>
                            <br>
                            <button class="btn btn-primary" onclick="addStocks()">Request</button>
			        		<br><br>
			        	</div>
		        	</div>
		        	<div class="col-sm-8 card">
		        		<div class="card">
			        		<br>	
	                        <h6>Request Table</h6>
	                        <div class="table-responsive">
                            <table id="datatable" class="datatable table table-stripped ">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Category</th>
                                        <th>Quantity</th>
                                        <th>Date Requested</th>
                                        <th>Status</th>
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
    getProduct();
    getDataStockRequest();
});

function getProduct(){
  $.post('ajax/get/getProduct.php',function(data){
      $('#product').prop('disabled', false);
      $('#product').html('<option value="0">--SELECT PRODUCT--</option>'+data);
  });
}

function addStocks(){
    var product = $('#product').val();
    var branch = $('#branch').val();
    var user = $('#user_id').val();
    if(product == '0'){
        alert('Please Select Product to Add Stocks!');
    }else{
        $.post('ajax/addStockRequest.php',
            {
                branch:branch,
                product:product,
                user:user
            },function(data){
                if(data == 1){
                    alert('Stock Request Successfully Added!');
                    getProduct();
                    getDataStockRequest();
                }else{
                    alert('SOMETHING WENT WRONG PLEASE TRY AGAIN!');
                    window.location='request.php';
                }
        });
    }
}

function getDataStockRequest(){
    var branch = $('#branch').val();
    $("#datatable").DataTable().destroy();
    $("#datatable").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataStockRequest.php",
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
                "data" : "date_added"
            },
            {
                "data" : "status"
            }
        ]
    });
}

</script>
</body>
</html>
