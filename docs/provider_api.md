# Group 3 Provider API Documentation

This document outlines the provider endpoints available for inter-group consumption in the Tourism Management System.

## Base URL

Replace this with your actual base URL when deploying:
```
http://example-group3-server.com/WebServices
```

## Available Services

All provider services are accessible through the following endpoint:
```
/api/services/provider.php?service={service_name}&{parameters}
```

### 1. Restaurant Menu Service

Retrieves menu items for a specific restaurant.

**Endpoint:** `/api/services/provider.php?service=menu`

**Method:** GET

**Parameters:**
- `restaurant_id` (required): ID of the restaurant

**Example Request:**
```
GET /api/services/provider.php?service=menu&restaurant_id=1
```

**Response Format:**
```json
{
  "status": "success",
  "data": [
    {
      "category_name": "Appetizers",
      "items": [
        {
          "item_id": 1,
          "name": "Garlic Bread",
          "description": "Freshly baked bread with garlic butter",
          "price": "5.99",
          "image_url": "garlic_bread.jpg"
        },
        // More items...
      ]
    },
    // More categories...
  ]
}
```

**Error Response:**
```json
{
  "status": "error",
  "message": "Restaurant ID is required"
}
```

### 2. Restaurant Availability Service

Checks table availability for a restaurant at a specific date and time.

**Endpoint:** `/api/services/provider.php?service=availability`

**Method:** GET

**Parameters:**
- `restaurant_id` (required): ID of the restaurant
- `date` (required): Reservation date (YYYY-MM-DD)
- `time` (required): Reservation time (HH:MM:SS)
- `party_size` (required): Number of people

**Example Request:**
```
GET /api/services/provider.php?service=availability&restaurant_id=1&date=2023-12-25&time=19:00:00&party_size=4
```

**Response Format:**
```json
{
  "status": "success",
  "available": true,
  "message": "Tables available for 4 people on 2023-12-25 at 19:00:00"
}
```

**Error Response:**
```json
{
  "status": "error",
  "message": "Missing required parameters"
}
```

## Direct API Endpoints

In addition to the provider services, the following direct API endpoints are available:

### Restaurant Endpoints

#### Get All Restaurants

**Endpoint:** `/api/restaurant/read.php`

**Method:** GET

**Response Format:**
```json
{
  "records": [
    {
      "restaurant_id": "1",
      "name": "Italian Bistro",
      "description": "Authentic Italian cuisine",
      "address": "123 Main St",
      "phone": "555-1234",
      "email": "info@italianbistro.com",
      "opening_hours": "11:00-22:00",
      "cuisine_type": "Italian",
      "image_url": "italian_bistro.jpg"
    },
    // More restaurants...
  ]
}
```

#### Get Single Restaurant

**Endpoint:** `/api/restaurant/read_one.php?id={restaurant_id}`

**Method:** GET

**Parameters:**
- `id` (required): ID of the restaurant

**Response Format:**
```json
{
  "restaurant_id": "1",
  "name": "Italian Bistro",
  "description": "Authentic Italian cuisine",
  "address": "123 Main St",
  "phone": "555-1234",
  "email": "info@italianbistro.com",
  "opening_hours": "11:00-22:00",
  "cuisine_type": "Italian",
  "image_url": "italian_bistro.jpg"
}
```

### Reservation Endpoints

#### Create Reservation

**Endpoint:** `/api/reservation/create.php`

**Method:** POST

**Parameters (Form Data):**
- `user_id` (required): ID of the user making the reservation
- `restaurant_id` (required): ID of the restaurant
- `reservation_date` (required): Date of reservation (YYYY-MM-DD)
- `reservation_time` (required): Time of reservation (HH:MM:SS)
- `party_size` (required): Number of people
- `special_request` (optional): Any special requests

**Response Format:**
```json
{
  "message": "Reservation was created.",
  "reservation_id": "15"
}
```

#### Read Reservations

**Endpoint:** `/api/reservation/read.php`

**Method:** GET

**Parameters:**
- `reservation_id` (optional): Get specific reservation
- `user_id` (optional): Get reservations for a specific user
- `restaurant_id` (optional): Get reservations for a specific restaurant

**Response Format:**
```json
{
  "records": [
    {
      "reservation_id": "1",
      "user_id": "5",
      "restaurant_id": "2",
      "table_id": "3",
      "reservation_date": "2023-12-25",
      "reservation_time": "19:00:00",
      "party_size": "4",
      "status": "confirmed",
      "special_request": "Window seat preferred",
      "created_at": "2023-12-20 10:30:45"
    },
    // More reservations...
  ]
}
```

