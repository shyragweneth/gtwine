<!DOCTYPE html>
<html lang="en" dir="ltr">
<head><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/css/bootstrap.min.css"><script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script><script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script><script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/js/bootstrap.min.js"></script><style>*, *::after, *::before {
margin: 0;
padding: 0;
box-sizing: border-box;
user-select: none;
}
/* Generic */
body {
width: 100%;
height: 100vh;
display: flex;
justify-content: center;
align-items: center;
font-family: 'Montserrat', sans-serif;
font-size: 12px;
background-color: #EDF2F0;
color: #B4B4B4;
}
/**/
.main {
position: relative;
width: 1000px;
height: 600px;
padding: 25px;
background-color: #FDFDFD;
}
.container {
display: flex;
justify-content: center;
align-items: center;
position: absolute;
top: 0;
width: 600px;
height: 100%;
padding: 25px;
background-color: #FDFDFD;
transition: 1.25s;
}
.form {
display: flex;
justify-content: center;
align-items: center;
flex-direction: column;
width: 100%;
height: 100%;
}
.form__icon {
object-fit: contain;
width: 30px;
margin: 0 5px;
opacity: .5;
transition: .15s;
}
.form__icon:hover {
opacity: 1;
transition: .15s;
cursor: pointer;
}
.form__input {
width: 350px;
height: 40px;
margin: 4px 0;
padding-left: 25px;
font-size: 13px;
letter-spacing: .15px;
border: none;
outline: none;
font-family: 'Montserrat', sans-serif;
color: black;
background-color: #F2F7F5;
font-weight: bold;
}
.form__span {
margin-top: 30px;
margin-bottom: 12px;
}
.form__link {
color: #2F2F2F;
font-size: 15px;
margin-top: 25px;
border-bottom: 1px solid #B4B4B4;
line-height: 2;
}
.title {
font-size: 34px;
font-weight: 700;
line-height: 3;
color: #ff8a00;
}
.description {
font-size: 14px;
letter-spacing: .25px;
text-align: center;
line-height: 1.6;
}
.button {
width: 200px;
height: 55px;
border-radius: 27.5px;
margin-top: 50px;
font-weight: 700;
font-size: 14px;
letter-spacing: 1.15px;
background-color: #ffa263;
color: #FDFDFD;
border: 2px solid #FDFDFD;
outline: none;
}
/**/
.a-container {
z-index: 100;
left: calc(100% - 600px );
}
.b-container {
left: calc(100% - 600px );
z-index: 0;
}
.switch {
display: flex;
justify-content: center;
align-items: center;
position: absolute;
top: 0;
left: 0;
height: 100%;
width: 400px;
padding: 50px;
z-index: 200;
transition: 1.25s;
background-image: linear-gradient(45deg, #e5703d, #e5703d);
overflow: hidden;
}
.switch__circle {
position: absolute;
width: 500px;
height: 500px;
border-radius: 50%;
background-image: linear-gradient(-45deg, #dd4e1e, #dd4e1e);
bottom: -60%;
left: -60%;
transition: 1.25s;
}
.switch__circle--t {	
top: -30%;
left: 60%;
width: 300px;
height: 300px;
}
.switch__container {
display: flex;
justify-content: center;
align-items: center;
flex-direction: column;
position: absolute;
width: 400px;
padding: 50px 55px;
transition: 1.25s;
}
.switch__title, .switch__description, .switch__button {
color: #FDFDFD;
}
.switch__button {
border: 2px solid #FDFDFD;
cursor: pointer;
}
.switch__button:hover {
transform: scale(1.015);
transition: .15s;
}
.switch__button:active {
transform: scale(0.9);
transition: .15s;
}
/**/
.is-txr {
left: calc(100% - 400px );
transition: 1.25s;
transform-origin: left;
}
.is-txl {
left: 0;
transition: 1.25s;
transform-origin: right;
}
.is-z200 {
z-index: 200;
transition: 1.25s;
}
.is-hidden {
visibility: hidden;
opacity: 0;
position: absolute;
transition: 1.25s;
}
.is-gx {
animation: is-gx 1.25s;
}
@keyframes is-gx {
0%, 10%, 100% {
width: 400px;
}
30%, 50% {
width: 500px;
}
}</style>


<meta charset="UTF-8">
<title>GT Wine - Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="./style.css">
</head>
<body>
<!-- partial:index.partial.html -->



<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
<meta charset="utf-8">
<link rel="stylesheet" type="text/css" href="main.css"><link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&amp;display=swap" rel="stylesheet">


<div class="main">
	<div class="container a-container" id="a-container">
		<form id="registerForm" method="POST" action="ajax/register.php">
			<div class="form">
				<h2 class="title">Create Account</h2>

				<input class="form__input" type="text" id="first" name="first" placeholder="First Name">
				<input class="form__input" type="text" id="last" name="last" placeholder="Last Name">
				<input class="form__input" type="text" id="number" name="number" placeholder="Mobile Number">
				<input class="form__input" type="email" id="email" name="email" placeholder="Email">
				<input class="form__input" type="text" id="reg_username" name="username" placeholder="Username">
				<input class="form__input" type="password" id="reg_password" name="password" placeholder="Password">
				<input class="form__input" type="password" id="confirm_password" placeholder="Confirm Password">

				<button type="button" class="button submit" onclick="register()">SIGN UP</button>
			</div>
		</form>
	</div>
	<div class="container b-container" id="b-container">
		<form method="POST" action="ajax/login.php">
			<div class="form" id="b-form">
				<h2 class="form_title title">Sign in to GT Wine</h2>
				<input class="form__input" type="text" id="username" name="username" placeholder="Username">
				<input class="form__input" type="password" id="password" name="password" placeholder="Password">
				<button type="submit" class="form__button button" name="submit">SIGN IN</button>
			</div>
		</form>
	</div>
	<div class="switch" id="switch-cnt">
		<div class="switch__circle"></div>
		<div class="switch__circle switch__circle--t"></div>
		<div class="switch__container" id="switch-c1">
			<h2 class="switch__title title">Welcome Back !</h2>
			<p class="switch__description description">To keep connected with us please login with your personal info</p>
			<button class="switch__button button switch-btn">SIGN IN</button>
		</div>
			<div class="switch__container is-hidden" id="switch-c2">
			<h2 class="switch__title title">Hello Friend !</h2>
			<p class="switch__description description">Enter your personal details and start drinking with us</p>
			<button class="switch__button button switch-btn">SIGN UP</button>
		</div>
	</div>
</div>
<script src="main.js"></script>


<!-- partial -->
<script src="./script.js"></script>


<script type="text/javascript">/*
Designed by: SELECTO
Original image: https://dribbble.com/shots/5311359-Diprella-Login
*/
let switchCtn = document.querySelector("#switch-cnt");
let switchC1 = document.querySelector("#switch-c1");
let switchC2 = document.querySelector("#switch-c2");
let switchCircle = document.querySelectorAll(".switch__circle");
let switchBtn = document.querySelectorAll(".switch-btn");
let aContainer = document.querySelector("#a-container");
let bContainer = document.querySelector("#b-container");
let allButtons = document.querySelectorAll(".submit");
let getButtons = (e) => e.preventDefault()
let changeForm = (e) => {
switchCtn.classList.add("is-gx");
setTimeout(function(){
switchCtn.classList.remove("is-gx");
}, 1500)
switchCtn.classList.toggle("is-txr");
switchCircle[0].classList.toggle("is-txr");
switchCircle[1].classList.toggle("is-txr");
switchC1.classList.toggle("is-hidden");
switchC2.classList.toggle("is-hidden");
aContainer.classList.toggle("is-txl");
bContainer.classList.toggle("is-txl");
bContainer.classList.toggle("is-z200");
}
let mainF = (e) => {
for (var i = 0; i < allButtons.length; i++)
allButtons[i].addEventListener("click", getButtons );
for (var i = 0; i < switchBtn.length; i++)
switchBtn[i].addEventListener("click", changeForm)
}
window.addEventListener("load", mainF);
</script>

<script type="text/javascript">
	
$(document).ready( function(){

});

function register() {
    var first = $('#first').val();
    var last = $('#last').val();
    var number = $('#number').val();
    var email = $('#email').val();
    var username = $('#reg_username').val();
    var password = $('#reg_password').val();
    var confirm = $('#confirm_password').val();

    if (password != confirm) {
        alert('Password and Confirmation Did Not Match! Please Try Again!');
        $('#reg_password').val('');
        $('#confirm_password').val('');
    } else if (first == '' || last == '') {
        alert('Please Complete Name!');
    } else if (number == '' || email == '') {
        alert('Please Complete Contact Details!');
    } else {
        // Submit the form normally
        $('#registerForm').submit();
    }
}



// function login(){
// 	var username  = $('#username').val();
// 	var password  = $('#password').val();

// 	if(username == '' || password == ''){
// 		alert('Plase Complete All Fields!');
// 	}else{
// 		$.post('ajax/login.php',
// 			{
// 				username:username,
// 				password:password
// 			},function(data){
// 				alert(data);
// 		});
// 	}
// }


</script>
</body>
</html>