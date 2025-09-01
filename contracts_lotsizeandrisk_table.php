<?php
require_once 'cipherdb.php';
//contracts_lotsizeandrisk_table.php

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if the table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'ciphercontracts_lotsizeandrisk'");
    
    if ($stmt->rowCount() == 0) {
        // Create the table with the specified schema
        $sql = "
        CREATE TABLE ciphercontracts_lotsizeandrisk (
            id INT AUTO_INCREMENT PRIMARY KEY,
            market VARCHAR(50),
            pair TEXT,
            timeframe VARCHAR(20),
            lot_size DECIMAL(10,3),
            allowed_risk DECIMAL(10,2),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $pdo->exec($sql);
    }
} catch (PDOException $e) {
    echo "Error creating table: " . $e->getMessage();
}
?>