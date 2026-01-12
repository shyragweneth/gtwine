<?php
	include '../../dbcon.php';

	$count = 1;
	$response['data'] = array();

	$result = mysqli_query($conn,"SELECT * FROM tbl_admin ORDER BY admin_first ASC");

	while($row = mysqli_fetch_array($result)){

		$encoder = $row['encoded_by'];
		$get_encoder = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM tbl_admin WHERE admin_id='$encoder'"));

		

		$list['name'] = $row['admin_first'].' '.$row['admin_last'];
		$list['username'] = $row['username'];
		$list['date'] = $row['date_added'];
		if($encoder == 0){
			$list['encoded_by'] = 'Default Admin';
		}else{
			$list['encoded_by'] = $get_encoder['admin_first'].' '.$get_encoder['admin_last'];
		}
		$list['status'] = $row['status'];
		$list['action'] = '<center><button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#updateAdminStatusModal'.$row['admin_id'].'"><span class="fa fa-cog"></span></button></center>';

		array_push($response['data'], $list);
	}

	echo json_encode($response);

?>