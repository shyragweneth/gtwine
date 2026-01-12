<?php
	$conn = mysqli_connect("localhost", "root", "", "gtwine");

	if (!$conn) {
		die("Connection failed: " . mysqli_connect_error());
	}
?>