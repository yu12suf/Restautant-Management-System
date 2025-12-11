<?php
// Headers
header("Content-Type: application/json; charset=UTF-8");

// Start session for authentication on booking endpoints
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Function to make API calls to other services
function callExternalApi($url, $method = 'GET', $data = null)
{
    $curl = curl_init();

    // Set curl options
    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => $method,
    ));

    // Add data for POST requests
    if ($method == 'POST' && $data) {
        // If data is an array, cURL will send it as multipart/form-data
        // which is what the JS FormData object does.
        // If you need to send JSON, the calling code should json_encode it first.
        // Based on tourist.php, you are receiving form data.
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
    }

    // Execute the request
    $response = curl_exec($curl);
    $err = curl_error($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($err) {
        return array(
            'success' => false,
            'message' => "cURL Error: " . $err,
            'http_code' => $httpCode
        );
    } else {
        return array(
            'success' => true,
            'data' => json_decode($response, true),
            'http_code' => $httpCode
        );
    }
}

// Get request parameters
$service = isset($_GET['service']) ? $_GET['service'] : '';

// Process based on requested service
switch ($service) {
    case 'tours':
        // Define all tour providers as per instructions (Groups 1, 5, 9)
        $tourApiUrls = [
            'group1' => "http://localhost/WebServices/group1/api/tours",
            'group5' => "http://localhost/WebServices/group5/api/tours",
            'group9' => "http://localhost/WebServices/group9/api/tours",
        ];

        $allTours = [];
        $errors = [];
        $successfulCalls = 0;

        foreach ($tourApiUrls as $group => $url) {
            $result = callExternalApi($url);

            if ($result['success'] && isset($result['data']['records']) && is_array($result['data']['records'])) {
                $successfulCalls++;
                // Add a 'provider' key to each record to identify its source
                foreach ($result['data']['records'] as $tour) {
                    $tour['provider'] = $group; // e.g., 'group1'
                    $allTours[] = $tour;
                }
            } else {
                // Collect errors from failed providers
                $errors[] = "Failed to fetch tours from $group: " . ($result['message'] ?? 'Unknown error');
            }
        }

        // Return the result
        http_response_code($successfulCalls > 0 ? 200 : 503); // 503 Service Unavailable if all fail
        echo json_encode([
            'records' => $allTours,
            'errors' => $errors // Optionally return errors for debugging
        ]);
        break;

    case 'hotels':
        // Define all hotel providers as per instructions (Groups 2, 4)
        $hotelApiUrls = [
            'group2' => "http://localhost/WebServices/group2/api/hotels",
            'group4' => "http://localhost/WebServices/group4/api/hotels", // As per instruction
        ];

        $allHotels = [];
        $errors = [];
        $successfulCalls = 0;

        foreach ($hotelApiUrls as $group => $url) {
            $result = callExternalApi($url);

            if ($result['success'] && isset($result['data']['records']) && is_array($result['data']['records'])) {
                $successfulCalls++;
                foreach ($result['data']['records'] as $hotel) {
                    $hotel['provider'] = $group;
                    $allHotels[] = $hotel;
                }
            } else {
                $errors[] = "Failed to fetch hotels from $group: " . ($result['message'] ?? 'Unknown error');
            }
        }

        // Return the result
        http_response_code($successfulCalls > 0 ? 200 : 503);
        echo json_encode([
            'records' => $allHotels,
            'errors' => $errors
        ]);
        break;

    case 'taxis':
        // Define all taxi providers as per instructions (Groups 4, 8)
        $taxiApiUrls = [
            'group4' => "http://localhost/WebServices/group4/api/taxis",
            'group8' => "http://localhost/WebServices/group8/api/taxis",
        ];

        $allTaxis = [];
        $errors = [];
        $successfulCalls = 0;

        foreach ($taxiApiUrls as $group => $url) {
            $result = callExternalApi($url);

            if ($result['success'] && isset($result['data']['records']) && is_array($result['data']['records'])) {
                $successfulCalls++;
                foreach ($result['data']['records'] as $taxi) {
                    $taxi['provider'] = $group;
                    $allTaxis[] = $taxi;
                }
            } else {
                $errors[] = "Failed to fetch taxis from $group: " . ($result['message'] ?? 'Unknown error');
            }
        }

        // Return the result
        http_response_code($successfulCalls > 0 ? 200 : 503);
        echo json_encode([
            'records' => $allTaxis,
            'errors' => $errors
        ]);
        break;

    case 'book_tour':
        // Require authentication and use session user_id
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(array('message' => 'Authentication required.'));
            break;
        }
        // Check if required parameters are provided
        if (isset($_POST['tour_id']) && isset($_POST['date'])) {
            $provider = $_POST['provider'] ?? 'group1'; // Default to group1 if not specified
            // Data is passed directly from $_POST
            $bookingData = array(
                'user_id' => $_SESSION['user_id'],
                'tour_id' => $_POST['tour_id'],
                'date' => $_POST['date'],
                'participants' => isset($_POST['participants']) ? $_POST['participants'] : 1
            );

            // Call Tour Management API to book a tour
            $bookTourUrl = "http://localhost/WebServices/{$provider}/api/book_tour";
            $result = callExternalApi($bookTourUrl, 'POST', $bookingData);

            // Return the result
            http_response_code($result['http_code']);
            echo json_encode($result['data'] ?? array('message' => 'Error booking tour'));
        } else {
            // Return error for missing parameters
            http_response_code(400);
            echo json_encode(array('message' => 'Missing required parameters: tour_id, date'));
        }
        break;

    case 'book_hotel':
        // Require authentication and use session user_id
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(array('message' => 'Authentication required.'));
            break;
        }
        // Check if required parameters are provided
        if (isset($_POST['hotel_id']) && isset($_POST['check_in']) && isset($_POST['check_out'])) {
            $provider = $_POST['provider'] ?? 'group2'; // Default to group2 if not specified
            // Data is passed directly from $_POST
            $bookingData = array(
                'user_id' => $_SESSION['user_id'],
                'hotel_id' => $_POST['hotel_id'],
                'check_in' => $_POST['check_in'],
                'check_out' => $_POST['check_out'],
                'guests' => isset($_POST['guests']) ? $_POST['guests'] : 1,
                'room_type' => isset($_POST['room_type']) ? $_POST['room_type'] : 'standard'
            );

            // Call Hotel Management API to book a room
            $bookHotelUrl = "http://localhost/WebServices/{$provider}/api/book_room";
            $result = callExternalApi($bookHotelUrl, 'POST', $bookingData);

            // Return the result
            http_response_code($result['http_code']);
            echo json_encode($result['data'] ?? array('message' => 'Error booking hotel room'));
        } else {
            // Return error for missing parameters
            http_response_code(400);
            echo json_encode(array('message' => 'Missing required parameters: hotel_id, check_in, check_out'));
        }
        break;

    case 'book_taxi':
        // Require authentication and use session user_id
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(array('message' => 'Authentication required.'));
            break;
        }
        // Check if required parameters are provided
        if (isset($_POST['pickup_location']) && isset($_POST['destination']) && isset($_POST['pickup_time'])) {
            $provider = $_POST['provider'] ?? 'group4'; // Default to group4 if not specified
            // Data is passed directly from $_POST
            $bookingData = array(
                'user_id' => $_SESSION['user_id'],
                'pickup_location' => $_POST['pickup_location'],
                'destination' => $_POST['destination'],
                'pickup_time' => $_POST['pickup_time'],
                'passengers' => isset($_POST['passengers']) ? $_POST['passengers'] : 1
            );

            // Call Taxi Service API to book a taxi
            $bookTaxiUrl = "http://localhost/WebServices/{$provider}/api/book_taxi";
            $result = callExternalApi($bookTaxiUrl, 'POST', $bookingData);

            // Return the result
            http_response_code($result['http_code']);
            echo json_encode($result['data'] ?? array('message' => 'Error booking taxi'));
        } else {
            // Return error for missing parameters
            http_response_code(400);
            echo json_encode(array('message' => 'Missing required parameters: pickup_location, destination, pickup_time'));
        }
        break;

    case 'restaurants':
        // Define all restaurant providers as per instructions (Groups 3, 7)
        $restaurantApiUrls = [
            'group3' => "http://localhost/WebServices/api/services/provider.php?service=restaurants", // Self
            'group7' => "http://localhost/WebServices/group7/api/restaurants",
        ];

        $allRestaurants = [];
        $errors = [];
        $successfulCalls = 0;

        foreach ($restaurantApiUrls as $group => $url) {
            $result = callExternalApi($url);

            if ($result['success'] && isset($result['data']['records']) && is_array($result['data']['records'])) {
                $successfulCalls++;
                foreach ($result['data']['records'] as $restaurant) {
                    $restaurant['provider'] = $group;
                    $allRestaurants[] = $restaurant;
                }
            } else {
                $errors[] = "Failed to fetch restaurants from $group: " . ($result['message'] ?? 'Unknown error');
            }
        }

        http_response_code($successfulCalls > 0 ? 200 : 503);
        echo json_encode(['records' => $allRestaurants, 'errors' => $errors]);
        break;

    case 'book_restaurant':
        // This service is provided by Group 3 (self) and Group 7
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(array('message' => 'Authentication required.'));
            break;
        }

        // The request from tourist.php is now JSON
        $requestData = json_decode(file_get_contents("php://input"), true);

        if (isset($requestData['restaurant_id']) && isset($requestData['reservation_date']) && isset($requestData['reservation_time'])) {
            $provider = $requestData['provider'] ?? 'group3'; // Default to self

            // Ensure user_id from session is used for security
            $requestData['user_id'] = $_SESSION['user_id'];

            // Determine the correct API endpoint based on the provider
            if ($provider === 'group3') {
                $bookUrl = "http://localhost/WebServices/api/reservation/create.php"; // Your own API
            } else {
                $bookUrl = "http://localhost/WebServices/{$provider}/api/book_restaurant"; // Other group's API
            }

            // When calling our own create.php, it expects JSON, so we re-encode it.
            // The callExternalApi function needs to be told to send JSON.
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $bookUrl);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($requestData));
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            $responseData = json_decode($response, true);

            // Check the HTTP code and response content to determine success
            if ($httpCode >= 200 && $httpCode < 300 && isset($responseData['message']) && strpos(strtolower($responseData['message']), 'created') !== false) {
                // Success
                http_response_code($httpCode);
                echo json_encode($responseData);
            } else {
                // Failure
                http_response_code($httpCode >= 400 ? $httpCode : 500); // Ensure a client or server error status
                echo json_encode(['message' => $responseData['message'] ?? 'Failed to book table. The provider returned an error.']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Missing required parameters: restaurant_id, reservation_date, reservation_time']);
        }
        break;

    default:
        // Return error for unknown service
        http_response_code(400);
        echo json_encode(array(
            'message' => 'Unknown service or no service specified',
            'available_services' => array(
                'tours' => 'GET /api/services/consumer.php?service=tours',
                'hotels' => 'GET /api/services/consumer.php?service=hotels',
                'taxis' => 'GET /api/services/consumer.php?service=taxis',
                'book_tour' => 'POST /api/services/consumer.php?service=book_tour',
                'book_hotel' => 'POST /api/services/consumer.php?service=book_hotel',
                'book_taxi' => 'POST /api/services/consumer.php?service=book_taxi',
                'book_restaurant' => 'POST /api/services/consumer.php?service=book_restaurant'
            )
        ));
        break;
}
