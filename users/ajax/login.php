<?php
session_start();
include '../dbcon.php';

if (isset($_POST['submit'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "
        SELECT customer_id, password, twofa_secret
        FROM tbl_customers
        WHERE username='$username'
        AND status='Active'
    ");

    if (mysqli_num_rows($query) == 1) {

        $row = mysqli_fetch_assoc($query);

        // 1️⃣ Check password (plain text for now)
        if ($row['password'] === $password) {

            // 2️⃣ User HAS 2FA → require verification
            $_SESSION['pending_2fa_user'] = $row['customer_id'];

            header("Location: ../verify_2fa.php");
            exit;
        }
    }

    // 3️⃣ Invalid login
    echo "<script>
        alert('Invalid Username or Password!');
        document.location='../index.php';
    </script>";
}
?>
