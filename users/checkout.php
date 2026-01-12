<?php 
include 'header.php';
include 'top_nav.php';
include 'dbcon.php';

$customer_id = $_SESSION['id'];

// Helper functions
function computeDiscount($subtotal) {
    return ($subtotal >= 1999) ? $subtotal * 0.05 : 0;
}

function computeShipping($subtotal) {
    return ($subtotal >= 2500) ? 0.00 : 50.00;
}

// Get customer info
$get_customer = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM tbl_customers WHERE customer_id='$customer_id'"));

// Compute cart totals
$grandTotal = 0.00;
$branch_id = 0;
$get_carts = mysqli_query($conn,"SELECT * FROM tbl_cart WHERE customer_id='$customer_id' AND status='Cart'");
while($data = mysqli_fetch_array($get_carts)){
    $product_id = (int)$data['product_id'];
    $get_product = mysqli_fetch_array(mysqli_query($conn,"SELECT product_price FROM tbl_product WHERE product_id='$product_id'"));
    $grandTotal += $data['quantity'] * $get_product['product_price'];
    $branch_id = $data['branch_id'];
}

// Get branch info
$get_branch = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM tbl_branch WHERE branch_id='$branch_id'"));

$discount = computeDiscount($grandTotal);
$shipping = computeShipping($grandTotal);
$finalTotal = $grandTotal - $discount + $shipping;
?>

<input type="hidden" id="customer_id" value="<?php echo $customer_id; ?>">

<!-- Hero Section -->
<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate mb-5 text-center">
                <p class="breadcrumbs mb-0">
                    <span class="mr-2"><a href="home.php">Home <i class="fa fa-chevron-right"></i></a></span>
                    <span>Checkout <i class="fa fa-chevron-right"></i></span>
                </p>
                <h2 class="mb-0 bread">Checkout</h2>
            </div>
        </div>
    </div>
</section>

<!-- Checkout Form -->
<section class="ftco-section">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10 ftco-animate">
            <form class="billing-form">
                <h3 class="mb-4 billing-heading">Payment Details</h3>
                <div class="row align-items-end">

                    <!-- Customer Info -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" class="form-control" value="<?php echo ucfirst($get_customer['customer_first']); ?>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" class="form-control" value="<?php echo ucfirst($get_customer['customer_last']); ?>" disabled>
                        </div>
                    </div>

                    <!-- Delivery Address -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Complete Address <span style="color:red">*</span></label>
                            <input type="text" class="form-control" id="delivery_address">
                        </div>
                    </div>

                    <!-- Leaflet Map -->
                    <div class="col-md-12">
                        <div id="delivery_map" style="height: 300px;"></div>
                    </div>

                    <!-- Hidden lat/lon fields -->
                    <input type="hidden" id="delivery_lat">
                    <input type="hidden" id="delivery_lon">

                    <!-- Customer Contact -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" class="form-control" value="<?php echo $get_customer['customer_number']; ?>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="text" class="form-control" value="<?php echo $get_customer['customer_email']; ?>" disabled>
                        </div>
                    </div>

                    <!-- Branch Info -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Branch Name</label>
                            <input type="text" class="form-control" value="<?php echo $get_branch['branch_name']; ?>" disabled>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Branch Address</label>
                            <input type="text" class="form-control" value="<?php echo $get_branch['branch_street'].', '.getBarangay($get_branch['barangay_id']).', '.getCity($get_branch['city_id']); ?>" disabled>
                        </div>
                    </div>

                    <!-- Delivery Date & Time -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Delivery Date</label>
                            <input type="date" class="form-control" id="pick_date">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Delivery Time</label>
                            <input type="time" class="form-control" id="pick_time">
                        </div>
                    </div>
                </div>
            </form>

            <!-- Cart Summary -->
            <div class="row mt-5 pt-3 d-flex">
                <div class="col-md-6 d-flex">
                    <div class="cart-detail cart-total p-3 p-md-4">
                        <h3 class="billing-heading mb-4">Cart Total</h3>
                        <p class="d-flex">
                            <span>Subtotal</span>
                            <span>₱<?php echo number_format($grandTotal,2); ?></span>
                        </p>
                        <?php if($discount>0){ ?>
                        <p class="d-flex">
                            <span>Discount (5%)</span>
                            <span>-₱<?php echo number_format($discount,2); ?></span>
                        </p>
                        <?php } ?>
                        <p class="d-flex">
                            <span>Shipping</span>
                            <span><?php echo ($shipping==0)?'FREE':'₱'.number_format($shipping,2); ?></span>
                        </p>
                        <p class="d-flex total-price">
                            <span>Total</span>
                            <span>₱<?php echo number_format($finalTotal,2); ?></span>
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="cart-detail p-3 p-md-4">
                        <h3 class="billing-heading mb-4">Payment Method</h3>
                        <p>NOTE THAT PAYMENT IS DONE IN PICK UP</p>
                        <input type="hidden" id="check" value="0">
                        <label>
                            <input type="checkbox" onclick="changeCheck()"> I have read and accept the terms and conditions
                        </label>
                        <input type="hidden" id="final_total" value="<?php echo number_format($finalTotal,2,'.',''); ?>">
                        <p>
                            <button class="btn btn-primary py-3 px-4" onclick="checkOut()">Place an order</button>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>

