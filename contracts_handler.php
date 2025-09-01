<?php
// contracts_handler.php
require_once 'cipherdb.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'submit_contract') {
        $column = isset($_POST['column']) ? $_POST['column'] : '';
        $contract_data = isset($_POST['contract_data']) ? $_POST['contract_data'] : '';
        $timeframe = isset($_POST['timeframe']) ? $_POST['timeframe'] : '';
        $order_type = isset($_POST['order_type']) ? $_POST['order_type'] : '';
        $entry_price = isset($_POST['entry_price']) ? floatval($_POST['entry_price']) : 0;

        if (empty($column) || empty($contract_data) || empty($timeframe) || empty($order_type) || $entry_price <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid input data']);
            exit;
        }

        // Validate column name to prevent SQL injection
        $valid_columns = [
            'deriv_momentumcontracts', 'deriv_bouncestreamcontracts', 'deriv_outstreamcontracts',
            'deriv_baseflowcontracts', 'deriv_marketwavecontracts', 'deriv_counterforcecontracts',
            'forex_momentumcontracts', 'forex_bouncestreamcontracts', 'forex_outstreamcontracts',
            'forex_baseflowcontracts', 'forex_marketwavecontracts', 'forex_counterforcecontracts',
            'crypto_momentumcontracts', 'crypto_bouncestreamcontracts', 'crypto_outstreamcontracts',
            'crypto_baseflowcontracts', 'crypto_marketwavecontracts', 'crypto_counterforcecontracts'
        ];
        if (!in_array($column, $valid_columns)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid column name']);
            exit;
        }

        // Validate timeframe
        $valid_timeframes = ['5minutes', '15minutes', '30minutes', '45minutes', '1hour', '2hour', '4hour'];
        if (!in_array($timeframe, $valid_timeframes)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid timeframe']);
            exit;
        }

        // Validate order type
        $valid_order_types = ['buy_limit', 'sell_limit', 'buy_stop', 'sell_stop', 'instant_buy', 'instant_sell'];
        if (!in_array($order_type, $valid_order_types)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid order type']);
            exit;
        }

        // Insert contract data
        $stmt = $pdo->prepare("INSERT INTO cipherprogrammes_contracts ($column, timeframe, order_type, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$contract_data, $timeframe, $order_type]);
        echo json_encode(['status' => 'success', 'message' => 'Contract submitted successfully']);
    } elseif ($action === 'get_contracts') {
        $column = isset($_POST['column']) ? $_POST['column'] : '';
        $pair = isset($_POST['pair']) ? $_POST['pair'] : 'all';
        $timeframe = isset($_POST['timeframe']) ? $_POST['timeframe'] : 'all';

        // Validate column name
        $valid_columns = [
            'deriv_momentumcontracts', 'deriv_bouncestreamcontracts', 'deriv_outstreamcontracts',
            'deriv_baseflowcontracts', 'deriv_marketwavecontracts', 'deriv_counterforcecontracts',
            'forex_momentumcontracts', 'forex_bouncestreamcontracts', 'forex_outstreamcontracts',
            'forex_baseflowcontracts', 'forex_marketwavecontracts', 'forex_counterforcecontracts',
            'crypto_momentumcontracts', 'crypto_bouncestreamcontracts', 'crypto_outstreamcontracts',
            'crypto_baseflowcontracts', 'crypto_marketwavecontracts', 'crypto_counterforcecontracts'
        ];
        if (!in_array($column, $valid_columns)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid column name']);
            exit;
        }

        // Validate timeframe
        $valid_timeframes = ['all', '5minutes', '15minutes', '30minutes', '1hour', '4hour'];
        if (!in_array($timeframe, $valid_timeframes)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid timeframe']);
            exit;
        }

        // Build the SQL query
        $query = "SELECT $column, timeframe, order_type FROM cipherprogrammes_contracts WHERE $column IS NOT NULL";
        $params = [];
        
        if ($pair !== 'all') {
            $query .= " AND $column LIKE ?";
            $params[] = "%market name: $pair%";
        }
        
        if ($timeframe !== 'all') {
            $query .= " AND timeframe = ?";
            $params[] = $timeframe;
        }
        
        $query .= " ORDER BY created_at DESC";
        
        // Fetch contracts
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $contracts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['status' => 'success', 'contracts' => $contracts]);
    } elseif ($action === 'get_pairs') {
        $column = isset($_POST['column']) ? $_POST['column'] : '';

        // Validate column name
        $valid_columns = [
            'deriv_momentumcontracts', 'deriv_bouncestreamcontracts', 'deriv_outstreamcontracts',
            'deriv_baseflowcontracts', 'deriv_marketwavecontracts', 'deriv_counterforcecontracts',
            'forex_momentumcontracts', 'forex_bouncestreamcontracts', 'forex_outstreamcontracts',
            'forex_baseflowcontracts', 'forex_marketwavecontracts', 'forex_counterforcecontracts',
            'crypto_momentumcontracts', 'crypto_bouncestreamcontracts', 'crypto_outstreamcontracts',
            'crypto_baseflowcontracts', 'crypto_marketwavecontracts', 'crypto_counterforcecontracts'
        ];
        if (!in_array($column, $valid_columns)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid column name']);
            exit;
        }

        // Fetch unique market names
        $stmt = $pdo->prepare("SELECT $column FROM cipherprogrammes_contracts WHERE $column IS NOT NULL");
        $stmt->execute();
        $contracts = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $pairs = [];
        foreach ($contracts as $contract) {
            if (preg_match("/market name: ([^,]+)/", $contract, $matches)) {
                $pair = trim($matches[1]);
                if (!in_array($pair, $pairs)) {
                    $pairs[] = $pair;
                }
            }
        }
        echo json_encode(['status' => 'success', 'pairs' => $pairs]);
    } elseif ($action === 'delete_contract') {
        $column = isset($_POST['column']) ? $_POST['column'] : '';
        $index = isset($_POST['index']) ? intval($_POST['index']) : -1;

        // Validate column name
        $valid_columns = [
            'deriv_momentumcontracts', 'deriv_bouncestreamcontracts', 'deriv_outstreamcontracts',
            'deriv_baseflowcontracts', 'deriv_marketwavecontracts', 'deriv_counterforcecontracts',
            'forex_momentumcontracts', 'forex_bouncestreamcontracts', 'forex_outstreamcontracts',
            'forex_baseflowcontracts', 'forex_marketwavecontracts', 'forex_counterforcecontracts',
            'crypto_momentumcontracts', 'crypto_bouncestreamcontracts', 'crypto_outstreamcontracts',
            'crypto_baseflowcontracts', 'crypto_marketwavecontracts', 'crypto_counterforcecontracts'
        ];
        if (!in_array($column, $valid_columns) || $index < 0) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid input data']);
            exit;
        }

        // Fetch current contracts
        $stmt = $pdo->prepare("SELECT $column FROM cipherprogrammes_contracts WHERE $column IS NOT NULL ORDER BY created_at DESC");
        $stmt->execute();
        $contracts = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if ($index >= count($contracts)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid contract index']);
            exit;
        }

        // Delete contract by setting the column, timeframe, and order_type to NULL
        $stmt = $pdo->prepare("UPDATE cipherprogrammes_contracts SET $column = NULL, timeframe = NULL, order_type = NULL WHERE $column = ?");
        $stmt->execute([$contracts[$index]]);
        echo json_encode(['status' => 'success', 'message' => 'Contract deleted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
?>