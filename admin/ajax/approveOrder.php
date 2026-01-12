<?php
include '../../dbcon.php';

$response = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tracking_code = isset($_POST['tracking_code']) ? mysqli_real_escape_string($conn, $_POST['tracking_code']) : '';

    if (!empty($tracking_code)) {
        // Update order status to approved (which will start the 10-minute tracking animation)
        $update_query = "
            UPDATE tbl_order_tracking 
            SET status = 'approved'
            WHERE tracking_code = '$tracking_code'
        ";

        if (mysqli_query($conn, $update_query)) {
            // Also update payment status
            mysqli_query($conn, "
                UPDATE tbl_paymenthead 
                SET status = 'Approved'
                WHERE paymentHead_id = (
                    SELECT paymentHead_id FROM tbl_order_tracking 
                    WHERE tracking_code = '$tracking_code'
                )
            ");
            $response = 1;
        }
    }
}

echo $response;
?>
