<div class="modal fade" id="updateCityStatusModal<?php echo $row[0]; ?>" tabindex="-1" role="dialog" data-keyboard="false" data-backdrop="static">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="smallModalLabel">Update City Status</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to update the status of City/Municipality <b><?php echo $row['city_name']; ?> </b>??</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-dark btn-sm waves-effect" data-dismiss="modal">CLOSE</button>
                <button type="button" class="btn btn-danger btn-sm waves-effect" onclick="updateCityStatus(<?php echo $row[0]; ?>)">UPDATE STATUS</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    
function updateCityStatus(id){
    var user_id = $('#user_id').val();
    $.post('ajax/updateCityStatus.php',
        {
            user_id:user_id,
            id:id
        },function(data){
            alert('City Status Updated Successfully!!');
            window.location='city.php';
    });
}

</script>