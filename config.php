<?php
// Define the mock user database for authentication
$users = [
    'student' => [
        'password' => 'pass123', // In a real app, this MUST be a hashed password!
        'name' => 'John Student'
    ],
    'admin' => [
        'password' => 'adminpass',
        'name' => 'Jane Admin'
    ]
];

// Define constants for the "Remember Me" cookie
const COOKIE_NAME = 'remember_auth';
// Cookie will last for 7 days (60 seconds * 60 minutes * 24 hours * 7 days)
const COOKIE_EXPIRATION = 60 * 60 * 24 * 7; 

/**
 * Checks if the user is currently authenticated via session or a valid cookie.
 * * @param array $users The mock user database.
 * @return bool True if logged in, false otherwise.
 */
function check_auth($users) {
    // Key Question 1: Ensure session is started before accessing session variables
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Check 1: Is the user authenticated in the current session?
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
        return true;
    }

    // Check 2: Is the "Remember Me" cookie set? (Key Question 2: Cookie Management)
    if (isset($_COOKIE[COOKIE_NAME])) {
        $cookie_value = $_COOKIE[COOKIE_NAME];
        
        // In a real application, you would validate this token against a database.
        // For this demo, we check if the cookie value matches one of our usernames.
        if (array_key_exists($cookie_value, $users)) {
            // Re-authenticate the user based on the cookie
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $cookie_value;
            $_SESSION['name'] = $users[$cookie_value]['name'];
            return true;
        }
    }
    
    return false;
}
?>
