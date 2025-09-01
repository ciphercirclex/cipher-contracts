<?php
require_once 'cipherdb.php';

header('Content-Type: application/json');

// Suppress any unwanted output
ob_start();

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get POST data
    $market = $_POST['market'] ?? 'forexbouncestream';
    $timeframe = $_POST['timeframe'] ?? 'all';
    $pair = $_POST['pair'] ?? 'all';
    $contract_agreement = $_POST['contract_agreement'] ?? 'both';
    $contract_status = $_POST['contract_status'] ?? 'all';

    // Build SQL query
    $sql = "SELECT id, pair, timeframe, order_type, risk_amount, target_amount, exited_amount, 
                   candle_contract_status, riskreward_contract_status, 
                   candle_contract_status_factors, riskreward_contract_status_factors, created_at 
            FROM cipherbouncestream_contracts 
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

    if ($contract_status !== 'all') {
        if ($contract_agreement === 'both') {
            $sql .= " AND (candle_contract_status = ? OR riskreward_contract_status = ?)";
            $params[] = $contract_status;
            $params[] = $contract_status;
        } elseif ($contract_agreement === 'candle') {
            $sql .= " AND candle_contract_status = ?";
            $params[] = $contract_status;
        } elseif ($contract_agreement === 'riskreward') {
            $sql .= " AND riskreward_contract_status = ?";
            $params[] = $contract_status;
        }
    }

    $sql .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $contracts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch unique pairs for dropdown
    $pairStmt = $pdo->prepare("SELECT DISTINCT pair FROM cipherbouncestream_contracts WHERE market = ?");
    $pairStmt->execute([$market]);
    $pairs = $pairStmt->fetchAll(PDO::FETCH_COLUMN);

    // Clear output buffer and send JSON response
    ob_end_clean();
    echo json_encode([
        'success' => true,
        'contracts' => $contracts,
        'pairs' => $pairs,
        'title' => ucwords(str_replace('bouncestream', ' Bouncestream', $market)) . ' Contract History'
    ]);
} catch (PDOException $e) {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => 'Unexpected error: ' . $e->getMessage()]);
}
?>