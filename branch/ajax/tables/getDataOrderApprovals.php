<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Direct connection
$conn = mysqli_connect("localhost", "root", "", "gtwine");

if (!$conn) {
    header('Content-Type: application/json');
    exit(json_encode(array("error" => "DB Connection Failed")));
}

session_start();

$output = array("data" => array());

if (!isset($_SESSION['id'])) {
    header('Content-Type: application/json');
    exit(json_encode($output));
}

$session_id = $_SESSION['id'];
$get_branch = mysqli_query($conn, "SELECT branch_id FROM tbl_users WHERE user_id = '$session_id'");

if (!$get_branch || mysqli_num_rows($get_branch) == 0) {
    header('Content-Type: application/json');
    exit(json_encode($output));
}

$branch_row = mysqli_fetch_array($get_branch);
$branch_id = intval($branch_row['branch_id']);

if ($branch_id > 0) {
    $query = "SELECT t.tracking_code, p.payment_code, CONCAT(COALESCE(c.customer_fname, ''), ' ', COALESCE(c.customer_lname, '')) as customer_name, p.total, p.delivery_address, t.status, p.date_added FROM tbl_order_tracking t LEFT JOIN tbl_paymenthead p ON t.paymentHead_id = p.paymentHead_id LEFT JOIN tbl_customers c ON t.customer_id = c.customer_id WHERE t.branch_id = '$branch_id' AND t.status = 'pending_approval' ORDER BY p.date_added DESC";

    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $tracking_code = htmlspecialchars($row['tracking_code'], ENT_QUOTES, 'UTF-8');
            
            $output["data"][] = array(
                "tracking_code" => $tracking_code,
                "payment_code" => htmlspecialchars($row['payment_code'], ENT_QUOTES, 'UTF-8'),
                "customer_name" => trim(htmlspecialchars($row['customer_name'], ENT_QUOTES, 'UTF-8')),
                "total" => '₱ ' . number_format(floatval($row['total']), 2),
                "delivery_address" => htmlspecialchars($row['delivery_address'], ENT_QUOTES, 'UTF-8'),
                "status" => '<span class="badge badge-warning">Pending Approval</span>',
                "date_added" => date('M d, Y H:i', strtotime($row['date_added'])),
                "action" => '<button class="btn btn-sm btn-success" onclick="approveOrder(\'' . $tracking_code . '\')"><i class="fa fa-check"></i> Approve</button> <button class="btn btn-sm btn-danger" onclick="rejectOrder(\'' . $tracking_code . '\')"><i class="fa fa-times"></i> Reject</button>'
            );
        }
    }
}

header('Content-Type: application/json');
echo json_encode($output);
