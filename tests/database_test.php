<?php
require __DIR__ . '/../src/database.php';

$a = db_connect();
$b = db_connect();

// DB-06: connection is reused
echo ($a === $b) ? "PASS same connection reused\n" : "FAIL\n";
echo "Server: " . mysqli_get_host_info($a) . "\n";

// DB-08 to DB-10: db_all
$rows = db_all("SELECT * FROM account_type");
echo (count($rows) === 5) ? "PASS db_all returns 5 account types\n" : "FAIL\n";

$rows = db_all("SELECT * FROM account WHERE name = ?", ['Revenue']);
echo (count($rows) === 1) ? "PASS db_all finds Revenue\n" : "FAIL\n";

$rows = db_all("SELECT * FROM account WHERE name = ?", ['No such account']);
echo ($rows === []) ? "PASS db_all returns empty list\n" : "FAIL\n";

// DB-11 to DB-14: db_one
$row = db_one("SELECT COUNT(*) AS n FROM account_type");
echo ($row['n'] === 5) ? "PASS db_one returns correct count\n" : "FAIL\n";

$row = db_one("SELECT * FROM account WHERE name = ?", ['Revenue']);
echo ($row['name'] === 'Revenue') ? "PASS db_one finds Revenue\n" : "FAIL\n";

$row = db_one("SELECT * FROM account WHERE name = ?", ['No such account']);
echo ($row === null) ? "PASS db_one returns null for no match\n" : "FAIL\n";

$row = db_one("SELECT * FROM account WHERE name = ?", ["' OR '1'='1"]);
echo ($row === null) ? "PASS db_one is safe from SQL injection\n" : "FAIL\n";

// DB-15 to DB-20: db_run
$result = db_run("DELETE FROM account WHERE name = ?", ['ZZ Test Account']);
echo ($result === 0) ? "PASS db_run returns 0 affected rows for no match\n" : "FAIL\n";

$result = db_run("INSERT INTO account (name, account_type_id, normal_balance, description) VALUES (?, ?, ?, ?)", ['ZZ Test Account', 1, 'debit', 'temporary test']);
echo ($result === 1) ? "PASS db_run returns 1 affected row for insert\n" : "FAIL\n";

$result = db_run("UPDATE account SET description = ? WHERE name = ?", ['changed', 'ZZ Test Account']);
echo ($result === 1) ? "PASS db_run returns 1 affected row for update\n" : "FAIL\n";

$result = db_run("UPDATE account SET description = ? WHERE name = ?", ['changed', 'No such account']);
echo ($result === 0) ? "PASS db_run returns 0 affected rows for no match\n" : "FAIL\n";

$result = db_run("DELETE FROM account WHERE name = ?", ['ZZ Test Account']);
echo ($result === 1) ? "PASS db_run returns 1 affected row for delete\n" : "FAIL\n";

$result = db_all("SELECT * FROM account");
echo (count($result) === 24) ? "PASS db_run leaves 24 accounts\n" : "FAIL\n";

// RP-02 to RP-05: get_reviewed_types
$rows = get_reviewed_types();
echo (count($rows) === 6) ? "PASS get_reviewed_types returns 6 rows\n" : "FAIL\n";
echo ($rows[0]['title'] === 'Credit purchase with VAT (GST)') ? "PASS first row has the right title\n" : "FAIL\n";
echo ($rows[0]['category_name'] === 'Purchases and payables') ? "PASS first row has the right category name\n" : "FAIL\n";
echo ($rows[0]['slug'] === 'credit-purchase-with-vat') ? "PASS first row has the right slug\n" : "FAIL\n";

// RP-10 to RP-15: get_reviewed_type and get_type_lines
$row = get_reviewed_type('credit-sale-with-vat');
echo ($row['title'] === 'Credit sale with VAT (GST)') ? "PASS get_reviewed_type returns the right title\n" : "FAIL\n";
echo ($row['category_name'] === 'Sales and receivables') ? "PASS get_reviewed_type returns the right category name\n" : "FAIL\n";
$missing = get_reviewed_type('no-such-slug');
echo ($missing === null) ? "PASS a slug that doesn't exist returns null\n" : "FAIL\n";
$attack = get_reviewed_type("' OR '1'='1");
echo ($attack === null) ? "PASS SQL injection string returns null\n" : "FAIL\n";
$draft = get_reviewed_type('draft-example');
echo ($draft === null) ? "PASS a draft transaction is not displayed\n" : "FAIL\n";
$lines = get_type_lines($row['transaction_type_id']);
echo (count($lines) === 3) ? "PASS get_type_lines returns 3 lines\n" : "FAIL\n";
echo ($lines[0]['account_name'] === 'Trade Receivables' && $lines[0]['side'] === 'debit') ? "PASS Trade receivables is on the debit side\n" : "FAIL\n";
echo ($lines[2]['account_name'] === 'VAT (GST) Output' && $lines[2]['side'] === 'credit') ? "PASS VAT (GST) Output is on the credit side\n" : "FAIL\n";

