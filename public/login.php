<?php
require __DIR__ . '/../src/bootstrap.php';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = '';
    if (isset($_POST['username']) && is_string($_POST['username'])) {
        $username = $_POST['username'];
    }

    $password = '';
    if (isset($_POST['password']) && is_string($_POST['password'])) {
        $password = $_POST['password'];
    }

    $username = trim($username);

    $user = get_user_by_username($username);

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['user_id'];
        header('Location: index.php');
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
render('login.html.twig', ['error' => $error]);