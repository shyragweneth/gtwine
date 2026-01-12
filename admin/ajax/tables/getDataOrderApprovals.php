<?php
include '../../dbcon.php';

$output = array("data" => array());

$query = "
    SELECT 
        t.tracking_code,
        p.payment_code,
        CONCAT(c.customer_fname, ' ', c.customer_lname) as customer_name,
        b.branch_name,
        p.total,
        t.status,
        p.date_added
    FROM tbl_order_tracking t
    LEFT JOIN tbl_paymenthead p ON t.paymentHead_id = p.paymentHead_id
    LEFT JOIN tbl_customers c ON t.customer_id = c.customer_id
    LEFT JOIN tbl_branch b ON t.branch_id = b.branch_id
    WHERE t.status = 'pending_approval'
    ORDER BY p.date_added DESC
";

$result = mysqli_query($conn, $query) or die(mysqli_error($conn));

while($row = mysqli_fetch_assoc($result)) {
    $status_badge = '<span class="badge badge-warning">Pending Approval</span>';
    
    $action = '
        <button class="btn btn-sm btn-success" onclick="approveOrder(\'' . htmlspecialchars($row['tracking_code']) . '\')">
            <i class="fa fa-check"></i> Approve
        </button>
        <button class="btn btn-sm btn-danger" onclick="rejectOrder(\'' . htmlspecialchars($row['tracking_code']) . '\')">
            <i class="fa fa-times"></i> Reject
        </button>
    ';

    $output["data"][] = array(
        "tracking_code" => htmlspecialchars($row['tracking_code']),
        "payment_code" => htmlspecialchars($row['payment_code']),
        "customer_name" => htmlspecialchars($row['customer_name']),
        "branch_name" => htmlspecialchars($row['branch_name']),
        "total" => '₱ ' . number_format($row['total'], 2),
        "status" => $status_badge,
        "date_added" => date('M d, Y H:i', strtotime($row['date_added'])),
        "action" => $action
    );
}

echo json_encode($output);
?>
