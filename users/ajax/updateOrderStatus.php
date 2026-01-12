<?php
include '../dbcon.php';

$response = ['success' => false, 'message' => 'Unknown error'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tracking_code = isset($_POST['tracking_code']) ? mysqli_real_escape_string($conn, $_POST['tracking_code']) : '';
    $status = isset($_POST['status']) ? mysqli_real_escape_string($conn, $_POST['status']) : '';

    if (empty($tracking_code) || empty($status)) {
        $response['message'] = 'Missing tracking code or status';
        echo json_encode($response);
        exit;
    }

    // Update the tracking status
    $update_query = "
        UPDATE tbl_order_tracking 
        SET status = '$status'
        WHERE tracking_code = '$tracking_code'
    ";

    if (mysqli_query($conn, $update_query)) {
        // If status is 'finished', mark all associated cart items as 'Paid'
        if ($status === 'finished') {
            // Get the paymentHead_id for this tracking code
            $get_payment = mysqli_query($conn, "
                SELECT paymentHead_id FROM tbl_order_tracking 
                WHERE tracking_code = '$tracking_code'
            ");
            $payment_row = mysqli_fetch_assoc($get_payment);
            
            if ($payment_row) {
                $paymentHead_id = $payment_row['paymentHead_id'];
                
                // Update payment status to 'Paid'
                mysqli_query($conn, "UPDATE tbl_paymenthead SET status='Paid' WHERE paymentHead_id='$paymentHead_id'");
                
                // Mark all cart items in this order as 'Paid' with today's date
                $done_date = date('Y-m-d');
                mysqli_query($conn, "
                    UPDATE tbl_cart 
                    SET status='Paid', done_date='$done_date'
                    WHERE cart_id IN (
                        SELECT cart_id FROM tbl_paymentbody 
                        WHERE paymentHead_id='$paymentHead_id'
                    )
                ");
            }
        }
        
        $response['success'] = true;
        $response['message'] = 'Order status updated successfully';
    } else {
        $response['message'] = 'Database error: ' . mysqli_error($conn);
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>
