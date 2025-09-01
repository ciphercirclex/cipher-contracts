<?php
// contracthistory_table.php
require_once 'cipherdb.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if the table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'cipherbouncestream_contracts'");
    
    if ($stmt->rowCount() == 0) {
        // Create the table with the specified schema
        $sql = "
        CREATE TABLE cipherbouncestream_contracts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            market VARCHAR(50),
            pair TEXT,
            timeframe VARCHAR(20),
            order_type VARCHAR(20),
            risk_amount DECIMAL(10,2),
            target_amount DECIMAL(10,2),
            exited_amount DECIMAL(10,2),
            candle_contract_status VARCHAR(50),
            riskreward_contract_status VARCHAR(50),
            candle_contract_status_factors TEXT,
            riskreward_contract_status_factors TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $pdo->exec($sql);
    }
} catch (PDOException $e) {
    echo "Error creating table: " . $e->getMessage();
}
?>