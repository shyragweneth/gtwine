<?php

	session_start();
	include 'dbcon.php';

	if(isset($_POST['login'])){
		$username = $_POST['user'];
		$password = $_POST['pass'];
		
		$check_match = mysqli_fetch_array(mysqli_query($conn, "SELECT user_id,role_id,branch_id,unique_id FROM tbl_users WHERE username='$username' AND password='$password' AND status='Active' AND role_id!='2'"));
		$id=$check_match[0];
		$branch=$check_match[2];
		$unique_id = $check_match[3];

		if ($check_match[0] > 0){
			if($check_match[1] > 0){
				$_SESSION['id']=$id;
				$_SESSION['branch']=$branch;
				$_SESSION['unique']=$unique_id;
				echo "<script type='text/javascript'>document.location='branch/home.php'</script>"; 
			}else{
				$_SESSION['id']=$id;
				$_SESSION['unique']=$unique_id;
				echo "<script type='text/javascript'>document.location='admin/home.php'</script>"; 
			}
			 			
		} 
		else{
			echo "<script type='text/javascript'>alert('Invalid Username or Password!');
			document.location='index.php'</script>";
		}
	}
?>