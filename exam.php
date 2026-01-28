<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Exam</title>
  <link href="./src/output.css" rel="stylesheet" />
</head>

<body>
  <?php
  session_start();
  include './includes/db_connection.php';
  include'./includes/ip_code.php';
  $userId = $_SESSION['user_id'];

    if (!isset($_SESSION['attempt_logged'])) {
        $query = "SELECT * FROM exam WHERE user_id = $userId";
        $result = mysqli_query($link, $query);

        if (mysqli_num_rows($result) === 0) {
            $user_ip = getClientIP();
            $Query = "INSERT INTO exam (user_id, marks, no_of_attempts, ip_address) VALUES ('$userId', 0, 0,'$user_ip')";
            mysqli_query($link, $Query);
        } else {
            $user_ip = getClientIP();
            $iplog_query = "UPDATE exam SET ip_address = '$user_ip' WHERE user_id = $userId";
            mysqli_query($link, $iplog_query);
        }
        $_SESSION['attempt_logged'] = true;
        $_SESSION['attempt_increased'] = false;
    }
  $_SESSION['shown_questions'] = [];
  $userId = $_SESSION['user_id'];
  $query = "SELECT no_of_attempts FROM exam WHERE user_id = $userId";
  $result = mysqli_query($link, $query);
  $row = mysqli_fetch_assoc($result);
  $attempts = $row["no_of_attempts"];
  if ($attempts < 3 ) {
    echo '<div class="min-h-screen bg-linear-to-br from-blue-100 via-purple-100 to-pink-100 flex items-center justify-center">
    <div class="bg-white shadow-2xl rounded-xl p-8 w-1/2">
     <h2 class="text-3xl font-bold justify-end">Time: <span id="timer"></span></h2>
      <div id="ques" class="flex gap-2 justify-center">
        <img src="./assests/question.png" alt="question" class="w-10 h-10 mb-4" />
        <h2 id="q_number" class="text-3xl font-extrabold text-gray-800 mb-6 text-center"></h2>
      </div>

      <div id="question" class="text-lg text-gray-800 font-medium mb-6 text-center"></div>
      <form class="space-y-4" method="POST" action="submit_answer.php" id="exam-form">
        <div id="form-content" class="space-y-4"></div>
      </form>
      <div class="flex flex-col justify-center gap-3" id="fullscreen_button">
      <div class="mt-6 text-center">
        <a onclick="enterFullscreen()"
          class="w-auto bg-white text-[rgb(36,29,69)] font-bold py-3 px-6 rounded-full border hover:bg-[rgb(36,29,69)] hover:text-white hover:-translate-y-1 transition duration-300">
          Please Enter Fullscreen Mode to Start the Exam
        </a>
        </div>
         <div class="mt-6 text-center">
            <a href="home.php"
                class="w-auto bg-white text-[rgb(36,29,69)] font-bold py-3 px-6 rounded-full border hover:bg-[rgb(36,29,69)] hover:text-white hover:-translate-y-1 transition duration-300">
                    Return Home
            </a>
          </div>
      </div>
      </form>
    </div>
  </div>';
  } else if ($attempts >= 3) {
    echo '<div class="min-h-screen bg-linear-to-br from-blue-100 via-purple-100 to-pink-100 flex items-center justify-center">
        <div class="bg-white shadow-2xl rounded-xl p-8 w-1/2">
            <div class="flex gap-2 justify-center">
                <img src="./assests/x-button.png" alt="cross" class="w-10 h-10 mb-4" />
                <h2 class="text-xl font-extrabold text-gray-800 mb-6 text-center">You dont have attempts left</h2>
            </div>
            <div class="flex justify-center text-gray-700">
                <span class="font-medium">Attempts: &nbsp</span>
                <span class="font-bold text-blue-600">'. $attempts . '/ 3 </span>
            </div>

            <div class="mt-6 text-center">
                <a href="home.php"
                    class="w-auto bg-white text-[rgb(36,29,69)] font-bold py-3 px-6 rounded-full border hover:bg-[rgb(36,29,69)] hover:text-white hover:-translate-y-1 transition duration-300">
                    Return Home
                </a>
            </div>
        </div>
    </div>';
  }
  ?>
  <script src="exam_monitoring.js"></script>
  <script src="./exam_data.js"></script>
</body>

</html>