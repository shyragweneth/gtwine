<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$head_id = $_POST['id'];
	$user_id = $_POST['user_id'];
	$branch = $_POST['branch'];
	$year = date('Y');
	$month = date('m');
	$day = date('d');

	$update_head = mysqli_query($conn, "UPDATE tbl_paymenthead SET status='Sales', receive_by='$user_id', receive_date='$add_date', sales_day='$day', sales_month='$month', sales_year='$year' WHERE paymentHead_id='$head_id'");

	if($update_head){

		$query = mysqli_query($conn, "SELECT cart_id FROM tbl_paymentbody WHERE paymentHead_id='$head_id'");
		while($data=mysqli_fetch_array($query)){
			$cart = $data[0];

			$update_cart = mysqli_query($conn, "UPDATE tbl_cart SET status='Paid', done_date='$add_date' WHERE cart_id='$cart'");

			echo 1;
		}
	}else{
		echo 0;
	}
?>