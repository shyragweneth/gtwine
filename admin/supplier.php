<?php include 'header.php'; ?>
<body>
	<?php include 'sidebar.php'; ?>
	<div class="page">
		<?php include 'top_nav.php'; ?>
		<div class="breadcrumb-holder">
	        <div class="container-fluid">
	          	<ul class="breadcrumb">
	            	<li class="breadcrumb-item"><a href="supplier.php">Supplier</a></li>
	          	</ul>
	        </div>
	    </div>
	    <section>
	        <div class="container-fluid">
		        <!-- Page Header-->
		        <header> 
		        	<h1 class="h3 display">Supplier</h1>
		        </header>
		        <div class="row">
		        	<div class="col-md-4">
		        		<div class="card" style="padding: 0px 20px;">
			        		<br>
			        		<h5>Add New Supplier</h5>
			        		<hr>
			        		<b><label>Supplier Name <span style="color:red;">*</span></label></b>
			        		<input type="text" id="supplier" name="supplier" class="form-control">
			        		<br>
                            <b><label>Contact Number<span style="color: red;font-weight: bold;">*</span></label></b>
                            <input type="text" name="number" id="number" class="form-control">
                            <br>
                            <b><label>City<span style="font-weight: bolder;color: red;">*</span></label></b>
                            <select class="form-control" id="city" onchange="getThisBarangay()">
                              <option value="0">--SELECT CITY--</option>
                              <div id="city_select"></div>
                            </select>
                            <br>
                            <b><label>Barangay<span style="font-weight: bolder;color: red;">*</span></label></b>
                            <select class="form-control" id="barangay" onchange="enterThisStreet()" disabled>
                              <option value="0">--SELECT BARANGAY--</option>
                              <div id="barangay_select"></div>
                            </select>
                            <br>
                            <b><label>Street/Purok/Building/Unit #<span style="color: red;font-weight: bold;">*</span></label></b>
                            <input type="text" name="street" id="street" class="form-control" disabled>
                            <br>
			        		<button class="btn btn-primary" onclick="addSupplier()">Add Supplier</button>
			        		<br><br>
			        	</div>
		        	</div>
		        	<div class="col-sm-8 card">
		        		<div class="card">
			        		<br>	
	                        <h6>Supplier Table</h6>
	                        <div class="table-responsive">
                            <table id="datatable" class="datatable table table-stripped ">
                                <thead>
                                    <tr>
                                        <th>Supplier</th>
                                        <th>Addres</th>
                                        <th>Number</th>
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
    getDataSupplier();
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

function addSupplier(){
    var supplier = $('#supplier').val();
    var number = $('#number').val();
    var city = $('#city').val();
    var barangay = $('#barangay').val();
    var street = $('#street').val();
    var username = $('#username').val();
    var password = $('#password').val();
    if(number == '' || street == ''){
        alert('Please fill all required fields!');
    }else{
        $.post('ajax/addSupplier.php',
            {
                supplier:supplier,
                number:number,
                city:city,
                barangay:barangay,
                street:street,
                username:username,
                password:password
            },function(data){
                if(data == 1){
                    alert('Supplier Successfully Added!');
                    window.location='supplier.php';
                }else if(data == 2){
                    alert('Supplier is Already Existing!');
                    $('#supplier').val('');
                }else{
                    alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
                    window.location='supplier.php';
                }
        });
    }
}

function getDataSupplier(){
    $("#datatable").DataTable().destroy();
    $("#datatable").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataSupplier.php",
            "dataSrc":"data"
        },
        "columns":[
            {
                "data" : "supplier"
            },
            {
                "data" : "address"
            },
            {
                "data" : "number"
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
    $result = mysqli_query($conn,"SELECT * FROM tbl_supplier ORDER BY supplier_id ASC");
    while($row = mysqli_fetch_array($result)){
        include 'modals/editSupplierModal.php';
        include 'modals/updateSupplierModal.php';
    }
?>
