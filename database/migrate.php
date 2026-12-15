<?php

declare(strict_types=1);

use App\Core\Database;

require dirname(__DIR__) . '/app/Core/helpers.php';
require dirname(__DIR__) . '/app/Core/Database.php';

$dbName = (string) config('db.database', 'kg_schools');
$charset = (string) config('db.charset', 'utf8mb4');

try {
    $serverPdo = Database::serverConnection();
    $serverPdo->exec(sprintf(
        'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET %s COLLATE %s_unicode_ci',
        str_replace('`', '', $dbName),
        $charset,
        $charset
    ));

    $pdo = Database::connection();

    $pdo->exec('
        CREATE TABLE IF NOT EXISTS migrations (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            filename VARCHAR(255) NOT NULL UNIQUE,
            batch INT UNSIGNED NOT NULL DEFAULT 1,
            executed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ');

    $executed = $pdo->query('SELECT filename FROM migrations')->fetchAll(PDO::FETCH_COLUMN);
    $executedMap = array_flip($executed);

    $maxBatch = (int) $pdo->query('SELECT COALESCE(MAX(batch), 0) FROM migrations')->fetchColumn();
    $nextBatch = $maxBatch + 1;

    $files = glob(__DIR__ . '/migrations/*.sql') ?: [];
    sort($files, SORT_STRING);

    $ranCount = 0;
    foreach ($files as $file) {
        $filename = basename($file);
        if (isset($executedMap[$filename])) {
            continue;
        }

        $sql = file_get_contents($file);
        if ($sql === false || trim($sql) === '') {
            continue;
        }

        echo "Running migration: {$filename} ... ";

        // Split on semicolon+newline boundaries cleanly for multi-statement DDL files
        $statements = array_filter(
            array_map('trim', preg_split('/;\s*(?:\r?\n|$)/', $sql) ?: []),
            static fn (string $stmt): bool => $stmt !== ''
        );

        foreach ($statements as $statement) {
            $pdo->exec($statement);
        }

        $insert = $pdo->prepare('INSERT INTO migrations (filename, batch) VALUES (:filename, :batch)');
        $insert->execute([
            'filename' => $filename,
            'batch' => $nextBatch,
        ]);

        echo "OK\n";
        $ranCount++;
    }

    if ($ranCount === 0) {
        echo "Nothing to migrate. Database is up to date.\n";
    } else {
        echo "Migrated {$ranCount} file(s) in batch {$nextBatch}.\n";
    }
} catch (Throwable $e) {
    fwrite(STDERR, 'Migration failed: ' . $e->getMessage() . "\n");
    exit(1);
}
