<?php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Start session for RBAC where needed
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database and model files
include_once '../../config/database.php';
include_once '../../models/Restaurant.php';
include_once '../../models/MenuItem.php';
include_once '../../models/Reservation.php';
include_once '../../models/Review.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Initialize objects
$restaurant = new Restaurant($db);
$menuItem = new MenuItem($db);
$reservation = new Reservation($db);
$review = new Review($db);

// Get request method
$request_method = $_SERVER["REQUEST_METHOD"];

// Process based on request method
switch ($request_method) {
    case 'GET':
        // Check which service is being requested
        if (isset($_GET['service'])) {
            $service = $_GET['service'];

            switch ($service) {
                case 'restaurants':
                    // Get all restaurants
                    $stmt = $restaurant->read();
                    $num = $stmt->rowCount();

                    if ($num > 0) {
                        $restaurants_arr = ["records" => []];

                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            // Extract DB columns
                            $restaurant_item = array(
                                "restaurant_id" => $row['restaurant_id'],
                                "name" => $row['name'],
                                "description" => html_entity_decode($row['description']),
                                "address" => $row['address'],
                                "phone" => $row['phone'],
                                "email" => $row['email'],
                                "opening_hours" => $row['opening_hours'],
                                "cuisine_type" => $row['cuisine_type'],
                                "image_url" => $row['image_url']
                            );

                            $restaurants_arr["records"][] = $restaurant_item;
                        }

                        // Set response code - 200 OK
                        http_response_code(200);

                        // Show restaurants data in JSON format
                        echo json_encode($restaurants_arr); // The consumer expects a 'records' key
                    } else {
                        // Set response code - 404 Not found
                        http_response_code(404);

                        // Tell the user no restaurants found
                        echo json_encode(array("records" => [], "message" => "No restaurants found."));
                    }
                    break;

                case 'menu':
                    // Check if restaurant_id is provided
                    if (isset($_GET['restaurant_id'])) {
                        $restaurant_id = $_GET['restaurant_id'];

                        // Get menu items for the restaurant
                        $stmt = $menuItem->readByRestaurant($restaurant_id);
                        $num = $stmt->rowCount();

                        $menu_data = array();
                        if ($num > 0) {
                            // Group items by category
                            $categories = [];
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                $category_name = isset($row['category_name']) ? $row['category_name'] : 'Uncategorized';
                                if (!isset($categories[$category_name])) {
                                    $categories[$category_name] = [
                                        'category_name' => $category_name,
                                        'items' => []
                                    ];
                                }
                                $categories[$category_name]['items'][] = [
                                    "item_id" => $row['item_id'],
                                    "name" => $row['name'],
                                    "description" => html_entity_decode($row['description']),
                                    "price" => $row['price'],
                                    "image_url" => $row['image_url'],
                                    "is_available" => $row['is_available']
                                ];
                            }
                            // Convert associative array to indexed array for JSON output
                            $menu_data = array_values($categories);
                        }

                        // Always return 200 with a consistent envelope so the UI can rely on it
                        http_response_code(200);
                        echo json_encode(array("success" => true, "data" => $menu_data));
                    } else {
                        // Set response code - 400 Bad request
                        http_response_code(400);

                        // Tell the user restaurant_id is required
                        echo json_encode(array("success" => false, "message" => "Missing required parameter: restaurant_id"));
                    }
                    break;

                case 'availability':
                    // Check if restaurant_id and date are provided
                    if (isset($_GET['restaurant_id']) && isset($_GET['date'])) {
                        $restaurant_id = $_GET['restaurant_id'];
                        $date = $_GET['date'];
                        $time = isset($_GET['time']) ? $_GET['time'] : null;
                        $party_size = isset($_GET['party_size']) ? intval($_GET['party_size']) : null;

                        // Get availability summary for the restaurant on the given date and optional time
                        $availability = $reservation->checkAvailability($restaurant_id, $date, $time, $party_size);

                        // Determine simple boolean flag
                        $available_capacity = isset($availability['available_capacity']) ? intval($availability['available_capacity']) : 0;
                        $available = $party_size !== null ? ($available_capacity >= intval($party_size)) : ($available_capacity > 0);
                        $message = $available
                            ? 'Tables available for your selected time.'
                            : 'No tables available at the selected time.';

                        // Set response code - 200 OK
                        http_response_code(200);

                        // Return normalized availability data
                        echo json_encode(array_merge($availability, array(
                            "success" => true,
                            "available" => $available,
                            "message" => $message
                        )));
                    } else {
                        // Set response code - 400 Bad request
                        http_response_code(400);

                        // Tell the user required parameters are missing
                        echo json_encode(array("success" => false, "message" => "Missing required parameters: restaurant_id and date"));
                    }
                    break;

                case 'reviews':
                    if (isset($_GET['restaurant_id'])) {
                        // Get reviews for specific restaurant
                        $restaurant_id = intval($_GET['restaurant_id']);
                        $stmt = $review->readByRestaurant($restaurant_id);
                    } else {
                        // Get all recent reviews (for home page)
                        $stmt = $review->read();
                    }
                    $reviews_arr = array();
                    $reviews_arr["records"] = array();
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $reviews_arr["records"][] = array(
                            "review_id" => $row['review_id'],
                            "restaurant_id" => $row['restaurant_id'],
                            "user_id" => $row['user_id'],
                            "username" => $row['username'],
                            "rating" => $row['rating'],
                            "comment" => $row['comment'],
                            "created_at" => $row['created_at'],
                            "restaurant_name" => $row['restaurant_name']
                        );
                    }
                    http_response_code(200);
                    echo json_encode($reviews_arr);
                    break;

                case 'stats':
                    // Optional restaurant_id filter
                    $restaurant_id = isset($_GET['restaurant_id']) ? intval($_GET['restaurant_id']) : null;

                    // Restrict stats to authenticated users with admin/manager/staff roles
                    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'manager', 'staff'])) {
                        http_response_code(401);
                        echo json_encode(["message" => "Authentication required or insufficient role for stats."]);
                        break;
                    }

                    $stats = array("status" => "success");

                    // Total restaurants
                    $q1 = $db->prepare("SELECT COUNT(*) AS c FROM restaurants" . ($restaurant_id ? " WHERE restaurant_id = :rid" : ""));
                    if ($restaurant_id) $q1->bindParam(":rid", $restaurant_id);
                    $q1->execute();
                    $stats['total_restaurants'] = (int)$q1->fetch(PDO::FETCH_ASSOC)['c'];

                    // Total menu items
                    $q2 = $db->prepare("SELECT COUNT(*) AS c FROM menu_items" . ($restaurant_id ? " WHERE category_id IN (SELECT category_id FROM menu_categories WHERE restaurant_id = :rid)" : ""));
                    if ($restaurant_id) $q2->bindParam(":rid", $restaurant_id);
                    $q2->execute();
                    $stats['total_menu_items'] = (int)$q2->fetch(PDO::FETCH_ASSOC)['c'];

                    // Total reservations
                    $q3 = $db->prepare("SELECT COUNT(*) AS c FROM reservations" . ($restaurant_id ? " WHERE restaurant_id = :rid" : ""));
                    if ($restaurant_id) $q3->bindParam(":rid", $restaurant_id);
                    $q3->execute();
                    $stats['total_reservations'] = (int)$q3->fetch(PDO::FETCH_ASSOC)['c'];

                    // Total reviews and average rating
                    $q4 = $db->prepare("SELECT COUNT(*) AS c, AVG(rating) AS avg_rating FROM reviews" . ($restaurant_id ? " WHERE restaurant_id = :rid" : ""));
                    if ($restaurant_id) $q4->bindParam(":rid", $restaurant_id);
                    $q4->execute();
                    $r4 = $q4->fetch(PDO::FETCH_ASSOC);
                    $stats['total_reviews'] = (int)$r4['c'];
                    $stats['average_rating'] = $r4['avg_rating'] ? round(floatval($r4['avg_rating']), 2) : null;

                    http_response_code(200);
                    echo json_encode($stats);
                    break;

                case 'stats':
                    // Optional restaurant_id filter
                    $restaurant_id = isset($_GET['restaurant_id']) ? intval($_GET['restaurant_id']) : null;

                    // Restrict stats to authenticated users with admin/manager/staff roles
                    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'manager', 'staff'])) {
                        http_response_code(401);
                        echo json_encode(["message" => "Authentication required or insufficient role for stats."]);
                        break;
                    }

                    $stats = array("status" => "success");

                    // Total restaurants
                    $q1 = $db->prepare("SELECT COUNT(*) AS c FROM restaurants" . ($restaurant_id ? " WHERE restaurant_id = :rid" : ""));
                    if ($restaurant_id) $q1->bindParam(":rid", $restaurant_id);
                    $q1->execute();
                    $stats['total_restaurants'] = (int)$q1->fetch(PDO::FETCH_ASSOC)['c'];

                    // Total menu items
                    $q2 = $db->prepare("SELECT COUNT(*) AS c FROM menu_items" . ($restaurant_id ? " WHERE category_id IN (SELECT category_id FROM menu_categories WHERE restaurant_id = :rid)" : ""));
                    if ($restaurant_id) $q2->bindParam(":rid", $restaurant_id);
                    $q2->execute();
                    $stats['total_menu_items'] = (int)$q2->fetch(PDO::FETCH_ASSOC)['c'];

                    // Total reservations (Booking History)
                    $q3 = $db->prepare("SELECT COUNT(*) AS c FROM reservations" . ($restaurant_id ? " WHERE restaurant_id = :rid" : ""));
                    if ($restaurant_id) $q3->bindParam(":rid", $restaurant_id);
                    $q3->execute();
                    $stats['total_reservations'] = (int)$q3->fetch(PDO::FETCH_ASSOC)['c'];

                    // Total reviews and average rating (Visitor Statistics)
                    $q4 = $db->prepare("SELECT COUNT(*) AS c, AVG(rating) AS avg_rating FROM reviews" . ($restaurant_id ? " WHERE restaurant_id = :rid" : ""));
                    if ($restaurant_id) $q4->bindParam(":rid", $restaurant_id);
                    $q4->execute();
                    $r4 = $q4->fetch(PDO::FETCH_ASSOC);
                    $stats['total_reviews'] = (int)$r4['c'];
                    $stats['average_rating'] = $r4['avg_rating'] ? round(floatval($r4['avg_rating']), 2) : null;

                    http_response_code(200);
                    echo json_encode($stats);
                    break;

                default:
                    // Set response code - 400 Bad request
                    http_response_code(400);

                    // Tell the user service is not recognized
                    echo json_encode(array("message" => "Unknown service: " . $service));
                    break;
            }
        } else {
            // Set response code - 400 Bad request
            http_response_code(400);

            // Tell the user service parameter is required
            echo json_encode(array(
                "message" => "Missing service parameter. Available services: restaurants, menu, availability, reviews, stats",
                "usage" => array(
                    "restaurants" => "GET /api/services/provider.php?service=restaurants",
                    "menu" => "GET /api/services/provider.php?service=menu&restaurant_id=1",
                    "availability" => "GET /api/services/provider.php?service=availability&restaurant_id=1&date=2023-06-01&time=19:00:00&party_size=4",
                    "reviews" => "GET /api/services/provider.php?service=reviews&restaurant_id=1",
                    "stats" => "GET /api/services/provider.php?service=stats",
                    "stats_by_restaurant" => "GET /api/services/provider.php?service=stats&restaurant_id=1",
                    "book_restaurant" => "POST /api/reservation/create.php"
                )
            ));
        }
        break;

    default:
        // Set response code - 405 Method not allowed
        http_response_code(405);

        // Tell the user method not allowed
        echo json_encode(array("message" => "Method not allowed. Use GET."));
        break;
}
