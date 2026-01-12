<?php
  include '../../dbcon.php';

  $query = mysqli_query($conn, "SELECT branch_id,branch_name FROM tbl_branch WHERE status='Active' ORDER BY branch_name");
  while($data = mysqli_fetch_array($query)){
    echo '<option value="'.$data[0].'">'.$data[1].'</option>';
  }
?>