<?php
include 'dbcon.php';
include 'header.php';
include 'top_nav.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$code = $_GET['code'] ?? '';
$order = null;
$customer_id = $_SESSION['id'] ?? null;

// Get all orders for the logged-in customer (excluding rejected orders)
$customer_orders = [];
if ($customer_id) {
    $orders_query = "
        SELECT DISTINCT
            t.tracking_code,
            t.status,
            p.payment_code,
            p.paymentHead_id,
            p.delivery_address,
            b.branch_name
        FROM tbl_order_tracking t
        LEFT JOIN tbl_paymenthead p ON t.paymentHead_id = p.paymentHead_id
        LEFT JOIN tbl_branch b ON t.branch_id = b.branch_id
        WHERE p.customer_id = '$customer_id' AND t.status != 'rejected'
        ORDER BY t.tracking_id DESC
    ";
    
    $orders_result = mysqli_query($conn, $orders_query);
    if ($orders_result) {
        while ($row = mysqli_fetch_assoc($orders_result)) {
            $customer_orders[] = $row;
        }
    }
}

if ($code !== '') {

    $code = mysqli_real_escape_string($conn, $code);

    // Get order info + branch + delivery coordinates
    $query = "
        SELECT 
            t.tracking_code,
            t.status,
            p.payment_code,
            p.delivery_address,
            p.lat AS delivery_lat,
            p.long AS delivery_long,
            b.branch_name,
            b.branch_street,
            b.lat AS branch_lat,
            b.long AS branch_long,
            brgy.barangay_name,
            c.city_name
        FROM tbl_order_tracking t
        LEFT JOIN tbl_paymenthead p ON t.paymentHead_id = p.paymentHead_id
        LEFT JOIN tbl_branch b ON t.branch_id = b.branch_id
        LEFT JOIN tbl_barangay brgy ON b.barangay_id = brgy.barangay_id
        LEFT JOIN tbl_city c ON b.city_id = c.city_id
        WHERE t.tracking_code = '$code'
        LIMIT 1
    ";

    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $order = mysqli_fetch_assoc($result);
    }
}
?>

<style>
#map { height: 450px; width: 100%; margin-top: 20px; }
#ftco-loader { display: none; }

/* Order List Styles */
.order-list-container {
    margin-bottom: 30px;
}

.order-card {
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #fff;
}

.order-card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    border-color: #28a745;
    transform: translateY(-2px);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.order-code {
    font-weight: bold;
    font-size: 16px;
    color: #333;
}

.order-status {
    font-size: 12px;
    padding: 5px 10px;
    border-radius: 4px;
}

.order-status.pending_approval {
    background-color: #fff3cd;
    color: #856404;
}

.order-status.approved {
    background-color: #d1ecf1;
    color: #0c5460;
}

.order-status.rejected {
    background-color: #f8d7da;
    color: #721c24;
}

.order-status.pending {
    background-color: #fff3cd;
    color: #856404;
}

.order-status.processing {
    background-color: #d1ecf1;
    color: #0c5460;
}

.order-status.completed {
    background-color: #d4edda;
    color: #155724;
}

.order-details {
    font-size: 14px;
    color: #666;
    line-height: 1.6;
}

.order-details p {
    margin: 5px 0;
}

.track-button {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 15px;
    background-color: #28a745;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
    transition: background-color 0.3s;
}

.track-button:hover {
    background-color: #218838;
    text-decoration: none;
    color: white;
}

.no-orders {
    padding: 20px;
    text-align: center;
    color: #666;
    background-color: #f8f9fa;
    border-radius: 8px;
}