// AU-01 to AU-02: get_user_by_username
$admin = get_user_by_username('admin');
echo ($admin['username'] === 'admin' && str_starts_with($admin['password_hash'], '$2y$')) ? "PASS Username is admin and its hash starts with $2y$\n" : "FAIL\n";
$nobody = get_user_by_username('nobody');
echo ($nobody === null) ? "PASS there is no such user\n" : "FAIL\n";

// AD-01 to AD-02: get_categories
echo (count(get_categories()) === 8) ? "PASS get_categories returns 8 rows\n" : "FAIL\n";
$rows = get_categories();
echo (isset($rows[0]['category_id']) && isset($rows[0]['name'])) ? "PASS the first row has the keys category_id and name\n" : "FAIL\n";

// AD-06 to AD-07: get_accounts
echo (count(get_accounts()) === 24) ? "PASS get_accounts returns 24 rows\n" : "FAIL\n";
$rows = get_accounts();
echo (isset($rows[0]['account_id']) && isset($rows[0]['name'])) ? "PASS the first row has the keys account_id and name\n" : "FAIL\n";

// AD-34 to AD-35: slug_exists
echo (slug_exists('credit-sale-with-vat') === true) ? "PASS slug_exists returns true\n" : "FAIL\n";
echo (slug_exists('no-such-slug-xyz') === false) ? "PASS slug_exists returns false\n" : "FAIL\n";

// AD-43 to AD-45: create_transaction_type
// Clean up the test data
db_run("DELETE FROM transaction_type WHERE slug LIKE 'zz-test%'");
$type = [
    'title' => 'ZZ Test Entry',
    'slug' => 'zz-test-entry',
    'summary' => 'temporary test',
    'applies_when' => '',
    'does_not_apply_when' => '',
    'category_id' => get_categories()[0]['category_id'],
    'status' => 'reviewed',
    'vat_applicable' => 0,
];
$test_accounts = get_accounts();
$test_lines = [
    ['account' => $test_accounts[0]['account_id'], 'side' => 'debit', 'amount' => 'Total', 'condition' => ''],
    ['account' => $test_accounts[1]['account_id'], 'side' => 'credit', 'amount' => 'Total', 'condition' => ''],
];

// AD-43: the transaction type is saved
$new_id = create_transaction_type($type, $test_lines);
echo ($new_id > 0) ? "PASS create_transaction_type returns a new id\n" : "FAIL\n";

// AD-44: check 2 lines were saved
$new_lines = get_type_lines($new_id);
echo (count($new_lines) === 2) ? "PASS both lines were saved\n" : "FAIL\n";

// AD-45: rejects wrong entry
$bad_type = $type;
$bad_type['slug'] = 'zz-test-entry-2';
$bad_lines = $test_lines;
$bad_lines[1]['account'] = 999999;
$threw = false;
try {
    create_transaction_type($bad_type, $bad_lines);
} catch (Throwable $e) {
    $threw = true;
}
echo ($threw === true && slug_exists('zz-test-entry-2') === false) ? "PASS create_transaction_type rejects the wrong entry\n" : "FAIL\n";

// Clean up the test data
db_run("DELETE FROM transaction_type WHERE slug = ?", ['zz-test-entry']);

// SR-04 to SR-06: search_transaction_types
$all = search_transaction_types('', null, null);
echo (count($all) === count(get_reviewed_types())) ? "PASS Same number of rows as get_reviewed_types()\n" : "FAIL\n";
$none = search_transaction_types('zzzz-no-match', null, null);
echo (count($none) === 0) ? "PASS 0 rows\n" : "FAIL\n";
$injection = search_transaction_types("' OR '1'='1", null, null);
echo (count($injection) === 0) ? "PASS SQL injection string returns 0 rows\n" : "FAIL\n";

