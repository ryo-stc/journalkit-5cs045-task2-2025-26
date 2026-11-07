<?php
require __DIR__ . '/../src/database.php';

$a = db_connect();
$b = db_connect();

echo ($a === $b) ? "PASS same connection reused\n" : "FAIL\n";
echo "Server: " . mysqli_get_host_info($a) . "\n";

?>