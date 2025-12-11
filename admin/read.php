<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

session_start();

// Check if user is logged in and has admin/manager role
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'manager', 'staff'])) {
    http_response_code(403);
    echo json_encode(["message" => "Access denied. You do not have permission to view analytics."]);
    exit();
}

include_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    http_response_code(500);
    echo json_encode(["message" => "Database connection failed."]);
    exit;
}

try {
    $analytics_data = [];

    // 1. Reservations over the last 30 days
    $reservations_over_time = [
        'labels' => [],
        'data' => []
    ];
    $date_range = new DatePeriod(
        new DateTime('-29 days'),
        new DateInterval('P1D'),
        new DateTime('+1 day')
    );
    foreach ($date_range as $date) {
        $reservations_over_time['labels'][] = $date->format('M d');
    }

    $query1 = "SELECT DATE(reservation_date) as day, COUNT(*) as count
               FROM reservations
               WHERE reservation_date >= CURDATE() - INTERVAL 30 DAY
               GROUP BY DATE(reservation_date)
               ORDER BY day";
    $stmt1 = $db->prepare($query1);
    $stmt1->execute();
    $daily_counts = [];
    while ($row = $stmt1->fetch(PDO::FETCH_ASSOC)) {
        $daily_counts[$row['day']] = (int)$row['count'];
    }

    foreach ($date_range as $date) {
        $formatted_date = $date->format('Y-m-d');
        $reservations_over_time['data'][] = $daily_counts[$formatted_date] ?? 0;
    }
    $analytics_data['reservations_over_time'] = $reservations_over_time;

    // 2. Reservation status distribution
    $query2 = "SELECT status, COUNT(*) as count FROM reservations GROUP BY status";
    $stmt2 = $db->prepare($query2);
    $stmt2->execute();
    $status_dist = [
        'labels' => ['Confirmed', 'Pending', 'Cancelled'],
        'data' => [0, 0, 0]
    ];
    while ($row = $stmt2->fetch(PDO::FETCH_ASSOC)) {
        if ($row['status'] == 'confirmed') $status_dist['data'][0] = (int)$row['count'];
        if ($row['status'] == 'pending') $status_dist['data'][1] = (int)$row['count'];
        if ($row['status'] == 'cancelled') $status_dist['data'][2] = (int)$row['count'];
    }
    $analytics_data['reservation_status_distribution'] = $status_dist;

    // 3. Top 5 rated restaurants
    $query3 = "SELECT r.name, COALESCE(AVG(rev.rating), 0) as average_rating
               FROM restaurants r
               LEFT JOIN reviews rev ON r.restaurant_id = rev.restaurant_id
               GROUP BY r.restaurant_id
               ORDER BY average_rating DESC
               LIMIT 5";
    $stmt3 = $db->prepare($query3);
    $stmt3->execute();
    $top_restaurants = [
        'labels' => [],
        'data' => []
    ];
    while ($row = $stmt3->fetch(PDO::FETCH_ASSOC)) {
        $top_restaurants['labels'][] = $row['name'];
        $top_restaurants['data'][] = (float)$row['average_rating'];
    }
    $analytics_data['top_rated_restaurants'] = $top_restaurants;

    http_response_code(200);
    echo json_encode($analytics_data);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "An error occurred while fetching analytics data.", "error" => $e->getMessage(), "trace" => $e->getTraceAsString()]);
}
?>
