<?php
	include '../dbcon.php';

	$add_date = date('Y/m/d');
	$id = $_POST['id'];
    $user = $_POST['user'];
    $quantity = $_POST['quantity'];

    $get_product = mysqli_fetch_array(mysqli_query($conn,"SELECT product_id,branch_id FROM tbl_stockrequest WHERE request_id='$id'"));
    $product_id = $get_product[0];
    $branch_id = $get_product[1];

    $get_inventory_qty = mysqli_fetch_array(mysqli_query($conn,"SELECT inventory_quantity FROM tbl_inventory WHERE product_id='$product_id'"));
    $inventory_qty = $get_inventory_qty[0];

    $get_branchInventory_qty = mysqli_fetch_array(mysqli_query($conn,"SELECT branchInventory_quantity FROM tbl_branchinventory WHERE product_id='$product_id' AND branch_id='$branch_id'"));
    $branchInventory_qty = $get_branchInventory_qty[0];

    if($quantity > $inventory_qty){
    	echo 4;
    }else{
    	$update = mysqli_query($conn,"UPDATE tbl_stockrequest SET quantity='$quantity', status='Approved' WHERE request_id='$id'");

	    if($update){
	    	$inventory_left = $inventory_qty - $quantity;

	    	$update_inv = mysqli_query($conn,"UPDATE tbl_inventory SET inventory_quantity='$inventory_left' WHERE product_id='$product_id'");

	    	if($update_inv){
	    		$branch_inventory_update = $branchInventory_qty + $quantity;

	    		$update_branchInv = mysqli_query($conn,"UPDATE tbl_branchinventory SET branchInventory_quantity='$branch_inventory_update' WHERE product_id='$product_id' AND branch_id='$branch_id'");

	    		if($update_branchInv){
	    			$query = mysqli_query($conn,"INSERT INTO tbl_branchstocks(branch_id, product_id, stock_quantity, encoded_by, date_added, status) VALUES('$branch_id','$product_id','$quantity','$user','add_date','Active')");
	    			if($query){
	    				echo 1;
	    			}else{
	    				echo 0;
	    			}
	    		}else{
	    			echo 0;
	    		}
	    	}else{
	    		echo 0;
	    	}
	    }else{
	    	echo 0;
	    }
    }

    

?>