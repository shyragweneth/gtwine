<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$user_id = $_POST['user_id'];
	$id = $_POST['id'];
	$supplier_name = strtoupper($_POST['supplier']);
	$supplierNumber = $_POST['supplierNum'];

	$check = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(supplier_id) FROM tbl_supplier WHERE supplier_name='$supplier_name' AND supplier_id!='$id'"));

	if($check[0] > 0){
		echo 2;
	}else{
		$query = mysqli_query($conn,"UPDATE tbl_supplier SET supplier_name='$supplier_name', supplier_number='$supplierNumber' WHERE supplier_id='$id'");

		if($query){
			echo 1;
		}else{
			echo 0;
		}
	}
?>