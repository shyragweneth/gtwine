<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$user_id = $_POST['user_id'];
	$id = $_POST['id'];
	$city = strtoupper($_POST['city']);

	$check = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(city_id) FROM tbl_city WHERE city_id!='$id' AND city_name='$city'"));

	if($check[0] > 0){
		echo 2;
	}else{

		$query = mysqli_query($conn,"UPDATE tbl_city SET city_name='$city'WHERE city_id='$id'");

		if($query){
			echo 1;
		}else{
			echo 0;
		}
	}

?>