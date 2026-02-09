<?php
define('SILAKER', true);
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

try {
    $db = db();
    $sql = file_get_contents(__DIR__ . '/database/update_iuptls_v2.sql');

    // Execute multiple statements if needed, though PDO exec handles it differently
    // For safety with multiple ALTER TABLE or CHANGELOG, we might need to split by semicolon if exec fails
    // But since it's a simple script:
    $db->exec($sql);
    echo "Migration successful!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
