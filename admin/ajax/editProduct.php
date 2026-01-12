<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$user_id = $_POST['user_id'];
	$id = $_POST['id'];
	$price = $_POST['price'];


	$query = mysqli_query($conn,"UPDATE tbl_product SET product_price='$price'WHERE product_id='$id'");

	if($query){
		echo 1;
	}else{
		echo 0;
	}

?>