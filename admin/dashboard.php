<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Restaurant.php';
require_once __DIR__ . '/../models/Reservation.php';
require_once __DIR__ . '/../models/Review.php';

// Check if user is logged in and has admin/manager role
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'manager', 'staff'])) {
    header("Location: ../login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$restaurant = new Restaurant($db);
$reservation = new Reservation($db);
$review = new Review($db);

// Get statistics
$stats = array();
$stats['total_restaurants'] = $restaurant->count();
$stats['total_reservations'] = $reservation->count();
$stats['total_reviews'] = $review->count();
$stats['pending_reservations'] = $reservation->countByStatus('pending');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Admin Dashboard - Restaurant Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .dashboard-card {
            transition: transform 0.3s;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
        }

        .sidebar .nav-link {
            color: #fff;
        }

        .sidebar .nav-link:hover {
            background-color: #495057;
        }

        .sidebar .nav-link.active {
            background-color: #007bff;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h5 class="text-white">Restaurant Admin</h5>
                        <small class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></small>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="#dashboard" onclick="showSection('dashboard')">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#analytics" onclick="showSection('analytics')">
                                <i class="fas fa-chart-bar me-2"></i>Analytics
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#restaurants" onclick="showSection('restaurants')">
                                <i class="fas fa-utensils me-2"></i>Restaurants
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#reservations" onclick="showSection('reservations')">
                                <i class="fas fa-calendar-check me-2"></i>Reservations
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#menu" onclick="showSection('menu')">
                                <i class="fas fa-list me-2"></i>Menu Management
                            </a>
                        </li>
                        <li class="nav-item mt-3 border-top pt-3">
                            <a class="nav-link" href="../tourist.php">
                                <i class="fas fa-globe me-2"></i>Tourist Portal
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../index.php">
                                <i class="fas fa-home me-2"></i>Back to Site
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-3">
                <!-- Dashboard Section -->
                <div id="dashboard-section" class="section" style="display: none;">
                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card dashboard-card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Restaurants</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><span id="totalRestaurantsCount"><?php echo $stats['total_restaurants']; ?></span></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-utensils fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card dashboard-card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Reservations</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_reservations']; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card dashboard-card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pending Reservations</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><span id="pendingReservationsCount"><?php echo $stats['pending_reservations']; ?></span></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card dashboard-card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Reviews</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><span id="totalReviewsCount"><?php echo $stats['total_reviews']; ?></span></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-star fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                                </div>
                                <div class="card-body">
                                    <button class="btn btn-primary mb-2" onclick="showSection('restaurants')">
                                        <i class="fas fa-plus me-2"></i>Add New Restaurant
                                    </button><br>
                                    <button class="btn btn-success mb-2" onclick="showSection('reservations')">
                                        <i class="fas fa-eye me-2"></i>View Reservations
                                    </button><br>
                                    <button class="btn btn-info mb-2" onclick="showSection('menu')">
                                        <i class="fas fa-list me-2"></i>Manage Menu
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Analytics Section -->
                <div id="analytics-section" class="section" style="display: none;">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Analytics & Reports</h1>
                    </div>
                    <div class="row">
                        <div class="col-lg-8 mb-4">
                            <div class="card shadow">
                                <div class="card-header">Reservations Over Last 30 Days</div>
                                <div class="card-body"><canvas id="reservationsChart"></canvas></div>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <div class="card shadow">
                                <div class="card-header">Reservation Status</div>
                                <div class="card-body"><canvas id="reservationStatusChart"></canvas></div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card shadow">
                                <div class="card-header">Top 5 Rated Restaurants</div>
                                <div class="card-body"><canvas id="topRestaurantsChart"></canvas></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Restaurants Section -->
                <div id="restaurants-section" class="section" style="display: none;">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Restaurant Management</h1>
                        <button class="btn btn-primary" onclick="showAddRestaurantModal()">
                            <i class="fas fa-plus me-2"></i>Add Restaurant
                        </button>
                    </div>
                    <div id="restaurants-list">
                        <!-- Restaurants will be loaded here via AJAX -->
                    </div>
                </div>

                <!-- Reservations Section -->
                <div id="reservations-section" class="section" style="display: none;">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Reservation Management</h1>
                    </div>
                    <div id="reservations-list">
                        <!-- Reservations will be loaded here via AJAX -->
                    </div>
                </div>

                <!-- Menu Section -->
                <div id="menu-section" class="section" style="display: none;">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Menu Management</h1>
                        <button class="btn btn-primary" onclick="showAddMenuItemModal()">
                            <i class="fas fa-plus me-2"></i>Add Menu Item
                        </button>
                    </div>
                    <div id="menu-list">
                        <!-- Menu items will be loaded here via AJAX -->
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showSection(sectionName) {
            const event = window.event;
            // Hide all sections
            document.querySelectorAll('.section').forEach(section => {
                section.style.display = 'none';
            });
            // Remove active class from all nav links
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
            });

            // Show selected section
            document.getElementById(sectionName + '-section').style.display = 'block';

            // Add active class to clicked nav link
            event.target.classList.add('active');

            // Load section content
            loadSectionContent(sectionName);
        }

        function loadSectionContent(section) {
            switch (section) {
                case 'restaurants':
                    loadRestaurants();
                    break;
                case 'reservations':
                    loadReservations();
                    break;
                case 'menu':
                    loadMenu();
                    break;
                case 'analytics':
                    loadAnalytics();
                    break;
            }
        }

        function loadRestaurants() {
            fetch('../api/restaurant/read.php')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    let html = '<div class="table-responsive"><table class="table table-striped"><thead><tr><th>ID</th><th>Name</th><th>Cuisine</th><th>Address</th><th>Actions</th></tr></thead><tbody>';

                    if (data.records && data.records.length > 0) {
                        data.records.forEach(restaurant => {
                            html += `<tr>
                                <td>${restaurant.restaurant_id}</td>
                                <td>${restaurant.name}</td>
                                <td>${restaurant.cuisine_type}</td>
                                <td>${restaurant.address}</td>
                                <td>
                                    <button class="btn btn-sm btn-primary" onclick="editRestaurant(${restaurant.restaurant_id})">Edit</button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteRestaurant(${restaurant.restaurant_id})">Delete</button>
                                </td>
                            </tr>`;
                        });
                    } else {
                        html += '<tr><td colspan="5" class="text-center">No restaurants found</td></tr>';
                    }

                    html += '</tbody></table></div>';
                    document.getElementById('restaurants-list').innerHTML = html;

                    // Sync dashboard count to latest data
                    if (data.records) {
                        const countEl = document.getElementById('totalRestaurantsCount');
                        if (countEl) countEl.textContent = data.records.length;
                    }
                })
                .catch(error => {
                    console.error('Error loading restaurants:', error);
                    document.getElementById('restaurants-list').innerHTML = '<div class="alert alert-danger">Error loading restaurants. Please try again later.</div>';
                    showToast('Error loading restaurants. Please try again.', 'danger');
                });
        }

        function loadAnalytics() {
            console.log('Loading analytics...');
            fetch('read.php')
                .then(response => {
                    console.log('Response status:', response.status, 'Response OK:', response.ok);
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.text();
                })
                .then(text => {
                    console.log('Raw response:', text);
                    try {
                        const data = JSON.parse(text);
                        console.log('Parsed data:', data);

                        if (data.message) {
                            throw new Error(data.message);
                        }

                        if (data.error) {
                            throw new Error(data.error);
                        }

                        renderReservationsChart(data.reservations_over_time);
                        renderReservationStatusChart(data.reservation_status_distribution);
                        renderTopRestaurantsChart(data.top_rated_restaurants);
                    } catch (parseError) {
                        console.error('JSON parsing error:', parseError);
                        throw new Error(`JSON parsing failed: ${parseError.message}`);
                    }
                })
                .catch(error => {
                    console.error('Error loading analytics:', error);
                    document.getElementById('analytics-section').innerHTML = `<div class="alert alert-danger">Could not load analytics data: ${error.message}</div>`;
                });
        }

        let reservationsChartInstance, statusChartInstance, topRestaurantsChartInstance;

        function renderReservationsChart(chartData) {
            const ctx = document.getElementById('reservationsChart').getContext('2d');
            if (reservationsChartInstance) reservationsChartInstance.destroy();
            reservationsChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Reservations',
                        data: chartData.data,
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        fill: true,
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        }

        function renderReservationStatusChart(chartData) {
            const ctx = document.getElementById('reservationStatusChart').getContext('2d');
            if (statusChartInstance) statusChartInstance.destroy();
            statusChartInstance = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Reservation Status',
                        data: chartData.data,
                        backgroundColor: [
                            'rgba(40, 167, 69, 0.7)', // confirmed
                            'rgba(255, 193, 7, 0.7)', // pending
                            'rgba(220, 53, 69, 0.7)', // cancelled
                        ],
                        borderColor: '#fff',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true
                }
            });
        }

        function renderTopRestaurantsChart(chartData) {
            const ctx = document.getElementById('topRestaurantsChart').getContext('2d');
            if (topRestaurantsChartInstance) topRestaurantsChartInstance.destroy();
            topRestaurantsChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Average Rating',
                        data: chartData.data,
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.5)',
                            'rgba(54, 162, 235, 0.5)',
                            'rgba(255, 206, 86, 0.5)',
                            'rgba(75, 192, 192, 0.5)',
                            'rgba(153, 102, 255, 0.5)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    indexAxis: 'y',
                    scales: {
                        x: {
                            beginAtZero: true,
                            max: 5
                        }
                    }
                }
            });
        }

        function loadReservations() {
            fetch('../api/reservation/read.php')
                .then(response => response.json())
                .then(data => {
                    let html = '<div class="table-responsive"><table class="table table-striped"><thead><tr><th>ID</th><th>Restaurant</th><th>Customer</th><th>Date</th><th>Time</th><th>Party Size</th><th>Status</th><th>Actions</th></tr></thead><tbody>';

                    if (data.records && data.records.length > 0) {
                        data.records.forEach(reservation => {
                            html += `<tr>
                                <td>${reservation.reservation_id}</td>
                                <td>${reservation.restaurant_name || 'N/A'}</td>
                                <td>${reservation.username || 'N/A'}</td>
                                <td>${reservation.reservation_date}</td>
                                <td>${reservation.reservation_time}</td>
                                <td>${reservation.party_size}</td>
                                <td><span class="badge bg-${reservation.status === 'confirmed' ? 'success' : reservation.status === 'pending' ? 'warning' : 'danger'}">${reservation.status}</span></td>
                                <td>`;

                            if (reservation.status === 'pending') {
                                html += `<button id="confirm-btn-${reservation.reservation_id}" class="btn btn-sm btn-success" onclick="updateReservationStatus(${reservation.reservation_id}, 'confirmed')">Confirm</button> `;
                                html += `<button id="cancel-btn-${reservation.reservation_id}" class="btn btn-sm btn-danger" onclick="updateReservationStatus(${reservation.reservation_id}, 'cancelled')">Cancel</button>`;
                            } else if (reservation.status === 'confirmed') {
                                html += `<button id="cancel-btn-${reservation.reservation_id}" class="btn btn-sm btn-danger" onclick="updateReservationStatus(${reservation.reservation_id}, 'cancelled')">Cancel</button>`;
                            } else if (reservation.status === 'cancelled') {
                                // For old 'cancelled' records, provide a way to remove them.
                                html += `<button class="btn btn-sm btn-outline-danger" onclick="removeCancelledReservation(${reservation.reservation_id})">Remove</button>`;
                            }

                            html += `</td>
                            </tr>`;
                        });
                    } else {
                        html += '<tr><td colspan="8" class="text-center">No reservations found</td></tr>';
                    }

                    html += '</tbody></table></div>';
                    document.getElementById('reservations-list').innerHTML = html;
                })
                .catch(error => {
                    console.error('Error loading reservations:', error);
                    document.getElementById('reservations-list').innerHTML = '<div class="alert alert-danger">Error loading reservations</div>';
                });
        }

        function updateReservationStatus(reservationId, status) {
            const confirmBtn = document.getElementById(`confirm-btn-${reservationId}`);
            const cancelBtn = document.getElementById(`cancel-btn-${reservationId}`);

            // Disable both buttons to prevent multiple clicks
            if (confirmBtn) confirmBtn.disabled = true;
            if (cancelBtn) cancelBtn.disabled = true;

            // Confirm before proceeding
            confirmAction(`Are you sure you want to ${status === 'confirmed' ? 'confirm' : 'cancel'} this reservation?`, () => {
                // Prepare data for the API
                const data = {
                    reservation_id: reservationId,
                    status: status
                };

                // If status is 'cancelled', we will delete the reservation instead of updating.
                if (status === 'cancelled') {
                    fetch('../api/reservation/delete.php', {
                            method: 'POST', // Or DELETE, depending on API design
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                reservation_id: reservationId
                            })
                        })
                        .then(response => response.json())
                        .then(result => {
                            if (result.message && result.message.includes('deleted')) {
                                showToast('Reservation cancelled and removed successfully', 'success');
                                loadReservations();
                                refreshDashboardStats();
                            } else {
                                showToast(result.message || 'Error removing reservation', 'danger');
                            }
                        })
                        .catch(error => {
                            console.error('Error deleting reservation:', error);
                            showToast('Error removing reservation', 'danger');
                        });
                    return; // Stop execution here for cancellation
                }


                // Send PUT request to update reservation status
                fetch('../api/reservation/update.php', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(data)
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.message) {
                            // Show success message
                            showToast(`Reservation ${status === 'confirmed' ? 'confirmed' : 'cancelled'} successfully`, 'success');

                            // Reload reservations to reflect the change
                            loadReservations();

                            // Update dashboard statistics
                            refreshDashboardStats();
                        } else {
                            showToast('Error updating reservation status', 'danger');
                            // Re-enable buttons on failure
                            if (confirmBtn) confirmBtn.disabled = false;
                            if (cancelBtn) cancelBtn.disabled = false;
                        }
                    })
                    .catch(error => {
                        console.error('Error updating reservation:', error);
                        showToast('Error updating reservation status', 'danger');
                        // Re-enable buttons on failure
                        if (confirmBtn) confirmBtn.disabled = false;
                        if (cancelBtn) cancelBtn.disabled = false;
                    });
            }, () => {
                // If user cancels confirmation, re-enable buttons
                if (confirmBtn) confirmBtn.disabled = false;
                if (cancelBtn) cancelBtn.disabled = false;
            });
        }

        function removeCancelledReservation(reservationId) {
            confirmAction('Are you sure you want to permanently remove this cancelled reservation?', () => {
                fetch('../api/reservation/delete.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            reservation_id: reservationId
                        })
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.message && (result.message.includes('deleted') || result.message.includes('successfully'))) {
                            showToast('Reservation removed successfully', 'success');
                            loadReservations();
                            refreshDashboardStats();
                        } else {
                            showToast(result.message || 'Error removing reservation', 'danger');
                        }
                    })
                    .catch(error => {
                        console.error('Error deleting reservation:', error);
                        showToast('Error removing reservation', 'danger');
                    });
            });
        }

        // Function to refresh dashboard statistics
        function refreshDashboardStats() {
            fetch('../api/reservation/read.php')
                .then(response => response.json())
                .then(data => {
                    if (data.records) {
                        // Count pending reservations
                        const pendingCount = data.records.filter(res => res.status === 'pending').length;

                        // Update the pending reservations count
                        const pendingEl = document.getElementById('pendingReservationsCount');
                        if (pendingEl) pendingEl.textContent = pendingCount;
                    }
                })
                .catch(error => {
                    console.error('Error refreshing dashboard stats:', error);
                });
        }

        function loadMenu() {
            const container = document.getElementById('menu-list');
            container.innerHTML = '<div class="alert alert-info">Loading menu...</div>';

            // Load restaurants first to establish context
            fetch('../api/restaurant/read.php')
                .then(res => res.json())
                .then(data => {
                    const restaurants = (data && data.records) ? data.records : [];
                    if (restaurants.length === 0) {
                        container.innerHTML = '<div class="alert alert-warning">No restaurants found. Add a restaurant first.</div>';
                        return;
                    }

                    const currentRestaurantId = restaurants[0].restaurant_id;

                    // Build filter UI
                    let html = `
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-6">
                                        <label class="form-label">Restaurant</label>
                                        <select id="menuRestaurantSelect" class="form-select"></select>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <button class="btn btn-primary" onclick="showAddMenuItemModal()"><i class="fas fa-plus me-2"></i>Add Menu Item</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="menuCategoriesContainer"></div>
                    `;
                    container.innerHTML = html;

                    // Populate restaurant select
                    const select = document.getElementById('menuRestaurantSelect');
                    select.innerHTML = restaurants.map(r => `<option value="${r.restaurant_id}">${r.name}</option>`).join('');
                    select.value = currentRestaurantId;
                    select.addEventListener('change', () => renderMenuForRestaurant(parseInt(select.value, 10)));

                    // Initial render
                    renderMenuForRestaurant(parseInt(currentRestaurantId, 10));
                })
                .catch(err => {
                    console.error('Error loading restaurants for menu:', err);
                    container.innerHTML = '<div class="alert alert-danger">Error loading menu</div>';
                });
        }

        function renderMenuForRestaurant(restaurantId) {
            const categoriesContainer = document.getElementById('menuCategoriesContainer');
            categoriesContainer.innerHTML = '<div class="alert alert-info">Loading categories...</div>';

            // Load categories for selected restaurant
            fetch(`../api/menu_category/read.php?restaurant_id=${restaurantId}`)
                .then(res => res.json())
                .then(data => {
                    const cats = (data && data.records) ? data.records : [];
                    if (cats.length === 0) {
                        categoriesContainer.innerHTML = '<div class="alert alert-warning">No categories found for this restaurant.</div>';
                        return;
                    }

                    // For each category, load items
                    let html = '';
                    const promises = cats.map(cat => {
                        return fetch(`../api/menu_item/read.php?category_id=${cat.category_id}`)
                            .then(res => res.json())
                            .then(itemsData => {
                                const items = (itemsData && itemsData.records) ? itemsData.records : [];
                                let itemsHtml = '';
                                if (items.length === 0) {
                                    itemsHtml = '<div class="text-muted">No items in this category.</div>';
                                } else {
                                    itemsHtml = '<div class="list-group">' + items.map(item => `
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <div><strong>${item.name}</strong> <span class="badge bg-secondary ms-2">${cat.name}</span></div>
                                                <div class="small text-muted">${item.description || ''}</div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="fw-bold">$${item.price}</span>
                                                <span class="badge ${item.is_available == 1 ? 'bg-success' : 'bg-danger'}">${item.is_available == 1 ? 'Available' : 'Unavailable'}</span>
                                                <!-- Future: edit/delete handlers -->
                                            </div>
                                        </div>
                                    `).join('') + '</div>';
                                }
                                html += `
                                    <div class="card mb-3">
                                        <div class="card-header"><strong>${cat.name}</strong></div>
                                        <div class="card-body">
                                            ${itemsHtml}
                                        </div>
                                    </div>
                                `;
                            })
                            .catch(err => {
                                console.error('Error loading items for category', cat.category_id, err);
                                html += `
                                    <div class="card mb-3">
                                        <div class="card-header"><strong>${cat.name}</strong></div>
                                        <div class="card-body">
                                            <div class="alert alert-danger">Error loading items</div>
                                        </div>
                                    </div>
                                `;
                            });
                    });

                    Promise.all(promises).then(() => {
                        categoriesContainer.innerHTML = html;
                    });
                })
                .catch(err => {
                    console.error('Error loading categories:', err);
                    categoriesContainer.innerHTML = '<div class="alert alert-danger">Error loading categories</div>';
                });
        }

        function showAddMenuItemModal() {
            // Create modal markup if it does not exist
            if (!document.getElementById('addMenuItemModal')) {
                const modalHtml = `
                <div class="modal fade" id="addMenuItemModal" tabindex="-1" aria-labelledby="addMenuItemModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addMenuItemModalLabel">Add Menu Item</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="addMenuItemForm">
                                    <div class="mb-3">
                                        <label class="form-label">Restaurant</label>
                                        <select id="addMenuRestaurant" class="form-select" required></select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Category</label>
                                        <select id="addMenuCategory" class="form-select" required></select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" id="addMenuName" class="form-control" required />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea id="addMenuDescription" class="form-control" rows="3"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Price</label>
                                        <input type="number" step="0.01" id="addMenuPrice" class="form-control" required />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Image URL</label>
                                        <input type="text" id="addMenuImage" class="form-control" />
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="addMenuAvailable" checked>
                                        <label class="form-check-label" for="addMenuAvailable">Available</label>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" onclick="saveMenuItem()">Save Item</button>
                            </div>
                        </div>
                    </div>
                </div>`;
                document.body.insertAdjacentHTML('beforeend', modalHtml);
            }

            // Populate restaurant select
            fetch('../api/restaurant/read.php')
                .then(res => res.json())
                .then(data => {
                    const restaurants = (data && data.records) ? data.records : [];
                    const restSelect = document.getElementById('addMenuRestaurant');
                    restSelect.innerHTML = restaurants.map(r => `<option value="${r.restaurant_id}">${r.name}</option>`).join('');

                    // Load categories for the first restaurant by default
                    if (restaurants.length > 0) {
                        loadCategoriesIntoSelect(restSelect.value);
                    } else {
                        document.getElementById('addMenuCategory').innerHTML = '<option value="">No categories</option>';
                    }

                    // When restaurant changes, reload categories
                    restSelect.onchange = () => loadCategoriesIntoSelect(restSelect.value);

                    const modal = new bootstrap.Modal(document.getElementById('addMenuItemModal'));
                    modal.show();
                })
                .catch(err => {
                    console.error('Error loading restaurants for modal:', err);
                    const modal = new bootstrap.Modal(document.getElementById('addMenuItemModal'));
                    modal.show();
                });
        }

        function loadCategoriesIntoSelect(restaurantId) {
            fetch(`../api/menu_category/read.php?restaurant_id=${restaurantId}`)
                .then(res => res.json())
                .then(data => {
                    const cats = (data && data.records) ? data.records : [];
                    const catSelect = document.getElementById('addMenuCategory');
                    catSelect.innerHTML = cats.map(c => `<option value="${c.category_id}">${c.name}</option>`).join('');
                })
                .catch(err => {
                    console.error('Error loading categories into select:', err);
                    const catSelect = document.getElementById('addMenuCategory');
                    catSelect.innerHTML = '<option value="">Error loading categories</option>';
                });
        }

        function saveMenuItem() {
            const category_id = parseInt(document.getElementById('addMenuCategory').value, 10);
            const name = document.getElementById('addMenuName').value.trim();
            const description = document.getElementById('addMenuDescription').value.trim();
            const price = parseFloat(document.getElementById('addMenuPrice').value);
            const image_url = document.getElementById('addMenuImage').value.trim();
            const is_available = document.getElementById('addMenuAvailable').checked ? 1 : 0;

            if (!category_id || !name || isNaN(price)) {
                showToast('Please fill required fields (category, name, price).', 'warning');
                return;
            }

            fetch('../api/menu_item/create.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        category_id,
                        name,
                        description,
                        price,
                        image_url,
                        is_available
                    })
                })
                .then(res => res.json())
                .then(result => {
                    if (result && (result.item_id || result.message === 'Menu item was created.')) {
                        showToast('Menu item created successfully', 'success');
                        // Close modal
                        const modalEl = document.getElementById('addMenuItemModal');
                        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                        modal.hide();
                        // Refresh menu view
                        const currentRestaurantId = parseInt(document.getElementById('menuRestaurantSelect').value, 10);
                        renderMenuForRestaurant(currentRestaurantId);
                    } else {
                        showToast(result.message || 'Unable to create menu item', 'danger');
                    }
                })
                .catch(err => {
                    console.error('Error creating menu item:', err);
                    showToast('Error creating menu item', 'danger');
                });
        }

        // Restaurant Management Functions
        function showAddRestaurantModal() {
            // Create modal if it doesn't exist
            if (!document.getElementById('addRestaurantModal')) {
                const modalHtml = `
                <div class="modal fade" id="addRestaurantModal" tabindex="-1" aria-labelledby="addRestaurantModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addRestaurantModalLabel">Add New Restaurant</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="addRestaurantForm">
                                    <div class="mb-3">
                                        <label for="restaurantName" class="form-label">Restaurant Name</label>
                                        <input type="text" class="form-control" id="restaurantName" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="restaurantDescription" class="form-label">Description</label>
                                        <textarea class="form-control" id="restaurantDescription" rows="3"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="restaurantAddress" class="form-label">Address</label>
                                        <input type="text" class="form-control" id="restaurantAddress" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="restaurantPhone" class="form-label">Phone</label>
                                        <input type="text" class="form-control" id="restaurantPhone">
                                    </div>
                                    <div class="mb-3">
                                        <label for="restaurantEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="restaurantEmail">
                                    </div>
                                    <div class="mb-3">
                                        <label for="restaurantHours" class="form-label">Opening Hours</label>
                                        <input type="text" class="form-control" id="restaurantHours">
                                    </div>
                                    <div class="mb-3">
                                        <label for="restaurantCuisine" class="form-label">Cuisine Type</label>
                                        <input type="text" class="form-control" id="restaurantCuisine">
                                    </div>
                                    <div class="mb-3">
                                        <label for="restaurantImage" class="form-label">Image URL</label>
                                        <input type="text" class="form-control" id="restaurantImage">
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" onclick="saveRestaurant()">Save Restaurant</button>
                            </div>
                        </div>
                    </div>
                </div>`;

                document.body.insertAdjacentHTML('beforeend', modalHtml);
            }

            // Clear form fields
            document.getElementById('addRestaurantForm').reset();

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('addRestaurantModal'));
            modal.show();
        }

        function saveRestaurant() {
            // Get form values
            const name = document.getElementById('restaurantName').value;
            const description = document.getElementById('restaurantDescription').value;
            const address = document.getElementById('restaurantAddress').value;
            const phone = document.getElementById('restaurantPhone').value;
            const email = document.getElementById('restaurantEmail').value;
            const opening_hours = document.getElementById('restaurantHours').value;
            const cuisine_type = document.getElementById('restaurantCuisine').value;
            const image_url = document.getElementById('restaurantImage').value;

            // Create restaurant object
            const restaurant = {
                name,
                description,
                address,
                phone,
                email,
                opening_hours,
                cuisine_type,
                image_url
            };

            // Send POST request to create restaurant
            fetch('../api/restaurant/create.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(restaurant)
                })
                .then(response => response.json())
                .then(data => {
                    // Hide modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('addRestaurantModal'));
                    modal.hide();

                    // Show success message
                    showToast('Restaurant added successfully!', 'success');

                    // Reload restaurants list
                    loadRestaurants();
                    refreshTotalRestaurantsCount();
                })
                .catch(error => {
                    console.error('Error adding restaurant:', error);
                    showToast('Error adding restaurant. Please try again.', 'danger');
                });
        }

        function editRestaurant(id) {
            // Fetch restaurant details
            fetch(`../api/restaurant/read_one.php?id=${id}`)
                .then(response => response.json())
                .then(restaurant => {
                    // Create modal if it doesn't exist
                    if (!document.getElementById('editRestaurantModal')) {
                        const modalHtml = `
                        <div class="modal fade" id="editRestaurantModal" tabindex="-1" aria-labelledby="editRestaurantModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editRestaurantModalLabel">Edit Restaurant</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="editRestaurantForm">
                                            <input type="hidden" id="editRestaurantId">
                                            <div class="mb-3">
                                                <label for="editRestaurantName" class="form-label">Restaurant Name</label>
                                                <input type="text" class="form-control" id="editRestaurantName" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="editRestaurantDescription" class="form-label">Description</label>
                                                <textarea class="form-control" id="editRestaurantDescription" rows="3"></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label for="editRestaurantAddress" class="form-label">Address</label>
                                                <input type="text" class="form-control" id="editRestaurantAddress" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="editRestaurantPhone" class="form-label">Phone</label>
                                                <input type="text" class="form-control" id="editRestaurantPhone">
                                            </div>
                                            <div class="mb-3">
                                                <label for="editRestaurantEmail" class="form-label">Email</label>
                                                <input type="email" class="form-control" id="editRestaurantEmail">
                                            </div>
                                            <div class="mb-3">
                                                <label for="editRestaurantHours" class="form-label">Opening Hours</label>
                                                <input type="text" class="form-control" id="editRestaurantHours">
                                            </div>
                                            <div class="mb-3">
                                                <label for="editRestaurantCuisine" class="form-label">Cuisine Type</label>
                                                <input type="text" class="form-control" id="editRestaurantCuisine">
                                            </div>
                                            <div class="mb-3">
                                                <label for="editRestaurantImage" class="form-label">Image URL</label>
                                                <input type="text" class="form-control" id="editRestaurantImage">
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="button" class="btn btn-primary" onclick="updateRestaurant()">Update Restaurant</button>
                                    </div>
                                </div>
                            </div>
                        </div>`;

                        document.body.insertAdjacentHTML('beforeend', modalHtml);
                    }

                    // Fill form with restaurant data
                    document.getElementById('editRestaurantId').value = restaurant.restaurant_id;
                    document.getElementById('editRestaurantName').value = restaurant.name;
                    document.getElementById('editRestaurantDescription').value = restaurant.description;
                    document.getElementById('editRestaurantAddress').value = restaurant.address;
                    document.getElementById('editRestaurantPhone').value = restaurant.phone;
                    document.getElementById('editRestaurantEmail').value = restaurant.email;
                    document.getElementById('editRestaurantHours').value = restaurant.opening_hours;
                    document.getElementById('editRestaurantCuisine').value = restaurant.cuisine_type;
                    document.getElementById('editRestaurantImage').value = restaurant.image_url;

                    // Show modal
                    const modal = new bootstrap.Modal(document.getElementById('editRestaurantModal'));
                    modal.show();
                })
                .catch(error => {
                    console.error('Error fetching restaurant details:', error);
                    alert('Error fetching restaurant details. Please try again.');
                });
        }

        function updateRestaurant() {
            // Get form values
            const restaurant_id = document.getElementById('editRestaurantId').value;
            const name = document.getElementById('editRestaurantName').value;
            const description = document.getElementById('editRestaurantDescription').value;
            const address = document.getElementById('editRestaurantAddress').value;
            const phone = document.getElementById('editRestaurantPhone').value;
            const email = document.getElementById('editRestaurantEmail').value;
            const opening_hours = document.getElementById('editRestaurantHours').value;
            const cuisine_type = document.getElementById('editRestaurantCuisine').value;
            const image_url = document.getElementById('editRestaurantImage').value;

            // Create restaurant object
            const restaurant = {
                restaurant_id,
                name,
                description,
                address,
                phone,
                email,
                opening_hours,
                cuisine_type,
                image_url
            };

            // Send POST request to update restaurant
            fetch('../api/restaurant/update.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(restaurant)
                })
                .then(response => response.json())
                .then(data => {
                    // Hide modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editRestaurantModal'));
                    modal.hide();

                    // Show success message
                    showToast('Restaurant updated successfully!', 'success');

                    // Reload restaurants list
                    loadRestaurants();
                    refreshTotalRestaurantsCount();
                })
                .catch(error => {
                    console.error('Error updating restaurant:', error);
                    showToast('Error updating restaurant. Please try again.', 'danger');
                });
        }

        function deleteRestaurant(id) {
            // Confirm deletion using modal
            confirmAction('Are you sure you want to delete this restaurant?', function() {
                fetch('../api/restaurant/delete.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            restaurant_id: id
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        showToast('Restaurant deleted successfully!', 'success');
                        loadRestaurants();
                        refreshTotalRestaurantsCount();
                    })
                    .catch(error => {
                        console.error('Error deleting restaurant:', error);
                        showToast('Error deleting restaurant. Please try again.', 'danger');
                    });
            });
        }

        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            showSection('dashboard');
            refreshTotalRestaurantsCount();
            refreshTotalReviewsCount();
        });

        // Toast notifications
        function showToast(message, type = 'success') {
            const toastEl = document.getElementById('globalToast');
            const toastBody = document.getElementById('globalToastBody');
            if (!toastEl || !toastBody) return;
            toastBody.textContent = message;
            toastEl.classList.remove('bg-success', 'bg-danger', 'bg-warning', 'bg-info');
            const typeClass = {
                success: 'bg-success',
                danger: 'bg-danger',
                warning: 'bg-warning',
                info: 'bg-info'
            } [type] || 'bg-success';
            toastEl.classList.add(typeClass, 'text-white');
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
        }

        // Confirmation modal
        function confirmAction(message, onConfirm) {
            const modalEl = document.getElementById('confirmModal');
            const modalMessageEl = document.getElementById('confirmModalMessage');
            const confirmBtn = document.getElementById('confirmModalConfirmBtn');
            if (!modalEl || !modalMessageEl || !confirmBtn) {
                if (confirm(message)) onConfirm();
                return;
            }
            modalMessageEl.textContent = message;
            const modal = new bootstrap.Modal(modalEl);
            confirmBtn.onclick = null;
            confirmBtn.addEventListener('click', function handler() {
                confirmBtn.removeEventListener('click', handler);
                modal.hide();
                onConfirm();
            });
            modal.show();
        }

        // Refresh total restaurants count from API
        function refreshTotalRestaurantsCount() {
            fetch('../api/restaurant/read.php')
                .then(response => response.json())
                .then(data => {
                    const countEl = document.getElementById('totalRestaurantsCount');
                    if (countEl && data.records) {
                        countEl.textContent = data.records.length;
                    }
                })
                .catch(err => {
                    console.error('Failed to refresh restaurant count', err);
                });
        }
        // Refresh total reviews count from Provider stats
        function refreshTotalReviewsCount(restaurantId = null) {
            const url = restaurantId ?
                `../api/services/provider.php?service=stats&restaurant_id=${restaurantId}` :
                `../api/services/provider.php?service=stats`;
            fetch(url)
                .then(res => res.json())
                .then(stats => {
                    const el = document.getElementById('totalReviewsCount');
                    if (el && stats && typeof stats.total_reviews !== 'undefined') {
                        el.textContent = stats.total_reviews;
                    }
                })
                .catch(err => {
                    console.error('Failed to refresh reviews count', err);
                });
        }
    </script>
    <!-- Toast Container -->
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1080;">
        <div id="globalToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto">Notification</strong>
                <small>Just now</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div id="globalToastBody" class="toast-body"></div>
        </div>
    </div>

    <!-- Confirm Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmModalLabel">Please Confirm</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="confirmModalMessage">Are you sure?</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmModalConfirmBtn">Confirm</button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>