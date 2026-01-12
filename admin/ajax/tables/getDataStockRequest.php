<?php
	include '../../dbcon.php';

	$count = 1;
	$response['data'] = array();

	$result = mysqli_query($conn,"SELECT * FROM tbl_stockrequest WHERE status='Pending' ORDER BY request_id DESC");

	while($row = mysqli_fetch_array($result)){

		$branch = $row['branch_id'];
		$get_branch = mysqli_fetch_array(mysqli_query($conn,"SELECT branch_name FROM tbl_branch WHERE branch_id='$branch'"));

		$product = $row['product_id'];
		$get_product = mysqli_fetch_array(mysqli_query($conn,"SELECT product_name, category_id FROM tbl_product WHERE product_id='$product'"));

		$category = $get_product[1];
		$get_category = mysqli_fetch_array(mysqli_query($conn,"SELECT category_name FROM tbl_category WHERE category_id='$category'"));

		$list['branch'] = $get_branch[0];
		$list['product'] = $get_product[0];
		$list['category'] = $get_category[0];
		$list['date_added'] = $row['date_added'];
		$list['status'] = '<span class="badge badge-danger" style="font-size: 100%;"> '.$row['status'].' </span>';
		$list['action'] = '<button class="btn btn-warning" data-toggle="modal" data-target="#approve'.$row[0].'"><i class="fa fa-check"></i> Re-stock</button>';

		array_push($response['data'], $list);
	}

	echo json_encode($response);

?>