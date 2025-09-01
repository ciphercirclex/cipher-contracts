<!-- index.php -->
<?php
require_once 'contracts_table.php'; // Ensure table is modified
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Contracts Signal</title>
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
                <h1 class="admin-title">Submit Contracts</h1>
                <div style="width: 24px;"></div>
            </div>
            <div class="contracts-container">
                <form id="contractForm" onsubmit="submitContract(event)">
                    <div class="contract-form-group">
                        <label for="marketSelect">Market</label>
                        <select id="marketSelect" class="action-select">
                            <option value="deriv">Deriv</option>
                            <option value="forex" selected>Forex</option>
                            <option value="crypto">Crypto</option>
                        </select>
                    </div>
                    <div class="contract-form-group">
                        <label for="contractSelect">Contract</label>
                        <select id="contractSelect" class="action-select">
                            <option value="bouncestream" selected>Bouncestream</option>
                            <option value="momentum">Momentum</option>
                            <option value="outstream">Outstream</option>
                            <option value="baseflow">Baseflow</option>
                            <option value="marketwave">Marketwave</option>
                            <option value="counterforce">Counterforce</option>
                        </select>
                    </div>
                    <div class="contract-form-group">
                        <label for="timeframeSelect">Timeframe</label>
                        <select id="timeframeSelect" class="action-select">
                            <option value="5minutes">5 Minutes</option>
                            <option value="15minutes" selected>15 Minutes</option>
                            <option value="30minutes">30 Minutes</option>
                            <option value="45minutes">45 Minutes</option>
                            <option value="1hour">1 Hour</option>
                            <option value="2hour">2 Hours</option>
                            <option value="4hour">4 Hours</option>
                        </select>
                    </div>
                    <div class="contract-form-group">
                        <label for="orderTypeSelect">Order Type</label>
                        <select id="orderTypeSelect" class="action-select">
                            <option value="buy_limit" selected>Buy Limit</option>
                            <option value="sell_limit">Sell Limit</option>
                            <option value="buy_stop">Buy Stop</option>
                            <option value="sell_stop">Sell Stop</option>
                            <option value="instant_buy">Instant Buy</option>
                            <option value="instant_sell">Instant Sell</option>
                        </select>
                    </div>
                    <div class="contract-form-group">
                        <label for="marketInput">Pair</label>
                        <input type="text" id="marketInput" class="contract-input" placeholder="Enter market name">
                    </div>
                    <div class="contract-form-group">
                        <label for="entryPrice">Entry Price</label>
                        <input type="text" id="entryPrice" class="contract-input" placeholder="Enter entry price">
                    </div>
                    <div class="contract-form-group">
                        <label for="exitPrice">Exit Price</label>
                        <input type="text" id="exitPrice" class="contract-input" placeholder="Enter exit price">
                    </div>
                    <div class="contract-form-group">
                        <label for="exitLimitPrice">Exit Limit Price</label>
                        <input type="text" id="exitLimitPrice" class="contract-input" placeholder="Enter exit limit price">
                    </div>
                    <button type="submit" class="contract-button">Submit Contract</button>
                </form>
            </div>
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
    <?php define('SHOWALERT_ACCESS', true); include 'showadminalert.php'; ?>
    <?php include 'contractsjs.php'; ?>
    <?php include 'adminpassauthentication.php'; ?>
</body>
</html>