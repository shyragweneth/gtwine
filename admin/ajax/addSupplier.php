<?php
	include '../dbcon.php';


	$add_date = date('Y/m/d');
	$supplier = strtoupper($_POST['supplier']);
	$number = $_POST['number'];
	$city = $_POST['city'];
	$barangay = $_POST['barangay'];
	$street = $_POST['street'];

	$check = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(supplier_id) FROM tbl_supplier WHERE city_id='$city' AND barangay_id='$barangay' AND supplier_street='$street'"));
	

	if($check[0] > 0){
		echo 2;
	}else{
		$insertsupplier = mysqli_query($conn,"INSERT INTO tbl_supplier(supplier_name, supplier_number, city_id, barangay_id, supplier_street, date_added, encoded_by, status) VALUES('$supplier','$number','$city','$barangay','$street','$add_date','0','Active')");
		if($insertsupplier){
			echo 1;
		}else{
			echo 0;
		}
	}


?>