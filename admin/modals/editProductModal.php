<div class="modal fade" id="editProductModal<?php echo $row['product_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Product Price</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <label>Price<span style="font-weight: bolder;color: red;">*</span></label>
        <input type="number" class="form-control" id="price<?php echo $row['product_id']; ?>" placeholder="Enter Product Price" value="<?php echo $row['product_price']; ?>">
        <input type="hidden" id="product_price_original<?php echo $row['product_id']; ?>" value="<?php echo $row['product_price']; ?>">
        <br>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-dark" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-sm btn-danger" onclick="editProduct(<?php echo $row['product_id']; ?>)">Edit Product Price</button>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">

function editProduct(id){
  var user_id = $('#user_id').val();
  var price = $('#price'+id).val();
  var product_original = $('#product_price_original'+id).val();
  if(price == ''){
    alert('Please fill required field(s)!');
    $('#price'+id).val(product_original);
  }else{
    $.post('ajax/editProduct.php',
      {
        user_id:user_id,
        id:id,
        price:price
      },function(data){
        if(data == 1){
          alert('Product Price updated Succesfully!');
          window.location='product.php';
        }else{
          alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
          window.location='product.php';
        }
    });
  }
}

</script>

