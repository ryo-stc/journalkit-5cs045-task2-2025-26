<?php
require __DIR__ . '/../../src/bootstrap.php';
require_login();

// Reads the id from the URL, if it exists and is a digit, then it is used to get the type's data.
$type_id = null;
if (isset($_GET['id']) && is_string($_GET['id']) && ctype_digit($_GET['id'])) {
    $type_id = (int)$_GET['id'];
}

// Load the entry. A missing or unknown id returns 404 error.
if ($type_id === null) {
    $type = null;
} else {
    $type = get_type_by_id($type_id);
}
if ($type === null) {
    render_404();
    exit;
}
// Editors can only edit drafts.
if (!is_admin() && $type['status'] !== 'draft') {
    http_response_code(403);
    print "Access denied. You do not have permission to access this page.";
    exit;
}

$categories = get_categories();
$accounts = get_accounts();
$errors = [];
// The columns of the row have the same names as the form fields.
$old = $type;
// Start with 4 blank journal entry rows, and then fill them with the saved lines.
$old_lines = array_fill(0, 4, ['account' => '', 'side' => 'debit', 'amount' => '', 'condition' => '']);
$i = 0;
foreach (get_type_lines($type_id) as $line) {
    if ($i < 4) {
        $old_lines[$i] = ['account' => $line['account_id'], 'side' => $line['side'], 'amount' => $line['amount_description'], 'condition' => $line['condition_note']];
    }
    $i++;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = '';
    if (isset($_POST['title']) && is_string($_POST['title'])) {
        $title = trim($_POST['title']);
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
    // Editors can only save drafts.
    if (!is_admin()) {
        $status = 'draft';
    }

    $vat_applicable = isset($_POST['vat_applicable']) ? 1 : 0;

    $old = ['title' => $title, 'slug' => $type['slug'], 'summary' => $summary, 'applies_when' => $applies_when, 'does_not_apply_when' => $does_not_apply_when, 'category_id' => $category_id, 'status' => $status, 'vat_applicable' => $vat_applicable];

    if (!in_array((int)$category_id, array_column($categories, 'category_id'), true)) {
        $errors[] = 'Please choose a category from the list.';
    }

    if (!in_array($status, ['draft', 'reviewed'], true)) {
        $errors[] = 'Please select a status.';
    }

    if ($title === '') {
        $errors[] = 'Title is required.';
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

    $lines = [];
    $old_lines = [];
    for ($i = 0; $i < 4; $i++) {
        $account = '';
        if (isset($_POST['line_account'][$i]) && is_string($_POST['line_account'][$i])) {
            $account = trim($_POST['line_account'][$i]);
        }
        $side = '';
        if (isset($_POST['line_side'][$i]) && is_string($_POST['line_side'][$i])) {
            $side = trim($_POST['line_side'][$i]);
        }
        $amount = '';
        if (isset($_POST['line_amount'][$i]) && is_string($_POST['line_amount'][$i])) {
            $amount = trim($_POST['line_amount'][$i]);
        }
        $condition = '';
        if (isset($_POST['line_condition'][$i]) && is_string($_POST['line_condition'][$i])) {
            $condition = trim($_POST['line_condition'][$i]);
        }
        $old_lines[] = ['account' => $account, 'side' => $side, 'amount' => $amount, 'condition' => $condition];
        if ($account === '' && $amount === '' && $condition === '') {
            continue;
        }

        $row_number = $i + 1;
        if (!in_array((int)$account, array_column($accounts, 'account_id'), true)) {
            $errors[] = "Line {$row_number}: please choose an account.";
        }
        if (!in_array($side, ['debit', 'credit'], true)) {
            $errors[] = "Line {$row_number}: Please select Debit or Credit.";
        }
        if ($amount === '') {
            $errors[] = "Line {$row_number}: The amount description is required.";
        }
        if (mb_strlen($amount) > 120) {
            $errors[] = "Line {$row_number}: The amount description must be 120 characters or fewer.";
        }
        if (mb_strlen($condition) > 200) {
            $errors[] = "Line {$row_number}: The condition must be 200 characters or fewer.";
        }

        $lines[] = ['account' => $account, 'side' => $side, 'amount' => $amount, 'condition' => $condition];
    }

    if (count($lines) < 2) {
        $errors[] = 'Please fill at least 2 lines.';
    }

    $debits = 0;
    $credits = 0;
    foreach ($lines as $line) {
        if ($line['side'] === 'debit') {
            $debits++;
        }
        if ($line['side'] === 'credit') {
            $credits++;
        }
    }
    if ($debits === 0 || $credits === 0) {
        $errors[] = 'Please fill at least 1 debit and 1 credit.';
    }

    if (count($errors) === 0) {
        update_transaction_type($type_id, [
            'title' => $title,
            'summary' => $summary,
            'applies_when' => $applies_when,
            'does_not_apply_when' => $does_not_apply_when,
            'category_id' => $category_id,
            'status' => $status,
            'vat_applicable' => $vat_applicable,
        ], $lines);
        header('Location: ' . $config['base_path'] . '/admin/index.php');
        exit;
    }
}

render('admin/create.html.twig', [
    'categories' => $categories,
    'accounts' => $accounts,
    'errors' => $errors,
    'old' => $old,
    'old_lines' => $old_lines,
    'type_id' => $type_id,
]);