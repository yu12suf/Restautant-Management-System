<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=booking.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Table - Tourism Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Tourism Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="restaurants.php">Restaurants</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tourist.php">Tourist Portal</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="booking.php">Book a Table</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="messages.php">Messages</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <?php echo htmlspecialchars(isset($_SESSION['username']) ? $_SESSION['username'] : 'Account'); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                                <li><a class="dropdown-item" href="my_reservations.php">My Reservations</a></li>
                                <?php if(isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin','manager','staff'])): ?>
                                    <li><a class="dropdown-item" href="admin/dashboard.php">Admin Dashboard</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Booking Form -->
    <div class="container py-5">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Book a Restaurant Table</h3>
                    </div>
                    <div class="card-body">
                        <form id="bookingForm">
                            <div class="mb-3">
                                <label for="restaurant" class="form-label">Select Restaurant</label>
                                <select class="form-select" id="restaurant" required>
                                    <option value="">-- Select a Restaurant --</option>
                                    <!-- Restaurants will be loaded here -->
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="date" class="form-label">Reservation Date</label>
                                <input type="date" class="form-control" id="date" required min="<?php echo date('Y-m-d'); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="time" class="form-label">Reservation Time</label>
                                <input type="time" class="form-control" id="time" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="party_size" class="form-label">Number of Guests</label>
                                <input type="number" class="form-control" id="party_size" min="1" max="20" value="2" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="special_requests" class="form-label">Special Requests (Optional)</label>
                                <textarea class="form-control" id="special_requests" rows="3"></textarea>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Book Now</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Reservation Confirmed!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Your reservation has been successfully booked.</p>
                    <div id="reservationDetails">
                        <!-- Reservation details will be inserted here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="my_reservations.php" class="btn btn-primary">View My Reservations</a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Tourism Management System</h5>
                    <p>Your one-stop solution for all tourism needs.</p>
                </div>
                <div class="col-md-3">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white">Home</a></li>
                        <li><a href="restaurants.php" class="text-white">Restaurants</a></li>
                        <li><a href="booking.php" class="text-white">Book a Table</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Contact</h5>
                    <ul class="list-unstyled">
                        <li>Email: info@tourism.com</li>
                        <li>Phone: +1 234 567 8900</li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2023 Tourism Management System. Group 3 - Restaurant Management.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Load restaurants
            loadRestaurants();
            
            // Form submission
            document.getElementById('bookingForm').addEventListener('submit', function(e) {
                e.preventDefault();
                makeReservation();
            });
        });
        
        // Load restaurants from API
        function loadRestaurants() {
            const restaurantSelect = document.getElementById('restaurant');
            
            fetch('api/restaurant/read.php')
                .then(response => response.json())
                .then(data => {
                    if (data.records && data.records.length > 0) {
                        data.records.forEach(restaurant => {
                            const option = document.createElement('option');
                            option.value = restaurant.restaurant_id;
                            option.textContent = restaurant.name + ' - ' + (restaurant.address || '');
                            restaurantSelect.appendChild(option);
                        });
                    } else {
                        const option = document.createElement('option');
                        option.textContent = 'No restaurants available';
                        option.disabled = true;
                        restaurantSelect.appendChild(option);
                    }
                })
                .catch(error => {
                    console.error('Error loading restaurants:', error);
                    const option = document.createElement('option');
                    option.textContent = 'Error loading restaurants';
                    option.disabled = true;
                    restaurantSelect.appendChild(option);
                });
        }
        
        // Make reservation
        function makeReservation() {
            const restaurantId = document.getElementById('restaurant').value;
            const date = document.getElementById('date').value;
            const time = document.getElementById('time').value;
            const partySize = document.getElementById('party_size').value;
            const specialRequests = document.getElementById('special_requests').value;
            
            // Create JSON data
            const data = {
                user_id: <?php echo $_SESSION['user_id']; ?>,
                restaurant_id: restaurantId,
                reservation_date: date,
                reservation_time: time,
                party_size: partySize,
                special_request: specialRequests
            };
            
            // Send reservation request
            fetch('api/reservation/create.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.message === "Reservation was created.") {
                    // Get restaurant name
                    const restaurantName = document.getElementById('restaurant').options[document.getElementById('restaurant').selectedIndex].text;
                    
                    // Show confirmation modal with details
                    document.getElementById('reservationDetails').innerHTML = `
                        <div class="card mt-3">
                            <div class="card-body">
                                <h5 class="card-title">${restaurantName}</h5>
                                <p class="card-text"><strong>Date:</strong> ${date}</p>
                                <p class="card-text"><strong>Time:</strong> ${time}</p>
                                <p class="card-text"><strong>Party Size:</strong> ${partySize} guests</p>
                                ${specialRequests ? `<p class="card-text"><strong>Special Requests:</strong> ${specialRequests}</p>` : ''}
                            </div>
                        </div>
                    `;
                    
                    // Show modal
                    const confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));
                    confirmationModal.show();
                    
                    // Reset form
                    document.getElementById('bookingForm').reset();
                } else {
                    alert('Error making reservation: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error making reservation:', error);
                alert('Error making reservation. Please try again later.');
            });
        }
    </script>
</body>
</html>