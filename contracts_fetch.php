<!-- contracts_fetch.php -->
<?php
require_once 'contracts_table.php'; // Ensure table is created
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>View Contracts</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <?php include 'contractstyle.php'; ?>
</head>
<body>
    <div class="main-content">
        <?php include 'menuportraitwindow.php'; ?>
        <?php include 'contractsidenav.php'; ?>
        <div class="sidebar-overlay" onclick="closeSidebar()"></div>
        <div class="admin-panel">
            <div class="admin-header">
                <i class="bi bi-list menu-button" onclick="toggleSidebar()"></i>
                <h1 class="admin-title">View Contracts</h1>
                <div style="width: 24px;"></div>
            </div>
            <div class="contracts-container">
                <div class="contract-form-group">
                    <label for="fetchMarketSelect">Market</label>
                    <select id="fetchMarketSelect" class="action-select" onchange="fetchContracts(); updatePairOptions();">
                        <option value="deriv">Deriv</option>
                        <option value="forex" selected>Forex</option>
                        <option value="crypto">Crypto</option>
                    </select>
                </div>
                <div class="contract-form-group">
                    <label for="fetchContractSelect">Contract</label>
                    <select id="fetchContractSelect" class="action-select" onchange="fetchContracts(); updatePairOptions();">
                        <option value="bouncestream" selected>Bouncestream</option>
                        <option value="momentum">Momentum</option>
                        <option value="outstream">Outstream</option>
                        <option value="baseflow">Baseflow</option>
                        <option value="marketwave">Marketwave</option>
                        <option value="counterforce">Counterforce</option>
                    </select>
                </div>
                <div class="contract-form-group">
                    <label for="fetchPairSelect">Pair</label>
                    <select id="fetchPairSelect" class="action-select" onchange="fetchContracts()">
                        <option value="all" selected>All Pairs</option>
                    </select>
                </div>
                <div class="contract-form-group">
                    <label for="fetchTimeframeSelect">Timeframe</label>
                    <select id="fetchTimeframeSelect" class="action-select" onchange="fetchContracts()">
                        <option value="all" selected>All Timeframes</option>
                        <option value="5minutes">5 Minutes</option>
                        <option value="15minutes">15 Minutes</option>
                        <option value="30minutes">30 Minutes</option>
                        <option value="1hour">1 Hour</option>
                        <option value="4hour">4 Hours</option>
                    </select>
                </div>
                <div id="contractList" class="contract-list">
                    <h2 id="contractTableTitle">Forex Bouncestream Contracts</h2>
                    <table id="contractTable" class="contract-table">
                        <thead>
                            <tr>
                                <th>Pair</th>
                                <th>Timeframe</th>
                                <th>Order Type</th>
                                <th>Entry Price</th>
                                <th>Exit Price</th>
                                <th>Exit Limit Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="contractTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div id="deleteConfirmPopup" class="popup">
                <div class="popup-content">
                    <p id="deleteConfirmMessage"></p>
                    <div class="popup-buttons">
                        <button id="confirmDelete" class="popup-button confirm">Confirm</button>
                        <button id="cancelDelete" class="popup-button cancel">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php define('SHOWALERT_ACCESS', true); include 'showadminalert.php'; ?>
    <?php include 'contractsjs.php'; ?>
    <?php include 'adminpassauthentication.php'; ?>
</body>
</html>