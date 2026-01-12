<div class="modal fade" id="updateSupplierStatusModal<?php echo $row[0]; ?>" tabindex="-1" role="dialog" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="smallModalLabel">Update Supplier Status</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to update the status of <b><?php echo $row['supplier_name']; ?></b> Supplier?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark btn-sm waves-effect" data-dismiss="modal">CLOSE</button>
                <button type="button" class="btn btn-danger btn-sm waves-effect" onclick="updateSupplierStatus(<?php echo $row[0]; ?>)">UPDATE STATUS</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    
function updateSupplierStatus(id){
    var user_id = $('#user_id').val();
    $.post('ajax/updateSupplierStatus.php',
        {
            user_id:user_id,
            id:id
        },function(data){
            alert('Supplier Status Updated Successfully!!');
            window.location='supplier.php';
    });
}

</script>