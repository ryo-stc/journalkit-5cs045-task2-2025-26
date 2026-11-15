<?php
function require_login() {
    global $config;

    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . $config['base_path'] . '/login.php');
        exit;
    }
}