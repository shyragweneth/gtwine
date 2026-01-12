<div class="modal fade" id="deleteCart<?php echo $row['paymentHead_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Decline Reservation</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are You Sure You Want To Decline This Reservation?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-danger" onclick="deleteReservation(<?php echo $row['paymentHead_id']; ?>)">Decline</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  
$(document).ready( function(){

});

function deleteReservation(id){
  var user_id = $('#user_id').val();
  var branch = $('#branch').val();
  $.post('ajax/deleteReservation.php',{id:id,user_id:user_id,branch:branch},function(data){
    if(data > 0){
      alert('Reservation Declined Successfully!');
      document.location='reservation.php';
    }else{
      alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
      document.location='reservation.php';
    }
  });
}


</script>