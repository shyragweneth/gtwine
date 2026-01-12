<div class="modal fade" id="editCityModal<?php echo $row['city_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit City</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <label>City Name<span style="font-weight: bolder;color: red;">*</span></label>
        <input type="text" class="form-control" id="city<?php echo $row['city_id']; ?>" placeholder="Enter City Name" value="<?php echo $row['city_name']; ?>">
        <input type="hidden" id="city_original<?php echo $row['city_id']; ?>" value="<?php echo $row['city_name']; ?>">
        <br>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-dark" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-sm btn-danger" onclick="editCity(<?php echo $row['city_id']; ?>)">Edit City</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">

function editCity(id){
  var user_id = $('#user_id').val();
  var city = $('#city'+id).val();
  var city_original = $('#city_original'+id).val();
  if(city == ''){
    alert('Please fill required field(s)!');
    $('#city'+id).val(city_original);
  }else{
    $.post('ajax/editCity.php',
      {
        user_id:user_id,
        id:id,
        city:city,
      },function(data){
        if(data == 2){
          alert('City already existing!');
          $('#city'+id).val(city_original);
          var city_original = $('#city_original'+id).val();
        }else if(data == 1){
          alert('City information updated Succesfully!');
          $('#editCityModal'+id+'').modal('hide');
          window.location='city.php';
        }else{
          alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
          window.location='city.php';
        }
    });
  }
}

</script>

