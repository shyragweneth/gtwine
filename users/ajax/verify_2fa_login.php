<?php
session_start();
include '../dbcon.php';

if (!isset($_SESSION['pending_2fa_user'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['pending_2fa_user'];
$code = trim($_POST['code']);

require_once __DIR__ . '/../../vendor/phpgangsta/googleauthenticator/PHPGangsta/GoogleAuthenticator.php';
$ga = new PHPGangsta_GoogleAuthenticator();

$result = mysqli_query($conn, "
    SELECT twofa_secret 
    FROM tbl_customers 
    WHERE customer_id='$user_id'
");

$row = mysqli_fetch_assoc($result);
$secret = $row['twofa_secret'];

if ($ga->verifyCode($secret, $code, 2)) {
    $_SESSION['id'] = $user_id;
    unset($_SESSION['pending_2fa_user']);
    header("Location: ../home.php");
    exit;
} else {
    echo "<script>
        alert('Invalid 2FA Code');
        document.location='../verify_2fa.php';
    </script>";
}
