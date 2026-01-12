<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$barangay = strtoupper($_POST['barangay']);
	$city = $_POST['city'];
	// $user_id = $_POST['user_id'];

	$check = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(barangay_id) FROM tbl_barangay WHERE barangay_name='$barangay' AND city_id='$city'"));

	if($check[0] > 0){
		echo 2;
	}else{
		$query = mysqli_query($conn,"INSERT INTO tbl_barangay(barangay_name, city_id, date_added, encoded_by, status) VALUES('$barangay','$city','$add_date','0','Active')");

		if($query){
			echo 1;
		}else{
			echo 0;
		}
	}
?>