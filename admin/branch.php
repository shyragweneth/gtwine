<?php include 'header.php'; ?>
<body>
	<?php include 'sidebar.php'; ?>
	<div class="page">
		<?php include 'top_nav.php'; ?>
		<div class="breadcrumb-holder">
	        <div class="container-fluid">
	          	<ul class="breadcrumb">
	            	<li class="breadcrumb-item"><a href="branch.php">Branch</a></li>
	          	</ul>
	        </div>
	    </div>
	    <section>
	        <div class="container-fluid">
		        <!-- Page Header-->
		        <header> 
		        	<h1 class="h3 display">Branch</h1>
		        </header>
		        <div class="row">
		        	<div class="col-md-4">
                        <form method="POST" action="ajax/addBranch.php" enctype="multipart/form-data">
                            <input type="hidden" name="user_id" id="user_id" value="<?php echo $_SESSION['unique']; ?>">
    		        		<div class="card" style="padding: 0px 20px;">
    			        		<br>
    			        		<h5>Add Branch</h5>
    			        		<hr>
    			        		<b><label>Branch Name<span style="color: red;font-weight: bold;">*</span></label></b>
                                <input type="text" name="branch" id="branch" class="form-control" required>
                                <br>
                                <b><label>Contact Number<span style="color: red;font-weight: bold;">*</span></label></b>
                                <input type="text" name="number" id="number" class="form-control" required>
                                <br>
                                <b><label>City<span style="font-weight: bolder;color: red;">*</span></label></b>
                                <select class="form-control" id="city" name="city" onchange="getThisBarangay()">
                                  <option value="0">--SELECT CITY--</option>
                                  <div id="city_select"></div>
                                </select>
                                <br>
                                <b><label>Barangay<span style="font-weight: bolder;color: red;">*</span></label></b>
                                <select class="form-control" id="barangay" name="barangay" onchange="enterThisStreet()" disabled>
                                  <option value="0">--SELECT BARANGAY--</option>
                                  <div id="barangay_select"></div>
                                </select>
                                <br>
                                <b><label>Street/Purok/Building/Unit #<span style="color: red;font-weight: bold;">*</span></label></b>
                                <input type="text" name="street" id="street" class="form-control" disabled>
                                <br>
                                <b><label>Branch Image <span style="color: red;font-weight: bold;">*</span></label></b>
                                <input type="file" name="file" id="file" class="form-control" required>
                                <br>
                                <b><label>Latitude<span style="color: red;font-weight: bold;">*</span></label></b>
                                <input type="text" name="latitude" id="latitude" class="form-control" placeholder="e.g., 10.6765" required>
                                <br>
                                <b><label>Longitude<span style="color: red;font-weight: bold;">*</span></label></b>
                                <input type="text" name="longitude" id="longitude" class="form-control" placeholder="e.g., 122.9509" required>
                                <br>
                                <br>
                                <h5>Default Credentials</h5>
                                <hr>
                                <b><label>Username<span style="color: red;font-weight: bold;">*</span></label></b>
                                <input type="text" name="username" id="username" class="form-control" required>
                                <br>
                                <b><label>Password<span style="color: red;font-weight: bold;">*</span></label></b>
                                <input type="text" name="password" id="password" class="form-control" required>
                                <br>
                                <button class="btn btn-primary" name="submit">Add Branch</button>
    			        		<br><br>
    			        	</div>
                        </form>
		        	</div>
		        	<div class="col-sm-8 card">
		        		<div class="card">
			        		<br>	
	                        <h6>Branch Table</h6>
	                        <div class="table-responsive">
                            <table id="datatable" class="datatable table table-stripped">
                                <thead>
                                    <tr>
                                        <th>Branch Name</th>
                                        <th>Address</th>
                                        <th>Contact Number</th>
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
    getCity();
    getDataBranch();
});

function getCity(){
    $.post('ajax/get/getCityBarangay.php',function(data){
        $('#city').prop('disabled', false)
        $('#city').html('<option value="0">--SELECT CITY--</option>'+data);
    });
}

function getThisBarangay(){
    var city = $('#city').val();
    if(city > 0){
        $.post('ajax/get/getBarangay.php',{city:city},function(data){
            $('#barangay').prop('disabled', false)
            $('#barangay').html('<option value="0">--SELECT BARANGAY--</option>'+data);
        });
    }else{
        $('#barangay').prop('disabled', true)
        $('#barangay').html('<option value="0">--SELECT BARANGAY--</option>');
        $('#street').val('');
        $('#street').prop('disabled', true);
    }
    
}

function enterThisStreet(){
    var barangay = $('#barangay').val();
    if(barangay == 0){
        alert('Please Select Barangay!');
        $('#street').prop('disabled', true);
    }else{
        $('#street').prop('disabled', false);
    }
}

function getDataBranch(){
    $("#datatable").DataTable().destroy();
    $("#datatable").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataBranch.php",
            "dataSrc":"data"
        },
        "columns":[
            { "data" : "branch" },
            { "data" : "address" },
            { "data" : "number" },
            { "data" : "date" },
            { "data" : "encoded_by" },
            { "data" : "status" },
            { "data" : "action" }
        ]
    });
}

</script>
</body>
</html>

<?php
include 'dbcon.php';
$result = mysqli_query($conn,"SELECT * FROM tbl_branch ORDER BY branch_id ASC");
while($row = mysqli_fetch_assoc($result)){
    include 'modals/editBranchModal.php';
    include 'modals/updateBranchModal.php';
}
?>
