<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$user_id = $_POST['user_id'];
	$id = $_POST['id'];
	$branch_name = strtoupper($_POST['branch']);
	$branchNumber = $_POST['branchNum'];

	$check = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(branch_id) FROM tbl_branch WHERE branch_name='$branch_name' AND branch_id!='$id'"));

	if($check[0] > 0){
		echo 2;
	}else{
		$query = mysqli_query($conn,"UPDATE tbl_branch SET branch_name='$branch_name', branch_number='$branchNumber' WHERE branch_id='$id'");

		if($query){
			echo 1;
		}else{
			echo 0;
		}
	}
?>