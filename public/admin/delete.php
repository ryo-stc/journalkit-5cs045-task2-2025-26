<?php
require __DIR__ . '/../../src/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['transaction_type_id'])
    && is_string($_POST['transaction_type_id'])
    && ctype_digit($_POST['transaction_type_id'])) {
    delete_transaction_type((int)$_POST['transaction_type_id']);
}

header('Location: ' . $config['base_path'] . '/admin/index.php');
exit;