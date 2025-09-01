<?php
require_once 'cipherdb.php';

header('Content-Type: application/json');

// Suppress any unwanted output
ob_start();

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get POST data
    $market = $_POST['market'] ?? 'forex';
    $timeframe = $_POST['timeframe'] ?? 'all';
    $pair = $_POST['pair'] ?? 'all';

    // Build SQL query
    $sql = "SELECT id, pair, timeframe, lot_size, allowed_risk, created_at 
            FROM ciphercontracts_lotsizeandrisk 
            WHERE market = ?";
    $params = [$market];

    if ($timeframe !== 'all') {
        $sql .= " AND timeframe = ?";
        $params[] = $timeframe;
    }

    if ($pair !== 'all') {
        $sql .= " AND pair = ?";
        $params[] = $pair;
    }

    $sql .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch unique pairs for dropdown
    $pairStmt = $pdo->prepare("SELECT DISTINCT pair FROM ciphercontracts_lotsizeandrisk WHERE market = ?");
    $pairStmt->execute([$market]);
    $pairs = $pairStmt->fetchAll(PDO::FETCH_COLUMN);

    // Clear output buffer and send JSON response
    ob_end_clean();
    echo json_encode([
        'success' => true,
        'records' => $records,
        'pairs' => $pairs,
        'title' => ucwords($market) . ' Lot Size and Risk History'
    ]);
} catch (PDOException $e) {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => 'Unexpected error: ' . $e->getMessage()]);
}
?>