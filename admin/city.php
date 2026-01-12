<?php include 'header.php'; ?>
<body>
	<?php include 'sidebar.php'; ?>
	<div class="page">
		<?php include 'top_nav.php'; ?>
		<div class="breadcrumb-holder">
	        <div class="container-fluid">
	          	<ul class="breadcrumb">
	            	<li class="breadcrumb-item"><a href="city.php">City</a></li>
	          	</ul>
	        </div>
	    </div>
	    <section>
	        <div class="container-fluid">
		        <!-- Page Header-->
		        <header> 
		        	<h1 class="h3 display">City</h1>
		        </header>
		        <div class="row">
		        	<div class="col-md-4">
		        		<div class="card" style="padding: 0px 20px;">
			        		<br>
			        		<h5>Add New City</h5>
			        		<hr>
			        		<b><label>City Name <span style="color:red;">*</span></label></b>
			        		<input type="text" id="city" name="city" class="form-control">
			        		<br>
			        		<button class="btn btn-primary" onclick="addCity()">Add City</button>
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
    getDataCity();
});

function addCity(){
    var city = $('#city').val();
    var user_id = $('#user_id').val();
    if(city == ''){
        alert('Please fill all required fields!');
    }else{
        $.post('ajax/addCity.php',
            {
                city:city,
                user_id:user_id
            },function(data){
                if(data == 1){
                    alert('New City Added Successfully!');
                    document.location='city.php';
                }else if(data == 2){
                    alert('This City is Already Existing!');
                    $('#city').val('');
                }else{
                    alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
                    window.location='city.php';
                }
            });
    }
}

function getDataCity(){
    $("#datatable").DataTable().destroy();
    $("#datatable").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataCity.php",
            "dataSrc":"data"
        },
        "columns":[
            {
                "data" : "city"
            },
            {
                "data" : "date"
            },
            {
                "data" : "encoded_by"
            }
            // {
            //     "data" : "status"
            // },
            // {
            //     "data" : "action"
            // }
        ]
    });
}


</script>
</body>
</html>

<?php
    $result = mysqli_query($conn,"SELECT * FROM tbl_city ORDER BY city_name ASC");
    while($row = mysqli_fetch_array($result)){
        include 'modals/editCityModal.php';
        include 'modals/updateCityStatusModal.php';
    }
?>
