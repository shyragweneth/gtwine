<?php include 'header.php'; ?>
<body>
	<?php include 'sidebar.php'; ?>
	<div class="page">
		<?php include 'top_nav.php'; ?>
		<div class="breadcrumb-holder">
	        <div class="container-fluid">
	          	<ul class="breadcrumb">
	            	<li class="breadcrumb-item"><a href="category.php">Category</a></li>
	          	</ul>
	        </div>
	    </div>
	    <section>
	        <div class="container-fluid">
		        <!-- Page Header-->
		        <header> 
		        	<h1 class="h3 display">Category</h1>
		        </header>
		        <div class="row">
		        	<div class="col-md-4">
                        <form method="POST" action="ajax/addCategory.php" enctype="multipart/form-data">
    		        		<div class="card" style="padding: 0px 20px;">
    			        		<br>
    			        		<h5>Add New Category</h5>
    			        		<hr>
    			        		<b><label>Category Name <span style="color: red;font-weight: bold;">*</span></label></b>
                                <input type="text" name="category" id="category" class="form-control" required>
                                <br>
                                <b><label>Category Image <span style="color: red;font-weight: bold;">*</span></label></b>
                                <input type="file" name="file" id="file" class="form-control" required>
                                <br>
                                <button class="btn btn-primary" name="submit">Add Category</button>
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
                                        <th>Category</th>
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
    getDataCategory();
});

// function addCategory(){
//     var category = $('#category').val();
//     //var user_id = $('#user_id').val();
//     if(category == ''){
//         alert('Please fill all required fields!');
//     }else{
//         $.post('ajax/addCategory.php',
//             {
//                 category:category
//                 //user_id:user_id
//             },function(data){
//                 if(data == 1){
//                     alert('New Category Added Successfully!');
//                     document.location='category.php';
//                 }else if(data == 2){
//                     alert('This Category is Already Existing in this City!');
//                     $('#category').val('');
//                     getCity();
//                 }else{
//                     alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
//                     window.location='category.php';
//                 }
//             });
//     }
// }

function getDataCategory(){
    $("#datatable").DataTable().destroy();
    $("#datatable").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataCategory.php",
            "dataSrc":"data"
        },
        "columns":[
            {
                "data" : "category"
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
    $query = mysql_query("SELECT * FROM tbl_category ORDER BY category_name DESC");
    while($row = mysql_fetch_array($query)){

        include 'modals/editCategoryModal.php';
        include 'modals/updateCategoryStatusModal.php';
    }
?>
