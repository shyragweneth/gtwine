<div class="modal fade" id="editSupplierModal<?php echo $row['supplier_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Supplier</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <label>Supplier Name<span style="font-weight: bolder;color: red;">*</span></label>
        <input type="text" class="form-control" id="supplier<?php echo $row['supplier_id']; ?>" placeholder="Enter Supplier Name" value="<?php echo $row['supplier_name']; ?>">
        <br>
        <label>Supplier Number<span style="font-weight: bolder;color: red;">*</span></label>
        <input type="text" class="form-control" id="supplierNumber<?php echo $row['supplier_id']; ?>" placeholder="Enter Supplier Number" value="<?php echo $row['supplier_number']; ?>">
        <input type="hidden" id="supplier_original<?php echo $row['supplier_id']; ?>" value="<?php echo $row['supplier_name']; ?>">
        <input type="hidden" id="supplier_numberOriginal<?php echo $row['supplier_id']; ?>" value="<?php echo $row['supplier_number']; ?>">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-dark" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-sm btn-danger" onclick="editSupplier(<?php echo $row['supplier_id']; ?>)">Edit supplier</button>
      </div>
    </div>
  </div>
</div>


<script type="text/javascript">
  
function editSupplier(id){
  var user_id = $('#user_id').val();
  var supplier = $('#supplier'+id).val();
  var supplier_original = $('#supplier_original'+id).val();
  var supplierNum = $('#supplierNumber'+id).val();
  var supplier_numberOriginal = $('#supplier_numberOriginal'+id).val();
  if(supplier == '' || supplierNum == ''){
    alert('Please fill all required field(s)!');
    $('#supplier'+id).val(supplier_original);
    $('#supplierNumber'+id).val(supplier_numberOriginal);
  }else{
    $.post('ajax/editSupplier.php',
      {
        user_id:user_id,
        id:id,
        supplier:supplier,
        supplierNum:supplierNum
      },function(data){
        if(data == 1){
          alert('Supplier Successfully Edited!');
          window.location='supplier.php';
        }else if(data == 2){
          alert('This Supplier Name is Existing Already!');
          $('#supplier'+id).val(supplier_original);
          $('#supplierNumber'+id).val(supplier_numberOriginal);
        }else{
          alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
          window.location='supplier.php';
        }
    });
  }
}

</script>