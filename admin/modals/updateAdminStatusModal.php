<div class="modal fade" id="updateAdminStatusModal<?php echo $row[0]; ?>" tabindex="-1" role="dialog" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="smallModalLabel">Update Admin Status</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to update the status of this Admin?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark btn-sm waves-effect" data-dismiss="modal">CLOSE</button>
                <button type="button" class="btn btn-danger btn-sm waves-effect" onclick="updateAdminStatus(<?php echo $row[0]; ?>)">UPDATE STATUS</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    
function updateAdminStatus(id){
    var user_id = $('#user_id').val();
    $.post('ajax/updateAdminStatus.php',
        {
            user_id:user_id,
            id:id
        },function(data){
            alert('Admin User Status Updated Successfully!!');
            window.location='admins.php';
    });
}

</script>