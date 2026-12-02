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

    $website = '';
    if (isset($_POST['website']) && is_string($_POST['website'])) {
        $website = $_POST['website'];
    }
    
    $csrf = '';
    if (isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])) {
        $csrf = $_POST['csrf_token'];
    }

    if (!csrf_valid($csrf)) {
        $error = "Your form expired. Please try again.";
    } elseif ($website !== '') {
        $error = "Invalid username or password.";
    } else {
        $captcha = '';
        if (isset($_POST['captcha']) && is_string($_POST['captcha'])) {
            $captcha = trim($_POST['captcha']);
            if (!isset($_SESSION['captcha_answer']) || $captcha !== (string)$_SESSION['captcha_answer']) {
                $error = "Incorrect answer to the maths question.";
            } else {
                $username = trim($username);

                $user = get_user_by_username($username);

                if ($user && password_verify($password, $user['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['role'] = $user['role'];
                    header('Location: index.php');
                    exit;
                } else {
                    $error = "Invalid username or password.";
                }
            }
        }
    }
}
$a = random_int(1, 9);
$b = random_int(1, 9);
$_SESSION['captcha_answer'] = $a + $b;
$captcha_question = $a . ' + ' . $b;
render('login.html.twig', ['error' => $error, 'captcha_question' => $captcha_question, 'csrf_token' => csrf_token()]);