<?php include 'footer.php'; ?>
<?php include 'script.php'; ?>

<!-- Leaflet JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
function changeCheck(){
    $('#check').val($('#check').val()==0?1:0);
}

// Initialize the map
var map = L.map('delivery_map').setView([10.676, 122.562], 13); // default coords
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Draggable marker
var marker = L.marker([10.676, 122.562], {draggable:true}).addTo(map)
    .bindPopup("Drag me to your delivery location").openPopup();

// Update hidden inputs when marker moves
marker.on('dragend', function(e){
    var latlng = e.target.getLatLng();
    $('#delivery_lat').val(latlng.lat);
    $('#delivery_lon').val(latlng.lng);
});

// Optional: jump to address if user types manually
$('#delivery_address').on('change', function(){
    var address = $(this).val();
    if(address.trim() != ''){
        $.get('php/geocode.php?q='+encodeURIComponent(address), function(res){
            if(res && res[0]){
                var lat = parseFloat(res[0].lat);
                var lon = parseFloat(res[0].lon);
                marker.setLatLng([lat, lon]);
                map.setView([lat, lon], 16);
                $('#delivery_lat').val(lat);
                $('#delivery_lon').val(lon);
            }
        }, 'json');
    }
});

function checkOut(){
    var customer_id = $('#customer_id').val();
    var delivery_address = $('#delivery_address').val();
    var delivery_lat = $('#delivery_lat').val();
    var delivery_lon = $('#delivery_lon').val();
    var pick_date = $('#pick_date').val();
    var pick_time = $('#pick_time').val();
    var check = $('#check').val();
    var total = $('#final_total').val();

    if(check == 0){ alert('Please Accept The Terms and Conditions!'); return; }
    if(pick_date=='' || pick_time==''){ alert('Please Enter Pick-up Details!'); return; }
    if(delivery_address=='' || delivery_lat=='' || delivery_lon==''){ alert('Please select your delivery location on the map!'); return; }

    $.post('ajax/checkOut.php',
    {
        customer_id: customer_id,
        delivery_address: delivery_address,
        delivery_lat: delivery_lat,
        delivery_lon: delivery_lon,
        pick_date: pick_date,
        pick_time: pick_time,
        total: total
    },
    function(data){
        if(data.startsWith('TRK-')){
            alert('Your reservation was successful!\n\nTracking Code:\n'+data);
            window.location='track_order.php?code='+data;
        }else{
            alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');
            location.reload();
        }
    });
}
</script>
