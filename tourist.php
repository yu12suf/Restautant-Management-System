<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourist Portal - Tourism Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .service-card {
            transition: transform 0.3s;
            margin-bottom: 20px;
            height: 100%;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .tab-content {
            padding: 20px 0;
        }
    </style>
</head>

<body>
    <!-- Toast Container -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="globalToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto">Notification</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div id="globalToastBody" class="toast-body"></div>
        </div>
    </div>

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
                        <a class="nav-link active" href="tourist.php">Tourist Portal</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User'; ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                                <li><a class="dropdown-item" href="my_reservations.php">My Reservations</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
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

    <!-- Main Content -->
    <div class="container py-5">
        <h1 class="mb-4">Tourist Portal</h1>
        <p class="lead mb-5">Welcome to the Tourism Management System. Explore and book various services for your trip.</p>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <div class="alert alert-warning">
                <strong>Please log in</strong> to access all features and make bookings.
                <a href="login.php" class="btn btn-primary ms-3">Login</a>
                <a href="register.php" class="btn btn-outline-primary ms-2">Register</a>
            </div>
        <?php endif; ?>

        <!-- Services Tabs -->
        <ul class="nav nav-tabs" id="servicesTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tours-tab" data-bs-toggle="tab" data-bs-target="#tours" type="button" role="tab">Tours</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="hotels-tab" data-bs-toggle="tab" data-bs-target="#hotels" type="button" role="tab">Hotels</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="restaurants-tab" data-bs-toggle="tab" data-bs-target="#restaurants" type="button" role="tab">Restaurants</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="taxis-tab" data-bs-toggle="tab" data-bs-target="#taxis" type="button" role="tab">Taxis</button>
            </li>
        </ul>

        <div class="tab-content" id="servicesTabsContent">
            <!-- Tours Tab -->
            <div class="tab-pane fade show active" id="tours" role="tabpanel">
                <h3 class="mb-4">Available Tours</h3>
                <div id="toursList" class="row">
                    <div class="text-center py-5 col-12">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p>Loading tours...</p>
                    </div>
                </div>
            </div>

            <!-- Hotels Tab -->
            <div class="tab-pane fade" id="hotels" role="tabpanel">
                <h3 class="mb-4">Available Hotels</h3>
                <div id="hotelsList" class="row">
                    <div class="text-center py-5 col-12">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p>Loading hotels...</p>
                    </div>
                </div>
            </div>

            <!-- Restaurants Tab -->
            <div class="tab-pane fade" id="restaurants" role="tabpanel">
                <h3 class="mb-4">Available Restaurants</h3>
                <div id="restaurantsList" class="row">
                    <div class="text-center py-5 col-12">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p>Loading restaurants...</p>
                    </div>
                </div>
            </div>

            <!-- Taxis Tab -->
            <div class="tab-pane fade" id="taxis" role="tabpanel">
                <h3 class="mb-4">Book a Taxi</h3>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Taxi Booking Form</h5>
                                <form id="taxiBookingForm">
                                    <div class="mb-3">
                                        <label for="pickupLocation" class="form-label">Pickup Location</label>
                                        <input type="text" class="form-control" id="pickupLocation" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="destination" class="form-label">Destination</label>
                                        <input type="text" class="form-control" id="destination" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="pickupDate" class="form-label">Pickup Date</label>
                                        <input type="date" class="form-control" id="pickupDate" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="pickupTime" class="form-label">Pickup Time</label>
                                        <input type="time" class="form-control" id="pickupTime" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="passengers" class="form-label">Number of Passengers</label>
                                        <input type="number" class="form-control" id="passengers" min="1" value="1" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary" <?php echo !isset($_SESSION['user_id']) ? 'disabled' : ''; ?>>Book Taxi</button>
                                    <?php if (!isset($_SESSION['user_id'])): ?>
                                        <small class="text-muted d-block mt-2">Please log in to book a taxi</small>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div id="taxisList" class="card">
                            <div class="card-body">
                                <h5 class="card-title">Available Taxis</h5>
                                <div class="text-center py-3">
                                    <div class="spinner-border" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p>Loading taxis...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Modal -->
    <div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bookingModalTitle">Make a Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="bookingModalBody">
                    <!-- Content will be dynamically inserted here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="confirmBookingBtn">Confirm Booking</button>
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
                        <li><a href="tourist.php" class="text-white">Tourist Portal</a></li>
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
            // Load data for each tab
            loadTours();

            // Add event listeners for tab changes
            document.getElementById('hotels-tab').addEventListener('click', loadHotels);
            document.getElementById('restaurants-tab').addEventListener('click', loadRestaurants);
            document.getElementById('taxis-tab').addEventListener('click', loadTaxis);

            // Taxi booking form submission
            document.getElementById('taxiBookingForm').addEventListener('submit', function(e) {
                e.preventDefault();
                bookTaxi();
            });
        });

        // Load tours from API
        function loadTours() {
            const toursList = document.getElementById('toursList');

            fetch('api/services/consumer.php?service=tours')
                .then(response => response.json())
                .then(data => {
                    if (data && data.records && data.records.length > 0) {
                        let html = '';
                        data.records.forEach(tour => {
                            html += `
                                <div class="col-md-4 mb-4">
                                    <div class="card service-card">
                                        <div class="card-body">
                                            <h5 class="card-title">${tour.name}</h5>
                                            <h6 class="card-subtitle mb-2 text-muted">${tour.location}</h6>
                                            <p class="card-text">${tour.description.substring(0, 100)}...</p>
                                            <p class="card-text"><small class="text-muted">Provider: ${tour.provider || 'N/A'}</small></p>
                                            <p class="card-text"><strong>Duration:</strong> ${tour.duration || 'N/A'}</p>
                                            <p class="card-text"><strong>Price:</strong> $${tour.price}</p>
                                            <button class="btn btn-primary book-tour-btn" data-id="${tour.id}" data-provider="${tour.provider}" data-name="${tour.name}" data-price="${tour.price}" ${!isLoggedIn() ? 'disabled' : ''}>Book Tour</button>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        toursList.innerHTML = html;

                        // Add event listeners to booking buttons
                        document.querySelectorAll('.book-tour-btn').forEach(btn => {
                            btn.addEventListener('click', function() {
                                openTourBookingModal(this.dataset.id, this.dataset.name, this.dataset.price, this.dataset.provider);
                            });
                        });
                    } else {
                        toursList.innerHTML = '<div class="col-12"><p class="text-center">No tours available or unable to connect to Tour service.</p></div>';
                    }
                })
                .catch(error => {
                    console.error('Error loading tours:', error);
                    toursList.innerHTML = '<div class="col-12"><p class="text-center text-danger">Error loading tours. Tour service may be unavailable.</p></div>';
                });
        }

        // Load hotels from API
        function loadHotels() {
            const hotelsList = document.getElementById('hotelsList');

            fetch('api/services/consumer.php?service=hotels')
                .then(response => response.json())
                .then(data => {
                    if (data && data.records && data.records.length > 0) {
                        let html = '';
                        data.records.forEach(hotel => {
                            html += `
                                <div class="col-md-4 mb-4">
                                    <div class="card service-card">
                                        <div class="card-body">
                                            <h5 class="card-title">${hotel.name}</h5>
                                            <h6 class="card-subtitle mb-2 text-muted">${hotel.location}</h6>
                                            <p class="card-text">${hotel.description.substring(0, 100)}...</p>
                                            <p class="card-text"><small class="text-muted">Provider: ${hotel.provider || 'N/A'}</small></p>
                                            <p class="card-text"><strong>Rating:</strong> ${hotel.rating} stars</p>
                                            <p class="card-text"><strong>Price:</strong> $${hotel.price_per_night}/night</p>
                                            <button class="btn btn-primary book-hotel-btn" data-id="${hotel.id}" data-provider="${hotel.provider}" data-name="${hotel.name}" data-price="${hotel.price_per_night}" ${!isLoggedIn() ? 'disabled' : ''}>Book Room</button>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        hotelsList.innerHTML = html;

                        // Add event listeners to booking buttons
                        document.querySelectorAll('.book-hotel-btn').forEach(btn => {
                            btn.addEventListener('click', function() {
                                openHotelBookingModal(this.dataset.id, this.dataset.name, this.dataset.price, this.dataset.provider);
                            });
                        });
                    } else {
                        hotelsList.innerHTML = '<div class="col-12"><p class="text-center">No hotels available or unable to connect to Hotel service.</p></div>';
                    }
                })
                .catch(error => {
                    console.error('Error loading hotels:', error);
                    hotelsList.innerHTML = '<div class="col-12"><p class="text-center text-danger">Error loading hotels. Hotel service may be unavailable.</p></div>';
                });
        }

        // Load restaurants from API
        function loadRestaurants() {
            const restaurantsList = document.getElementById('restaurantsList');

            // Since this is the restaurant management system's own portal,
            // we can fetch directly from the primary restaurant API for efficiency.
            // We will still use the consumer for booking to maintain architectural consistency.
            fetch('api/restaurant/read.php')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data && data.records && data.records.length > 0) {
                        let html = '';
                        data.records.forEach(restaurant => {
                            html += `
                                <div class="col-md-4 mb-4">
                                    <div class="card service-card">
                                        <div class="card-body">
                                            <h5 class="card-title">${restaurant.name}</h5>
                                            <h6 class="card-subtitle mb-2 text-muted">${restaurant.cuisine_type}</h6>
                                            <p class="card-text">${restaurant.description.substring(0, 100)}...</p>
                            <p class="card-text"><strong>Rating:</strong> ${restaurant.average_rating || 'N/A'}/5</p>
                            <p class="card-text"><small class="text-muted">${restaurant.address || 'No address available'}</small></p>
                                            <button class="btn btn-primary book-restaurant-btn" data-id="${restaurant.restaurant_id}" data-provider="group3" data-name="${restaurant.name}" ${!isLoggedIn() ? 'disabled' : ''}>Book Table</button>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        restaurantsList.innerHTML = html;

                        // Add event listeners to booking buttons
                        document.querySelectorAll('.book-restaurant-btn').forEach(btn => {
                            btn.addEventListener('click', function() {
                                openRestaurantBookingModal(this.dataset.id, this.dataset.name, this.dataset.provider);
                            });
                        });
                    } else {
                        restaurantsList.innerHTML = '<div class="col-12"><p class="text-center">No restaurants found.</p></div>';
                    }
                })
                .catch(error => {
                    console.error('Error loading restaurants:', error);
                    restaurantsList.innerHTML = '<div class="col-12"><p class="text-center text-danger">Error loading restaurants. Please try again later.</p></div>';
                });
        }

        // Load taxis from API
        function loadTaxis() {
            const taxisList = document.getElementById('taxisList');

            fetch('api/services/consumer.php?service=taxis')
                .then(response => response.json())
                .then(data => {
                    if (data && data.records && data.records.length > 0) {
                        let html = '<ul class="list-group">';
                        data.records.forEach(taxi => {
                            html += `
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>${taxi.type} - ${taxi.capacity} passengers
                                        <br><small class="text-muted">Provider: ${taxi.provider || 'N/A'}</small>
                                    </div>
                                    <span class="badge bg-primary rounded-pill">$${taxi.rate_per_km}/km</span>
                                </li>
                            `;
                        });
                        html += '</ul>';
                        taxisList.querySelector('.card-body').innerHTML = `
                            <h5 class="card-title">Available Taxis</h5>
                            ${html}
                        `;
                    } else {
                        taxisList.querySelector('.card-body').innerHTML = `
                            <h5 class="card-title">Available Taxis</h5>
                            <p class="text-center">No taxis available or unable to connect to Taxi service.</p>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error loading taxis:', error);
                    taxisList.querySelector('.card-body').innerHTML = `
                        <h5 class="card-title">Available Taxis</h5>
                        <p class="text-center text-danger">Error loading taxis. Taxi service may be unavailable.</p>
                    `;
                });
        }

        // Open tour booking modal
        function openTourBookingModal(tourId, tourName, tourPrice, provider) {
            const modalTitle = document.getElementById('bookingModalTitle');
            const modalBody = document.getElementById('bookingModalBody');
            const confirmBtn = document.getElementById('confirmBookingBtn');

            modalTitle.textContent = `Book Tour: ${tourName}`;
            modalBody.innerHTML = `
                <form id="tourBookingForm">
                    <input type="hidden" id="tourId" value="${tourId}">
                    <input type="hidden" id="tourProvider" value="${provider}">
                    <div class="mb-3">
                        <label for="tourDate" class="form-label">Tour Date</label>
                        <input type="date" class="form-control" id="tourDate" required min="${new Date().toISOString().split('T')[0]}">
                    </div>
                    <div class="mb-3">
                        <label for="participants" class="form-label">Number of Participants</label>
                        <input type="number" class="form-control" id="tourParticipants" min="1" value="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <p class="form-control-static">$${tourPrice} per person</p>
                    </div>
                </form>
            `;

            confirmBtn.onclick = function() {
                bookTour();
            };

            const bookingModal = new bootstrap.Modal(document.getElementById('bookingModal'));
            bookingModal.show();
        }

        // Open hotel booking modal
        function openHotelBookingModal(hotelId, hotelName, pricePerNight, provider) {
            const modalTitle = document.getElementById('bookingModalTitle');
            const modalBody = document.getElementById('bookingModalBody');
            const confirmBtn = document.getElementById('confirmBookingBtn');

            modalTitle.textContent = `Book Hotel: ${hotelName}`;
            modalBody.innerHTML = `
                <form id="hotelBookingForm">
                    <input type="hidden" id="hotelId" value="${hotelId}">
                    <input type="hidden" id="hotelProvider" value="${provider}">
                    <div class="mb-3">
                        <label for="checkIn" class="form-label">Check-in Date</label>
                        <input type="date" class="form-control" id="checkIn" required min="${new Date().toISOString().split('T')[0]}">
                    </div>
                    <div class="mb-3">
                        <label for="checkOut" class="form-label">Check-out Date</label>
                        <input type="date" class="form-control" id="checkOut" required min="${new Date().toISOString().split('T')[0]}">
                    </div>
                    <div class="mb-3">
                        <label for="guests" class="form-label">Number of Guests</label>
                        <input type="number" class="form-control" id="guests" min="1" value="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="roomType" class="form-label">Room Type</label>
                        <select class="form-select" id="roomType" required>
                            <option value="standard">Standard</option>
                            <option value="deluxe">Deluxe</option>
                            <option value="suite">Suite</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <p class="form-control-static">$${pricePerNight} per night</p>
                    </div>
                </form>
            `;

            confirmBtn.onclick = function() {
                bookHotel();
            };

            const bookingModal = new bootstrap.Modal(document.getElementById('bookingModal'));
            bookingModal.show();
        }

        // Open restaurant booking modal
        function openRestaurantBookingModal(restaurantId, restaurantName, provider) {
            const modalTitle = document.getElementById('bookingModalTitle');
            const modalBody = document.getElementById('bookingModalBody');
            const confirmBtn = document.getElementById('confirmBookingBtn');

            modalTitle.textContent = `Book Restaurant: ${restaurantName}`;

            // First check availability and load menu
            modalBody.innerHTML = `
                <div class="text-center py-3">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading restaurant information...</span>
                    </div>
                    <p>Loading menu and availability...</p>
                </div>
            `;

            // Load menu items
            fetch(`api/services/provider.php?service=menu&restaurant_id=${restaurantId}`)
                .then(response => response.json())
                .then(menuData => {
                    // Create booking form with menu items
                    let menuHtml = '<div class="alert alert-info mb-4">No menu items available for this restaurant.</div>';
                    if (menuData.success && menuData.data && menuData.data.length > 0) {
                        menuHtml = '<div class="mb-4"><h5>Menu</h5>';
                        menuHtml += '<div class="accordion" id="menuAccordion">';

                        let categoryIndex = 0;
                        menuData.data.forEach(category => {
                            const categoryId = `category-${categoryIndex}`;
                            menuHtml += `
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button ${categoryIndex > 0 ? 'collapsed' : ''}" type="button" data-bs-toggle="collapse" data-bs-target="#${categoryId}">
                                            ${category.category_name}
                                        </button>
                                    </h2>
                                    <div id="${categoryId}" class="accordion-collapse collapse ${categoryIndex === 0 ? 'show' : ''}" data-bs-parent="#menuAccordion">
                                        <div class="accordion-body">
                                            <ul class="list-group">
                            `;
                            category.items.forEach(item => {
                                menuHtml += `
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>${item.name}</strong>
                                            <p class="mb-0 small text-muted">${item.description}</p>
                                        </div>
                                        <span class="badge bg-primary rounded-pill">$${item.price}</span>
                                    </li>
                                `;
                            });
                            menuHtml += `
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            `;
                            categoryIndex++;
                        });
                        menuHtml += '</div></div>';
                    }

                    // Now create the booking form
                    const bookingForm = `
                        <form id="restaurantBookingForm">
                            <input type="hidden" id="restaurantId" value="${restaurantId}">
                            <input type="hidden" id="restaurantProvider" value="${provider}">
                            <div class="mb-3">
                                <label for="reservationDate" class="form-label">Reservation Date</label>
                                <input type="date" class="form-control" id="reservationDate" required min="${new Date().toISOString().split('T')[0]}" onchange="checkRestaurantAvailability()">
                            </div>
                            <div class="mb-3">
                                <label for="reservationTime" class="form-label">Reservation Time</label>
                                <input type="time" class="form-control" id="reservationTime" required onchange="checkRestaurantAvailability()">
                            </div>
                            <div class="mb-3">
                                <label for="partySize" class="form-label">Party Size</label>
                                <input type="number" class="form-control" id="partySize" min="1" value="2" required onchange="checkRestaurantAvailability()">
                            </div>
                            <div class="mb-3">
                                <label for="specialRequest" class="form-label">Special Requests</label>
                                <textarea class="form-control" id="specialRequest" rows="2" placeholder="Any dietary restrictions or special requests?"></textarea>
                            </div>
                            <div id="availabilityStatus"></div>
                        </form>
                    `;

                    modalBody.innerHTML = menuHtml + bookingForm;

                    // Check initial availability
                    checkRestaurantAvailability();
                })
                .catch(error => {
                    console.error('Error loading menu:', error);
                    modalBody.innerHTML = `
                        <div class="alert alert-danger">Error loading menu. Please try again later.</div>
                        <form id="restaurantBookingForm">
                            <input type="hidden" id="restaurantId" value="${restaurantId}">
                            <input type="hidden" id="restaurantProvider" value="${provider}">
                            <div class="mb-3">
                                <label for="reservationDate" class="form-label">Reservation Date</label>
                                <input type="date" class="form-control" id="reservationDate" required min="${new Date().toISOString().split('T')[0]}">
                            </div>
                            <div class="mb-3">
                                <label for="reservationTime" class="form-label">Reservation Time</label>
                                <input type="time" class="form-control" id="reservationTime" required>
                            </div>
                            <div class="mb-3">
                                <label for="partySize" class="form-label">Party Size</label>
                                <input type="number" class="form-control" id="partySize" min="1" value="2" required>
                            </div>
                        </form>
                    `;
                });

            confirmBtn.onclick = function() {
                bookRestaurant();
            };

            const bookingModal = new bootstrap.Modal(document.getElementById('bookingModal'));
            bookingModal.show();
        }

        // Check restaurant availability
        function checkRestaurantAvailability() {
            const restaurantId = document.getElementById('restaurantId').value;
            const date = document.getElementById('reservationDate')?.value;
            const time = document.getElementById('reservationTime')?.value;
            const partySize = document.getElementById('partySize')?.value;
            const availabilityStatus = document.getElementById('availabilityStatus');

            if (!date || !time || !partySize || !availabilityStatus) {
                return;
            }

            availabilityStatus.innerHTML = `
                <div class="d-flex align-items-center">
                    <div class="spinner-border spinner-border-sm me-2" role="status">
                        <span class="visually-hidden">Checking availability...</span>
                    </div>
                    <span>Checking availability...</span>
                </div>
            `;

            fetch(`api/services/provider.php?service=availability&restaurant_id=${restaurantId}&date=${date}&time=${time}&party_size=${partySize}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.available) {
                            availabilityStatus.innerHTML = `
                                <div class="alert alert-success mb-0">
                                    <i class="bi bi-check-circle-fill"></i> Table available for ${partySize} guests!
                                </div>
                            `;
                            document.getElementById('confirmBookingBtn').disabled = false;
                        } else {
                            availabilityStatus.innerHTML = `
                                <div class="alert alert-warning mb-0">
                                    <i class="bi bi-exclamation-triangle-fill"></i> No tables available for ${partySize} guests at this time.
                                    Please try a different time or date.
                                </div>
                            `;
                            document.getElementById('confirmBookingBtn').disabled = true;
                        }
                    } else {
                        availabilityStatus.innerHTML = `
                            <div class="alert alert-danger mb-0">
                                <i class="bi bi-x-circle-fill"></i> Error checking availability: ${data.message || 'Unknown error'}
                            </div>
                        `;
                        document.getElementById('confirmBookingBtn').disabled = true;
                    }
                })
                .catch(error => {
                    console.error('Error checking availability:', error);
                    availabilityStatus.innerHTML = `
                        <div class="alert alert-danger mb-0">
                            <i class="bi bi-x-circle-fill"></i> Error checking availability. Please try again.
                        </div>
                    `;
                    document.getElementById('confirmBookingBtn').disabled = true;
                });
        }

        // Book tour function
        function bookTour() {
            const tourId = document.getElementById('tourId').value;
            const tourDate = document.getElementById('tourDate').value;
            const provider = document.getElementById('tourProvider').value;
            const participants = document.getElementById('tourParticipants').value;

            if (!tourDate) {
                alert('Please select a tour date');
                return;
            }

            const formData = new FormData();
            formData.append('user_id', '<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : ''; ?>');
            formData.append('provider', provider);
            formData.append('tour_id', tourId);
            formData.append('date', tourDate);
            formData.append('participants', participants);

            fetch('api/services/consumer.php?service=book_tour', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success || (data.message && data.message.toLowerCase().includes('booked'))) {
                        alert('Tour booked successfully!');
                        bootstrap.Modal.getInstance(document.getElementById('bookingModal')).hide();
                    } else {
                        alert('Error booking tour: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error booking tour:', error);
                    alert('Error booking tour. Please try again later.');
                });
        }

        // Book hotel function
        function bookHotel() {
            const hotelId = document.getElementById('hotelId').value;
            const checkIn = document.getElementById('checkIn').value;
            const checkOut = document.getElementById('checkOut').value;
            const provider = document.getElementById('hotelProvider').value;
            const guests = document.getElementById('guests').value;
            const roomType = document.getElementById('roomType').value;

            if (!checkIn || !checkOut) {
                alert('Please select check-in and check-out dates');
                return;
            }

            if (new Date(checkIn) >= new Date(checkOut)) {
                alert('Check-out date must be after check-in date');
                return;
            }

            const formData = new FormData();
            formData.append('user_id', '<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : ''; ?>');
            formData.append('provider', provider);
            formData.append('hotel_id', hotelId);
            formData.append('check_in', checkIn);
            formData.append('check_out', checkOut);
            formData.append('guests', guests);
            formData.append('room_type', roomType);

            fetch('api/services/consumer.php?service=book_hotel', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success || (data.message && data.message.toLowerCase().includes('booked'))) {
                        alert('Hotel room booked successfully!');
                        bootstrap.Modal.getInstance(document.getElementById('bookingModal')).hide();
                    } else {
                        alert('Error booking hotel room: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error booking hotel room:', error);
                    alert('Error booking hotel room. Please try again later.');
                });
        }

        // Book restaurant function
        function bookRestaurant() {
            const restaurantId = document.getElementById('restaurantId').value;
            const reservationDate = document.getElementById('reservationDate').value;
            const reservationTime = document.getElementById('reservationTime').value;
            const provider = document.getElementById('restaurantProvider').value;
            const partySize = document.getElementById('partySize').value;
            const specialRequest = document.getElementById('specialRequest')?.value || '';

            if (!reservationDate || !reservationTime) {
                alert('Please select reservation date and time');
                return;
            }

            // Check if user is logged in
            const userId = '<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : ''; ?>';
            if (!userId) {
                alert('Please log in to make a reservation');
                bootstrap.Modal.getInstance(document.getElementById('bookingModal')).hide();
                window.location.href = 'login.php?redirect=tourist.php';
                return;
            }

            // Disable confirm button and show loading state
            const confirmBtn = document.getElementById('confirmBookingBtn');
            const originalBtnText = confirmBtn.innerHTML;
            confirmBtn.disabled = true;
            confirmBtn.innerHTML = `
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                Processing...
            `;

            const bookingData = {
                user_id: userId,
                provider: provider,
                restaurant_id: restaurantId,
                reservation_date: reservationDate,
                reservation_time: reservationTime,
                party_size: partySize,
                special_request: specialRequest
            };

            // As this is our own system, we call the create reservation API directly,
            // bypassing the consumer layer for efficiency and reliability.
            fetch('api/reservation/create.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(bookingData)
                })
                .then(response => response.json())
                .then(data => {
                    // Reset button state
                    confirmBtn.disabled = false;
                    confirmBtn.innerHTML = originalBtnText;

                    if (data.success || (data.message && data.message.toLowerCase().includes('created'))) {
                        // Show success message with reservation details
                        const successMessage = `
                        <div class="alert alert-success">
                            <h5><i class="bi bi-check-circle-fill"></i> Reservation Confirmed!</h5>
                            <p>Your table has been reserved for ${partySize} people on ${reservationDate} at ${reservationTime}.</p>
                            <p>Reservation ID: ${data.reservation_id || 'N/A'}</p>
                            <p>You can view or manage your reservation in your account.</p>
                        </div>
                    `;

                        // Replace modal content with success message
                        document.querySelector('.modal-body').innerHTML = successMessage;

                        // Change modal footer to have a close button only
                        document.querySelector('.modal-footer').innerHTML = `
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                    `;
                    } else {
                        showToast('Error booking restaurant table: ' + (data.message || 'An unknown error occurred.'), 'danger');
                    }
                })
                .catch(error => {
                    // Reset button state
                    confirmBtn.disabled = false;
                    confirmBtn.innerHTML = originalBtnText;

                    console.error('Error booking restaurant table:', error);
                    showToast('A network error occurred while booking. Please try again later.', 'danger');
                });
        }

        // Book taxi function
        function bookTaxi() {
            // For taxi booking, we can assume a default provider or let the backend decide.
            const pickupLocation = document.getElementById('pickupLocation').value;
            const destination = document.getElementById('destination').value;
            const pickupDate = document.getElementById('pickupDate').value;
            const pickupTime = document.getElementById('pickupTime').value;
            const passengers = document.getElementById('passengers').value;

            if (!pickupLocation || !destination || !pickupDate || !pickupTime) {
                alert('Please fill in all required fields');
                return;
            }

            const formData = new FormData();
            formData.append('user_id', '<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : ''; ?>');
            formData.append('provider', 'group4'); // Default to group4 as it's a primary provider
            formData.append('pickup_location', pickupLocation);
            formData.append('destination', destination);
            formData.append('pickup_time', `${pickupDate} ${pickupTime}`);
            formData.append('passengers', passengers);

            fetch('api/services/consumer.php?service=book_taxi', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success || (data.message && data.message.toLowerCase().includes('booked'))) {
                        showToast('Taxi booked successfully!', 'success');
                        document.getElementById('taxiBookingForm').reset();
                    } else {
                        showToast('Error booking taxi: ' + (data.message || 'Unknown error'), 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error booking taxi:', error);
                    showToast('Error booking taxi. Please try again later.', 'danger');
                });
        }

        // Check if user is logged in
        function isLoggedIn() {
            return <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
        }

        // Toast notification function
        function showToast(message, type = 'success') {
            const toastEl = document.getElementById('globalToast');
            const toastBody = document.getElementById('globalToastBody');
            if (!toastEl || !toastBody) return;

            toastBody.textContent = message;
            toastEl.classList.remove('bg-success', 'bg-danger', 'bg-warning', 'bg-info');

            let typeClass = 'bg-success';
            if (type === 'danger') typeClass = 'bg-danger';
            else if (type === 'warning') typeClass = 'bg-warning';
            else if (type === 'info') typeClass = 'bg-info';

            toastEl.classList.add(typeClass, 'text-white');
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    </script>
</body>

</html>