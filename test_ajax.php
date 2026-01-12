<?php
// Test AJAX file directly
session_start();
$_SESSION['id'] = 1; // Set a test session ID

// Include the AJAX file
ob_start();
include 'branch/ajax/tables/getDataOrderApprovals.php';
$output = ob_get_clean();

echo "<h3>Raw AJAX Response:</h3>";
echo "<pre>" . htmlspecialchars($output) . "</pre>";

// Try to decode JSON
$json = json_decode($output, true);
if ($json) {
    echo "<h3>Decoded JSON:</h3>";
    echo "<pre>" . print_r($json, true) . "</pre>";
} else {
    echo "<h3>JSON Decode Error:</h3>";
    echo json_last_error_msg();
}
?>
