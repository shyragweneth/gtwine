<div class="modal fade" id="pickUpCart<?php echo $row['paymentHead_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Finish Reservation</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are You Sure You This Reservation Finished Already?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" onclick="finishReservation(<?php echo $row['paymentHead_id']; ?>)">Finish</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  
$(document).ready( function(){

});

function finishReservation(id){
  var user_id = $('#user_id').val();
  var branch = $('#branch').val();
  $.post('ajax/finishReservation.php',{id:id,user_id:user_id,branch:branch},function(data){
    console.log(data)
    if(data == 1){
      alert('Product Delivered Successfully!');
      document.location='reservation.php';
    }else{
      alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
      document.location='reservation.php';
    }
  });
}


</script>