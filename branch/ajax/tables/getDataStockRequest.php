<?php
	include '../../dbcon.php';

	$count = 1;
	$response['data'] = array();
	$branch = $_POST['branch'];

	$result = mysqli_query($conn, "SELECT * FROM tbl_stockrequest WHERE branch_id='$branch' ORDER BY request_id DESC");

	while($row = mysqli_fetch_array($result)){

		$product = $row['product_id'];
		$get_product = mysqli_fetch_array(mysqli_query($conn, "SELECT product_name, category_id FROM tbl_product WHERE product_id='$product'"));

		$category = $get_product[1];
		$get_category = mysqli_fetch_array(mysqli_query($conn, "SELECT category_name FROM tbl_category WHERE category_id='$category'"));

		$list['product'] = $get_product[0];
		$list['category'] = $get_category[0];
		$list['quantity'] = $row['quantity'];
		$list['date_added'] = $row['date_added'];

		if($row['status'] == 'Pending'){
			$list['status'] = '<span class="badge badge-danger" style="font-size: 100%;"> '.$row['status'].' </span>';
		}else{
			$list['status'] = '<span class="badge badge-success" style="font-size: 100%;"> '.$row['status'].' </span>';
		}
		

		array_push($response['data'], $list);
	}

	echo json_encode($response);

?>