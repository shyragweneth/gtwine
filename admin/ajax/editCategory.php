<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$user_id = $_POST['user_id'];
	$id = $_POST['id'];
	$category = strtoupper($_POST['category']);

	$check = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(category_id) FROM tbl_category WHERE category_id!='$id' AND category_name='$category'"));

	if($check[0] > 0){
		echo 2;
	}else{

		$query = mysqli_query($conn,"UPDATE tbl_category SET category_name='$category'WHERE category_id='$id'");

		if($query){
			echo 1;
		}else{
			echo 0;
		}
	}

?>