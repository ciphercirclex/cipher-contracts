<?php
// contracts_lotsizeandrisk.php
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
                <h1 class="admin-title">Submit Lot Size and Risk</h1>
                <div style="width: 24px;"></div>
            </div>
            <div class="contracts-container">
                <form id="lotSizeAndRiskForm" onsubmit="submitLotSizeAndRisk(event)">
                    <div class="contract-form-group">
                        <label for="marketSelect">Market</label>
                        <select id="marketSelect" class="action-select" onchange="updatePairOptions()">
                            <option value="forex" selected>Forex</option>
                            <option value="deriv">Deriv</option>
                        </select>
                    </div>
                    <div class="contract-form-group">
                        <label for="pairSelect">Pair</label>
                        <select id="pairSelect" class="action-select">
                            <!-- Options will be populated dynamically -->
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
                        <label for="lotSizeInput">Lot Size</label>
                        <input type="text" id="lotSizeInput" class="contract-input" placeholder="Enter lot size">
                    </div>
                    <div class="contract-form-group">
                        <label for="allowedRiskInput">Allowed Risk</label>
                        <input type="text" id="allowedRiskInput" class="contract-input" placeholder="Enter allowed risk">
                    </div>
                    <button type="submit" class="contract-button">Submit Lot Size and Risk</button>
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
    <?php include 'contracts_lotsizeandriskjs.php'; ?>
    <?php include 'adminpassauthentication.php'; ?>
</body>
</html>