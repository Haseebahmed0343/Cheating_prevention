    <nav>
        <div class="flex justify-between items-center px-3 py-3">
            <h1 class="text-xl font-bold hover:-translate-y-1 transition duration-300 cursor-pointer">Welcome!
                <?= $_SESSION['name'] ?>
            </h1>
            <ul class="flex gap-10 font-bold text-lg">
                <li class="hover:-translate-y-1 transition duration-300 cursor-pointer">
                    <a href="./home.php">Home</a>
                </li>
                <li class="hover:-translate-y-1 transition duration-300 cursor-pointer">
                    <a href="./rules.php">Rules</a>
                </li>
                <li class="hover:-translate-y-1 transition duration-300 cursor-pointer">
                    <a href="./learning.php">Learning</a>
                </li>
                <li class="hover:-translate-y-1 transition duration-300 cursor-pointer">
                    <a href="./courses.php">Courses</a>
                </li>
            </ul>
            <a href="exam.php"
                class="bg-[rgb(36,29,69)] text-white font-bold py-3 px-6 rounded-full border hover:bg-white hover:text-[rgb(36,29,69)] transition duration-300">
                Start Exam
            </a>
        </div>
    </nav>