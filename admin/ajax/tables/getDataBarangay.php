<?php
	include '../../dbcon.php';

	$count = 1;
	$response['data'] = array();

	$result = mysqli_query($conn,"SELECT * FROM tbl_barangay ORDER BY city_id ASC");

	while($row = mysqli_fetch_array($result)){

		$city = $row['city_id'];
		$city_name = mysqli_fetch_array(mysqli_query($conn,"SELECT city_name FROM tbl_city WHERE city_id='$city'"));

		$encoder = $row['encoded_by'];
        $get_encoder = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM tbl_admin WHERE admin_id='$encoder'"));

		$list['barangay'] = $row['barangay_name'];
		$list['city'] = $city_name[0];
		$list['date'] = $row['date_added'];
		$list['encoded_by'] = $get_encoder != 0 ? $get_encoder['admin_first'].' '.$get_encoder['admin_last'] : 'Default Admin';
		$list['status'] = $row['status'];
		$list['action'] = '<center><button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#editBarangayModal'.$row['barangay_id'].'"><span class="fa fa-pencil"></span></button>	<button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#updateBarangayStatusModal'.$row['barangay_id'].'"><span class="fa fa-cog"></span></button></center>';

		array_push($response['data'], $list);
	}

	echo json_encode($response);

?>