<?php
include '../dbcon.php';

if (isset($_POST['submit'])) {
    $add_date = date('Y-m-d'); // use proper MySQL date format
    $user_id = $_POST['user_id'];
    $branch = strtoupper(mysqli_real_escape_string($conn, $_POST['branch']));
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $city = intval($_POST['city']);
    $barangay = intval($_POST['barangay']);
    $street = mysqli_real_escape_string($conn, $_POST['street']);
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $imgfile = $_FILES["file"]["name"];

    // Check if branch already exists
    $check = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(branch_id) FROM tbl_branch WHERE city_id='$city' AND barangay_id='$barangay' AND branch_street='$street'"));

    // File validation
    $extension = strtolower(pathinfo($imgfile, PATHINFO_EXTENSION));
    $allowed_extensions = array("jpg","jpeg","png","gif");

    if (!in_array($extension, $allowed_extensions)) {
        echo "<script>alert('Invalid format. Only JPG / JPEG / PNG / GIF allowed');</script>";
        echo "<script>document.location='../branch.php'</script>";
        exit;
    }

    if ($check[0] > 0) {
        echo "<script>alert('This Branch already exists!');</script>";
        echo "<script>document.location='../branch.php'</script>";
        exit;
    }

    // Prepare file
    $imgnewfile = md5(time() . $imgfile) . '.' . $extension;
    $target_dir = "../../branchImages/";
    if (!move_uploaded_file($_FILES["file"]["tmp_name"], $target_dir . $imgnewfile)) {
        echo "<script>alert('Failed to upload image.');</script>";
        echo "<script>document.location='../branch.php'</script>";
        exit;
    }

    // Insert branch
    $insertBranch = mysqli_query($conn, "
        INSERT INTO tbl_branch(branch_name, branch_number, city_id, barangay_id, branch_street, latitude, longitude, branch_image, date_added, encoded_by, status)
        VALUES('$branch','$number','$city','$barangay','$street','$latitude','$longitude','$imgnewfile','$add_date','$user_id','Active')
    ");

    if (!$insertBranch) {
        echo "<script>alert('Failed to add branch.');</script>";
        echo "<script>document.location='../branch.php'</script>";
        exit;
    }

    $last_id = mysqli_insert_id($conn);

    // Check if branch user exists
    $checkUser = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(branchUser_id) FROM tbl_branchuser WHERE username='$username' AND password='$password' AND branch_id='$last_id'"));

    if ($checkUser[0] > 0) {
        mysqli_query($conn, "DELETE FROM tbl_branch WHERE branch_id='$last_id'");
        echo "<script>alert('User credentials already exist!');</script>";
        echo "<script>document.location='../branch.php'</script>";
        exit;
    }

    // Insert branch user
    $insert_user = mysqli_query($conn, "
        INSERT INTO tbl_branchuser(username, password, branch_id, date_added, encoded_by, status)
        VALUES('$username','$password','$last_id','$add_date','$user_id','Active')
    ");

    if (!$insert_user) {
        mysqli_query($conn, "DELETE FROM tbl_branch WHERE branch_id='$last_id'");
        echo "<script>alert('Failed to add branch user.');</script>";
        echo "<script>document.location='../branch.php'</script>";
        exit;
    }

    $unique_id = mysqli_insert_id($conn);

    // Insert into main users table
    $insert = mysqli_query($conn, "
        INSERT INTO tbl_users(unique_id, username, password, role_id, branch_id, status)
        VALUES('$unique_id','$username','$password','1','$last_id','Active')
    ");

    if (!$insert) {
        mysqli_query($conn, "DELETE FROM tbl_branchuser WHERE branchUser_id='$unique_id'");
        mysqli_query($conn, "DELETE FROM tbl_branch WHERE branch_id='$last_id'");
        echo "<script>alert('Failed to add main user.');</script>";
        echo "<script>document.location='../branch.php'</script>";
        exit;
    }

    // Initialize branch inventory
    $get_product = mysqli_query($conn, "SELECT product_id FROM tbl_product");
    while ($row = mysqli_fetch_array($get_product)) {
        $id = $row['product_id'];
        mysqli_query($conn, "INSERT INTO tbl_branchinventory(branch_id, product_id, branchInventory_quantity) VALUES('$last_id','$id','0')");
    }

    echo "<script>alert('Branch successfully added!');</script>";
    echo "<script>document.location='../branch.php'</script>";
}
?>
