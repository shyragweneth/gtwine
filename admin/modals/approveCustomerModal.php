<div class="modal fade" id="approve<?php echo $row['customer_id'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Confirm User Registration</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
            <input type="hidden" id="" class="form-control valss" value="0">
            <div class="checkbox">
                <center><input type="checkbox" id="checkMe" onchange="checkMe()"> Are You Sure You Want to Confirm this Registration?</center>
            </div>       
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-danger updateButton" id="" onclick="updateStatus(<?php echo $row['customer_id']; ?>)" disabled>Confirm Registration</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
	
function checkMe(){
	var valss = $('.valss').val();
	if(valss == 0){
		$('.valss').val('1');
		$('.updateButton').prop('disabled', false);
	}else{
		$('.valss').val('0');
		$('.updateButton').prop('disabled', true);
	}
}

function updateStatus(id){
	$.post('ajax/approveUser.php',{id:id},function(data){
		if(data == 1){
			alert('User Registration Confrim Successfully!');
			window.location='customers.php';
		}else if(data == 4){
        alert('User Confirmation is Successful but SMS Notification did NOT Sent!');
        window.location='customers.php';
    }else{
			alert('SEMETHING WENT WRONG! PLEASE TRY AGAIN!');
			window.location='customers.php';
		}
	});
}

</script>