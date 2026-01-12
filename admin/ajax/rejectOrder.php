<?php
include '../../dbcon.php';

$response = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tracking_code = isset($_POST['tracking_code']) ? mysqli_real_escape_string($conn, $_POST['tracking_code']) : '';

    if (!empty($tracking_code)) {
        // Update order status to rejected
        $update_query = "
            UPDATE tbl_order_tracking 
            SET status = 'rejected'
            WHERE tracking_code = '$tracking_code'
        ";

        if (mysqli_query($conn, $update_query)) {
            // Also update payment status to cancelled
            mysqli_query($conn, "
                UPDATE tbl_paymenthead 
                SET status = 'Cancelled'
                WHERE paymentHead_id = (
                    SELECT paymentHead_id FROM tbl_order_tracking 
                    WHERE tracking_code = '$tracking_code'
                )
            ");
            
            // Reset cart items back to cart status
            mysqli_query($conn, "
                UPDATE tbl_cart 
                SET status = 'Cart'
                WHERE cart_id IN (
                    SELECT pb.cart_id FROM tbl_paymentbody pb
                    INNER JOIN tbl_order_tracking t ON pb.paymentHead_id = t.paymentHead_id
                    WHERE t.tracking_code = '$tracking_code'
                )
            ");
            
            $response = 1;
        }
    }
}

echo $response;
?>
