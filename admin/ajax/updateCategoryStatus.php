<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$user_id = $_POST['user_id'];
	$category_id = $_POST['id'];

	$status = mysqli_fetch_array(mysqli_query($conn,"SELECT status FROM tbl_category WHERE category_id='$category_id'"));

	if($status[0] == 'Active'){
		mysqli_query($conn,"UPDATE tbl_category SET status='Inactive' WHERE category_id='$category_id'");
	}else{
		mysqli_query($conn,"UPDATE tbl_category SET status='Active' WHERE category_id='$category_id'");
	}

	echo 1;

	// $action = 'Update Status of '.getcategory($id).' category';
    //$history = mysqli_query("INSERT INTO tbl_history(date_added, user_id, action) VALUES('$add_date','$user_id','$action')");
	
?>