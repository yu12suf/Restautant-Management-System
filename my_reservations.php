<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Reservation.php';

$database = new Database();
$db = $database->getConnection();

$reservation = new Reservation($db);
$userId = (int)$_SESSION['user_id'];
$stmt = $reservation->readByUser($userId);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Reservations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Tourism Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="restaurants.php">Restaurants</a></li>
                    <li class="nav-item"><a class="nav-link" href="booking.php">Book a Table</a></li>
                    <li class="nav-item"><a class="nav-link active" href="my_reservations.php">My Reservations</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h2 class="mb-4">My Reservations</h2>
        <?php if ($stmt && $stmt->rowCount() > 0): ?>
            <div class="row g-4">
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <?php
                        $restaurantName = htmlspecialchars($row['restaurant_name'] ?? 'Unknown Restaurant');
                        $date = htmlspecialchars($row['reservation_date']);
                        $time = htmlspecialchars($row['reservation_time']);
                        $partySize = htmlspecialchars($row['party_size']);
                        $status = htmlspecialchars($row['status']);
                        $specialRequest = htmlspecialchars($row['special_request'] ?? '');
                        $tableNumber = htmlspecialchars($row['table_number'] ?? '');
                    ?>
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title mb-2"><?php echo $restaurantName; ?></h5>
                                <p class="mb-1"><strong>Date:</strong> <?php echo $date; ?></p>
                                <p class="mb-1"><strong>Time:</strong> <?php echo $time; ?></p>
                                <p class="mb-1"><strong>Party Size:</strong> <?php echo $partySize; ?></p>
                                <?php if ($tableNumber): ?>
                                    <p class="mb-1"><strong>Table:</strong> <?php echo $tableNumber; ?></p>
                                <?php endif; ?>
                                <?php if ($specialRequest): ?>
                                    <p class="mb-1"><strong>Special Requests:</strong> <?php echo $specialRequest; ?></p>
                                <?php endif; ?>
                                <span class="badge bg-secondary text-capitalize">Status: <?php echo $status; ?></span>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info" role="alert">
                You have no reservations yet.
            </div>
        <?php endif; ?>
    </div>

    <footer class="bg-dark text-white py-4 mt-auto">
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
                        <li><a href="my_reservations.php" class="text-white">My Reservations</a></li>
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
</body>
</html>