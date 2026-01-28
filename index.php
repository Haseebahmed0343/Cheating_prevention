<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link href="./src/output.css" rel="stylesheet" />
</head>

<body class="min-h-screen bg-linear-to-br from-blue-100 via-purple-100 to-pink-100 flex items-center justify-center">

    <div class="w-1/3 bg-white p-8 rounded-xl shadow-2xl">
        <div class="flex justify-center mb-6">
            <img src="./assests/login_page.avif" alt="Certificate"
                class="w-40 h-40 hover:scale-105 transition-transform duration-300" />
        </div>

        <h1 class="text-3xl font-bold text-center text-gray-800 mb-6">Welcome Back</h1>

        <form class="space-y-5" method="post" action="verify.php">
            <input type="email" id="email" name="email" required placeholder="Email Address"
                class="w-full px-4 py-3 border border-gray-300 rounded-md" />

            <input type="password" id="password" name="password" required placeholder="Password"
                class="w-full px-4 py-3 border border-gray-300 rounded-md" />

            <?php
            if (isset($_SESSION['login_error'])) {
                echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <strong class="font-bold">Error!</strong>
                <span>' . htmlspecialchars($_SESSION['login_error']) . '</span>
                </div>';
                unset($_SESSION['login_error']);
            }
            ?>

            <div class="flex items-center justify-between text-sm text-gray-600">
                <label class="flex items-center">
                    <input type="checkbox" class="mr-2" />
                    Remember me
                </label>
                <a href="#" class="text-blue-600 hover:underline">Forgot password?</a>
            </div>

            <button type="submit"
                class="w-full bg-linear-to-r from-blue-600 to-purple-600 text-white py-3 rounded-md hover:from-blue-700 hover:to-purple-700 transition-all duration-500 shadow-lg hover:shadow-xl">
                Sign in
            </button>
        </form>
    </div>

</body>

</html>