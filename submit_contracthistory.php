<?php
// submit_contracthistory.php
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
    $order_type = $data['order_type'] ?? '';
    $risk_amount = $data['risk_amount'] ?? '';
    $target_amount = $data['target_amount'] ?? '';
    $exited_amount = $data['exited_amount'] ?? '';
    $candle_contract_status = $data['candle_contract_status'] ?? '';
    $riskreward_contract_status = $data['riskreward_contract_status'] ?? '';
    $candle_contract_status_factors = $data['candle_contract_status_factors'] ?? '';
    $riskreward_contract_status_factors = $data['riskreward_contract_status_factors'] ?? '';

    // Validate inputs
    if (empty($market) || empty($pair) || empty($timeframe) || empty($order_type) ||
        empty($risk_amount) || empty($target_amount) || empty($exited_amount) ||
        empty($candle_contract_status) || empty($riskreward_contract_status)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }

    // Validate numeric fields
    if (!is_numeric($risk_amount) || !is_numeric($target_amount) || !is_numeric($exited_amount)) {
        echo json_encode(['success' => false, 'message' => 'Risk, Target, and Exited amounts must be numeric']);
        exit;
    }

    // Prepare and execute SQL
    $sql = "INSERT INTO cipherbouncestream_contracts (
        market, pair, timeframe, order_type, risk_amount, target_amount, exited_amount,
        candle_contract_status, riskreward_contract_status, candle_contract_status_factors,
        riskreward_contract_status_factors
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $market,
        $pair,
        $timeframe,
        $order_type,
        $risk_amount,
        $target_amount,
        $exited_amount,
        $candle_contract_status,
        $riskreward_contract_status,
        $candle_contract_status_factors,
        $riskreward_contract_status_factors
    ]);

    echo json_encode(['success' => true, 'message' => 'Contract history submitted successfully']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>