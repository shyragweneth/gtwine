<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$user_id = $_POST['user_id'];
	$product_id = $_POST['id'];

	$status = mysqli_fetch_array(mysqli_query($conn,"SELECT status FROM tbl_product WHERE product_id='$product_id'"));

	if($status[0] == 'Active'){
		mysqli_query($conn,"UPDATE tbl_product SET status='Inactive' WHERE product_id='$product_id'");
	}else{
		mysqli_query($conn,"UPDATE tbl_product SET status='Active' WHERE product_id='$product_id'");
	}

	echo 1;

	// $action = 'Update Status of '.getproduct($id).' product';
    //$history = mysqli_query("INSERT INTO tbl_history(date_added, user_id, action) VALUES('$add_date','$user_id','$action')");
	
?>