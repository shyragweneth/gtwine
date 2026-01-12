<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$first = ucfirst($_POST['first']);
	$last = ucfirst($_POST['last']);
	$username = $_POST['username'];
	$password = $_POST['password'];
	$user_id = $_POST['user_id'];

	$check = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(admin_id) FROM tbl_admin WHERE admin_first='$first' AND admin_last='$last'"));
	$check_username = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(admin_id) FROM tbl_admin WHERE username='$username'"));
	$check_password = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(admin_id) FROM tbl_admin WHERE password='$password'"));

	if($check[0] > 0){
		echo 2;
	}else{
		 if($check_username[0] > 0){
		 	echo 3;
		 }else{
		 	if($check_password[0] > 0){
		 		echo 4;
		 	}else{
		 		$query = mysqli_query($conn,"INSERT INTO tbl_admin(admin_first, admin_last, username, password, date_added, encoded_by, status) VALUES('$first','$last','$username','$password','$add_date','$user_id','Active')");
				$last = mysqli_insert_id($conn);

				if($query){
					$insert = mysqli_query($conn,"INSERT INTO tbl_users(unique_id, username, password, role_id, branch_id, status) VALUES('$last','$username','$password','0','0','Active')");
					if($insert){
						echo 1;
					}else{
						echo 0;
					}	
				}else{
					echo 0;
				}
			}
		}
		
	}
?>