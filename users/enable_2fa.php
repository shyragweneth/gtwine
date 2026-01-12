<?php
session_start();
include 'dbcon.php';

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../vendor/phpgangsta/googleauthenticator/PHPGangsta/GoogleAuthenticator.php';

$ga = new PHPGangsta_GoogleAuthenticator();

// ✅ Generate secret ONCE
$secret = $ga->createSecret();

// ✅ Save secret to DB
$user_id = $_SESSION['id'];

mysqli_query($conn, "
    UPDATE tbl_customers
    SET twofa_secret = '$secret'
    WHERE customer_id = '$user_id'
");

// ✅ Generate QR Code
$qrCodeUrl = $ga->getQRCodeGoogleUrl(
    'GT Wine (' . $user_id . ')',
    $secret
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>GT Wine - Enable 2FA</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&display=swap" rel="stylesheet">

<style>
* {
    box-sizing: border-box;
    font-family: 'Montserrat', sans-serif;
}

body {
    width: 100%;
    height: 100vh;
    background-color: #EDF2F0;
    display: flex;
    justify-content: center;
    align-items: center;
}

.main {
    width: 900px;
    height: 520px;
    background: #FDFDFD;
    display: flex;
    border-radius: 10px;
    overflow: hidden;
}

/* LEFT PANEL */
.left {
    width: 60%;
    padding: 50px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    margin-bottom: 20px;
}

.left h2 {
    font-size: 30px;
    color: #2e3a39ff;
    margin-bottom: 10px;
}

.left p {
    text-align: center;
    color: #555;
    font-size: 14px;
    margin-bottom: 20px;
}

.qr {
    margin: 20px 0;
}

.qr img {
    width: 180px;
    height: 180px;
}

.secret {
    background: #F2F7F5;
    padding: 10px 20px;
    border-radius: 5px;
    font-weight: bold;
    letter-spacing: 1px;
    color: #333;
    margin-top: 10px;
}

/* BUTTON */
.button {
    width: 220px;
    height: 50px;
    margin-top: 30px;
    border-radius: 25px;
    border: none;
    font-weight: 700;
    letter-spacing: 1px;
    color: #fff;
    background: #ff9325;
    cursor: pointer;
}

.button:hover {
    background: #ff9325;
}

/* RIGHT PANEL */
.right {
    width: 40%;
    background-image: linear-gradient(45deg, #ffa850, #ffb971);
    color: #fff;
    padding: 50px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.right h3 {
    font-size: 26px;
    margin-bottom: 15px;
}

.right p {
    font-size: 14px;
    line-height: 1.6;
    opacity: 0.95;
}
</style>
</head>

<body>

<div class="main">

    <!-- LEFT -->
    <div class="left">
        <h2>Enable Two-Factor Authentication</h2>
        <p>
            Scan the QR code using <strong>Google Authenticator</strong> or
            <strong>Authy</strong>.
        </p>

        <div class="qr">
            <img src="<?php echo $qrCodeUrl; ?>" alt="2FA QR Code">
        </div>

        <div class="secret">
            Manual Key: <?php echo $secret; ?>
        </div>

        <a href="index.php">
            <button class="button">CONTINUE</button>
        </a>
    </div>

    <!-- RIGHT -->
    <div class="right">
        <h3>Extra Security 🔐</h3>
        <p>
            Two-Factor Authentication adds an additional layer of protection
            to your account by requiring a time-based code during login.
        </p>
        <p style="margin-top:15px;">
            Once enabled, you will be asked for a 6-digit code every time
            you sign in.
        </p>
    </div>

</div>

</body>
</html>
