<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$product = $_POST['product'];
	$supplier = $_POST['supplier'];
	$quantity = $_POST['quantity'];

	$get_inventory = mysqli_fetch_array(mysqli_query($conn,"SELECT inventory_id, inventory_quantity FROM tbl_inventory WHERE product_id='$product'"));
	$inventory_id = $get_inventory[0];

	$query = mysqli_query($conn,"INSERT INTO tbl_stocks(product_id, supplier_id, stock_quantity, encoded_by, date_added) VALUES('$product','$supplier','$quantity','0','$add_date')");

	if($query){

		$total = $quantity + $get_inventory[1];
		$update = mysqli_query($conn,"UPDATE tbl_inventory SET inventory_quantity='$total' WHERE inventory_id='$inventory_id'");
		if($update){
			echo 1;
		}else{
			echo 0;
		}
	}else{
	  	echo 0;
	}
?>