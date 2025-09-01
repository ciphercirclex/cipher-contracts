<?php
// submit_lotsizeandrisk.php
require_once 'cipherdb.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get POST data
    $data = json_decode(file_get_contents('php://input'), true);
    $market = $data['market'] ?? '';
    $pair = $data['pair'] ?? '';
    $timeframe = $data['timeframe'] ?? '';
    $lot_size = $data['lot_size'] ?? '';
    $allowed_risk = $data['allowed_risk'] ?? '';

    // Validate inputs
    if (empty($market) || empty($pair) || empty($timeframe) || empty($lot_size) || empty($allowed_risk)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }

    // Validate numeric fields
    if (!is_numeric($lot_size) || !is_numeric($allowed_risk)) {
        echo json_encode(['success' => false, 'message' => 'Lot Size and Allowed Risk must be numeric']);
        exit;
    }

    // Check if a record exists for the given market, pair, and timeframe
    $checkSql = "SELECT COUNT(*) FROM ciphercontracts_lotsizeandrisk WHERE market = ? AND pair = ? AND timeframe = ?";
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute([$market, $pair, $timeframe]);
    $exists = $checkStmt->fetchColumn() > 0;

    if ($exists) {
        // Update existing record
        $sql = "UPDATE ciphercontracts_lotsizeandrisk SET lot_size = ?, allowed_risk = ? WHERE market = ? AND pair = ? AND timeframe = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$lot_size, $allowed_risk, $market, $pair, $timeframe]);
        $message = 'Lot Size and Risk updated successfully';

        // Alternative: Delete existing record and insert new one
        /*
        $deleteSql = "DELETE FROM ciphercontracts_lotsizeandrisk WHERE market = ? AND pair = ? AND timeframe = ?";
        $deleteStmt = $pdo->prepare($deleteSql);
        $deleteStmt->execute([$market, $pair, $timeframe]);

        $insertSql = "INSERT INTO ciphercontracts_lotsizeandrisk (market, pair, timeframe, lot_size, allowed_risk) VALUES (?, ?, ?, ?, ?)";
        $insertStmt = $pdo->prepare($insertSql);
        $insertStmt->execute([$market, $pair, $timeframe, $lot_size, $allowed_risk]);
        $message = 'Existing Lot Size and Risk replaced successfully';
        */
    } else {
        // Insert new record
        $sql = "INSERT INTO ciphercontracts_lotsizeandrisk (market, pair, timeframe, lot_size, allowed_risk) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$market, $pair, $timeframe, $lot_size, $allowed_risk]);
        $message = 'Lot Size and Risk submitted successfully';
    }

    echo json_encode(['success' => true, 'message' => $message]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>