#### Update Reservation

**Endpoint:** `/api/reservation/update.php`

**Method:** PUT

**Parameters (JSON Body):**
```json
{
  "reservation_id": "1",
  "table_id": "4",
  "reservation_date": "2023-12-26",
  "reservation_time": "20:00:00",
  "party_size": "5",
  "status": "confirmed",
  "special_request": "Updated request"
}
```

**Response Format:**
```json
{
  "message": "Reservation was updated."
}
```

#### Cancel Reservation

**Endpoint:** `/api/reservation/cancel.php`

**Method:** POST

**Parameters (Form Data or JSON Body):**
- `reservation_id` (required): ID of the reservation to cancel

**Response Format:**
```json
{
  "message": "Reservation was cancelled."
}
```

#### Delete Reservation

**Endpoint:** `/api/reservation/delete.php?id={reservation_id}`

**Method:** DELETE

**Parameters:**
- `id` (required): ID of the reservation to delete

**Response Format:**
```json
{
  "message": "Reservation was deleted."
}
```

## Example Consumer Code

### JavaScript Example - Fetching Restaurant Menu

```javascript
// Example function to fetch a restaurant's menu
async function getRestaurantMenu(restaurantId) {
  try {
    const response = await fetch(`http://example-group3-server.com/WebServices/api/services/provider.php?service=menu&restaurant_id=${restaurantId}`);
    const data = await response.json();
    
    if (data.status === 'success') {
      // Process menu data
      console.log('Menu data:', data.data);
      return data.data;
    } else {
      console.error('Error:', data.message);
      return null;
    }
  } catch (error) {
    console.error('Failed to fetch menu:', error);
    return null;
  }
}

// Example usage
getRestaurantMenu(1).then(menuData => {
  if (menuData) {
    // Display menu items to user
    displayMenu(menuData);
  }
});
```

### PHP Example - Checking Restaurant Availability

```php
<?php
// Example function to check restaurant availability
function checkRestaurantAvailability($restaurantId, $date, $time, $partySize) {
    $url = "http://example-group3-server.com/WebServices/api/services/provider.php?service=availability" .
           "&restaurant_id=" . urlencode($restaurantId) .
           "&date=" . urlencode($date) .
           "&time=" . urlencode($time) .
           "&party_size=" . urlencode($partySize);
    
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    
    if ($data['status'] === 'success') {
        return [
            'available' => $data['available'],
            'message' => $data['message']
        ];
    } else {
        return [
            'available' => false,
            'message' => $data['message'] ?? 'Error checking availability'
        ];
    }
}

// Example usage
$availability = checkRestaurantAvailability(1, '2023-12-25', '19:00:00', 4);
if ($availability['available']) {
    echo "Table is available: " . $availability['message'];
} else {
    echo "Table is not available: " . $availability['message'];
}
?>
```

### PHP Example - Creating a Reservation

```php
<?php
// Example function to create a reservation
function createReservation($userId, $restaurantId, $date, $time, $partySize, $specialRequest = '') {
    $url = "http://example-group3-server.com/WebServices/api/reservation/create.php";
    
    $data = [
        'user_id' => $userId,
        'restaurant_id' => $restaurantId,
        'reservation_date' => $date,
        'reservation_time' => $time,
        'party_size' => $partySize,
        'special_request' => $specialRequest
    ];
    
    $options = [
        'http' => [
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => http_build_query($data)
        ]
    ];
    
    $context = stream_context_create($options);
    $response = file_get_contents($url, false, $context);
    $result = json_decode($response, true);
    
    return $result;
}

// Example usage
$result = createReservation(5, 2, '2023-12-25', '19:00:00', 4, 'Window seat preferred');
if (isset($result['message']) && $result['message'] === 'Reservation was created.') {
    echo "Reservation created successfully! Reservation ID: " . $result['reservation_id'];
} else {
    echo "Error creating reservation: " . ($result['message'] ?? 'Unknown error');
}
?>
```

## Notes for Integration

1. Replace the example base URL with the actual URL provided by Group 3.
2. All endpoints return JSON responses.
3. Error handling should check for both HTTP status codes and error messages in the response body.
4. Authentication may be required for certain endpoints - contact Group 3 for details.
5. For any issues or questions, please contact Group 3 team members.