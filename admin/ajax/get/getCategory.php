<?php
  include '../../dbcon.php';

  $query = mysqli_query($conn, "SELECT category_id,category_name FROM tbl_category WHERE status='Active' ORDER BY category_name");
  while($data = mysqli_fetch_array($query)){
    echo '<option value="'.$data[0].'">'.$data[1].'</option>';
  }
?>