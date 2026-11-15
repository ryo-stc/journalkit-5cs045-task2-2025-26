<?php
require __DIR__ . '/../../src/bootstrap.php';
require_login();
$categories = get_categories();
$accounts = get_accounts();
render('admin/create.html.twig', ['categories' => $categories, 'accounts' => $accounts]);