<?php
// Include database and model files
include_once 'config/database.php';
include_once 'models/Restaurant.php';
include_once 'models/MenuCategory.php';
include_once 'models/MenuItem.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Initialize objects
$restaurant = new Restaurant($db);
$menuCategory = new MenuCategory($db);
$menuItem = new MenuItem($db);

// Ethiopian restaurants data
$ethiopianRestaurants = [
    [
        'name' => 'Addis Ababa Restaurant',
        'description' => 'Authentic Ethiopian cuisine featuring traditional injera and diverse wots (stews)',
        'address' => 'Bole Road, Addis Ababa',
        'phone' => '+251-111-234567',
        'email' => 'info@addisababarestaurant.com',
        'opening_hours' => '10:00-22:00',
        'cuisine_type' => 'Ethiopian',
        'image_url' => 'ethiopian_restaurant1.jpg',
        'average_rating' => 4.7
    ],
    [
        'name' => 'Habesha Restaurant',
        'description' => 'Experience the rich flavors of Ethiopia with our family recipes passed down through generations',
        'address' => 'Meskel Square, Addis Ababa',
        'phone' => '+251-111-876543',
        'email' => 'contact@habesharestaurant.com',
        'opening_hours' => '11:00-23:00',
        'cuisine_type' => 'Ethiopian',
        'image_url' => 'ethiopian_restaurant2.jpg',
        'average_rating' => 4.5
    ],
    [
        'name' => 'Yod Abyssinia',
        'description' => 'Traditional Ethiopian dining with cultural performances and authentic atmosphere',
        'address' => 'Bole Atlas, Addis Ababa',
        'phone' => '+251-116-612345',
        'email' => 'reservations@yodabyssinia.com',
        'opening_hours' => '12:00-23:00',
        'cuisine_type' => 'Ethiopian',
        'image_url' => 'ethiopian_restaurant3.jpg',
        'average_rating' => 4.8
    ],
    [
        'name' => 'Lucy Ethiopian Restaurant',
        'description' => 'Named after the famous archaeological discovery, serving genuine Ethiopian delicacies',
        'address' => 'Kazanchis, Addis Ababa',
        'phone' => '+251-115-543210',
        'email' => 'hello@lucyrestaurant.com',
        'opening_hours' => '11:00-22:00',
        'cuisine_type' => 'Ethiopian',
        'image_url' => 'ethiopian_restaurant4.jpg',
        'average_rating' => 4.6
    ],
    [
        'name' => 'Kategna Restaurant',
        'description' => 'Modern take on classic Ethiopian dishes with a contemporary dining atmosphere',
        'address' => 'Bole Medhanialem, Addis Ababa',
        'phone' => '+251-112-987654',
        'email' => 'info@kategnarestaurant.com',
        'opening_hours' => '10:30-22:30',
        'cuisine_type' => 'Ethiopian',
        'image_url' => 'ethiopian_restaurant5.jpg',
        'average_rating' => 4.4
    ]
];

// Menu categories for each restaurant
$menuCategories = [
    'Main Dishes', 'Vegetarian Dishes', 'Beverages'
];

// Menu items for Ethiopian restaurants
$menuItems = [
    'Main Dishes' => [
        ['name' => 'Doro Wat', 'description' => 'Spicy chicken stew served with injera bread', 'price' => 12.99, 'image_url' => 'doro_wat.jpg'],
        ['name' => 'Tibs', 'description' => 'Sautéed meat chunks with vegetables and berbere spice', 'price' => 14.99, 'image_url' => 'tibs.jpg'],
        ['name' => 'Kitfo', 'description' => 'Minced raw beef seasoned with mitmita and niter kibbeh', 'price' => 15.99, 'image_url' => 'kitfo.jpg']
    ],
    'Vegetarian Dishes' => [
        ['name' => 'Misir Wat', 'description' => 'Spiced red lentil stew', 'price' => 10.99, 'image_url' => 'misir_wat.jpg'],
        ['name' => 'Shiro', 'description' => 'Spiced chickpea stew', 'price' => 11.99, 'image_url' => 'shiro.jpg'],
        ['name' => 'Beyaynetu', 'description' => 'Colorful vegetarian platter with various dishes', 'price' => 13.99, 'image_url' => 'beyaynetu.jpg']
    ],
    'Beverages' => [
        ['name' => 'Ethiopian Coffee', 'description' => 'Traditional coffee ceremony experience', 'price' => 4.99, 'image_url' => 'ethiopian_coffee.jpg'],
        ['name' => 'Tej', 'description' => 'Ethiopian honey wine', 'price' => 6.99, 'image_url' => 'tej.jpg'],
        ['name' => 'Spris', 'description' => 'Layered fruit juice drink', 'price' => 5.99, 'image_url' => 'spris.jpg']
    ]
];

