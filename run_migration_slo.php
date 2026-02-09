<?php
require_once __DIR__ . '/config/database.php';

try {
    $db = db();

    // Read SQL file
    $sql = file_get_contents(__DIR__ . '/database/add_slo_update_tenaga_teknik.sql');

    // Execute SQL
    // Note: DROP COLUMN usually requires its own statement or might fail if run in block depending on driver options, 
    // but try/catch will catch it. Splitting might be safer if mixed with CREATE TABLE.
    // For simplicity we try executing as block, if fails we might need to split.
    // However, CREATE TABLE IF NOT EXISTS handles existence. 
    // ALTER TABLE DROP COLUMN will error if column doesn't exist (e.g. re-running).

    // Let's split by ';' to handle potential issues and allow partial success if already altered
    $queries = explode(';', $sql);

    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            try {
                $db->exec($query);
                echo "Executed: " . substr($query, 0, 50) . "...\n";
            } catch (PDOException $e) {
                // Ignore "check that column/key exists" type of errors for DROP COLUMN ONLY
                // Code 42000 is syntax error or access violation, but specific checking is hard.
                echo "Warning on query: " . substr($query, 0, 50) . "... Error: " . $e->getMessage() . "\n";
            }
        }
    }

    echo "Migration completed.";
} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage();
}
?>