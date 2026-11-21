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

$categories = get_categories();
$accounts = get_accounts();
$errors = [];
// The coloumns of the row have the same names as the form fields.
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

render('admin/create.html.twig', [
    'categories' => $categories,
    'accounts' => $accounts,
    'errors' => $errors,
    'old' => $old,
    'old_lines' => $old_lines,
    'type_id' => $type_id,
]);