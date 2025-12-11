<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0;
            text-align: center;
        }

        .hero-section h1 {
            font-weight: 700;
        }

        .service-card-link {
            display: block;
            text-decoration: none;
            color: inherit;
        }

        .feature-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            margin-bottom: 20px;
            background-size: cover;
            background-position: center;
            color: white;
            position: relative;
            overflow: hidden;
            min-height: 250px;
            display: flex;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .feature-card .card-body {
            position: relative;
            z-index: 2;
            background: rgba(0, 0, 0, 0.6);
            border-radius: 10px;
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .featured-restaurant-card,
        .review-display-card {
            color: white;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);
        }

        .featured-restaurant-card .card-body,
        .review-display-card .card-body {
            background: rgba(0, 0, 0, 0.65);
        }

        .search-bar {
            max-width: 600px;
            margin: 30px auto 0;
        }

        .footer {
            background-color: #343a40;
            color: white;
            padding: 30px 0;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Restaurant Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="restaurants.php">Restaurants</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tourist.php">Tourist Portal</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="booking.php">Book a Table</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="messages.php">Messages</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <?php echo htmlspecialchars(isset($_SESSION['username']) ? $_SESSION['username'] : 'Account'); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                                <li><a class="dropdown-item" href="my_reservations.php">My Reservations</a></li>
                                <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'manager', 'staff'])): ?>
                                    <li><a class="dropdown-item" href="admin/dashboard.php">Admin Dashboard</a></li>
                                <?php endif; ?>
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

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-4">Find Your Next Great Meal</h1>
            <p class="lead">Discover and book tables at the finest restaurants in town.</p>
            <div class="search-bar">
                <form action="restaurants.php" method="GET" class="d-flex">
                    <input class="form-control form-control-lg me-2" type="search" name="search" placeholder="Search by restaurant name or cuisine..." aria-label="Search">
                    <button class="btn btn-primary btn-lg" type="submit">Search</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Our Services</h2>
            <div class="row">
                <div class="col-md-4">
                    <a href="restaurants.php" class="service-card-link">
                        <div class="card feature-card text-center" style="background-image: url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1974&auto=format&fit=crop');">
                            <div class="card-body">
                                <i class="fas fa-utensils feature-icon"></i>
                                <h4 class="card-title">Explore Restaurants</h4>
                                <p class="card-text">Discover the best dining experiences and find your next favorite spot.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="booking.php" class="service-card-link">
                        <div class="card feature-card text-center" style="background-image: url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?q=80&w=2070&auto=format&fit=crop');">
                            <div class="card-body">
                                <i class="fas fa-calendar-check feature-icon"></i>
                                <h4 class="card-title">Easy Reservations</h4>
                                <p class="card-text">Book a table in just a few clicks with our seamless online reservation system.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <?php
                    $isAdmin = isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'manager']);
                    $analyticsLink = $isAdmin ? 'admin/dashboard.php#analytics' : '#';
                    $analyticsOnclick = !$isAdmin ? 'onclick="showAdminOnlyAlert(event)"' : '';
                    ?>
                    <a href="<?php echo $analyticsLink; ?>" <?php echo $analyticsOnclick; ?> class="service-card-link">
                        <div class="card feature-card text-center" style="background-image: url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=2015&auto=format&fit=crop');">
                            <div class="card-body">
                                <i class="fas fa-chart-line feature-icon"></i>
                                <h4 class="card-title">Admin & Analytics</h4>
                                <p class="card-text">Access a powerful dashboard with analytics to track performance.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2>About Our System</h2>
                    <p class="lead">The Restaurant Management System is designed to streamline restaurant operations and enhance customer experience.</p>
                    <p>Our system provides a comprehensive solution for restaurant owners and managers to efficiently handle reservations, menu management, and customer data. For tourists and customers, we offer an easy-to-use platform to discover restaurants and make reservations.</p>
                    <p>This system is part of the Tourism Management System, which integrates various tourism services into a single platform.</p>
                </div>
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80" class="img-fluid rounded" alt="Restaurant">
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Restaurants Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Featured Restaurants</h2>
            <div id="featured-restaurants-list" class="row">
                <!-- Featured restaurants will be loaded here -->
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Reviews Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Recent Customer Reviews</h2>
            <div id="recent-reviews-list" class="row">
                <!-- Reviews will be loaded here via JS -->
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="py-5 bg-primary text-white text-center">
        <div class="container">
            <h2 class="display-5">Ready to Explore?</h2>
            <p class="lead">Browse our full list of restaurants and find your perfect dining experience.</p>
            <a href="restaurants.php" class="btn btn-light btn-lg mt-3">
                <i class="fas fa-utensils me-2"></i> View All Restaurants
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Restaurant Management System</h5>
                    <p>A part of the Tourism Management System project.</p>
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
                        <li><i class="fas fa-envelope me-2"></i> info@restaurant-system.com</li>
                        <li><i class="fas fa-phone me-2"></i> +123 456 7890</li>
                    </ul>
                </div>
            </div>
            <hr class="bg-white">
            <div class="text-center">
                <p class="mb-0">&copy; 2023 Restaurant Management System. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Professional toast notification for admin access
        function showAdminOnlyAlert(event) {
            event.preventDefault();

            // Create or get toast container
            let toastContainer = document.getElementById('toastContainer');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'toastContainer';
                toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
                toastContainer.style.zIndex = '1050';
                document.body.appendChild(toastContainer);
            }

            // Create unique toast ID
            const toastId = 'adminAlertToast-' + Date.now();

            // Create toast HTML
            const toastHtml = `
                <div id="${toastId}" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header bg-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong class="me-auto">Access Restricted</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                        This feature is available for administrators only. Please log in with an admin account to access the dashboard.
                    </div>
                </div>
            `;

            // Add toast to container
            toastContainer.insertAdjacentHTML('beforeend', toastHtml);

            // Show the toast
            const toastElement = document.getElementById(toastId);
            const toast = new bootstrap.Toast(toastElement, {
                autohide: true,
                delay: 5000
            });
            toast.show();

            // Remove toast from DOM after it's hidden
            toastElement.addEventListener('hidden.bs.toast', function() {
                toastElement.remove();
            });
        }

        // Function to get image URL
        function getRestaurantImageUrl(name) {
            const fallbacks = {
                'addis ababa restaurant': 'https://images.unsplash.com/photo-1552332386-f8dd00dc2f85?q=80&w=2071&auto=format&fit=crop',
                'habesha restaurant': 'https://www.gettyimages.com/detail/photo/hand-picking-up-meat-from-a-tray-with-injera-royalty-free-image/512318302',
                // 'habesha restaurant': 'https://images.unsplash.com/photo-1604329226859-5a73a83d8341?q=80&w=1974&auto=format&fit=crop',
                'yod abyssinia': 'https://images.unsplash.com/photo-1541592106381-b31e9677c0e5?q=80&w=2070&auto=format&fit=crop',
                'lucy ethiopian restaurant': 'https://images.unsplash.com/photo-1594212699903-ec8a3e50a940?q=80&w=1974&auto=format&fit=crop',
                'kategna restaurant': 'https://images.unsplash.com/photo-1569013479318-240c3536381b?q=80&w=1935&auto=format&fit=crop'
            };
            return fallbacks[name.toLowerCase().trim()] || 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1974&auto=format&fit=crop';
        }

        // Load Featured Restaurants
        function loadFeaturedRestaurants() {
            fetch('api/restaurant/read.php')
                .then(response => response.json())
                .then(data => {
                    const container = document.getElementById('featured-restaurants-list');
                    if (data.records && data.records.length > 0) {
                        // Feature top 3 rated restaurants
                        const featured = data.records.sort((a, b) => b.average_rating - a.average_rating).slice(0, 3);
                        let html = '';
                        featured.forEach(r => {
                            const imageUrl = getRestaurantImageUrl(r.name);
                            html += `
                                <div class="col-lg-4 col-md-6 mb-4 d-flex align-items-stretch">
                                    <div class="card feature-card featured-restaurant-card w-100" style="background-image: url('${imageUrl}');">
                                        <div class="card-body d-flex flex-column justify-content-between">
                                            <div>
                                                <h5 class="card-title">${r.name}</h5>
                                                <p class="card-text">${r.description.substring(0, 80)}...</p>
                                            </div>
                                            <a href="restaurant_detail.php?id=${r.restaurant_id}" class="btn btn-light mt-3 align-self-start">View Details</a>
                                        </div>
                                    </div>
                                </div>`;
                        });
                        container.innerHTML = html;
                    } else {
                        container.innerHTML = '<p class="text-center text-muted">No featured restaurants available.</p>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching featured restaurants:', error);
                    document.getElementById('featured-restaurants-list').innerHTML = '<p class="text-center text-danger">Could not load featured restaurants.</p>';
                });
        }

        document.addEventListener('DOMContentLoaded', function() {
            loadFeaturedRestaurants();

            fetch('api/review/read.php') // Fetching all recent reviews
                .then(response => response.json())
                .then(data => {
                    const container = document.getElementById('recent-reviews-list');
                    if (data.records && data.records.length > 0) {
                        let html = '';
                        // Show only the first 3 reviews
                        data.records.slice(0, 3).forEach(review => {
                            const imageUrl = getRestaurantImageUrl(review.restaurant_name || '');
                            html += `
                                <div class="col-md-4 mb-4 d-flex align-items-stretch">
                                    <div class="card feature-card review-display-card w-100" style="background-image: url('${imageUrl}');">
                                        <div class="card-body">
                                            <h5 class="card-title">
                                                <a href="restaurant_detail.php?id=${review.restaurant_id}" class="text-white text-decoration-none">${review.restaurant_name || 'Restaurant'}</a>
                                            </h5>
                                            <div class="rating-stars mb-2" style="color: #ffc107;">
                                                ${'★'.repeat(review.rating)}${'☆'.repeat(5 - review.rating)}
                                            </div>
                                            <p class="card-text fst-italic">"${review.comment}"</p>
                                            <footer class="blockquote-footer mt-2">${review.username || 'Anonymous'}</footer>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        container.innerHTML = html;
                    } else {
                        container.innerHTML = '<p class="text-center text-muted">No reviews have been submitted yet.</p>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching recent reviews:', error);
                    document.getElementById('recent-reviews-list').innerHTML = '<p class="text-center text-danger">Could not load recent reviews.</p>';
                });
        });
    </script>
</body>

</html>