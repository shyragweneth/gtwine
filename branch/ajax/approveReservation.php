<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$head_id = $_POST['id'];
	$user_id = $_POST['user_id'];
	$branch = $_POST['branch'];

	$update_head = mysqli_query($conn, "UPDATE tbl_paymenthead SET status='Approved', approve_by='$user_id', approve_date='$add_date' WHERE paymentHead_id='$head_id'");

	if($update_head){
		// Also update the order tracking status to approved
		$update_tracking = mysqli_query($conn, "UPDATE tbl_order_tracking SET status='approved' WHERE paymentHead_id='$head_id'");
		
		$get_carts = mysqli_query($conn, "SELECT cart_id FROM tbl_paymentbody WHERE paymentHead_id='$head_id'");
		while($carts=mysqli_fetch_array($get_carts)){

			$cart = $carts[0];
			$datas = mysqli_fetch_array(mysqli_query($conn, "SELECT product_id, quantity FROM tbl_cart WHERE cart_id='$cart'"));

			$product_id = $datas[0];
			$quantity = $datas[1];
			$get_price = mysqli_fetch_array(mysqli_query($conn, "SELECT product_price FROM tbl_product WHERE product_id='$product_id'"));

			$price = $get_price[0];
			$total = $price * $quantity;
			$update_cart = mysqli_query($conn, "UPDATE tbl_cart SET price='$price', total='$total' WHERE cart_id='$cart'");
			if($update_cart){

				$get_quantity = mysqli_fetch_array(mysqli_query($conn, "SELECT branchInventory_quantity FROM tbl_branchinventory WHERE branch_id='$branch' AND product_id='$product_id'"));

				$left = $get_quantity[0] - $quantity;

				if($left < 0){
					mysqli_query($conn, "UPDATE tbl_paymenthead SET status='Pending', approve_by='$user_id', approve_date='$add_date' WHERE paymentHead_id='$head_id'");
					mysqli_query($conn, "UPDATE tbl_order_tracking SET status='pending_approval' WHERE paymentHead_id='$head_id'");
					echo 0;
				}else{
					$update_inv = mysqli_query($conn, "UPDATE tbl_branchinventory SET branchInventory_quantity='$left' WHERE branch_id='$branch' AND product_id='$product_id'");
					if($update_inv){
						echo 1;
					}else{
						echo 0;
					}
				}
			}else{
				echo 0;
			}
		}
	}else{
		echo 0;
	}

	// if($update_head){
	// 	echo 1;
	// }else{
	// 	echo 0;
	// }
?>