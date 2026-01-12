<?php
	include '../dbcon.php';

	$quantity = $_POST['quantity'];
	$branch_id = $_POST['b_id'];
	$product_id = $_POST['p_id'];

	$total = $quantity + 1;

	$get_inventory = mysqli_fetch_array(mysqli_query($conn,"SELECT branchInventory_quantity FROM tbl_branchinventory WHERE branch_id='$branch_id' AND product_id='$product_id'"));

	if($total >= $get_inventory[0]){
		echo $get_inventory[0];
	}else{
		echo $total;
	}

	
?>