// Add restaurants
$restaurantIds = [];
foreach ($ethiopianRestaurants as $restaurantData) {
    // Check if restaurant already exists
    $stmt = $db->prepare("SELECT restaurant_id FROM restaurants WHERE name = ?");
    $stmt->execute([$restaurantData['name']]);
    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $restaurantIds[$restaurantData['name']] = $row['restaurant_id'];
        echo "Restaurant '{$restaurantData['name']}' already exists.<br>";
        continue;
    }
    
    // Set restaurant properties
    $restaurant->name = $restaurantData['name'];
    $restaurant->description = $restaurantData['description'];
    $restaurant->address = $restaurantData['address'];
    $restaurant->phone = $restaurantData['phone'];
    $restaurant->email = $restaurantData['email'];
    $restaurant->opening_hours = $restaurantData['opening_hours'];
    $restaurant->cuisine_type = $restaurantData['cuisine_type'];
    $restaurant->image_url = $restaurantData['image_url'];
    $restaurant->average_rating = $restaurantData['average_rating'];
    
    // Create restaurant
    if ($restaurant->create()) {
        $restaurantIds[$restaurantData['name']] = $db->lastInsertId();
        echo "Restaurant '{$restaurantData['name']}' created successfully.<br>";
    } else {
        echo "Error creating restaurant '{$restaurantData['name']}'.<br>";
    }
}

// Add menu categories and items for each restaurant
foreach ($restaurantIds as $restaurantName => $restaurantId) {
    $categoryIds = [];
    
    // Add menu categories
    foreach ($menuCategories as $categoryName) {
        // Check if category already exists
        $stmt = $db->prepare("SELECT category_id FROM menu_categories WHERE restaurant_id = ? AND name = ?");
        $stmt->execute([$restaurantId, $categoryName]);
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $categoryIds[$categoryName] = $row['category_id'];
            echo "Category '$categoryName' already exists for restaurant '$restaurantName'.<br>";
            continue;
        }
        
        // Set category properties
        $menuCategory->restaurant_id = $restaurantId;
        $menuCategory->name = $categoryName;
        
        // Create category
        if ($menuCategory->create()) {
            $categoryIds[$categoryName] = $db->lastInsertId();
            echo "Category '$categoryName' created for restaurant '$restaurantName'.<br>";
        } else {
            echo "Error creating category '$categoryName' for restaurant '$restaurantName'.<br>";
        }
    }
    
    // Add menu items for each category
    foreach ($categoryIds as $categoryName => $categoryId) {
        if (!isset($menuItems[$categoryName])) continue;
        
        foreach ($menuItems[$categoryName] as $itemData) {
            // Check if item already exists
            $stmt = $db->prepare("SELECT item_id FROM menu_items WHERE category_id = ? AND name = ?");
            $stmt->execute([$categoryId, $itemData['name']]);
            if ($stmt->rowCount() > 0) {
                echo "Menu item '{$itemData['name']}' already exists for category '$categoryName'.<br>";
                continue;
            }
            
            // Set menu item properties
            $menuItem->category_id = $categoryId;
            $menuItem->name = $itemData['name'];
            $menuItem->description = $itemData['description'];
            $menuItem->price = $itemData['price'];
            $menuItem->image_url = $itemData['image_url'];
            $menuItem->is_available = 1;
            
            // Create menu item
            if ($menuItem->create()) {
                echo "Menu item '{$itemData['name']}' created for category '$categoryName'.<br>";
            } else {
                echo "Error creating menu item '{$itemData['name']}' for category '$categoryName'.<br>";
            }
        }
    }
}

echo "<br>All Ethiopian restaurants and menu items have been added successfully!";
?>