<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$user_id = $_POST['user_id'];
	$barangay_id = $_POST['id'];

	$status = mysqli_fetch_array(mysqli_query($conn,"SELECT status FROM tbl_barangay WHERE barangay_id='$barangay_id'"));

	if($status[0] == 'Active'){
		mysqli_query($conn,"UPDATE tbl_barangay SET status='Inactive' WHERE barangay_id='$barangay_id'");
	}else{
		mysqli_query($conn,"UPDATE tbl_barangay SET status='Active' WHERE barangay_id='$barangay_id'");
	}

	// $action = 'Update Status of Barangay '.getBarangay($id);
 //    $history = mysqli_query("INSERT INTO tbl_history(date_added, user_id, action) VALUES('$add_date','$user_id','$action')");
	
?>