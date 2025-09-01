<!-- contracthistory.php -->
<?php
require_once 'contracthistory_table.php'; // Ensure table is created
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Contract History</title>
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
                <h1 class="admin-title">Submit Contract History</h1>
                <div style="width: 24px;"></div>
            </div>
            <div class="contracts-container">
                <form id="contractHistoryForm" onsubmit="submitContractHistory(event)">
                    <div class="contract-form-group">
                        <label for="marketSelect">Market</label>
                        <select id="marketSelect" class="action-select">
                            <option value="forexbouncestream" selected>Forex Bouncestream</option>
                            <option value="derivbouncestream">Deriv Bouncestream</option>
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
                            <option value="buylimit" selected>Buy Limit</option>
                            <option value="selllimit">Sell Limit</option>
                            <option value="buystop">Buy Stop</option>
                            <option value="sellstop">Sell Stop</option>
                            <option value="instantbuy">Instant Buy</option>
                            <option value="instantsell">Instant Sell</option>
                        </select>
                    </div>
                    <div class="contract-form-group">
                        <label for="pairInput">Pair</label>
                        <input type="text" id="pairInput" class="contract-input" placeholder="Enter market name">
                    </div>
                    <div class="contract-form-group">
                        <label for="riskAmount">Risk Amount</label>
                        <input type="text" id="riskAmount" class="contract-input" placeholder="Enter risk amount">
                    </div>
                    <div class="contract-form-group">
                        <label for="targetAmount">Target Amount</label>
                        <input type="text" id="targetAmount" class="contract-input" placeholder="Enter target amount">
                    </div>
                    <div class="contract-form-group">
                        <label for="exitedAmount">Exited Amount</label>
                        <input type="text" id="exitedAmount" class="contract-input" placeholder="Enter exited amount">
                    </div>
                    <div class="contract-form-group">
                        <label for="candleContractStatusSelect">Candle Contract Status</label>
                        <select id="candleContractStatusSelect" class="action-select">
                            <option value="breakeven" selected>Breakeven</option>
                            <option value="stoplosshit">Stop Loss Hit</option>
                            <option value="takeprofitreached">Take Profit Reached</option>
                        </select>
                    </div>
                    <div class="contract-form-group">
                        <label for="riskRewardContractStatusSelect">RiskReward Contract Status</label>
                        <select id="riskRewardContractStatusSelect" class="action-select">
                            <option value="breakeven" selected>Breakeven</option>
                            <option value="stoplosshit">Stop Loss Hit</option>
                            <option value="takeprofitreached">Take Profit Reached</option>
                        </select>
                    </div>
                    <div class="contract-form-group">
                        <label for="candleContractStatusFactors">Candle Contract Status Factors</label>
                        <input type="text" id="candleContractStatusFactors" class="contract-input" placeholder="Enter candle contract status factors">
                    </div>
                    <div class="contract-form-group">
                        <label for="riskRewardContractStatusFactors">RiskReward Contract Status Factors</label>
                        <input type="text" id="riskRewardContractStatusFactors" class="contract-input" placeholder="Enter risk/reward contract status factors">
                    </div>
                    <button type="submit" class="contract-button">Submit Contract History</button>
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
    <?php include 'contracthistoryjs.php'; ?>
    <?php include 'adminpassauthentication.php'; ?>
</body>
</html>