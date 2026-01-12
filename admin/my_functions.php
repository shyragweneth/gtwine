<?php
include 'dbcon.php';

function getCity($conn, $city_id){
    $result = mysqli_query($conn, "SELECT city_name FROM tbl_city WHERE city_id='$city_id'");
    $row = mysqli_fetch_array($result);
    return $row[0];
}

function getBarangay($conn, $barangay_id){
    $result = mysqli_query($conn, "SELECT barangay_name FROM tbl_barangay WHERE barangay_id='$barangay_id'");
    $row = mysqli_fetch_array($result);
    return $row[0];
}

function getBranch($conn, $branch_id){
    $result = mysqli_query($conn, "SELECT branch_name FROM tbl_branch WHERE branch_id='$branch_id'");
    $row = mysqli_fetch_array($result);
    return $row[0];
}

function getBranchUser($conn, $user_id){
    $result = mysqli_query($conn, "SELECT * FROM tbl_branchuser WHERE branchUser_id='$user_id'");
    $row = mysqli_fetch_array($result);
    return $row['branchUser_first'].' '.$row['branchUser_last'];
}

function getAdmin($conn, $user_id){
    $result = mysqli_query($conn, "SELECT * FROM tbl_admin WHERE admin_id='$user_id'");
    $row = mysqli_fetch_array($result);
    return $row['admin_first'].' '.$row['admin_last'];
}

function getCustomer($conn, $customer_id){
    $result = mysqli_query($conn, "SELECT * FROM tbl_customer WHERE customer_id='$customer_id'");
    $row = mysqli_fetch_array($result);
    return $row['customer_first'].' '.$row['customer_last'];
}
?>
