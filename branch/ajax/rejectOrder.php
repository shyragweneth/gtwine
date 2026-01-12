<?php
error_reporting(0);
ini_set('display_errors', 0);

// Direct connection to avoid dbcon.php output issues
$conn = mysqli_connect("localhost", "root", "", "gtwine");

session_start();

$response = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['id'])) {
    $session_id = $_SESSION['id'];
    $tracking_code = isset($_POST['tracking_code']) ? mysqli_real_escape_string($conn, $_POST['tracking_code']) : '';
    
    // Get branch_id from session
    $get_branch = mysqli_query($conn, "SELECT branch_id FROM tbl_users WHERE user_id = '$session_id'");
    
    if ($get_branch && mysqli_num_rows($get_branch) > 0) {
        $branch_row = mysqli_fetch_array($get_branch);
        $branch_id = $branch_row['branch_id'];

        if (!empty($tracking_code) && $branch_id > 0) {
            // Verify the order belongs to this branch
            $verify_query = "SELECT tracking_id, paymentHead_id FROM tbl_order_tracking WHERE tracking_code = '$tracking_code' AND branch_id = '$branch_id' AND status = 'pending_approval'";
            $verify_result = mysqli_query($conn, $verify_query);
            
            if ($verify_result && mysqli_num_rows($verify_result) > 0) {
                $order_data = mysqli_fetch_array($verify_result);
                $paymentHead_id = $order_data['paymentHead_id'];
                
                // Update order status to rejected
                $update_query = "UPDATE tbl_order_tracking SET status = 'rejected' WHERE tracking_code = '$tracking_code'";

                if (mysqli_query($conn, $update_query)) {
                    // Also update payment status to cancelled
                    $payment_update = "UPDATE tbl_paymenthead SET status = 'Cancelled' WHERE paymentHead_id = '$paymentHead_id'";
                    mysqli_query($conn, $payment_update);
                    
                    // Reset cart items back to cart status
                    $cart_update = "
                        UPDATE tbl_cart 
                        SET status = 'Cart'
                        WHERE cart_id IN (
                            SELECT pb.cart_id FROM tbl_paymentbody pb
                            WHERE pb.paymentHead_id = '$paymentHead_id'
                        )
                    ";
                    mysqli_query($conn, $cart_update);
                    
                    $response = 1;
                }
            }
        }
    }
}

header('Content-Type: application/json');
echo $response;
