<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurants - Tourism Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .restaurant-card {
            transition: transform 0.3s;
            margin-bottom: 20px;
        }

        .restaurant-card:hover {
            transform: translateY(-5px);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
    </style>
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
                        <a class="nav-link active" href="restaurants.php">Restaurants</a>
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

    <!-- Restaurant Listings -->
    <div class="container py-5">
        <h1 class="mb-4">Explore Restaurants</h1>

        <div class="row mb-4">
            <div class="col-md-6">
                <form id="searchForm" class="d-flex">
                    <input type="text" id="searchInput" class="form-control me-2" placeholder="Search restaurants...">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-end">
                    <select id="sortSelect" class="form-select" style="width: auto;">
                        <option value="name">Sort by Name</option>
                        <option value="cuisine">Sort by Cuisine</option>
                    </select>
                </div>
            </div>
        </div>

        <div id="restaurantsList" class="row">
            <!-- Restaurants will be loaded here via JavaScript -->
            <div class="text-center py-5">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p>Loading restaurants...</p>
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
            // Function to get image URL
            function getRestaurantImageUrl(name) {
                const fallbacks = {
                    'addis ababa restaurant': 'https://images.unsplash.com/photo-1552332386-f8dd00dc2f85?q=80&w=2071&auto=format&fit=crop',
                    'habesha restaurant': 'https://images.unsplash.com/photo-1604329226859-5a73a83d8341?q=80&w=1974&auto=format&fit=crop',
                    'yod abyssinia': 'https://images.unsplash.com/photo-1541592106381-b31e9677c0e5?q=80&w=2070&auto=format&fit=crop',
                    'lucy ethiopian restaurant': 'https://images.unsplash.com/photo-1594212699903-ec8a3e50a940?q=80&w=1974&auto=format&fit=crop',
                    'kategna restaurant': 'https://images.unsplash.com/photo-1569013479318-240c3536381b?q=80&w=1935&auto=format&fit=crop'
                };
                return fallbacks[name.toLowerCase().trim()] || 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1974&auto=format&fit=crop';
            }

            // Fetch restaurants from API
            fetchRestaurants();

            // Event listeners
            document.getElementById('searchForm').addEventListener('submit', function(e) {
                e.preventDefault();
                fetchRestaurants(document.getElementById('searchInput').value);
            });

            document.getElementById('sortSelect').addEventListener('change', function() {
                fetchRestaurants(document.getElementById('searchInput').value);
            });
        });

        function fetchRestaurants(searchTerm = new URLSearchParams(window.location.search).get('search') || '') {
            const sortBy = document.getElementById('sortSelect').value;
            const restaurantsList = document.getElementById('restaurantsList');
            const term = (searchTerm || '').trim().toLowerCase();
            document.getElementById('searchInput').value = searchTerm;

            // Show loading
            restaurantsList.innerHTML = `
                <div class="text-center py-5 col-12">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p>Loading restaurants...</p>
                </div>
            `;

            // API endpoint
            let url = 'api/restaurant/read.php'; // We will filter on the client-side for this implementation

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.records && data.records.length > 0) {
                        // Helper to compute match score
                        const getMatchScore = (r, t) => {
                            if (!t) return 100; // no search term
                            const name = (r.name || '').toLowerCase();
                            const cuisine = (r.cuisine_type || '').toLowerCase();
                            const desc = (r.description || '').toLowerCase();
                            if (name === t) return 0; // exact name match
                            if (name.startsWith(t)) return 10; // name starts with term
                            if (name.includes(t)) return 20; // name contains term
                            if (cuisine.includes(t)) return 30; // cuisine contains term
                            if (desc.includes(t)) return 40; // description contains term
                            return 100; // no match
                        };

                        // Sort: matches first, then selected sort as tie-breaker
                        data.records.sort((a, b) => {
                            const sa = getMatchScore(a, term);
                            const sb = getMatchScore(b, term);
                            if (sa !== sb) return sa - sb;
                            if (sortBy === 'cuisine') {
                                const cmp = (a.cuisine_type || '').localeCompare(b.cuisine_type || '');
                                if (cmp !== 0) return cmp;
                            }
                            // default tie-breaker by name
                            return (a.name || '').localeCompare(b.name || '');
                        });

                        // Display restaurants
                        let html = '';
                        data.records.forEach(restaurant => {
                            const imageUrl = getRestaurantImageUrl(restaurant.name);
                            html += `
                                <div class="col-md-4">
                                    <div class="card restaurant-card">
                                        <img src="${imageUrl}" class="card-img-top" alt="${restaurant.name}">
                                        <div class="card-body">
                                            <h5 class="card-title">${restaurant.name}</h5>
                                            <h6 class="card-subtitle mb-2 text-muted">${restaurant.cuisine_type}</h6>
                                            <p class="card-text">${restaurant.description ? restaurant.description.substring(0, 100) + '...' : ''}</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge bg-warning text-dark">${parseFloat(restaurant.average_rating).toFixed(1)} ★</span>
                                                <small class="text-muted">${restaurant.address}</small>
                                            </div>
                                            <hr>
                                            <a href="restaurant_detail.php?id=${restaurant.restaurant_id}" class="btn btn-primary">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        restaurantsList.innerHTML = html;
                    } else {
                        restaurantsList.innerHTML = '<div class="col-12"><p class="text-center">No restaurants found.</p></div>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching restaurants:', error);
                    restaurantsList.innerHTML = '<div class="col-12"><p class="text-center text-danger">Error loading restaurants. Please try again later.</p></div>';
                });
        }

        // Function to get image URL
        function getRestaurantImageUrl(name) {
            // This function is defined globally in the previous script block for consistency
            // Re-defining it here to ensure it's correct.
            const fallbacks = {
                'addis ababa restaurant': 'https://images.unsplash.com/photo-1552332386-f8dd00dc2f85?q=80&w=2071&auto=format&fit=crop',
                'habesha restaurant': 'https://images.unsplash.com/photo-1604329226859-5a73a83d8341?q=80&w=1974&auto=format&fit=crop',
                'yod abyssinia': 'https://images.unsplash.com/photo-1541592106381-b31e9677c0e5?q=80&w=2070&auto=format&fit=crop',
                'lucy ethiopian restaurant': 'https://images.unsplash.com/photo-1594212699903-ec8a3e50a940?q=80&w=1974&auto=format&fit=crop',
                'kategna restaurant': 'https://images.unsplash.com/photo-1569013479318-240c3536381b?q=80&w=1935&auto=format&fit=crop'
            };
            return fallbacks[name.toLowerCase().trim()] || 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1974&auto=format&fit=crop';
        }
    </script>
</body>

</html>