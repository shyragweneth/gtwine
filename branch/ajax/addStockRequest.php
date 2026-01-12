<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$product = $_POST['product'];
	$branch = $_POST['branch'];
	$user = $_POST['user'];

	$query = mysqli_query($conn, "INSERT INTO tbl_stockrequest(branch_id, product_id, date_added, encoded_by, status) VALUES('$branch','$product','$add_date','$user','Pending')");

	if($query){
		echo 1;
	}else{
		echo 0;
	}
	
?>