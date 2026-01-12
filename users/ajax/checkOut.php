<?php
include '../dbcon.php';

$add_date = date('Y-m-d');
$customer_id = isset($_POST['customer_id']) ? (int)$_POST['customer_id'] : 0;
$delivery_address = mysqli_real_escape_string($conn, $_POST['delivery_address'] ?? '');
$delivery_lat = mysqli_real_escape_string($conn, $_POST['delivery_lat'] ?? '');
$delivery_lon = mysqli_real_escape_string($conn, $_POST['delivery_lon'] ?? '');
$pick_date = mysqli_real_escape_string($conn, $_POST['pick_date'] ?? '');
$pick_time = mysqli_real_escape_string($conn, $_POST['pick_time'] ?? '');

function computeDiscount($subtotal) {
    return ($subtotal >= 1999) ? $subtotal * 0.05 : 0;
}

function computeShipping($subtotal) {
    return ($subtotal >= 2500) ? 0.00 : 50.00;
}

function generateTrackingCode() {
    return 'TRK-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 10));
}

// Generate reservation/payment code
$code = 'RES'.date('YmdHis');

$grandTotal = 0.00;
$branch_id = 0;

/* GET CART ITEMS */
$get_carts = mysqli_query($conn,"
    SELECT * FROM tbl_cart
    WHERE customer_id='$customer_id' AND status='Cart'
");

while($data = mysqli_fetch_array($get_carts)){
    $product_id = (int)$data['product_id'];
    $get_product = mysqli_fetch_array(
        mysqli_query($conn,"SELECT product_price FROM tbl_product WHERE product_id='$product_id'")
    );
    $price = (float)($get_product['product_price'] ?? 0);
    $grandTotal += (float)$data['quantity'] * $price;
    $branch_id = $data['branch_id'];
}

$discount = computeDiscount($grandTotal);
$shipping = computeShipping($grandTotal);
$finalTotal = $grandTotal - $discount + $shipping;

/* INSERT PAYMENT HEAD including lat/lon */
$insert_head = mysqli_query($conn,"
    INSERT INTO tbl_paymenthead
    (`payment_code`, `customer_id`, `branch_id`, `total`, `status`, `delivery_address`, `long`, `lat`, `date_added`, `pick_date`, `pick_time`)
    VALUES
    ('$code', '$customer_id', '$branch_id', '$finalTotal', 'Pending', '$delivery_address', '$delivery_lon', '$delivery_lat', '$add_date', '$pick_date', '$pick_time')
");

if(!$insert_head){
    echo 0;
    exit;
}

$paymentHead_id = mysqli_insert_id($conn);

/* INSERT PAYMENT BODY + UPDATE CART */
$get_cartss = mysqli_query($conn,"
    SELECT cart_id FROM tbl_cart
    WHERE customer_id='$customer_id' AND status='Cart'
");

while($data = mysqli_fetch_array($get_cartss)){
    $cart_id = (int)$data['cart_id'];

    mysqli_query($conn,"
        INSERT INTO tbl_paymentbody(paymentHead_id, cart_id)
        VALUES('$paymentHead_id', '$cart_id')
    ");

    mysqli_query($conn,"UPDATE tbl_cart SET status='Processing' WHERE cart_id='$cart_id'");
}

/* CREATE TRACKING RECORD - Status set to pending_approval (awaiting reservation approval) */
$tracking_code = generateTrackingCode();

$tracking_insert = mysqli_query($conn,"
    INSERT INTO tbl_order_tracking
    (paymentHead_id, tracking_code, customer_id, branch_id, status)
    VALUES
    ('$paymentHead_id', '$tracking_code', '$customer_id', '$branch_id', 'pending_approval')
");

if (!$tracking_insert) {
    error_log("Error creating tracking record: " . mysqli_error($conn));
}

/* RETURN TRACKING CODE */
echo $tracking_code;
