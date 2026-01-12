<?php
    include '../dbcon.php';

    function computeDiscount($total) {
        if ($total >= 1999) return $total * 0.05;
        return 0;
    }

    function computeShipping($total) {
        if ($total >= 2500) return 0;
        return 50;
    }

    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $customer_id = isset($_POST['customer_id']) ? (int)$_POST['customer_id'] : 0;

    $get_cart = mysqli_fetch_array(mysqli_query($conn,"SELECT product_id FROM tbl_cart WHERE cart_id='$id'"));
    $product_id = isset($get_cart['product_id']) ? (int)$get_cart['product_id'] : 0;

    $get_price = mysqli_fetch_array(mysqli_query($conn,"SELECT product_price FROM tbl_product WHERE product_id='$product_id'"));
    $price = isset($get_price['product_price']) ? (float)$get_price['product_price'] : 0.00;

    $row_total = $quantity * $price;
    $row_total_formatted = '₱' . number_format($row_total, 2);

    mysqli_query($conn,"UPDATE tbl_cart SET quantity='$quantity' WHERE cart_id='$id'");

    $subtotal = 0.00;
    $cart_items = mysqli_query($conn,"SELECT * FROM tbl_cart WHERE customer_id='$customer_id' AND status='Cart'");
    while($r = mysqli_fetch_array($cart_items)){
        $pid = $r['product_id'];
        $p = mysqli_fetch_array(mysqli_query($conn,"SELECT product_price FROM tbl_product WHERE product_id='$pid'"));
        $pprice = isset($p['product_price']) ? (float)$p['product_price'] : 0.00;
        $subtotal += $r['quantity'] * $pprice;
    }

    $discount = computeDiscount($subtotal);
    $shipping = computeShipping($subtotal);
    $finalTotal = $subtotal - $discount + $shipping;

    $subtotal_formatted = '₱' . number_format($subtotal, 2);
    $discount_formatted = '₱' . number_format($discount, 2); 
    $shipping_formatted = ($shipping == 0) ? 'FREE' : '₱' . number_format($shipping, 2);
    $final_formatted = '₱' . number_format($finalTotal, 2);

    echo $row_total_formatted . '`' . $subtotal_formatted . '`' . $discount_formatted . '`' . $shipping_formatted . '`' . $final_formatted;
?>
