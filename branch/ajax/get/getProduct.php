<?php
  include '../../dbcon.php';

  $query = mysqli_query($conn, "SELECT product_id,product_name FROM tbl_product WHERE status='Active' ORDER BY product_name ASC");
  while($data = mysqli_fetch_array($query)){
    echo '<option value="'.$data[0].'">'.$data[1].'</option>';
  }
?>