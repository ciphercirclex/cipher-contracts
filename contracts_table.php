<?php
// contracts_table.php
require_once 'cipherdb.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if the timeframe and order_type columns exist
    $stmt = $pdo->query("SHOW COLUMNS FROM cipherprogrammes_contracts LIKE 'timeframe'");
    $orderTypeStmt = $pdo->query("SHOW COLUMNS FROM cipherprogrammes_contracts LIKE 'order_type'");
    
    if ($stmt->rowCount() == 0 || $orderTypeStmt->rowCount() == 0) {
        // Drop the existing table if either timeframe or order_type column is missing
        $pdo->exec("DROP TABLE IF EXISTS cipherprogrammes_contracts");

        // Recreate the table with the updated schema
        $sql = "
        CREATE TABLE cipherprogrammes_contracts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            deriv_momentumcontracts TEXT,
            deriv_bouncestreamcontracts TEXT,
            deriv_outstreamcontracts TEXT,
            deriv_baseflowcontracts TEXT,
            deriv_marketwavecontracts TEXT,
            deriv_counterforcecontracts TEXT,
            forex_momentumcontracts TEXT,
            forex_bouncestreamcontracts TEXT,
            forex_outstreamcontracts TEXT,
            forex_baseflowcontracts TEXT,
            forex_marketwavecontracts TEXT,
            forex_counterforcecontracts TEXT,
            crypto_momentumcontracts TEXT,
            crypto_bouncestreamcontracts TEXT,
            crypto_outstreamcontracts TEXT,
            crypto_baseflowcontracts TEXT,
            crypto_marketwavecontracts TEXT,
            crypto_counterforcecontracts TEXT,
            timeframe VARCHAR(20),
            order_type VARCHAR(20),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $pdo->exec($sql);
    }
} catch (PDOException $e) {
    echo "Error modifying table: " . $e->getMessage();
}
?>