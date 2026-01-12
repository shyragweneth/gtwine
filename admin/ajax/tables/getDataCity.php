<?php
	include '../../dbcon.php';

	$count = 1;
	$response['data'] = array();

	$result = mysqli_query($conn,"SELECT * FROM tbl_city ORDER BY city_name ASC");

	while($row = mysqli_fetch_array($result)){

		$encoder = $row['encoded_by'];
        $get_encoder = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM tbl_admin WHERE admin_id='$encoder'"));

		$list['city'] = $row['city_name'];
		$list['date'] = $row['date_added'];
		$list['encoded_by'] = $get_encoder != 0 ? $get_encoder['admin_first'].' '.$get_encoder['admin_last'] : 'Default Admin';
		$list['status'] = $row['status'];
		$list['action'] = '<center><button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#editCityModal'.$row['city_id'].'"><span class="fa fa-pencil"></span></button>	<button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#updateCityStatusModal'.$row['city_id'].'"><span class="fa fa-cog"></span></button></center>';

		array_push($response['data'], $list);
	}

	echo json_encode($response);

?>