<?php include 'header.php'; ?>
<?php include 'top_nav.php'; ?>

<input type="hidden" id="customer_id" value="<?php echo $customer_id; ?>">

<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate mb-5 text-center">
                <p class="breadcrumbs mb-0"><span class="mr-2"><a href="home.php">Home <i class="fa fa-chevron-right"></i></a></span> <span>Cart <i class="fa fa-chevron-right"></i></span></p>
                <h2 class="mb-0 bread">My Cart</h2>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">

        <div class="row">
            <div class="table-wrap">
                <table class="table">
                    <thead class="thead-primary">
                        <tr>
                            <th>&nbsp;</th>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                            function computeDiscount($subtotal){ return ($subtotal >= 1999) ? $subtotal * 0.05 : 0; }
                            function computeShipping($subtotal){ return ($subtotal >= 2500) ? 0 : 50; }

                            $grandTotal = 0;
                            $get_carts = mysqli_query($conn,"SELECT * FROM tbl_cart WHERE customer_id='$customer_id' AND status='Cart'");
                            while($data=mysqli_fetch_array($get_carts)){
                                $cart_id = $data['cart_id'];
                                $product_id = $data['product_id'];
                                $product = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM tbl_product WHERE product_id='$product_id'"));

                                $price = (float)$product['product_price'];
                                $line_total = $data['quantity'] * $price;
                                $grandTotal += $line_total;
                        ?>
                        <tr class="alert" role="alert" id="cart_row_<?php echo $cart_id; ?>">
                            <td class="border-bottom-0">
                                <div class="img" style="background-image: url(../productImages/<?php echo $product['product_image']; ?>);"></div>
                            </td>
                            <td class="border-bottom-0">
                                <div class="email">
                                    <span><?php echo $product['product_name']; ?></span>
                                </div>
                            </td>
                            <td class="border-bottom-0">₱<?php echo number_format($price, 2); ?></td>
                            <td class="quantity border-bottom-0">
                                <div class="input-group">
                                    <input type="number" id="quantity<?php echo $cart_id; ?>" class="quantity form-control input-number" value="<?php echo $data['quantity']; ?>" min="1" onchange="updateCart(<?php echo $cart_id; ?>)">
                                    <input type="hidden" id="org_quantity<?php echo $cart_id; ?>" value="<?php echo $data['quantity']; ?>">
                                </div>
                            </td>
                            <td class="border-bottom-0" id="cart_total<?php echo $cart_id; ?>">₱<?php echo number_format($line_total, 2); ?></td>
                            <td class="border-bottom-0">
                                <button type="button" class="close" onclick="deleteCart(<?php echo $cart_id; ?>)">
                                    <span aria-hidden="true"><i class="fa fa-close"></i></span>
                                </button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row justify-content-end">
            <div class="col col-lg-5 col-md-6 mt-2">
                <div id="promoMessage" style="padding:10px; background:#fff3cd; border:1px solid #ffeeba; border-radius:5px; margin-bottom:15px; font-size:14px; color:#856404;">
                    <?php
                        if ($grandTotal < 1999) {
                            $need = 1999 - $grandTotal;
                            echo "You're close! Add ₱" . number_format($need,2) . " more to unlock a 5% discount.";
                        } elseif ($grandTotal >= 1999 && $grandTotal < 2500) {
                            $need = 2500 - $grandTotal;
                            echo "You have qualified for a 5% discount. Add ₱" . number_format($need,2) . " more to get free shipping.";
                        } else {
                            echo "You have qualified for a 5% discount and free shipping.";
                        }
                    ?>
                </div>
            </div>
        </div>

        <div class="row justify-content-end">
            <div class="col col-lg-5 col-md-6 mt-3 cart-wrap ftco-animate">
                <div class="cart-total mb-3">
                    <?php
                        $discount = computeDiscount($grandTotal);
                        $shipping = computeShipping($grandTotal);
                        $finalTotal = $grandTotal - $discount + $shipping;
                    ?>

                    <p class="d-flex">
                        <span>Subtotal</span>
                        <span id="subtotalVal">₱<?php echo number_format($grandTotal, 2); ?></span>
                    </p>

                    <p class="d-flex" id="discountRow" style="<?php echo ($discount>0)?'':'display:none;'; ?>">
                        <span>Discount (5%)</span>
                        <span id="discountVal"><?php echo ($discount>0) ? '-₱'.number_format($discount,2) : '₱0.00'; ?></span>
                    </p>

                    <p class="d-flex">
                        <span>Shipping</span>
                        <span id="shippingVal"><?php echo ($shipping==0) ? 'FREE' : '₱'.number_format($shipping,2); ?></span>
                    </p>

                    <p class="d-flex total-price">
                        <span>Total</span>
                        <span id="overallTotal">₱<?php echo number_format($finalTotal, 2); ?></span>
                    </p>
                </div>
                <p class="text-center"><a href="checkout.php" class="btn btn-primary py-3 px-4">Proceed to Checkout</a></p>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
<?php include 'script.php'; ?>

<script type="text/javascript">
function parseCurrency(str){
    if(!str) return 0;
    return Number(String(str).replace(/[₱,]/g,''));
}

function makePromoText(subtotal){
    if(subtotal < 1999){
        var need = (1999 - subtotal).toFixed(2);
        return "You're close! Add ₱" + need + " more to unlock a 5% discount.";
    } else if(subtotal >= 1999 && subtotal < 2500){
        var need = (2500 - subtotal).toFixed(2);
        return "You have qualified for a 5% discount. Add ₱" + need + " more to get free shipping.";
    } else {
        return "You have qualified for a 5% discount and free shipping.";
    }
}

function updateCart(id){
    var quantity = $('#quantity'+id).val();
    var org_quantity = $('#org_quantity'+id).val();
    var customer_id = $('#customer_id').val();

    if(quantity == '' || quantity < 1){
        alert('Please enter a valid quantity');
        $('#quantity'+id).val(org_quantity);
        return;
    }

    $.post('ajax/updateCart.php',
        {
            id:id,
            quantity:quantity,
            customer_id:customer_id
        },
    function(data){
        var parts = data.split('`');
        if(parts.length >= 5){
            $('#cart_total'+id).text(parts[0]);

            $('#subtotalVal').text(parts[1]);

            var discountNumeric = parseCurrency(parts[2]);
            if(discountNumeric > 0){
                $('#discountVal').text('-' + parts[2]);
                $('#discountRow').show();
            } else {
                $('#discountVal').text('₱0.00');
                $('#discountRow').hide();
            }

            $('#shippingVal').text(parts[3]);

            $('#overallTotal').text(parts[4]);

            var subtotalNum = parseCurrency(parts[1]);
            $('#promoMessage').text(makePromoText(subtotalNum));
        } else {
            console.log('Unexpected response from updateCart.php:', data);
        }
    });
}

function deleteCart(id){
    if(!confirm('Remove this item from cart?')) return;
    $.post('ajax/deleteCart.php',{id:id},function(data){
        if(data == 1){
            alert('Item Removed From Cart Successfully!');
            location.reload();
        }else{
            alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
            location.reload();
        }
    });
}

$(document).ready(function(){
    var initialSubtotal = parseCurrency($('#subtotalVal').text());
    $('#promoMessage').text(makePromoText(initialSubtotal));
});
</script>

</body>
</html>
