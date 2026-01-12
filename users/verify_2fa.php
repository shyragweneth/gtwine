<?php
session_start();
include 'dbcon.php';

if(!isset($_SESSION['pending_2fa_user']) || empty($_SESSION['pending_2fa_user'])){
    header("Location: login.php");
    exit;
}

$pending_id = $_SESSION['pending_2fa_user'];
$user = mysqli_fetch_array(
    mysqli_query($conn, "SELECT username FROM tbl_customers WHERE customer_id='$pending_id'")
);
$username = $user['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>GT Wine – Verify 2FA</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Montserrat',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#EDF2F0;
}

.main{
    width:900px;
    height:550px;
    background:#fff;
    border-radius:20px;
    display:flex;
    overflow:hidden;
    box-shadow:0 20px 50px rgba(0,0,0,.15);
}

/* LEFT PANEL */
.left{
    width:40%;
    background:linear-gradient(45deg,#ffa850,#ff9325);
    color:#fff;
    padding:50px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.left h2{
    font-size:32px;
    font-weight:800;
    margin-bottom:15px;
}

.left p{
    font-size:14px;
    line-height:1.6;
    opacity:.9;
}

/* RIGHT PANEL */
.right{
    width:60%;
    display:flex;
    align-items:center;
    justify-content:center;
}

.form{
    width:100%;
    max-width:380px;
    text-align:center;
}

.form h2{
    font-size:28px;
    color:#ffc47a;
    font-weight:800;
    margin-bottom:10px;
}

.form p{
    font-size:14px;
    color:#777;
}

.username{
    margin-top:10px;
    font-weight:700;
    color:#ffc47a;
}

.code-input{
    margin:30px auto 10px;
    width:100%;
    height:55px;
    font-size:26px;
    letter-spacing:10px;
    text-align:center;
    border-radius:30px;
    border:none;
    background:#F2F7F5;
    outline:none;
    font-weight:700;
}

.code-input:focus{
    box-shadow:0 0 0 3px rgba(206, 128, 54, 0.73);
}

.button{
    width:200px;
    height:55px;
    border-radius:30px;
    margin-top:25px;
    border:none;
    background:#ff9325;
    color:#fff;
    font-weight:700;
    letter-spacing:1px;
    cursor:pointer;
    transition:.2s;
}

.button:hover{
    background:#ff9325;
    transform:translateY(-2px);
}

.back{
    margin-top:25px;
    display:block;
    font-size:14px;
    color:#777;
    text-decoration:none;
}

.back:hover{
    color:#34A89A;
}
</style>
</head>

<body>

<div class="main">

    <!-- LEFT INFO -->
    <div class="left">
        <h2>Security Check</h2>
        <p>
            For your protection, we require a one-time code from your authenticator app
            before completing the login.
        </p>
    </div>

    <!-- RIGHT FORM -->
    <div class="right">
        <div class="form">
            <h2>Two-Factor Authentication</h2>
            <p>Enter the 6-digit code</p>
            <div class="username"><?php echo htmlspecialchars($username); ?></div>

            <form method="POST" action="ajax/verify_2fa_login.php">
                <input
                    type="text"
                    name="code"
                    class="code-input"
                    placeholder="000000"
                    maxlength="6"
                    inputmode="numeric"
                    required
                    autofocus
                >
                <button type="submit" class="button">VERIFY</button>
            </form>

            <a href="login.php" class="back">← Back to Login</a>
        </div>
    </div>

</div>

</body>
</html>
