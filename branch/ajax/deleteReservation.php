<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$head_id = $_POST['id'];
	$user_id = $_POST['user_id'];
	$branch = $_POST['branch'];

	$get_carts = mysqli_query($conn, "SELECT cart_id FROM tbl_paymentbody WHERE paymentHead_id='$head_id'");
	while($carts=mysqli_fetch_array($get_carts)){
		$cart = $carts[0];

		$delete_cart = mysqli_query($conn, "DELETE FROM tbl_cart WHERE cart_id='$cart'");
		if($delete_cart){
			$delete_body = mysqli_query($conn, "DELETE FROM tbl_paymentbody WHERE cart_id='$cart' AND paymentHead_id='$head_id'");
			if($delete_body){
				$delete_head = mysqli_query($conn, "DELETE FROM tbl_paymenthead WHERE paymentHead_id='$head_id'");
				if($delete_head){
					echo 1;
				}else{
					echo 0;
				}
			}
		}else{
			echo 0;
		}
	}
?>