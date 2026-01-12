<?php
	$quantity = $_POST['quantity'];

	$total = $quantity - 1;

	if($total < 1){
		echo 1;
	}else{
		echo $total;
	}
	
?>