<div class="modal fade" id="approve<?php echo $row[0]; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Re-stock Quantity</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <b><label>Quantity (per bottle) <span style="color: red;font-weight: bold;">*</span></label></b>
        <input type="number" name="quantity<?php echo $row[0]; ?>" id="quantity<?php echo $row[0]; ?>" class="form-control" value="0">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" onclick="addStock(<?php echo $row[0]; ?>)">Add Stocks</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  
$(document).ready( function(){

});

function addStock(id){
  var quantity = $('#quantity'+id).val();
  var user = $('#user_id').val();
  if(quantity < 0){
    alert('Quantity is Invalid! Please Enter Valid Value!');
  }else if(quantity == '' || quantity == 0){
    alert('Please Enter Re-stock Quantity!');
    $('#quantity'+id).val('0');
  }else{
    $.post('ajax/addReStock.php',
      {
        id:id,
        user:user,
        quantity:quantity
      },function(data){
        alert(data);
      });
  }
}

</script>