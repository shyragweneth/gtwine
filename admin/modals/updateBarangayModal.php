<div class="modal fade" id="updateBranchStatusModal<?php echo $row[0]; ?>" tabindex="-1" role="dialog" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="smallModalLabel">Update Branch Status</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to update the status of <b><?php echo $row['branch_name']; ?></b>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark btn-sm waves-effect" data-dismiss="modal">CLOSE</button>
                <button type="button" class="btn btn-danger btn-sm waves-effect" onclick="updateBranchStatus(<?php echo $row[0]; ?>)">UPDATE STATUS</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    
function updateBarangayStatus(id){
    var user_id = $('#user_id').val();
    $.post('ajax/updateBarangayStatus.php',
        {
            user_id:user_id,
            id:id
        },function(data){
            alert('Barangay Status Updated Successfully!!');
            window.location='barangay.php';
    });
}

</script>