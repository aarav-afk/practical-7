<?php
require_once 'config.php';

// Key Question 3: Check authentication status and redirect if needed
if (!check_auth($users)) {
    // If not logged in (via session or cookie), send them back to login
    header('Location: login.php');
    exit;
}

// User is authenticated, retrieve details from session
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Secure Area</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #e2e8f0; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="w-full max-w-2xl p-8 bg-white rounded-xl shadow-2xl border-t-4 border-emerald-500 text-center">
        
        <svg class="mx-auto h-16 w-16 text-emerald-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944v0A13.978 13.978 0 001.218 8.083L2.944 12 1.218 15.917A13.978 13.978 0 0012 21.056v0c1.394 0 2.76-.236 4.075-.688l-1.353-2.348A11.955 11.955 0 0112 19.056v0a11.955 11.955 0 01-5.618-4.016L6.944 12 5.618 8.083A11.955 11.955 0 0112 4.944v0z"></path></svg>

        <h1 class="text-4xl font-extrabold text-gray-800 mb-2">Welcome, <?php echo htmlspecialchars($user_name); ?>!</h1>
        <p class="text-xl text-gray-600 mb-6">This is your secure dashboard.</p>
        
        <div class="mt-8 p-6 bg-gray-50 rounded-lg border border-gray-200 text-left">
            <p class="text-lg font-semibold text-gray-700">Session Status:</p>
            <ul class="list-disc list-inside mt-2 text-gray-600">
                <li><strong class="font-medium">User ID:</strong> <?php echo htmlspecialchars($user_id); ?></li>
                <li><strong class="font-medium">Session Active:</strong> Yes</li>
                <li><strong class="font-medium">Authentication Method:</strong> <?php echo isset($_COOKIE[COOKIE_NAME]) ? 'Session (extended by Cookie)' : 'Session Only'; ?></li>
            </ul>
        </div>

        <a href="logout.php"
           class="mt-8 inline-block py-3 px-6 text-md font-medium text-white bg-red-500 rounded-lg shadow-md hover:bg-red-600 transition duration-200 transform hover:scale-[1.02]">
            Logout (Terminate Session & Clear Cookie)
        </a>
    </div>
</body>
</html>
