<?php
//contracts_lotsizeandrisk_fetch.php
require_once 'contracts_lotsizeandrisk_table.php'; // Ensure table is created
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Lot Size and Risk</title>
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
                <h1 class="admin-title">Lot Size and Risk</h1>
                <div style="width: 24px;"></div>
            </div>
            <div class="contracts-container">
                <div class="contracts-container-contents">
                    <div class="contract-form-group">
                        <label for="displaySelect">Properties</label>
                        <select id="displaySelect" class="action-select" onchange="toggleContractFormGroup();">
                            <option value="hide" selected>Hide</option>
                            <option value="show">Show</option>
                        </select>
                    </div>
                    <div id="contractformgroup" style="display: none;">
                        <div class="contract-form-group">
                            <label for="fetchMarketSelect">Market</label>
                            <select id="fetchMarketSelect" class="action-select" onchange="fetchLotSizeAndRisk(); updatePairOptions();">
                                <option value="forex" selected>Forex</option>
                                <option value="deriv">Deriv</option>
                            </select>
                        </div>
                        <div class="contract-form-group">
                            <label for="fetchTimeframeSelect">Timeframe</label>
                            <select id="fetchTimeframeSelect" class="action-select" onchange="fetchLotSizeAndRisk()">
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
                            <select id="fetchPairSelect" class="action-select" onchange="fetchLotSizeAndRisk()">
                                <option value="all" selected>All Pairs</option>
                            </select>
                        </div>
                    </div>
                    <div id="lotSizeAndRiskList" class="contract-list">
                        <h2 id="lotSizeAndRiskTableTitle">Forex Lot Size and Risk History</h2>
                        <table id="lotSizeAndRiskTable" class="contract-table">
                            <thead id="lotSizeAndRiskTableHead">
                                <tr>
                                    <th>Pair</th>
                                    <th>Timeframe</th>
                                    <th>Lot Size</th>
                                    <th>Allowed Risk</th>
                                </tr>
                            </thead>
                            <tbody id="lotSizeAndRiskTableBody"></tbody>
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

        // Initial call to set the correct state on page load
        toggleContractFormGroup();
    </script>
    <?php include 'contracts_lotsizeandriskjs.php'; ?>
    <?php include 'adminpassauthentication.php'; ?>
</body>
</html>