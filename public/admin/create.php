<?php
require __DIR__ . '/../../src/bootstrap.php';
require_login();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = '';
    if (isset($_POST['title']) && is_string($_POST['title'])) {
        $title = trim($_POST['title']);
    }

    $slug = '';
    if (isset($_POST['slug']) && is_string($_POST['slug'])) {
        $slug = trim($_POST['slug']);
    }

    if ($title === '') {
        $errors[] = 'Title is required.';
    }
    if (!preg_match('/^[a-z0-9-]{1,80}$/', $slug)) {
        $errors[] = 'Slug must be a valid slug.';
    }
}

$categories = get_categories();
$accounts = get_accounts();
render('admin/create.html.twig', ['categories' => $categories, 'accounts' => $accounts, 'errors' => $errors]);