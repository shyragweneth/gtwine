<?php include 'header.php'; ?>
<body>
	<?php include 'sidebar.php'; ?>
	<div class="page">
		<?php include 'top_nav.php'; ?>
		<div class="breadcrumb-holder">
	        <div class="container-fluid">
	          	<ul class="breadcrumb">
	            	<li class="breadcrumb-item"><a href="home.php">Home</a></li>
	          	</ul>
	        </div>
	    </div>
	    <section>
	        <div class="container-fluid">
		        <!-- Page Header-->
		        <header> 
		        	<h1 class="h3 display">Users</h1>
		        </header>
		        <div class="row">
                    <div class="col-md-4">
		        		<div class="card" style="padding: 0px 20px;">
		        			<br>
                            <div class="card-block">
                                <h6 class="card-title text-bold">Add New User</h6>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <label>Branch<span style="color: red;font-weight: bold;">*</span></label>
                                    <select id="branch" name="branch" class="form-control"></select>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-6">
                                    <label>First Name<span style="color: red;font-weight: bold;">*</span></label>
                                    <input type="text" name="first" id="first" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label>Last Name<span style="color: red;font-weight: bold;">*</span></label>
                                    <input type="text" name="last" id="last" class="form-control">
                                </div>
                            </div>
                            <br>
                            <label>Username<span style="color: red;font-weight: bold;">*</span></label>
                            <input type="text" name="username" id="username" class="form-control">
                            <br>
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Password<span style="color: red;font-weight: bold;">*</span></label>
                                    <input type="password" name="password" id="password" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label>Confirm Password<span style="color: red;font-weight: bold;">*</span></label>
                                    <input type="password" name="confirm" id="confirm" class="form-control" onchange="confirmPass()">
                                </div>
                            </div>
                            <br>
                            <button class="btn btn-primary" onclick="addBranchUser()">Add Branch User</button>
                        </div>
                    </div>
                    <div class="col-sm-8 card">
		        		<div class="card">
			        		<br>	
	                        <h6>Users Table</h6>
	                        <div class="table-responsive">
                            <table id="datatable" class="datatable table table-stripped ">
                                <thead>
                                    <tr>
                                        <!-- <th>Name</th> -->
                                        <th>Username</th>
                                        <th>Password</th>
                                        <th>Date Added</th>
                                        <!-- <th>Encoded By</th> -->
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
    getBranch();
    getDataBranchUsers();
});


function getBranch(){
  $.post('ajax/get/getBranch.php',function(data){
      $('#branch').prop('disabled', false);
      $('#branch').html('<option value="0">--SELECT BRANCH--</option>'+data);
  });
}

function confirmPass(){
    var password = $('#password').val();
    var confirm = $('#confirm').val();
    if(confirm != password){
        alert('Password Confirmation did not match! Please try Again!');
        $('#password').val('');
        $('#confirm').val('');
    }
}

function addBranchUser(){
    var branch = $('#branch').val();
    var user_id = $('#user_id').val();
    var first = $('#first').val();
    var last = $('#last').val();
    var username = $('#username').val();
    var password = $('#password').val();
    if(first == '' || last == ''){
        alert('Please Complete User Full name!');
    }else if(username == ''){
        alert('Please Enter Username!');
    }else{
        $.post('ajax/addBranchUser.php',
            {
                branch:branch,
                user_id:user_id,
                first:first,
                last:last,
                username:username,
                password:password
            },function(data){
                if(data == 1){
                    alert('New Branch User Added Successfully!');
                    $('#first').val('');
                    $('#last').val('');
                    $('#username').val('');
                    $('#password').val('');
                    $('#confirm').val('');
                    getBranch();
                    getDataBranchUsers();
                }else if(data == 5){
                    alert('This Username is Already Existing in this Blood Branch!');
                    $('#username').val('');
                    $('#password').val('');
                    $('#confirm').val('');
                }else if(data == 4){
                    alert('This Password is Already Existing in this Blood Branch!');
                    $('#username').val('');
                    $('#password').val('');
                    $('#confirm').val('');
                }else if(data == 3){
                    alert('This User is Already Existing in this Blood Branch!');
                    $('#first').val('');
                    $('#last').val('');
                    $('#username').val('');
                    $('#password').val('');
                    $('#confirm').val('');
                    getBranch();
                }else if(data == 2){
                    alert('Bank User Did Not Saved Successfully! Please Try Again!');
                    document.location='branchUsers.php';
                }else{
                    alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
                    document.location='branchUsers.php';
                }
            });
    }
}


function getDataBranchUsers(){
    var branch = $('#branch').val();
    $("#datatable").DataTable().destroy();
    $("#datatable").dataTable({
        "processing": true,
        "ajax": {
            "url": "ajax/tables/getDataBranchUsers.php",
            "dataSrc":"data"
        },
        "columns":[
            // {
            //     "data" : "name"
            // },
            {
                "data" : "username"
            },
            {
                "data" : "password"
            },
            {
                "data" : "date"
            },
            // {
            //     "data" : "encoded_by"
            // },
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
    $result = mysql_query("SELECT * FROM tbl_branchuser ORDER BY branchUser_last ASC");
    while($row = mysql_fetch_array($result)){
        include 'modals/updateBranchUserStatusModal.php';
    }
?>
