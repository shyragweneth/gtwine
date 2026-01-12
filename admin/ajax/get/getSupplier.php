<?php
  include '../../dbcon.php';

  $query = mysqli_query($conn,"SELECT supplier_id,supplier_name FROM tbl_supplier WHERE status='Active' ORDER BY supplier_name ASC");
  while($data = mysqli_fetch_array($query)){
    echo '<option value="'.$data[0].'">'.$data[1].'</option>';
  }
?>