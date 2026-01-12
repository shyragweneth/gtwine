<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Test database connection
$conn = mysqli_connect("localhost", "root", "", "gtwine");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "✓ Database connected successfully<br><br>";

// Check if orders table exists and has data
$query = "SHOW TABLES LIKE 'tbl_order_tracking'";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) > 0) {
    echo "✓ tbl_order_tracking table exists<br>";
} else {
    die("✗ tbl_order_tracking table NOT found");
}

// Check total orders
$count_query = "SELECT COUNT(*) as total FROM tbl_order_tracking";
$count_result = mysqli_query($conn, $count_query);
$count_row = mysqli_fetch_assoc($count_result);
echo "✓ Total orders in database: " . $count_row['total'] . "<br>";

// Check pending_approval orders
$pending_query = "SELECT COUNT(*) as pending FROM tbl_order_tracking WHERE status = 'pending_approval'";
$pending_result = mysqli_query($conn, $pending_query);
$pending_row = mysqli_fetch_assoc($pending_result);
echo "✓ Pending approval orders: " . $pending_row['pending'] . "<br><br>";

// Show sample pending orders
echo "<h3>Sample Pending Approval Orders:</h3>";
$sample_query = "SELECT t.tracking_code, t.branch_id, t.status, p.payment_code FROM tbl_order_tracking t LEFT JOIN tbl_paymenthead p ON t.paymentHead_id = p.paymentHead_id WHERE t.status = 'pending_approval' LIMIT 5";
$sample_result = mysqli_query($conn, $sample_query);

if (mysqli_num_rows($sample_result) > 0) {
    echo "<table border='1'><tr><th>Tracking Code</th><th>Branch ID</th><th>Status</th><th>Payment Code</th></tr>";
    while ($row = mysqli_fetch_assoc($sample_result)) {
        echo "<tr><td>" . $row['tracking_code'] . "</td><td>" . $row['branch_id'] . "</td><td>" . $row['status'] . "</td><td>" . $row['payment_code'] . "</td></tr>";
    }
    echo "</table>";
} else {
    echo "No pending_approval orders found.";
}

mysqli_close($conn);
?>
