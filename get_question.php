<?php
session_start();
header('Content-Type: application/json');
include './includes/db_connection.php';
include './includes/ip_code.php';

$userId = $_SESSION['user_id'];
if (!$_SESSION['attempt_increased']) {
    $Query = "UPDATE exam SET no_of_attempts = no_of_attempts + 1, marks = 0 WHERE user_id = $userId";
    mysqli_query($link, $Query);
    $_SESSION['attempt_increased'] = true;
}

if (!isset($_SESSION['shown_questions'])) {
    $_SESSION['shown_questions'] = [];
}

if (count($_SESSION['shown_questions']) >= 5) {
    $_SESSION['shown_questions'] = [];
    echo json_encode(['done' => true]);
    exit;
}

$query = "SELECT Q_id FROM qa";
$result = mysqli_query($link, $query);
$all_ids = [];

while ($row = mysqli_fetch_assoc($result)) {
    $all_ids[] = $row['Q_id'];
}

$remaining_ids = array_diff($all_ids, $_SESSION['shown_questions']);

if (empty($remaining_ids)) {
    echo json_encode(['done' => true]);
    exit;
}

$random_id = $remaining_ids[array_rand($remaining_ids)];
$_SESSION['question_id'] = $random_id;
$_SESSION['shown_questions'][] = $random_id;

$query = "SELECT * FROM qa WHERE Q_id = $random_id";
$result = mysqli_query($link, $query);
$data = [];

if (mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
}
echo json_encode($data);
?>