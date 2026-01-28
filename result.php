<?php
session_start();
unset($_SESSION['attempt_logged']);
include("./includes/db_connection.php");
$query = "
  SELECT user_verify.name, exam.marks, exam.no_of_attempts
  FROM user_verify
  LEFT JOIN exam ON user_verify.user_id = exam.user_id
  WHERE user_verify.user_id = '" . $_SESSION['user_id'] . "'
";
$result = mysqli_query($link, $query);
$row = mysqli_fetch_array($result);
$_SESSION['user_name'] = $row['name'];
$_SESSION['marks'] = $row['marks'] ?? 0;
$_SESSION['attempts_left'] = $row['no_of_attempts'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Result</title>
  <link rel="stylesheet" href="./src/output.css">
</head>

<body class="bg-linear-to-br from-blue-100 via-purple-100 to-pink-100">
  <?php
  include './includes/navbar.php';
  ?>

  <div class="max-w-md mx-auto mt-10 bg-white shadow-lg rounded-xl p-6 border border-gray-200">
    <div class="flex items-center gap-4 mb-4">
      <div>
        <h2 class="text-xl font-semibold text-gray-800">
          <?php echo htmlspecialchars($_SESSION['user_name']); ?>
        </h2>
        <p class="text-sm text-gray-500">Exam Summary</p>
      </div>
    </div>

    <div class="space-y-3">
      <div class="flex justify-between text-gray-700">
        <span class="font-medium">Marks Obtained:</span>
        <span class="font-bold text-blue-600">
          <?php echo $_SESSION['marks']; ?> / 5
        </span>
      </div>

      <div class="flex justify-between text-gray-700">
        <span class="font-medium">Attempts:</span>
        <span class="font-bold text-blue-600">
          <?php echo $_SESSION['attempts_left']; ?> / 3
        </span>
      </div>
    </div>
    <div class="mt-6 text-center">
      <a href="home.php"
        class="w-auto bg-white text-[rgb(36,29,69)] font-bold py-3 px-6 rounded-full border hover:bg-[rgb(36,29,69)] hover:text-white hover:-translate-y-1 transition duration-300">
        Return Home
      </a>
    </div>
  </div>

</body>

</html>