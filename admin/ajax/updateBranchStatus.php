<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$user_id = $_POST['user_id'];
	$branch_id = $_POST['id'];

	$status = mysqli_fetch_array(mysqli_query($conn,"SELECT status FROM tbl_branch WHERE branch_id='$branch_id'"));

	if($status[0] == 'Active'){
		mysqli_query($conn,"UPDATE tbl_branch SET status='Inactive' WHERE branch_id='$branch_id'");
	}else{
		mysqli_query($conn,"UPDATE tbl_branch SET status='Active' WHERE branch_id='$branch_id'");
	}
	
?>