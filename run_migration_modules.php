<?php
require_once __DIR__ . '/config/database.php';

try {
    $db = db();

    // Read SQL file
    $sql = file_get_contents(__DIR__ . '/database/add_company_personnel.sql');

    // Execute SQL
    $db->exec($sql);

    echo "Migration successful: Created data_perusahaan and tenaga_teknik tables.";
} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage();
}
?>