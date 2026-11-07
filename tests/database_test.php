<?php
require __DIR__ . '/../src/database.php';

$a = db_connect();
$b = db_connect();

echo ($a === $b) ? "PASS same connection reused\n" : "FAIL\n";
echo "Server: " . mysqli_get_host_info($a) . "\n";


$rows = db_all("SELECT * FROM account_type");
echo (count($rows) === 5) ? "PASS db_all returns 5 account types\n" : "FAIL\n";

$rows = db_all("SELECT * FROM account WHERE name = ?", ['Revenue']);
echo (count($rows) === 1) ? "PASS db_all finds Revenue\n" : "FAIL\n";

$rows = db_all("SELECT * FROM account WHERE name = ?", ['No such account']);
echo ($rows === []) ? "PASS db_all returns empty list\n" : "FAIL\n";


$row = db_one("SELECT COUNT(*) AS n FROM account_type");
echo ($row['n'] === 5) ? "PASS db_one returns correct count\n" : "FAIL\n";

$row = db_one("SELECT * FROM account WHERE name = ?", ['Revenue']);
echo ($row['name'] === 'Revenue') ? "PASS db_one finds Revenue\n" : "FAIL\n";

$row = db_one("SELECT * FROM account WHERE name = ?", ['No such account']);
echo ($row === null) ? "PASS db_one returns null for no match\n" : "FAIL\n";

$row = db_one("SELECT * FROM account WHERE name = ?", ["' OR '1'='1"]);
echo ($row === null) ? "PASS db_one is safe from SQL injection\n" : "FAIL\n";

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