<?php
require __DIR__ . '/../../src/bootstrap.php';
require_login();

$errors = [];

$categories = get_categories();

$old = ['title' => '', 'slug' => '', 'summary' => '', 'applies_when' => '', 'does_not_apply_when' => '', 'category_id' => '', 'status' => 'draft', 'vat_applicable' => 0];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = '';
    if (isset($_POST['title']) && is_string($_POST['title'])) {
        $title = trim($_POST['title']);
    }

    $slug = '';
    if (isset($_POST['slug']) && is_string($_POST['slug'])) {
        $slug = trim($_POST['slug']);
    }

    $summary = '';
    if (isset($_POST['summary']) && is_string($_POST['summary'])) {
        $summary = trim($_POST['summary']);
    }

    $applies_when = '';
    if (isset($_POST['applies_when']) && is_string($_POST['applies_when'])) {
        $applies_when = trim($_POST['applies_when']);
    }

    $does_not_apply_when = '';
    if (isset($_POST['does_not_apply_when']) && is_string($_POST['does_not_apply_when'])) {
        $does_not_apply_when = trim($_POST['does_not_apply_when']);
    }

    $category_id = '';
    if (isset($_POST['category_id']) && is_string($_POST['category_id'])) {
        $category_id = $_POST['category_id'];
    }

    $status = '';
    if (isset($_POST['status']) && is_string($_POST['status'])) {
        $status = $_POST['status'];
    }

    $vat_applicable = isset($_POST['vat_applicable']) ? 1 : 0;

    $old = ['title' => $title, 'slug' => $slug, 'summary' => $summary, 'applies_when' => $applies_when, 'does_not_apply_when' => $does_not_apply_when, 'category_id' => $category_id, 'status' => $status, 'vat_applicable' => $vat_applicable];

    if (!in_array((int)$category_id, array_column($categories, 'category_id'), true)) {
        $errors[] = 'Please choose a category from the list.';
    }

    if (!in_array($status, ['draft', 'reviewed'], true)) {
        $errors[] = 'Please select a status.';
    }

    if ($title === '') {
        $errors[] = 'Title is required.';
    }
    if (!preg_match('/^[a-z0-9-]{1,80}$/', $slug)) {
        $errors[] = 'Slug must use lowercase letters, numbers and hyphens only (1 to 80 characters).';
    }

    if (mb_strlen($title) > 150) {
        $errors[] = 'Title must be 150 characters or fewer.';
    }
    if ($summary === '') {
        $errors[] = 'Summary is required.';
    }
    if (mb_strlen($summary) > 1000) {
        $errors[] = 'Summary must be 1000 characters or fewer.';
    }
    if (mb_strlen($applies_when) > 2000) {
        $errors[] = 'Texts in "Applies when" must be 2000 characters or fewer.';
    }
    if (mb_strlen($does_not_apply_when) > 2000) {
        $errors[] = 'Texts in "Does not apply when" must be 2000 characters or fewer.';
    }
}

$accounts = get_accounts();
render('admin/create.html.twig', ['categories' => $categories, 'accounts' => $accounts, 'errors' => $errors, 'old' => $old]);