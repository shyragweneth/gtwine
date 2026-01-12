<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$user_id = $_POST['user_id'];
	$branchUser_id = $_POST['id'];

	$status = mysqli_fetch_array(mysqli_query($conn,"SELECT status FROM tbl_branchuser WHERE branchUser_id='$branchUser_id'"));

	if($status[0] == 'Active'){
		mysqli_query($conn,"UPDATE tbl_branchuser SET status='Inactive' WHERE branchUser_id='$branchUser_id'");
	}else{
		mysqli_query($conn,"UPDATE tbl_branchuser SET status='Active' WHERE branchUser_id='$branchUser_id'");
	}
	
?>