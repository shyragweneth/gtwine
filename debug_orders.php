<?php
include 'dbcon.php';

// Check pending_approval orders
$query = "SELECT * FROM tbl_order_tracking WHERE status = 'pending_approval' ORDER BY tracking_id DESC LIMIT 10";
$result = mysqli_query($conn, $query);

echo "<h2>Orders with pending_approval status:</h2>";
echo "<table border='1'>";
echo "<tr><th>Tracking ID</th><th>Tracking Code</th><th>Branch ID</th><th>Status</th><th>Date</th></tr>";

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['tracking_id'] . "</td>";
        echo "<td>" . $row['tracking_code'] . "</td>";
        echo "<td>" . $row['branch_id'] . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "<td>" . $row['date_added'] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>No pending_approval orders found</td></tr>";
}
echo "</table>";

echo "<h2>All recent orders:</h2>";
$query2 = "SELECT * FROM tbl_order_tracking ORDER BY tracking_id DESC LIMIT 10";
$result2 = mysqli_query($conn, $query2);

echo "<table border='1'>";
echo "<tr><th>Tracking ID</th><th>Tracking Code</th><th>Branch ID</th><th>Status</th><th>Date</th></tr>";

while ($row = mysqli_fetch_assoc($result2)) {
    echo "<tr>";
    echo "<td>" . $row['tracking_id'] . "</td>";
    echo "<td>" . $row['tracking_code'] . "</td>";
    echo "<td>" . $row['branch_id'] . "</td>";
    echo "<td>" . $row['status'] . "</td>";
    echo "<td>" . $row['date_added'] . "</td>";
    echo "</tr>";
}
echo "</table>";

?>
