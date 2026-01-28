<?php
session_start()
    ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syllabus</title>
    <link href="./src/output.css" rel="stylesheet" />
</head>

<body class="bg-linear-to-br from-blue-100 via-purple-100 to-pink-100">
    <?php
    include './includes/navbar.php';
    ?>
    <div class="grid grid-cols-3 gap-2 text-gray-800">
        <div class="bg-white m-5 rounded-xl shadow-xl mt-2 p-3">
            <h1 class="text-2xl text-center font-bold">PHP</h1>
            <p class="text-gray-800 font-bold text-lg mt-5">Important Points</p>
            <ul class="list-disc list-inside space-y-2 mt-2">
                <li>Variables, data types, and operators.</li>
                <li>Control structures (if, switch, loops).</li>
                <li>Functions (built‑in & user‑defined).</li>
                <li>Form handling ($_GET, $_POST).</li>
                <li>Sessions & cookies.</li>
                <li>Database connectivity (MySQLi / PDO).</li>
                <li>Error handling & debugging.</li>
                <li>File handling.</li>
                <li>Basic security practices.</li>
            </ul>
            <div class="my-5 text-center">
                <a href="#"
                    class="bg-[rgb(36,29,69)] text-white font-bold py-3 px-6 rounded-full border hover:bg-white hover:text-[rgb(36,29,69)] transition duration-300">Learn
                    More</a>
            </div>
        </div>

        <div class="bg-white m-5 rounded-xl shadow-xl mt-2 p-3">
            <h1 class="text-2xl text-center font-bold">Html , CSS, javascript</h1>
            <p class="text-gray-800 font-bold text-lg mt-5">HTML & CSS</p>
            <ul class="list-disc list-inside space-y-1 mt-2">
                <li>Semantic tags (header, section, footer).</li>
                <li>Forms & input types.</li>
                <li>Tables & lists.</li>
                <li>Flexbox & Grid layout.</li>
                <li>Responsive design (media queries).</li>
                <li>Transitions & animations.</li>
            </ul>

            <p class="text-gray-800 font-bold text-lg mt-2">Javascript</p>
            <ul class="list-disc list-inside space-y-1 mt-2">
                <li>Fetch API & AJAX basics.</li>
                <li>Events (onClick, addEventListener).</li>
                <li>Functions & arrow functions.</li>
            </ul>
            <div class="my-5 text-center">
                <a href="#"
                    class="bg-[rgb(36,29,69)] text-white font-bold py-3 px-6 rounded-full border hover:bg-white hover:text-[rgb(36,29,69)] transition duration-300">Learn
                    More</a>
            </div>
        </div>

        <div class="bg-white m-5 rounded-xl shadow-xl mt-2 p-3">
            <h1 class="text-2xl text-center font-bold">React, NextJS</h1>
            <p class="text-gray-800 font-bold text-lg mt-5">React</p>
            <ul class="list-disc list-inside space-y-1 mt-2">
                <li>Components (functional & class).</li>
                <li>Props & state management.</li>
                <li>Hooks (useState, useEffect).</li>
                <li>Event handling.</li>
                <li>Conditional rendering.</li>
            </ul>
            <p class="text-gray-800 font-bold text-lg mt-2">NextJS</p>
            <ul class="list-disc list-inside space-y-1 mt-2">
                <li>Pages & routing (pages/, dynamic routes).</li>
                <li>API routes (pages/api/).</li>
                <li>Data fetching.</li>
                <li>Image optimization (next/image).</li>
            </ul>
            <div class="my-5 text-center">
                <a href="#"
                    class="bg-[rgb(36,29,69)] text-white font-bold py-3 px-6 rounded-full border hover:bg-white hover:text-[rgb(36,29,69)] transition duration-300">Learn
                    More</a>
            </div>
        </div>
    </div>
</body>

</html>