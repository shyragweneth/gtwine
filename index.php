<!DOCTYPE html>
<html lang="en">
<head>
	<title>GT WINE</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="images/icons/favicon.ico"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
<!--===============================================================================================-->
</head>
<body>
	
	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
				<div class="login100-form validate-form p-l-55 p-r-55 p-t-178">
					<span class="login100-form-title">
						Sign In
					</span>

					<form method = "POST" action = "login.php" class="login100-form validate-form">
						<div class="wrap-input100 validate-input m-b-16" data-validate="Please enter username">
							<input id="user" class="input100" type="text" name="user" placeholder="Username" required>
							<span class="focus-input100"></span>
						</div>

						<div class="wrap-input100 validate-input" data-validate = "Please enter password">
							<input id="pass" class="input100" type="password" name="pass" placeholder="Password" required>
							<span class="focus-input100"></span>
						</div>
						<br>
						<div class="container-login100-form-btn">
							<button class="login100-form-btn" name="login">Login</button>
						</div>
					</form>

					<div class="flex-col-c p-t-170 p-b-40">
					</div>
				</div>
			</div>
		</div>
	</div>
	
	
<!--===============================================================================================-->
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/daterangepicker/moment.min.js"></script>
	<script src="vendor/daterangepicker/daterangepicker.js"></script>
<!--===============================================================================================-->
	<script src="vendor/countdowntime/countdowntime.js"></script>
<!--===============================================================================================-->
	<script src="js/main.js"></script>

<script type="text/javascript">
// $(document).ready( function(){
// });

function loginUser(){
	var username = $('#user').val();
	var password = $('#pass').val();
	if(username == ''){
		alert('Please Enter Username!!');
		$('#pass').val('');
	}else if(password == ''){
		alert('Please Enter Password!!');
	}else{
		$.post('login.php',
			{
				username:username,
				password:password
			},function(data){
				var datas = data.split('`');
				if(datas[0] > 0){
					if(datas[1] == 1){
						alert('Welcome Back Admin');
						document.location='admin/home.php?id='+datas[0];
					}else{
						alert('Welcome Back Member');
						document.location='user/home.php?id='+datas[0];
					}			
				}else{
					alert('Invalid Credentials');
					$('#user').val('');
					$('#pass').val('');
				}
			});
	}
}

</script>

</body>
</html>