<div class="modal fade" id="editBranchModal<?php echo $row['branch_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Branch</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <label>branch Name<span style="font-weight: bolder;color: red;">*</span></label>
        <input type="text" class="form-control" id="branch<?php echo $row['branch_id']; ?>" placeholder="Enter Branch Name" value="<?php echo $row['branch_name']; ?>">
        <br>
        <label>branch Name<span style="font-weight: bolder;color: red;">*</span></label>
        <input type="text" class="form-control" id="branchNumber<?php echo $row['branch_id']; ?>" placeholder="Enter Branch Number" value="<?php echo $row['branch_number']; ?>">
        <input type="hidden" id="branch_original<?php echo $row['branch_id']; ?>" value="<?php echo $row['branch_name']; ?>">
        <input type="hidden" id="branch_numberOriginal<?php echo $row['branch_id']; ?>" value="<?php echo $row['branch_number']; ?>">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-dark" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-sm btn-danger" onclick="editBranch(<?php echo $row['branch_id']; ?>)">Edit branch</button>
      </div>
    </div>
  </div>
</div>


<script type="text/javascript">
  
function editBranch(id){
  var user_id = $('#user_id').val();
  var branch = $('#branch'+id).val();
  var branch_original = $('#branch_original'+id).val();
  var branchNum = $('#branchNumber'+id).val();
  var branch_numberOriginal = $('#branch_numberOriginal'+id).val();
  if(branch == '' || branchNum == ''){
    alert('Please fill all required field(s)!');
    $('#branch'+id).val(branch_original);
    $('#branchNumber'+id).val(branch_numberOriginal);
  }else{
    $.post('ajax/editBranch.php',
      {
        user_id:user_id,
        id:id,
        branch:branch,
        branchNum:branchNum
      },function(data){
        if(data == 1){
          alert('Branch Name Successfully Edited!');
          window.location='branch.php';
        }else if(data == 2){
          alert('This Branch Name is Existing Already in The City');
          $('#branch'+id).val(branch_original);
          $('#branchNumber'+id).val(branch_numberOriginal);
        }else{
          alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
          window.location='branch.php';
        }
    });
  }
}

</script>