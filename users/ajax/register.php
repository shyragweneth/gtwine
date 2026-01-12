<?php
session_start();
include '../dbcon.php';

$add_date = date('Y-m-d');

$first    = mysqli_real_escape_string($conn, $_POST['first']);
$last     = mysqli_real_escape_string($conn, $_POST['last']);
$number   = mysqli_real_escape_string($conn, $_POST['number']);
$email    = mysqli_real_escape_string($conn, $_POST['email']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

/* CHECK USERNAME */
$check = mysqli_query($conn,
	"SELECT customer_id FROM tbl_customers 
	 WHERE username='$username' AND status!='Deleted'"
);

if (mysqli_num_rows($check) > 0) {
	echo "<script>alert('Username already taken!'); window.history.back();</script>";
	exit;
}

/* INSERT USER */
$query = mysqli_query($conn,"
	INSERT INTO tbl_customers
	(customer_first, customer_last, customer_number, customer_email, username, password, date_added, status)
	VALUES
	('$first','$last','$number','$email','$username','$password','$add_date','Pending')
");

if ($query) {
	$_SESSION['id'] = mysqli_insert_id($conn);
	header("Location: ../enable_2fa.php");
	exit;
} else {
	echo "<script>alert('Registration failed!'); window.history.back();</script>";
}
