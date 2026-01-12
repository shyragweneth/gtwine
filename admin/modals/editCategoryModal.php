<div class="modal fade" id="editCategoryModal<?php echo $row['category_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Category</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <label>Category Name<span style="font-weight: bolder;color: red;">*</span></label>
        <input type="text" class="form-control" id="category<?php echo $row['category_id']; ?>" placeholder="Enter Category Name" value="<?php echo $row['category_name']; ?>">
        <input type="hidden" id="category_original<?php echo $row['category_id']; ?>" value="<?php echo $row['category_name']; ?>">
        <br>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-dark" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-sm btn-danger" onclick="editCategory(<?php echo $row['category_id']; ?>)">Edit Category</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">

function editCategory(id){
  var user_id = $('#user_id').val();
  var category = $('#category'+id).val();
  var category_original = $('#category_original'+id).val();
  if(category == ''){
    alert('Please fill required field(s)!');
    $('#category'+id).val(category_original);
  }else{
    $.post('ajax/editCategory.php',
      {
        user_id:user_id,
        id:id,
        category:category,
      },function(data){
        if(data == 2){
          alert('Category Already existing!');
          $('#category'+id).val(category_original);
          var category_original = $('#category_original'+id).val();
        }else if(data == 1){
          alert('Category information updated Succesfully!');
          $('#editcategoryModal'+id+'').modal('hide');
          window.location='category.php';
        }else{
          alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
          window.location='category.php';
        }
    });
  }
}

</script>

