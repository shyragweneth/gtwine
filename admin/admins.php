<?php include 'header.php'; ?>
<body>
	<?php include 'sidebar.php'; ?>
	<div class="page">
		<?php include 'top_nav.php'; ?>
		<div class="breadcrumb-holder">
	        <div class="container-fluid">
	          	<ul class="breadcrumb">
	            	<li class="breadcrumb-item"><a href="admins.php">Administrators</a></li>
	          	</ul>
	        </div>
	    </div>
	    <section>
	        <div class="container-fluid">
		        <!-- Page Header-->
		        <header> 
		        	<h1 class="h3 display">Administrators</h1>
		        </header>
		        <div class="row">
		        	<div class="col-md-4">
		        		<div class="card" style="padding: 0px 20px;">
			        		<br>
			        		<h5>Add New Admin</h5>
			        		<hr>
			        		<b><label>First Name <span style="color: red;font-weight: bold;">*</span></label></b>
                            <input type="text" name="first" id="first" class="form-control">
                            <br>
                            <b><label>Last Name <span style="color: red;font-weight: bold;">*</span></label></b>
                            <input type="text" name="last" id="last" class="form-control">
                            <br>
                            <b><label>Username <span style="color: red;font-weight: bold;">*</span></label></b>
                            <input type="text" name="username" id="username" class="form-control">
                            <br>
                            <b><label>Password <span style="color: red;font-weight: bold;">*</span></label></b>
                            <input type="password" name="password" id="password" class="form-control">
                            <br>
                            <button class="btn btn-primary" onclick="addAdmin()">Add Admin</button>
			        		<br><br>
			        	</div>
		        	</div>
		        	<div class="col-sm-8 card">
		        		<div class="card">
			        		<br>	
	                        <h6>Admin Table</h6>
	                        <div class="table-responsive">
                            <table id="datatable" class="datatable table table-stripped ">
                                <thead>
                                    <tr>
                                        <th>Complete Name</th>
                                        <th>Username</th>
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
    getDataAdmins();
});


function addAdmin(){
    var first = $('#first').val();
    var last = $('#last').val();
    var username = $('#username').val();
    var password = $('#password').val();
    var user_id = $('#user_id').val();
    if(first == '' || last == ''){
        alert('Please Complete Name!');
    }else if(username == '' || password == ''){
        alert('Please Enter Credentials!');
    }else{
        $.post('ajax/addAdmin.php',
            {
                first:first,
                last:last,
                username:username,
                password:password,
                user_id:user_id
            },function(data){
                if(data == 1){
                    alert('New Admin Added Successfully!');
                    $('#first').val('');
                    $('#last').val('');
                    $('#username').val('');
                    $('#password').val('');
                    getDataAdmins();
                }else if(data == 2){
                    alert('This Admin is Already Existing in this City!');
                    $('#first').val('');
                    $('#last').val('');
                    $('#username').val('');
                    $('#password').val('');
                }else if(data == 3){
                    alert('This Username is Already Taken! Please Try Again!');
                    $('#username').val('');
                    $('#password').val('');
                }else if(data == 4){
                    alert('This Password is Already Taken! Please Try Again!');
                    $('#username').val('');
                    $('#password').val('');
                }else{
                    alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
                    window.location='admins.php';
                }
            });
    }
}

function getDataAdmins(){
    $("#datatable").DataTable().destroy();
    $("#datatable").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataAdmins.php",
            "dataSrc":"data"
        },
        "columns":[
            {
                "data" : "name"
            },
            {
                "data" : "username"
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
    $result = mysqli_query($conn, "SELECT * FROM tbl_admin ORDER BY admin_last ASC");
    while($row = mysqli_fetch_array($result)){
        include 'modals/updateAdminStatusModal.php';
    }
?>
