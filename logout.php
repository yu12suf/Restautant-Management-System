<?php
session_start();

// Clear session array
$_SESSION = [];

// Delete session cookie if exists
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}

// Destroy session
session_destroy();

// Optionally call API logout (not required for server-side logout)
// You can uncomment to log a JSON message if desired
// header('Location: api/auth/logout.php');

// Redirect to home page
header('Location: index.php');
exit;
?>