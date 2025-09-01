<?php
//contracthistory_fetch.php
require_once 'contracthistory_table.php'; // Ensure table is created
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>View Contract History</title>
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
                <h1 class="admin-title">Contracts History</h1>
                <div style="width: 24px;"></div>
            </div>
            <div class="contracts-container">
                <div class="contracts-container-contents">
                    <div class="contract-form-group">
                        <label for="displaySelect">Properties</label>
                        <select id="displaySelect" class="action-select" onchange="toggleContractFormGroup(); hideProperties(); showProperties();">
                            <option value="hide" selected>Hide</option>
                            <option value="show">Show</option>
                        </select>
                    </div>
                    <div id="contractformgroup" style="display: none;">
                        <div class="contract-form-group">
                            <label for="fetchMarketSelect">Market</label>
                            <select id="fetchMarketSelect" class="action-select" onchange="fetchContractHistory(); updatePairOptions();">
                                <option value="forexbouncestream" selected>Forex Bouncestream</option>
                                <option value="derivbouncestream">Deriv Bouncestream</option>
                            </select>
                        </div>
                        <div class="contract-form-group">
                            <label for="fetchTimeframeSelect">Timeframe</label>
                            <select id="fetchTimeframeSelect" class="action-select" onchange="fetchContractHistory()">
                                <option value="all" selected>All Timeframes</option>
                                <option value="5minutes">5 Minutes</option>
                                <option value="15minutes">15 Minutes</option>
                                <option value="30minutes">30 Minutes</option>
                                <option value="45minutes">45 Minutes</option>
                                <option value="1hour">1 Hour</option>
                                <option value="2hour">2 Hours</option>
                                <option value="4hour">4 Hours</option>
                            </select>
                        </div>
                        <div class="contract-form-group">
                            <label for="fetchPairSelect">Pair</label>
                            <select id="fetchPairSelect" class="action-select" onchange="fetchContractHistory()">
                                <option value="all" selected>All Pairs</option>
                            </select>
                        </div>
                        <div class="contract-form-group">
                            <label for="fetchContractAgreementSelect">Contract Agreement Status</label>
                            <select id="fetchContractAgreementSelect" class="action-select" onchange="updateStatusOptions(); fetchContractHistory()">
                                <option value="both">Both</option>
                                <option value="candle" selected>Candle Contract</option>
                                <option value="riskreward">RiskReward Contract</option>
                            </select>
                        </div>
                        <div class="contract-form-group">
                            <label for="fetchContractStatusSelect">Status</label>
                            <select id="fetchContractStatusSelect" class="action-select" onchange="fetchContractHistory()">
                                <option value="all" selected>All Statuses</option>
                                <option value="breakeven">Breakeven</option>
                                <option value="stoplosshit">Stop Loss Hit</option>
                                <option value="takeprofitreached">Take Profit Reached</option>
                            </select>
                        </div>
                    </div>
                    <div id="contractHistoryList" class="contract-list">
                        <h2 id="contractTableTitle">Forex Bouncestream Contract History</h2>
                        <table id="contractTable" class="contract-table">
                            <thead id="contractTableHead">
                                <tr>
                                    <th>Pair</th>
                                    <th>Timeframe</th>
                                    <th>Order Type</th>
                                    <th>Risk Amount</th>
                                    <th>Exited Amount</th>
                                    <th id="candleStatusHeader">Candle Contract Status</th>
                                    <th id="riskRewardStatusHeader">RiskReward Contract Status</th>
                                    <th id="candleFactorsHeader">Candle Contract Status Factors</th>
                                    <th id="riskRewardFactorsHeader">RiskReward Contract Status Factors</th>
                                </tr>
                            </thead>
                            <tbody id="contractTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php define('SHOWALERT_ACCESS', true); include 'showadminalert.php'; ?>
    <script>
        function toggleContractFormGroup() {
            const displaySelect = document.getElementById('displaySelect');
            const contractFormGroup = document.getElementById('contractformgroup');
            if (displaySelect.value === 'show') {
                contractFormGroup.style.display = 'block';
            } else {
                contractFormGroup.style.display = 'none';
            }
        }

        // Placeholder for hideProperties and showProperties if not defined in contracthistoryjs.php
        function hideProperties() {
            // Implement or remove if defined in contracthistoryjs.php
            console.log('hideProperties called');
        }

        function showProperties() {
            // Implement or remove if defined in contracthistoryjs.php
            console.log('showProperties called');
        }

        // Initial call to set the correct state on page load
        toggleContractFormGroup();
    </script>
    <?php include 'contracthistoryjs.php'; ?>
    <?php include 'adminpassauthentication.php'; ?>
</body>
</html>