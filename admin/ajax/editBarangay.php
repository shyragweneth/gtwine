<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$user_id = $_POST['user_id'];
	$id = $_POST['id'];
	$barangay_name = strtoupper($_POST['barangay']);
	$city = $_POST['city'];

	$check = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(barangay_id) FROM tbl_barangay WHERE barangay_name='$barangay_name' AND city_id='$city' AND barangay_id!='$id'"));

	if($check[0] > 0){
		echo 2;
	}else{
		$query = mysqli_query($conn,"UPDATE tbl_barangay SET barangay_name='$barangay_name' WHERE barangay_id='$id'");

		if($query){

			// $action = 'Edit Details of Barangay'.getBarangay($id);
   //          $history = mysqli_query("INSERT INTO tbl_history(date_added, user_id, action) VALUES('$add_date','$user_id','$action')");
			echo 1;
		}else{
			echo 0;
		}
	}
?>