// AD-51 to AD-52: get_all_types
echo (count(get_all_types()) > count(get_reviewed_types())) ? "PASS get_all_types includes drafts\n" : "FAIL\n";
$rows = get_all_types();
echo (isset($rows[0]['transaction_type_id']) && isset($rows[0]['status'])) ? "PASS the first row has the keys transaction_type_id and status\n" : "FAIL\n";

// AD-58 to AD-61: delete_transaction_type
$type['slug'] = 'zz-test-delete';
$del_id = create_transaction_type($type, $test_lines);
echo (delete_transaction_type($del_id) === 1) ? "PASS delete returns 1 deleted row\n" : "FAIL\n";
echo (slug_exists('zz-test-delete') === false) ?  "PASS the entry does not exist\n" : "FAIL\n";
echo (count(get_type_lines($del_id)) === 0) ?  "PASS the deleted entry's lines are also deleted\n" : "FAIL\n";
echo (delete_transaction_type($del_id) === 0) ? "PASS deleting the same entry again returns 0 rows\n" : "FAIL\n";

// AD-72 to AD-73: get_type_by_id
$credit_id = get_reviewed_type('credit-sale-with-vat')['transaction_type_id'];
$found = get_type_by_id($credit_id);
echo ($found['slug'] === 'credit-sale-with-vat') ? "PASS get_type_by_id finds the entry\n" : "FAIL\n";
echo (get_type_by_id(999999) === null) ? "PASS an id that does not exist returns null\n" : "FAIL\n";

// AD-74 to AD-77: update_transaction_type
$type['slug'] = 'zz-test-update';
$upd_id = create_transaction_type($type, $test_lines);
$upd_type = $type;
$upd_type['title'] = 'ZZ Test Updated';
$upd_lines = $test_lines;
$upd_lines[] = ['account' => $test_accounts[2]['account_id'], 'side' => 'credit', 'amount' => 'Extra', 'condition' => ''];
update_transaction_type($upd_id, $upd_type, $upd_lines);

$after = get_type_by_id($upd_id);
echo ($after['title'] === 'ZZ Test Updated') ? "PASS the title was updated\n" : "FAIL\n";
echo ($after['slug'] === $type['slug']) ? "PASS the slug did not change\n" : "FAIL\n";
echo (count(get_type_lines($upd_id)) === 3) ? "PASS the lines were replaced, not added\n" : "FAIL\n";

$bad_upd_lines = $upd_lines;
$bad_upd_lines[1]['account'] = 999999;
$threw = false;
try {
    update_transaction_type($upd_id, $upd_type, $bad_upd_lines);
} catch (Throwable $e) {
    $threw = true;
}
echo ($threw === true && count(get_type_lines($upd_id)) === 3) ? "PASS a failed update is rolled back\n" : "FAIL\n";

// Clean up the test data
db_run("DELETE FROM transaction_type WHERE slug = ?", ['zz-test-update']);

// AD-78: get_type_lines also returns the account id
$credit_lines = get_type_lines($credit_id);
echo (isset($credit_lines[0]['account_id'])) ? "PASS the first line has an account_id\n" : "FAIL\n";

// AD-97 to AD-100: last_reviewed is set when the status is reviewed
$type['slug'] = 'zz-test-date';
$date_id = create_transaction_type($type, $test_lines);
echo (get_type_by_id($date_id)['last_reviewed'] === date('Y-m-d')) ? "PASS a reviewed entry gets today's date\n" : "FAIL\n";

$draft_type = $type;
$draft_type['slug'] = 'zz-test-date-draft';
$draft_type['status'] = 'draft';
$draft_id = create_transaction_type($draft_type, $test_lines);
echo (get_type_by_id($draft_id)['last_reviewed'] === null) ? "PASS a draft entry has no date\n" : "FAIL\n";

$draft_type['status'] = 'reviewed';
update_transaction_type($draft_id, $draft_type, $test_lines);
echo (get_type_by_id($draft_id)['last_reviewed'] === date('Y-m-d')) ? "PASS updating to reviewed sets today's date\n" : "FAIL\n";

$draft_type['status'] = 'draft';
update_transaction_type($draft_id, $draft_type, $test_lines);
echo (get_type_by_id($draft_id)['last_reviewed'] === null) ? "PASS updating back to draft clears the date\n" : "FAIL\n";

// Clean up the test data
db_run("DELETE FROM transaction_type WHERE slug LIKE 'zz-test%'");