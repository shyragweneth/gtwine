<div class="modal fade" id="viewCart<?php echo $row['paymentHead_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Reservation Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <table class="datatable table table-stripped ">
            <thead>
                <tr>
                  <th>Image</th>
                  <th>Product</th>
                  <th>Quantity</th>
                  <th>Price</th>
                  <th>Total</th>
                </tr>
            </thead>
            <tbody>
              <?php
                $head_id = $row['paymentHead_id'];
                $grandTotal = 0;
                $query1 = mysqli_query($conn,"SELECT * FROM tbl_paymentbody WHERE paymentHead_id='$head_id'");
                while($data=mysqli_fetch_array($query1)){
                  $cart_id = $data['cart_id'];

                  $get_cart = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM tbl_cart WHERE cart_id='$cart_id'"));
                  $product_id = $get_cart['product_id'];

                  $get_product = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM tbl_product WHERE product_id='$product_id'"));

                  $total = $get_cart['quantity'] * $get_product['product_price'];

                  $grandTotal+=$total;
              ?>
              <tr>
                <td><img src="../productImages/<?php echo $get_product['product_image'];?>" class="img-fluid" alt="Colorlib Template"></td>
                <td><?php echo $get_product['product_name'];?></td>
                <td><?php echo $get_cart['quantity']; ?></td>
                <td><?php echo $get_product['product_price'];?></td>
                <td><?php echo $total; ?></td>
              </tr>
              <?php } ?>
            </tbody>
            <thead style="border-top: 1px solid black;border-bottom: 1px solid black;">
                <tr>
                  <th style="font-weight: bolder;">GRAND TOTAL</th>
                  <th></th>
                  <th></th>
                  <th></th>
                  <th><?php echo $grandTotal; ?></th>
                </tr>
            </thead>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>