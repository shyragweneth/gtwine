<?php include 'header.php'; ?>
<body>
	<?php include 'sidebar.php'; ?>
	<div class="page">
		<?php include 'top_nav.php'; ?>
		<div class="breadcrumb-holder">
	        <div class="container-fluid">
	          	<ul class="breadcrumb">
	            	<li class="breadcrumb-item"><a href="barangay.php">Barangay</a></li>
	          	</ul>
	        </div>
	    </div>
	    <section>
	        <div class="container-fluid">
		        <!-- Page Header-->
		        <header> 
		        	<h1 class="h3 display">Barangay</h1>
		        </header>
		        <div class="row">
		        	<div class="col-md-4">
		        		<div class="card" style="padding: 0px 20px;">
			        		<br>
			        		<h5>Add New Barangay</h5>
			        		<hr>
			        		<b><label>Barangay Name <span style="color: red;font-weight: bold;">*</span></label></b>
                            <input type="text" name="city" id="barangay" class="form-control">
                            <br>
                            <b><label>City <span style="font-weight: bolder;color: red;">*</span></label></b>
                            <select class="form-control" id="city" disabled>
                              <option value="0">--SELECT CITY--</option>
                              <div id="city_select"></div>
                            </select>
                            <br>
                            <button class="btn btn-primary" onclick="addBarangay()">Add Barangay</button>
			        		<br><br>
			        	</div>
		        	</div>
		        	<div class="col-sm-8 card">
		        		<div class="card">
			        		<br>	
	                        <h6>City Table</h6>
	                        <div class="table-responsive">
                            <table id="datatable" class="datatable table table-stripped ">
                                <thead>
                                    <tr>
                                        <th>Barangay Name</th>
                                        <th>City</th>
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
    getDataBarangay();
});

function getCity(){
  $.post('ajax/get/getCityBarangay.php',function(data){
      $('#city').prop('disabled', false);
      $('#city').html('<option value="0">--SELECT CITY--</option>'+data);
  });
}

function addBarangay(){
    var barangay = $('#barangay').val();
    var city = $('#city').val();
    //var user_id = $('#user_id').val();
    if(barangay == ''){
        alert('Please fill all required fields!');
    }else if(city == '0'){
        alert('Please Assign City to this Barangay!');
    }else{
        $.post('ajax/addBarangay.php',
            {
                barangay:barangay,
                city:city
                //user_id:user_id
            },function(data){
                if(data == 1){
                    alert('New Barangay Added Successfully!');
                    document.location='barangay.php';
                }else if(data == 2){
                    alert('This Barangay is Already Existing in this City!');
                    $('#barangay').val('');
                    getCity();
                }else{
                    alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
                    window.location='barangay.php';
                }
            });
    }
}

function getDataBarangay(){
    $("#datatable").DataTable().destroy();
    $("#datatable").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataBarangay.php",
            "dataSrc":"data"
        },
        "columns":[
            {
                "data" : "barangay"
            },
            {
                "data" : "city"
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
    $result = mysql_query("SELECT * FROM tbl_barangay ORDER BY city_id ASC");
    while($row = mysql_fetch_array($result)){
        $city = mysql_fetch_array(mysql_query("SELECT city_name FROM tbl_city WHERE city_id='$row[city_id]'"));
        include 'modals/editBarangayModal.php';
        include 'modals/updateBarangayModal.php';
    }
?>
