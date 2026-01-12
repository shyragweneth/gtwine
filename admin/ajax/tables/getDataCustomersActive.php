<?php
	include '../../dbcon.php';

	$count = 1;
	$response['data'] = array();

	$result = mysqli_query($conn,"SELECT * FROM tbl_customers WHERE status='Active' ORDER BY customer_first ASC");

	while($row = mysqli_fetch_array($result)){


		$list['name'] = $row['customer_first'].' '.$row['customer_last'];
		$list['number'] = $row['customer_number'];
		$list['email'] = $row['customer_email'];
		$list['date_added'] = $row['date_added'];
		$list['status'] = $row['status'];
		$list['action'] = '<button class="btn btn-sm btn-primary" data-toggle="modal" data-target="view'.$row['customer_id'].'"><span class="fa fa-eye"></span></button></center> <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="approve'.$row['customer_id'].'"><span class="fa fa-cog"></span></button></center>';

		array_push($response['data'], $list);
	}

	echo json_encode($response);

?>