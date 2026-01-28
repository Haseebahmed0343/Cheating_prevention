<?php
session_start();
unset($_SESSION['attempt_logged']) ;
unset($_SESSION['attempt_increased']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="./src/output.css" rel="stylesheet" />
</head>

<body class="bg-linear-to-br from-blue-100 via-purple-100 to-pink-100">
<?php
include './includes/navbar.php';
?>

    <div class="grid grid-cols-3 gap-6 p-6 min-h-screen items-center justify-center">
        <div class="bg-white rounded-lg shadow-lg p-6 flex flex-col items-center text-center">
            <img src="./assests/login_page.avif" alt="Exam Icon" class="w-40 h-40 mb-4" />
            <h2 class="text-xl font-bold text-gray-800 mb-2">Certification Portal</h2>
            <p class="text-gray-600 mb-4">Your Exam Details.</p>
            <a href="./result.php"
                class="bg-[rgb(36,29,69)] text-white font-bold py-3 px-6 rounded-full border hover:bg-white hover:text-[rgb(36,29,69)] transition duration-300">View Portal</a>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 flex flex-col items-center text-center">
            <img src="./assests/exam_pic.png" alt="Syllabus Icon" class="w-40 h-40 mb-4" />
            <h2 class="text-xl font-bold text-gray-800 mb-2">Exam Syllabus</h2>
            <p class="text-gray-600 mb-4">Sysllabus for Exam.</p>
            <a href="./syllabus.php"
                class="bg-[rgb(36,29,69)] text-white font-bold py-3 px-6 rounded-full border hover:bg-white hover:text-[rgb(36,29,69)] transition duration-300">View Syllabus</a>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 flex flex-col items-center text-center">
            <img src="./assests/exam_pic2.png" alt="Guidelines Icon" class="w-40 h-40 mb-4" />
            <h2 class="text-xl font-bold text-gray-800 mb-2">Exam Guidelines</h2>
            <p class="text-gray-600 mb-4">Understand the rules before you begin.</p>
            <a href="./rules.php"
                class="bg-[rgb(36,29,69)] text-white font-bold py-3 px-6 rounded-full border hover:bg-white hover:text-[rgb(36,29,69)] transition duration-300">Read Guidelines</a>
        </div>
    </div>

</body>

</html>