<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=laravel;charset=utf8mb4', 'root', '');
    echo "Connection successful!\n";
    $stmt = $pdo->query("SHOW TABLE STATUS");
    while ($row = $stmt->fetch()) {
        echo $row['Name'] . ": " . $row['Engine'] . "\n";
    }
} catch (Exception $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}
