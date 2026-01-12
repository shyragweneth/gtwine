<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'dbcon.php';
session_start();

echo "Session ID: " . (isset($_SESSION['id']) ? $_SESSION['id'] : "NOT SET") . "<br>";
echo "User ID: " . (isset($_SESSION['id']) ? $_SESSION['id'] : "NOT SET") . "<br>";

if (!isset($_SESSION['id'])) {
    echo "ERROR: Session not active. Please log in first.";
    exit;
}

$session_id = $_SESSION['id'];

// Get branch_id from session
$get_branch = mysqli_query($conn, "SELECT * FROM tbl_users WHERE user_id = '$session_id'");

if (!$get_branch) {
    echo "ERROR: Database query failed: " . mysqli_error($conn);
    exit;
}

if (mysqli_num_rows($get_branch) == 0) {
    echo "ERROR: User not found in tbl_users";
    exit;
}

$branch_row = mysqli_fetch_array($get_branch);
echo "User Details: " . json_encode($branch_row) . "<br>";
echo "Branch ID: " . $branch_row['branch_id'] . "<br>";

$branch_id = $branch_row['branch_id'];

// Now check for pending orders
$query = "
    SELECT 
        t.tracking_code,
        p.payment_code,
        CONCAT(c.customer_fname, ' ', c.customer_lname) as customer_name,
        p.total,
        p.delivery_address,
        t.status,
        p.date_added
    FROM tbl_order_tracking t
    LEFT JOIN tbl_paymenthead p ON t.paymentHead_id = p.paymentHead_id
    LEFT JOIN tbl_customers c ON t.customer_id = c.customer_id
    WHERE t.branch_id = '$branch_id' AND t.status = 'pending_approval'
    ORDER BY p.date_added DESC
";

echo "<br>Query: " . $query . "<br>";

$result = mysqli_query($conn, $query);

if (!$result) {
    echo "ERROR: Query failed: " . mysqli_error($conn);
    exit;
}

echo "Records Found: " . mysqli_num_rows($result) . "<br>";

while($row = mysqli_fetch_assoc($result)) {
    echo "Order: " . $row['tracking_code'] . " - " . $row['status'] . "<br>";
}

?>
