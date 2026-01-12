<?php include 'header.php'; ?>
<body>
	<?php include 'sidebar.php'; ?>
	<div class="page">
		<?php include 'top_nav.php'; ?>
		<div class="breadcrumb-holder">
	        <div class="container-fluid">
	          	<ul class="breadcrumb">
	            	<li class="breadcrumb-item"><a href="stockin.php">Stock In</a></li>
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
			        		<h5>Add New Stocks</h5>
			        		<hr>
			        		<b><label>Product <span style="font-weight: bolder;color: red;">*</span></label></b>
                            <select class="form-control" id="product" disabled>
                              <option value="0">--SELECT PRODUCT--</option>
                              <div id="product_select"></div>
                            </select>
                            <br>
                            <b><label>Supplier <span style="font-weight: bolder;color: red;">*</span></label></b>
                            <select class="form-control" id="supplier" disabled>
                              <option value="0">--SELECT SUPPLIER--</option>
                              <div id="supplier_select"></div>
                            </select>
                            <br>
                            <b><label>Stock In Quantity (per bottle)<span style="font-weight: bolder;color: red;">*</span></label></b>
                            <input type="number" name="quantity" id="quantity" class="form-control" value="0">
                            <br>
                            <button class="btn btn-primary" onclick="addStocks()">Add Stocks</button>
			        		<br><br>
			        	</div>
		        	</div>
		        	<div class="col-sm-8 card">
		        		<div class="card">
			        		<br>	
	                        <h6>Stock Table</h6>
	                        <div class="table-responsive">
                            <table id="datatable" class="datatable table table-stripped ">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Category</th>
                                        <th>Supplier</th>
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
    getProduct();
    getSupplier();
    getDataStock();
});

function getProduct(){
  $.post('ajax/get/getProduct.php',function(data){
      $('#product').prop('disabled', false);
      $('#product').html('<option value="0">--SELECT PRODUCT--</option>'+data);
  });
}

function getSupplier(){
  $.post('ajax/get/getSupplier.php',function(data){
      $('#supplier').prop('disabled', false);
      $('#supplier').html('<option value="0">--SELECT SUPPLIER--</option>'+data);
  });
}

function addStocks(){
    var product = $('#product').val();
    var supplier = $('#supplier').val();
    var quantity = $('#quantity').val();
    if(product == '0'){
        alert('Please Select Product to Add Stocks!');
        $('#quantity').val('0');
    }else if(quantity < 0){
        alert('Stock Quantity is Invalid! Please Try Again!');
        $('#quantity').val('0');
    }else{
        $.post('ajax/addStocks.php',
            {
                product:product,
                supplier:supplier,
                quantity:quantity
            },function(data){
                alert(data)
                if(data == 1){
                    alert('Stock Successfully Added!');
                    window.location='stockin.php';
                }else{
                    alert('SOMETHING WENT WRONG PLEASE TRY AGAIN!');
                    window.location='stockin.php';
                }
        });
    }
}


function getDataStock(){
    $("#datatable").DataTable().destroy();
    $("#datatable").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataStock.php",
            "dataSrc":"data"
        },
        "columns":[
            {
                "data" : "product"
            },
            {
                "data" : "category"
            },
            {
                "data" : "supplier"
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
