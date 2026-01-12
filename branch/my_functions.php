<?php

function getCity($city_id){
	include 'dbcon.php';

	$get_city = mysqli_fetch_array(mysqli_query($conn, "SELECT city_name FROM tbl_city WHERE city_id='$city_id'"));

	return $get_city[0];
}

function getBarangay($barangay_id){
	include 'dbcon.php';

	$get_barangay = mysqli_fetch_array(mysqli_query($conn, "SELECT barangay_name FROM tbl_barangay WHERE barangay_id='$barangay_id'"));

	return $get_barangay[0];
}

function getbranch($branch_id){
	include 'dbcon.php';

	$get_branch = mysqli_fetch_array(mysqli_query($conn, "SELECT branch_name FROM tbl_branch WHERE branch_id='$branch_id'"));

	return $get_branch[0];
}

function getBranchUser($user_id){
	include 'dbcon.php';

	$get_encoder = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM tbl_branchuser WHERE branchUser_id='$user_id'"));

	return $get_encoder['branchUser_first'].' '.$get_encoder['branchUser_last'];
	
}


?>