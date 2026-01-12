<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$branch = $_POST['branch'];
	$user_id = $_POST['user_id'];
	$first = strtoupper($_POST['first']);
	$last = strtoupper($_POST['last']);
	$username = $_POST['username'];
	$password = $_POST['password'];

	$check_username = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(branchUser_id) FROM tbl_branchuser WHERE username='$username' AND branch_id='$branch'"));

	if($check_username[0] > 0){
		echo 5;
	}else{
		$check_password = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(branchUser_id) FROM tbl_branchuser WHERE password='$password' AND branch_id='$branch'"));
		if($check_password[0] > 0){
			echo 4;
		}else{
			$check_user = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(branchUser_id) FROM tbl_branchuser WHERE branchUser_first='$first' AND branchUser_last='$last' AND branch_id='$branch'"));
			if($check_user[0] > 0){
				echo 3;
			}else{
				$add_user = mysqli_query($conn,"INSERT INTO tbl_branchuser(branchUser_first, branchUser_last, username, password, branch_id, date_added, encoded_by, status) values('$first','$last','$username','$password','$branch','$add_date','$user_id','Active')");
				$last_id = mysqli_insert_id($conn);
				if($add_user){
					$query = mysqli_query($conn,"INSERT INTO tbl_users(unique_id, username, password, role_id, branch_id, status) VALUES('$last_id','$username','$password','1','$branch','Active')");
					if($query){
						echo 1;
					}else{
						echo 0;
					}
				}else{
					echo 2;
				}
			}
		}
	}

?>