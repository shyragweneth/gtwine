<?php
  include '../../dbcon.php';

  $city = $_POST['city'];

  $query = mysqli_query($conn,"SELECT barangay_id,barangay_name FROM tbl_barangay WHERE city_id='$city' AND status='Active' ORDER BY barangay_name");
  while($data = mysqli_fetch_array($query)){
    echo '<option value="'.$data[0].'">'.$data[1].'</option>';
  }
?>