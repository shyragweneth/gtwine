<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$user_id = $_POST['user_id'];
	$supplier_id = $_POST['id'];

	$status = mysqli_fetch_array(mysqli_query($conn,"SELECT status FROM tbl_supplier WHERE supplier_id='$supplier_id'"));

	if($status[0] == 'Active'){
		mysqli_query($conn,"UPDATE tbl_supplier SET status='Inactive' WHERE supplier_id='$supplier_id'");
	}else{
		mysqli_query($conn,"UPDATE tbl_supplier SET status='Active' WHERE supplier_id='$supplier_id'");
	}
	
?>