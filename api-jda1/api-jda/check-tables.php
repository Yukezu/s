<?php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo "DB connection FAILED\n";
    exit;
}

$query = "SHOW TABLES FROM api_db_mlt";
$stmt = $db->prepare($query);
$stmt->execute();

echo "Tables in api_db_mlt:\n";
while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
    echo "- " . $row[0] . "\n";
}
?>