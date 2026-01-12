<?php
	include '../../dbcon.php';

	$count = 1;
	$response['data'] = array();
	$branch = isset($_POST['branch']) && $_POST['branch'] !== '' ? $_POST['branch'] : (isset($_SESSION['branch']) ? $_SESSION['branch'] : '');
	// Normalize branch to integer id
	$branch = intval($branch);

	// Debugging: log received branch id
	error_log("[getDataBranchReservations] branch param: " . $branch);

	// Show all pending, approved, and paid/delivered orders
	$sql = "SELECT ph.* FROM tbl_paymenthead ph
		LEFT JOIN tbl_order_tracking ot ON ph.paymentHead_id = ot.paymentHead_id
		WHERE ph.branch_id='$branch' 
		AND (ph.status='Pending' OR ph.status='Approved' OR ph.status='Paid' OR ot.status='pending_approval' OR ot.status='finished')
		ORDER BY ph.paymentHead_id DESC";
	error_log("[getDataBranchReservations] SQL: " . $sql);
	$result = mysqli_query($conn, $sql);
	if ($result) {
		error_log("[getDataBranchReservations] rows: " . mysqli_num_rows($result));
	} else {
		error_log("[getDataBranchReservations] query error: " . mysqli_error($conn));
	}

	while($row = mysqli_fetch_array($result)){

		$customer_id = $row['customer_id'];
		$get_customer = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM tbl_customers WHERE customer_id='$customer_id'"));


		$list['customer'] = ucfirst($get_customer[1]).' '.ucfirst($get_customer[2]);
		$list['code'] = $row['payment_code'];
		$list['total'] = number_format($row['total'], 2);
		$list['date_added'] = date("F d, Y", strtotime($row['date_added']));
		$list['pickup'] = date("F d, Y", strtotime($row['pick_date'])).' -- '.date("h:i A", strtotime($row['pick_time']));	
		if($row['status'] == 'Pending'){
			$list['status'] = '<span class="badge badge-danger" style="font-weight:bold;font-size: 100%;">'.$row['status'].'</span>';
			$list['action'] = '<button class="btn btn-primary" data-toggle="modal" data-target="#viewCart'.$row['paymentHead_id'].'"><i class="fa fa-eye"></i></button> <button class="btn btn-warning" data-toggle="modal" data-target="#approveCart'.$row['paymentHead_id'].'"><i class="fa fa-check"></i></button> <button class="btn btn-danger" data-toggle="modal" data-target="#deleteCart'.$row['paymentHead_id'].'"><i class="fa fa-close"></i></button>';
		}else if($row['status'] == 'Approved'){
			$list['status'] = '<span class="badge badge-warning" style="font-weight:bold;font-size: 100%;">'.$row['status'].'</span>';
			$list['action'] = '<button class="btn btn-primary" data-toggle="modal" data-target="#viewCart'.$row['paymentHead_id'].'"><i class="fa fa-eye"></i></button> <button class="btn btn-warning" data-toggle="modal" data-target="#pickUpCart'.$row['paymentHead_id'].'"><i class="fa fa-shopping-cart"></i></button>';
		}else if($row['status'] == 'Paid'){
			// Display as Sales in reservations when payment has been completed
			$list['status'] = '<span class="badge badge-success" style="font-weight:bold;font-size: 100%;">Sales</span>';
			$list['action'] = '<button class="btn btn-primary" data-toggle="modal" data-target="#viewCart'.$row['paymentHead_id'].'"><i class="fa fa-eye"></i></button>';
		}else{
			$list['status'] = '<span class="badge badge-primary" style="font-weight:bold;font-size: 100%;">'.$row['status'].'</span>';
			$list['action'] = '<button class="btn btn-primary" data-toggle="modal" data-target="#viewCart'.$row['paymentHead_id'].'"><i class="fa fa-eye"></i></button>';
		}
		


		array_push($response['data'], $list);
	}

	echo json_encode($response);

?>