<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$user_id = $_POST['user_id'];
	$admin_id = $_POST['id'];

	$status = mysqli_fetch_array(mysqli_query($conn,"SELECT status FROM tbl_admin WHERE admin_id='$admin_id'"));

	if($status[0] == 'Active'){
		mysqli_query("UPDATE tbl_admin SET status='Inactive' WHERE admin_id='$admin_id'");
	}else{
		mysqli_query("UPDATE tbl_admin SET status='Active' WHERE admin_id='$admin_id'");
	}
	
?>