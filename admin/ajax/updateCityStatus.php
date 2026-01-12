<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$user_id = $_POST['user_id'];
	$city_id = $_POST['id'];

	$status = mysqli_fetch_array(mysqli_query($conn,"SELECT status FROM tbl_city WHERE city_id='$city_id'"));

	if($status[0] == 'Active'){
		mysqli_query($conn,"UPDATE tbl_city SET status='Inactive' WHERE city_id='$city_id'");
	}else{
		mysqli_query($conn,"UPDATE tbl_city SET status='Active' WHERE city_id='$city_id'");
	}

	echo 1;

	// $action = 'Update Status of '.getCity($id).' City';
    //$history = mysqli_query("INSERT INTO tbl_history(date_added, user_id, action) VALUES('$add_date','$user_id','$action')");
	
?>