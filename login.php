<?php
require_once 'config.php';

// Key Question 3: Redirection based on login status
// If the user is already logged in (via session or cookie), redirect them to the dashboard
if (check_auth($users)) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = trim($_POST['user_id']);
    $password = $_POST['password'];
    $remember_me = isset($_POST['remember_me']);

    // Input Validation and Authentication Check
    if (array_key_exists($user_id, $users) && $users[$user_id]['password'] === $password) {
        
        // Key Question 1: Start Session and set session variables
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['logged_in'] = true;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['name'] = $users[$user_id]['name'];

        // Supplementary Problem: Remember-me checkbox with cookies
        if ($remember_me) {
            // Key Question 2: Set the cookie to expire in 7 days
            setcookie(COOKIE_NAME, $user_id, time() + COOKIE_EXPIRATION, "/");
        }

        // Redirect to the secure page
        header('Location: dashboard.php');
        exit;

    } else {
        $error = 'Invalid username or password. Try "student" / "pass123".';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Secure Web App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f4f8; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-8 bg-white rounded-xl shadow-2xl border-t-4 border-indigo-500">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Secure Login</h1>
        
        <?php if ($error): ?>
            <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" class="space-y-6">
            <div>
                <label for="user_id" class="block text-sm font-medium text-gray-700">Username</label>
                <input type="text" id="user_id" name="user_id" required
                       class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                       placeholder="student or admin">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password" required
                       class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                       placeholder="e.g., pass123 or adminpass">
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <!-- Supplementary Problem: Remember-me checkbox -->
                    <input id="remember_me" name="remember_me" type="checkbox"
                           class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    <label for="remember_me" class="ml-2 block text-sm text-gray-900">
                        Remember me (7 days)
                    </label>
                </div>
            </div>

            <button type="submit"
                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-md text-lg font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-300 transform hover:scale-[1.01]">
                Sign In
            </button>
        </form>
    </div>
</body>
</html>
