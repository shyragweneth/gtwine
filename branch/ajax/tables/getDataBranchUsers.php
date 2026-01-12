<?php
	include '../../dbcon.php';

	$count = 1;
	$branch = $_POST['branch'];
	$response['data'] = array();

	$result = mysqli_query($conn, "SELECT * FROM tbl_branchuser WHERE branch_id='$branch' ORDER BY branchUser_last ASC");

	while($row = mysqli_fetch_array($result)){

		// $encoder = $row['encoded_by'];
        // $get_id = mysqli_fetch_array(mysqli_query($conn, "SELECT unique_id,role_id FROM tbl_users WHERE user_id='$encoder'"));
        // $id_get = $get_id[0];
        // if($get_id[1] == 0){
        // 	$get_encoder = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM tbl_admin WHERE admin_id='$id_get'"));
        // }else{
        // 	$get_encoder = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM tbl_branchuser WHERE branchUser_id='$id_get'"));
        // }
        
        
        // if($row['branchUser_first'] == ''){
        // 	$list['name'] = 'Defualt Branch User';
        // }else{
        // 	$list['name'] = $row['branchUser_first'].' '.$row['branchUser_last'];
        // }
		$list['username'] = $row['username'];
		$list['password'] = '*****';
		$list['date'] = $row['date_added'];
		// $list['encoded_by'] = $get_encoder[1].' '.$get_encoder[2];
		$list['status'] = $row['status'];
		$list['action'] = '<center><button class="btn btn-sm btn-danger" onclick="updatebranchUserStatusModal('.$row['branchUser_id'].')"><span class="fa fa-cog"></span></button></center>';

		array_push($response['data'], $list);
	}

	echo json_encode($response);

?>

