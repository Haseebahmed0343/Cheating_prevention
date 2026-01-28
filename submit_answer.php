<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include './includes/db_connection.php';
    include './includes/ip_code.php';

    $userId = $_SESSION['user_id'];
    $ip_query = "SELECT ip_address FROM exam WHERE user_id = $userId";
    $ip_result = mysqli_query($link, $ip_query);
    $current_ip = getClientIP();
    if (mysqli_num_rows($ip_result) === 1) {
        $ip_row = mysqli_fetch_assoc($ip_result);
        if ($ip_row['ip_address'] !== $current_ip) {
            echo json_encode(['status' => 'error', 'message' => 'IP address mismatch. Cheating suspected.']);
            exit;
        }
    }

    $answer = $_POST['answer'] ?? '';
    $query = "SELECT answer FROM qa WHERE Q_id = " . $_SESSION['question_id'];
    $result = mysqli_query($link, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if ($answer === $row['answer']) {
            $query = "UPDATE exam SET marks = marks + 1 WHERE user_id = $userId";
            mysqli_query($link, $query);
        }
        echo json_encode(['status' => 'ok']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Question not found']);
    }
}
?>