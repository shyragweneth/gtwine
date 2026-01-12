<?php
  include '../../dbcon.php';

  $query = mysqli_query($conn,"SELECT city_id,city_name FROM tbl_city WHERE status='Active' ORDER BY city_name");
  while($data = mysqli_fetch_array($query)){
    echo '<option value="'.$data[0].'">'.$data[1].'</option>';
  }
?>