<?php include 'header.php'; ?>
<body>
	<?php include 'sidebar.php'; ?>
	<div class="page">
		<?php include 'top_nav.php'; ?>
		<div class="breadcrumb-holder">
	        <div class="container-fluid">
	          	<ul class="breadcrumb">
	            	<li class="breadcrumb-item"><a href="product.php">Product</a></li>
	          	</ul>
	        </div>
	    </div>
	    <section>
	        <div class="container-fluid">
		        <!-- Page Header-->
		        <header> 
		        	<h1 class="h3 display">Products</h1>
		        </header>
		        <div class="row">
		        	<div class="col-md-4">
                        <form method="POST" action="ajax/addProduct.php" enctype="multipart/form-data">
    		        		<div class="card" style="padding: 0px 20px;">
    			        		<br>
    			        		<h5>Add New Product</h5>
    			        		<hr>
    			        		<b><label>Product <span style="color: red;font-weight: bold;">*</span></label></b>
                                <input type="text" name="product" id="product" class="form-control" required>
                                <br>
                                <b><label>Category <span style="font-weight: bolder;color: red;">*</span></label></b>
                                <select class="form-control" id="category" name="category" required>
                                  <option value="0">--SELECT CATEGORY--</option>
                                </select>
                                <br>
                                <b><label>Price <span style="color: red;font-weight: bold;">*</span></label></b>
                                <input type="number" name="price" id="price" class="form-control" required>
                                <br>
                                <b><label>Measure (ml)<span style="color: red;font-weight: bold;">*</span></label></b>
                                <input type="number" name="measure" id="measure" class="form-control" required>
                                <br>
                                <b><label>Product Description<span style="color: red;font-weight: bold;">*</span></label></b>
                                <textarea class="form-control" id="desc" name="desc"></textarea>
                                <br>
                                <b><label>Product Image <span style="color: red;font-weight: bold;">*</span></label></b>
                                <input type="file" name="file" id="file" class="form-control" required>
                                <br>
                                <button class="btn btn-primary" name="submit">Add Product</button>
    			        		<br><br>
    			        	</div>
                        </form>
		        	</div>
		        	<div class="col-sm-8 card">
		        		<div class="card">
			        		<br>	
	                        <h6>Category Table</h6>
	                        <div class="table-responsive">
                            <table id="datatable" class="datatable table table-stripped ">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Date Added</th>
                                        <th>Encoded By</th>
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
    getCategory();
    getDataProduct();
});

function getCategory(){
  $.post('ajax/get/getCategory.php',function(data){
      $('#category').prop('disabled', false);
      $('#category').html('<option value="0">--SELECT CATEGORY--</option>'+data);
  });
}

function getDataProduct(){
    $("#datatable").DataTable().destroy();
    $("#datatable").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataProduct.php",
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
                "data" : "price"
            },
            {
                "data" : "date"
            },
            {
                "data" : "encoded_by"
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
    $query = mysqli_query($conn,"SELECT * FROM tbl_product ORDER BY product_name DESC");
    while($row = mysqli_fetch_array($query)){

        include 'modals/editProductModal.php';
        include 'modals/updateProductStatusModal.php';
    }
?>
