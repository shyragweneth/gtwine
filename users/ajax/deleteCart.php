<?php
	include '../dbcon.php';

	$id = $_POST['id'];

	$query = mysqli_query($conn,"DELETE FROM tbl_cart WHERE cart_id='$id'");

	if($query){
		echo 1;
	}else{
		echo 0;
	}
?>