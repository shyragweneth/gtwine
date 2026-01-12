<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$customer_id = $_POST['customer_id'];
	$branch_id = $_POST['branch_id'];
	$product_id = $_POST['product_id'];
	$quantity = $_POST['quantity'];

	$check_cart = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(cart_id) FROM tbl_cart WHERE branch_id!='$branch_id' AND status='Cart'"));


	if($check_cart[0] > 0){
		echo 2;
	}else{
		$query = mysqli_query($conn,"INSERT INTO tbl_cart(customer_id, branch_id, product_id, quantity, date_added, status) VALUES('$customer_id','$branch_id','$product_id','$quantity','$add_date','Cart')");

		if($query){
			echo 1;
		}else{
			echo 0;
		}
	}
	

?>