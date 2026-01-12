<?php
	include '../../dbcon.php';

	$count = 1;
	$response['data'] = array();
	$branch = $_POST['branch'];

	$result = mysqli_query($conn, "SELECT * FROM tbl_branchinventory WHERE branch_id='$branch' ORDER BY branchInventory_quantity ASC");

	while($row = mysqli_fetch_array($result)){

		$product_id = $row['product_id'];

		$product_data = mysqli_fetch_array(mysqli_query($conn, "SELECT product_name, product_price, category_id FROM tbl_product WHERE product_id='$product_id'"));

		$category = $product_data['category_id'];
		$category_name = mysqli_fetch_array(mysqli_query($conn, "SELECT category_name FROM tbl_category WHERE category_id='$category'"));

		$total = $product_data['product_price'] * $row['branchInventory_quantity'];

		// $encoder = $row['encoded_by'];
  //       $get_id = mysqli_fetch_array(mysqli_query("SELECT unique_id FROM tbl_users WHERE user_id='$encoder'"));
  //       $id_get = $get_id[0];
  //       $get_encoder = mysqli_fetch_array(mysqli_query("SELECT * FROM tbl_admin WHERE admin_id='$id_get'"));

		$list['product'] = $product_data[0];
		$list['category'] = $category_name[0];
		$list['quantity'] = $row['branchInventory_quantity'];
		$list['price'] = number_format($product_data['product_price'], 2);
		$list['total'] = '<b>'.number_format($total, 2).'</b>';

		array_push($response['data'], $list);
	}

	echo json_encode($response);

?>