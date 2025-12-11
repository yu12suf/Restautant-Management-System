<?php
// Turn off all error reporting to prevent errors from breaking JSON output
error_reporting(0);
ini_set('display_errors', 0);

// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Include database and object files
include_once '../../config/database.php';
include_once '../../models/MenuItem.php';

// Instantiate database and menu_item object
$database = new Database();
$db = $database->getConnection();

// Check if database connection was successful
if(!$db) {
    http_response_code(500);
    echo json_encode(array("message" => "Database connection failed."));
    exit;
}

// Initialize menu_item object
$menu_item = new MenuItem($db);

// Support reading by restaurant, by category, or all
if (isset($_GET['restaurant_id'])) {
    $restaurant_id = intval($_GET['restaurant_id']);
    $stmt = $menu_item->readByRestaurant($restaurant_id);
} elseif (isset($_GET['category_id'])) {
    $category_id = intval($_GET['category_id']);
    $stmt = $menu_item->readByCategory($category_id);
} else {
    // Fallback to reading all items
    $stmt = $menu_item->read();
}

$num = $stmt->rowCount();

// Check if more than 0 record found
if($num > 0){
    // Menu items array
    $menu_items_arr = array();
    $menu_items_arr["records"] = array();

    // Retrieve our table contents
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        // Extract row
        extract($row);

        $menu_item_item = array(
            "item_id" => $item_id,
            "category_id" => $category_id,
            "category_name" => $category_name,
            "name" => $name,
            "description" => $description,
            "price" => $price,
            "image_url" => $image_url,
            "is_available" => $is_available,
            "created_at" => $created_at
        );

        array_push($menu_items_arr["records"], $menu_item_item);
    }

    // Set response code - 200 OK
    http_response_code(200);

    // Show menu items data in json format
    echo json_encode($menu_items_arr);
}
else{
    // Set response code - 404 Not found
    http_response_code(404);

    // Tell the user no menu items found
    echo json_encode(
        array("message" => "No menu items found.")
    );
}
?>