/* Animated moving dot */
.moving-dot {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: radial-gradient(circle at 30% 30%, #FFD700, #FFA500);
    box-shadow: 0 0 10px rgba(255, 165, 0, 0.8);
    border: 2px solid white;
    z-index: 999;
}

@keyframes pulse {
    0%, 100% {
        box-shadow: 0 0 10px rgba(255, 165, 0, 0.8), 0 0 20px rgba(255, 165, 0, 0.5);
    }
    50% {
        box-shadow: 0 0 15px rgba(255, 165, 0, 1), 0 0 30px rgba(255, 165, 0, 0.7);
    }
}

.moving-dot {
    animation: pulse 1s infinite;
}
</style>

<!-- Leaflet -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
<script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.min.js"></script>

<section class="ftco-section">
<div class="container">

<h3 class="mb-4">Track Your Order</h3>

<?php if ($code === ''): ?>
    <!-- Display list of customer orders -->
    <div class="order-list-container">
        <h4 class="mb-3">Your Orders</h4>
        
        <?php if (empty($customer_orders)): ?>
            <div class="no-orders">
                <p>You have no orders yet. <a href="index.php">Start shopping now!</a></p>
            </div>
        <?php else: ?>
            <?php foreach ($customer_orders as $cust_order): ?>
                <div class="order-card" onclick="window.location.href='?code=<?= htmlspecialchars($cust_order['tracking_code']); ?>'">
                    <div class="order-header">
                        <div>
                            <div class="order-code">Tracking: <?= htmlspecialchars($cust_order['tracking_code']); ?></div>
                            <small style="color: #999;">Reservation: <?= htmlspecialchars($cust_order['payment_code']); ?></small>
                        </div>
                        <span class="order-status <?= strtolower($cust_order['status']); ?>">
                            <?= ucfirst($cust_order['status']); ?>
                        </span>
                    </div>
                    <div class="order-details">
                        <p><strong>Branch:</strong> <?= htmlspecialchars($cust_order['branch_name']); ?></p>
                        <p><strong>Delivery Address:</strong> <?= htmlspecialchars($cust_order['delivery_address']); ?></p>
                    </div>
                    <a href="?code=<?= htmlspecialchars($cust_order['tracking_code']); ?>" class="track-button">View Details & Track</a>
                    <button onclick="deleteOrder('<?= htmlspecialchars($cust_order['tracking_code']); ?>')" class="btn btn-sm btn-danger" style="margin-top: 10px;">Delete Order</button>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <div class="alert alert-info mt-3">
        <strong>Tip:</strong> Click on any order above to view full tracking details and real-time delivery map.
    </div>

<?php elseif (!$order): ?>
    <div class="alert alert-danger">Tracking code not found.</div>
    <a href="track_order.php" class="btn btn-primary mt-3">Back to Your Orders</a>

<?php else: ?>

    <a href="track_order.php" class="btn btn-secondary mb-3">← Back to Orders List</a>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Tracking Code:</strong> <?= htmlspecialchars($order['tracking_code']); ?></p>
            <p><strong>Reservation Code:</strong> <?= htmlspecialchars($order['payment_code']); ?></p>
            <p><strong>Status:</strong> <span class="badge badge-primary"><?= strtoupper($order['status']); ?></span></p>
            <p><strong>Estimated Duration:</strong> <span id="duration-timer">10:00</span> minutes</p>
            <p><strong>From (Branch):</strong> <?= htmlspecialchars($order['branch_street'].', '.$order['barangay_name'].', '.$order['city_name']); ?></p>
            <p><strong>To (Delivery):</strong> <?= htmlspecialchars($order['delivery_address']); ?></p>
        </div>
        <div class="card-footer">
            <button onclick="deleteOrder('<?= htmlspecialchars($order['tracking_code']); ?>')" class="btn btn-danger">Delete Order</button>
        </div>
    </div>

    <div id="map"></div>

    <script>
        // Coordinates from DB
        var from = [<?= $order['branch_lat'] ?? 10.676344 ?>, <?= $order['branch_long'] ?? 122.953221 ?>];
        var to   = [<?= $order['delivery_lat'] ?? 10.668364 ?>, <?= $order['delivery_long'] ?? 123.019768 ?>];

        // Initialize map
        var map = L.map('map').fitBounds([from, to]);

        // OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Custom marker icons
        var fromIcon = L.icon({
            iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
            iconSize: [25,41], iconAnchor: [12,41], popupAnchor: [1,-34], shadowSize: [41,41]
        });

        var toIcon = L.icon({
            iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-blue.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
            iconSize: [25,41], iconAnchor: [12,41], popupAnchor: [1,-34], shadowSize: [41,41]
        });

        // Routing along roads
        var routingControl = L.Routing.control({
            waypoints: [
                L.latLng(from[0], from[1]),
                L.latLng(to[0], to[1])
            ],
            lineOptions: { styles: [{ color: 'green', opacity: 0.85, weight: 4 }] },
            createMarker: function(i, wp, nWps) {
                return L.marker(wp.latLng, {
                    draggable: false,
                    icon: i === 0 ? fromIcon : toIcon
                }).bindPopup(i === 0 ? "FROM: <?= htmlspecialchars($order['branch_name']); ?>" : "TO: Delivery Address");
            },
            router: L.Routing.osrmv1({ serviceUrl: 'https://router.project-osrm.org/route/v1' }),
            addWaypoints: false,
            fitSelectedRoutes: true,
            show: false
        }).addTo(map);

        // Moving dot animation along the route
        var movingDot = L.marker(from, {
            icon: L.divIcon({
                className: 'moving-dot',
                iconSize: [16, 16],
                iconAnchor: [8, 8]
            })
        }).addTo(map);

        // Duration timer - Dynamically calculated based on distance
        var totalDuration = 600; // Default 10 minutes in seconds
        var trackingCode = '<?= htmlspecialchars($order['tracking_code']); ?>';
        var orderStatus = '<?= htmlspecialchars($order['status']); ?>';
        var storageKey = 'delivery_animation_' + trackingCode;
        var animationStartTime = null;

        // Only start animation if order is approved
        var canStartAnimation = (orderStatus === 'approved');

        // Check if animation has already started
        var storedStartTime = localStorage.getItem(storageKey);
        if (storedStartTime) {
            animationStartTime = parseInt(storedStartTime);
        } else if (canStartAnimation) {
            // First time loading - set start time now (only if approved)
            animationStartTime = Date.now();
            localStorage.setItem(storageKey, animationStartTime);
        }

        function calculateDurationFromDistance(distanceMeters) {
            // Convert distance to kilometers
            var distanceKm = distanceMeters / 1000;
            
            // Formula: 5 minutes base + (distance / 30 km/h) * 60 minutes
            // This assumes average delivery speed of 30 km/h in urban areas
            var baseTravelTime = (distanceKm / 30) * 60 * 60; // Convert to seconds
            var totalTimeSeconds = 300 + baseTravelTime; // 5 minutes base + travel time
            
            return Math.ceil(totalTimeSeconds); // Round up to nearest second
        }

        function updateTimer() {
            var currentTime = Date.now();
            var elapsedMs = currentTime - animationStartTime;
            var elapsedSeconds = Math.floor(elapsedMs / 1000);
            var remainingSeconds = Math.max(0, totalDuration - elapsedSeconds);

            var minutes = Math.floor(remainingSeconds / 60);
            var seconds = remainingSeconds % 60;
            
            var timeString = (minutes < 10 ? '0' : '') + minutes + ':' + 
                           (seconds < 10 ? '0' : '') + seconds;
            document.getElementById('duration-timer').textContent = timeString;

            return remainingSeconds;
        }

        // Start timer countdown (persistent) - Only if approved
        if (canStartAnimation) {
            var timerInterval = setInterval(function() {
                var remaining = updateTimer();
                if (remaining <= 0) {
                    clearInterval(timerInterval);
                    document.getElementById('duration-timer').textContent = '00:00';
                }
            }, 1000);

            // Initial timer update
            updateTimer();
        } else {
            // Show message if not yet approved
            document.getElementById('duration-timer').textContent = 'Pending Approval';
            document.getElementById('duration-timer').style.color = '#ff9800';
            document.getElementById('duration-timer').style.fontWeight = 'bold';
        }

        // Start moving dot animation - Duration based on route distance (Only if approved)
        routingControl.on('routesfound', function(e) {
            var routes = e.routes;
            if (routes.length > 0 && canStartAnimation) {
                var route = routes[0];
                var waypoints = route.waypoints;
                var coordinates = route.coordinates;
                
                // Calculate duration based on actual route distance
                var routeDistance = route.summary.totalDistance; // Distance in meters
                totalDuration = calculateDurationFromDistance(routeDistance);
                
                // Update the timer display with the new total duration
                updateTimer();

                if (coordinates && coordinates.length > 0) {
                    var animationDuration = totalDuration * 1000; // Convert to milliseconds

                    function animateMovement() {
                        var currentTime = Date.now();
                        var elapsed = currentTime - animationStartTime;
                        var progress = Math.min(elapsed / animationDuration, 1);

                        // Calculate current position on the route
                        var currentIndex = progress * (coordinates.length - 1);
                        var floorIndex = Math.floor(currentIndex);
                        var ceilIndex = Math.ceil(currentIndex);

                        if (floorIndex < coordinates.length) {
                            var coord1 = coordinates[floorIndex];
                            var coord2 = ceilIndex < coordinates.length ? coordinates[ceilIndex] : coordinates[floorIndex];
                            var t = currentIndex - floorIndex;

                            // Linear interpolation between two points
                            var lat = coord1.lat + (coord2.lat - coord1.lat) * t;
                            var lng = coord1.lng + (coord2.lng - coord1.lng) * t;

                            movingDot.setLatLng([lat, lng]);
                        }

                        if (progress < 1) {
                            requestAnimationFrame(animateMovement);
                        } else {
                            // Animation complete - move dot to destination
                            movingDot.setLatLng([to[0], to[1]]);
                            
                            // Update status to finished
                            updateOrderStatus('finished');
                        }
                    }

                    animateMovement();
                }
            }
        });

        // Function to update order status in database
        function updateOrderStatus(newStatus) {
            fetch('ajax/updateOrderStatus.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'tracking_code=' + encodeURIComponent(trackingCode) + '&status=' + encodeURIComponent(newStatus)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the status badge on the page
                    var statusBadge = document.querySelector('.badge-primary');
                    if (statusBadge) {
                        statusBadge.textContent = newStatus.toUpperCase();
                        statusBadge.className = 'badge badge-success';
                    }
                    console.log('Order status updated to: ' + newStatus);
                } else {
                    console.error('Failed to update status: ' + data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // Function to delete an order
        function deleteOrder(trackingCode) {
            if (confirm('Are you sure you want to delete this order? This action cannot be undone.')) {
                fetch('ajax/deleteOrder.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'tracking_code=' + encodeURIComponent(trackingCode)
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    console.log('Response headers:', response.headers.get('content-type'));
                    return response.text().then(text => {
                        console.log('Response text:', text);
                        try {
                            return JSON.parse(text);
                        } catch (e) {
                            console.error('JSON Parse Error:', e);
                            throw new Error('Invalid JSON response: ' + text);
                        }
                    });
                })
                .then(data => {
                    console.log('Parsed data:', data);
                    if (data.success) {
                        alert('Order deleted successfully');
                        window.location.href = 'track_order.php';
                    } else {
                        alert('Failed to delete order: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the order: ' + error.message);
                });
            }
        }
    </script>

<?php endif; ?>
</div>
</section>

<?php include 'footer.php'; ?>
