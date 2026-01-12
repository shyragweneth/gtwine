<?php

function getCity($city_id){
	include 'dbcon.php';

	$get_city = mysqli_fetch_array(mysqli_query($conn,"SELECT city_name FROM tbl_city WHERE city_id='$city_id'"));

	return $get_city[0];
}

function getBarangay($barangay_id){
	include 'dbcon.php';

	$get_barangay = mysqli_fetch_array(mysqli_query($conn,"SELECT barangay_name FROM tbl_barangay WHERE barangay_id='$barangay_id'"));

	return $get_barangay[0];
}

function getbranch($branch_id){
	include 'dbcon.php';

	$get_branch = mysqli_fetch_array(mysqli_query($conn,"SELECT branch_name FROM tbl_branch WHERE branch_id='$branch_id'"));

	return $get_branch[0];
}

function getBranchUser($user_id){
	include 'dbcon.php';

	$get_encoder = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM tbl_branchuser WHERE branchUser_id='$user_id'"));

	return $get_encoder['branchUser_first'].' '.$get_encoder['branchUser_last'];
	
}

function getAdmin($user_id){
	include 'dbcon.php';

	$get_encoder = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM tbl_admin WHERE admin_id='$user_id'"));

	return $get_encoder['admin_first'].' '.$get_encoder['admin_last'];
	
}

// function getEncoder($encoded_by){

// 	$get_id = mysqli_fetch_array(mysqli_query("SELECT unique_id,role_id FROM tbl_users WHEREr user_id='$encoded_by'"));
// 	$id = $get_id[0];
// 	$role = $get_id[1];

// 	if($role == 1){
// 		$get_encoder = mysqli_fetch_array(mysqli_query("SELECT * FROM tbl_branchuser WHERE branchUser_id='$id'"));
// 		return $get_encoder['branchUser_first'].' '.$get_encoder['branchUser_last'];
// 	}else{
// 		$get_encoder = mysqli_fetch_array(mysqli_query("SELECT * FROM tbl_admin WHERE admin_id='$id'"));
// 		return $get_encoder['admin_first'].' '.$get_encoder['admin_last'];
// 	}
	
// }


?>