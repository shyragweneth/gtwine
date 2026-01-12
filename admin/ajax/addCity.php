<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$city = strtoupper($_POST['city']);
	$user_id = $_POST['user_id'];

	$check = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(city_id) FROM tbl_city WHERE city_name='$city'"));

	if($check[0] > 0){
		echo 2;
	}else{
		$query = mysqli_query($conn,"INSERT INTO tbl_city(city_name, date_added, encoded_by, status) VALUES('$city','$add_date','$user_id','Active')");

		if($query){
			echo 1;
		}else{
			echo 0;
		}
	}
?>