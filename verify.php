<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include './includes/db_connection.php';
    
    $email = $_POST['email'] ?? '';
    $pass = $_POST['password'] ?? '';

    $query = "SELECT * FROM user_verify WHERE email = '$email'";
    $result = mysqli_query($link, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if($pass === $row['password'])
        {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['name'] = $row['name'];
            header("Location: home.php");
            exit;
        } else {
            $_SESSION['login_error'] = "Invalid email or password. Please try again.";
            header("Location: index.php");
            exit;
        }
    }
    else {
        $_SESSION['login_error'] = "Invalid email or password. Please try again.";
        header("Location: index.php");
        exit;
    }
}


?>