<div class="modal fade" id="editBarangayModal<?php echo $row['barangay_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Barangay</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <label>Barangay Name<span style="font-weight: bolder;color: red;">*</span></label>
        <input type="text" class="form-control" id="barangay<?php echo $row['barangay_id']; ?>" placeholder="Enter Province Name" value="<?php echo $row['barangay_name']; ?>">
        <input type="hidden" id="barangay_original<?php echo $row['barangay_id']; ?>" value="<?php echo $row['barangay_name']; ?>">
        <input type="hidden" id="city<?php echo $row['barangay_id']; ?>" value="<?php echo $row['city_id'];?>">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-dark" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-sm btn-danger" onclick="editBarangay(<?php echo $row['barangay_id']; ?>)">Edit Barangay</button>
      </div>
    </div>
  </div>
</div>


<script type="text/javascript">
  
function editBarangay(id){
  var user_id = $('#user_id').val();
  var barangay = $('#barangay'+id).val();
  var barangay_original = $('#barangay_original'+id).val();
  var city = $('#city'+id).val();
  if(barangay == ''){
    alert('Please fill all required field(s)!');
    $('#barangay'+id).val(barangay_original);
  }else{
    $.post('ajax/editBarangay.php',
      {
        user_id:user_id,
        id:id,
        barangay:barangay,
        city:city
      },function(data){
        if(data == 1){
          alert('Barangay Name Successfully Edited!');
          window.location='barangay.php';
        }else if(data == 2){
          alert('This Barangay Name is Existing Already in The City');
          $('#barangay'+id).val(barangay_original);
        }else{
          alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
          window.location='barangay.php';
        }
    });
  }
}

</script>