<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '../../error_log.txt');

header('Content-Type: application/json');

ob_start();
session_start();
ob_end_clean();

try {
    // Verify user is logged in
    if (!isset($_SESSION['id']) || trim($_SESSION['id']) == '') {
        throw new Exception('Not authenticated');
    }

    // Get tracking code from request
    $tracking_code = isset($_POST['tracking_code']) ? trim($_POST['tracking_code']) : '';

    if (empty($tracking_code)) {
        throw new Exception('Tracking code is required');
    }

    // Database connection
    $conn = mysqli_connect("localhost", "root", "", "gtwine");
    if (!$conn) {
        throw new Exception('Database connection failed');
    }

    mysqli_set_charset($conn, "utf8");

    $customer_id = $_SESSION['id'];

    // Verify that this order belongs to the current customer
    $verify_query = "SELECT ot.tracking_id, ot.tracking_code, ot.paymentHead_id
                     FROM tbl_order_tracking ot
                     WHERE ot.tracking_code = ? AND ot.customer_id = ?";

    $verify_stmt = mysqli_prepare($conn, $verify_query);
    if (!$verify_stmt) {
        throw new Exception('Prepare failed: ' . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($verify_stmt, "ss", $tracking_code, $customer_id);
    mysqli_stmt_execute($verify_stmt);
    $verify_result = mysqli_stmt_get_result($verify_stmt);
    $order = mysqli_fetch_assoc($verify_result);
    mysqli_stmt_close($verify_stmt);

    if (!$order) {
        throw new Exception('Order not found or not authorized');
    }

    // Start transaction
    mysqli_begin_transaction($conn);

    // Delete from tbl_paymentbody (payment items) if paymentHead_id exists
    if ($order['paymentHead_id']) {
        $stmt = mysqli_prepare($conn, "DELETE FROM tbl_paymentbody WHERE paymentHead_id = ?");
        if (!$stmt) {
            throw new Exception('Prepare failed');
        }
        mysqli_stmt_bind_param($stmt, "i", $order['paymentHead_id']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Delete from tbl_paymenthead
        $stmt = mysqli_prepare($conn, "DELETE FROM tbl_paymenthead WHERE paymentHead_id = ?");
        if (!$stmt) {
            throw new Exception('Prepare failed');
        }
        mysqli_stmt_bind_param($stmt, "i", $order['paymentHead_id']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    // Delete from tbl_order_tracking
    $stmt = mysqli_prepare($conn, "DELETE FROM tbl_order_tracking WHERE tracking_code = ? AND customer_id = ?");
    if (!$stmt) {
        throw new Exception('Prepare failed');
    }
    mysqli_stmt_bind_param($stmt, "ss", $tracking_code, $customer_id);
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Execute failed');
    }
    mysqli_stmt_close($stmt);

    // Restore cart items
    $stmt = mysqli_prepare($conn, "UPDATE tbl_cart SET status = 'Cart' WHERE customer_id = ? AND status = 'Ordered'");
    if (!$stmt) {
        throw new Exception('Prepare failed');
    }
    mysqli_stmt_bind_param($stmt, "s", $customer_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Commit transaction
    mysqli_commit($conn);
    mysqli_close($conn);

    echo json_encode(['success' => true, 'message' => 'Order deleted successfully']);
    exit;

} catch (Exception $e) {
    if (isset($conn)) {
        mysqli_rollback($conn);
        mysqli_close($conn);
    }
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit;
}
