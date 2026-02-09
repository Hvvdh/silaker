<?php
require_once __DIR__ . '/config/database.php';

try {
    $db = db();

    // Read SQL file
    $sql = file_get_contents(__DIR__ . '/database/add_foto_profil.sql');

    // Execute SQL
    $db->exec($sql);

    echo "Migration successful: Added foto_profil column to users table.";
} catch (PDOException $e) {
    // Column might already exist
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "Migration skipped: Column 'foto_profil' already exists.";
    } else {
        echo "Migration failed: " . $e->getMessage();
    }
}
?>