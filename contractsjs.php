<?php
// contractsjs.php
header('Content-Type: application/javascript');
?>
<script>
// Fallback showAlert function
if (typeof showAlert !== 'function') {
    function showAlert(message, type = 'info') {
        alert(`[${type.toUpperCase()}] ${message}`);
    }
}

// Utility function to format contract data
function formatContractData(marketName, contractType, timeframe, orderType, entryPrice, exitPrice, exitLimitPrice) {
    return `contract type: ${contractType}, market name: ${marketName}, timeframe: ${timeframe}, order type: ${orderType}, entry price: ${entryPrice}, exit price: ${exitPrice}, exit-limit price: ${exitLimitPrice}`;
}

// Update pair options based on selected market and contract
async function updatePairOptions() {
    const marketSelect = document.getElementById('fetchMarketSelect');
    const contractSelect = document.getElementById('fetchContractSelect');
    const pairSelect = document.getElementById('fetchPairSelect');
    if (!marketSelect || !contractSelect || !pairSelect) {
        return;
    }

    const columnName = `${marketSelect.value}_${contractSelect.value}contracts`;
    pairSelect.innerHTML = '<option value="all" selected>All Pairs</option>';

    try {
        const response = await fetch('contracts_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=get_pairs&column=${encodeURIComponent(columnName)}`
        });
        const data = await response.json();
        if (data.status === 'success' && data.pairs && data.pairs.length > 0) {
            data.pairs.forEach(pair => {
                const option = document.createElement('option');
                option.value = pair;
                option.textContent = pair;
                pairSelect.appendChild(option);
            });
        }
    } catch (error) {
        showAlert('Failed to fetch pairs: ' + error.message, 'error');
    }
}

// Validate price inputs
function validatePriceInput(value) {
    return /^[0-9]+(\.[0-9]+)?$/.test(value);
}

// Submit contract
async function submitContract(event) {
    event.preventDefault();
    const marketSelect = document.getElementById('marketSelect');
    const contractSelect = document.getElementById('contractSelect');
    const timeframeSelect = document.getElementById('timeframeSelect');
    const orderTypeSelect = document.getElementById('orderTypeSelect');
    const marketInput = document.getElementById('marketInput');
    const entryPrice = document.getElementById('entryPrice');
    const exitPrice = document.getElementById('exitPrice');
    const exitLimitPrice = document.getElementById('exitLimitPrice');

    if (!marketSelect || !contractSelect || !timeframeSelect || !orderTypeSelect || !marketInput || !entryPrice || !exitPrice || !exitLimitPrice) {
        showAlert('Required form elements missing', 'error');
        return;
    }

    const market = marketSelect.value;
    const contractType = contractSelect.value;
    const timeframe = timeframeSelect.value;
    const orderType = orderTypeSelect.value;
    const marketName = marketInput.value.trim();
    const entryPriceValue = entryPrice.value.trim();
    const exitPriceValue = exitPrice.value.trim();
    const exitLimitPriceValue = exitLimitPrice.value.trim();

    if (!marketName) {
        showAlert('Market name cannot be empty', 'error');
        return;
    }
    if (!timeframe) {
        showAlert('Timeframe must be selected', 'error');
        return;
    }
    if (!orderType) {
        showAlert('Order type must be selected', 'error');
        return;
    }
    if (!entryPriceValue || !validatePriceInput(entryPriceValue)) {
        showAlert('Entry price must be a valid number (e.g., 123.45)', 'error');
        return;
    }
    if (!exitPriceValue || !validatePriceInput(exitPriceValue)) {
        showAlert('Exit price must be a valid number (e.g., 123.45)', 'error');
        return;
    }
    if (!exitLimitPriceValue || !validatePriceInput(exitLimitPriceValue)) {
        showAlert('Exit limit price must be a valid number (e.g., 123.45)', 'error');
        return;
    }

    const contractData = formatContractData(marketName, contractType, timeframe, orderType, entryPriceValue, exitPriceValue, exitLimitPriceValue);
    const columnName = `${market}_${contractType}contracts`;

    try {
        const response = await fetch('contracts_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=submit_contract&column=${encodeURIComponent(columnName)}&contract_data=${encodeURIComponent(contractData)}&timeframe=${encodeURIComponent(timeframe)}&order_type=${encodeURIComponent(orderType)}&entry_price=${encodeURIComponent(entryPriceValue)}`
        });
        const data = await response.json();
        if (data.status === 'success') {
            showAlert(data.message || 'Contract submitted successfully');
            marketInput.value = '';
            entryPrice.value = '';
            exitPrice.value = '';
            exitLimitPrice.value = '';
            timeframeSelect.value = '5minutes';
            orderTypeSelect.value = 'buy_limit';
            window.location.href = `contracts_fetch.php?market=${encodeURIComponent(market)}&contract=${encodeURIComponent(contractType)}`;
        } else {
            showAlert(data.message || 'Error submitting contract: ' + (data.error || 'Unknown error'), 'error');
        }
    } catch (error) {
        showAlert('Failed to submit contract: ' + error.message, 'error');
    }
}

// Parse contract data to extract fields
function parseContractData(contract) {
    if (!contract) {
        return { marketName: 'N/A', timeframe: 'N/A', orderType: 'N/A', entryPrice: 'N/A', exitPrice: 'N/A', exitLimitPrice: 'N/A' };
    }
    const parts = contract.split(', ');
    const marketName = parts.find(part => part.startsWith('market name: '))?.replace('market name: ', '') || 'N/A';
    const timeframe = parts.find(part => part.startsWith('timeframe: '))?.replace('timeframe: ', '') || 'N/A';
    const orderType = parts.find(part => part.startsWith('order type: '))?.replace('order type: ', '') || 'N/A';
    const entryPrice = parts.find(part => part.startsWith('entry price: '))?.replace('entry price: ', '') || 'N/A';
    const exitPrice = parts.find(part => part.startsWith('exit price: '))?.replace('exit price: ', '') || 'N/A';
    const exitLimitPrice = parts.find(part => part.startsWith('exit-limit price: '))?.replace('exit-limit price: ', '') || 'N/A';
    return { marketName, timeframe, orderType, entryPrice, exitPrice, exitLimitPrice };
}

// Fetch and display contracts
async function fetchContracts() {
    const marketSelect = document.getElementById('fetchMarketSelect');
    const contractSelect = document.getElementById('fetchContractSelect');
    const pairSelect = document.getElementById('fetchPairSelect');
    const timeframeSelect = document.getElementById('fetchTimeframeSelect');
    const contractTableBody = document.getElementById('contractTableBody');
    const contractTableTitle = document.getElementById('contractTableTitle');
    if (!marketSelect || !contractSelect || !pairSelect || !timeframeSelect || !contractTableBody || !contractTableTitle) {
        showAlert('Required elements for fetching contracts missing', 'error');
        return;
    }

    const market = marketSelect.value;
    const contractType = contractSelect.value;
    const pair = pairSelect.value;
    const timeframe = timeframeSelect.value;
    const columnName = `${market}_${contractType}contracts`;

    contractTableTitle.textContent = `${market.charAt(0).toUpperCase() + market.slice(1)} ${contractType.charAt(0).toUpperCase() + contractType.slice(1)} Contracts${pair !== 'all' ? ` - ${pair}` : ''}${timeframe !== 'all' ? ` - ${timeframe}` : ''}`;

    try {
        const response = await fetch('contracts_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=get_contracts&column=${encodeURIComponent(columnName)}&pair=${encodeURIComponent(pair)}&timeframe=${encodeURIComponent(timeframe)}`
        });
        const data = await response.json();
        if (data.status === 'success') {
            displayContracts(data.contracts || [], market, contractType, columnName);
        } else {
            showAlert(data.message || 'Error fetching contracts: ' + (data.error || 'Unknown error'), 'error');
            contractTableBody.innerHTML = '<tr><td colspan="7" class="no-results">No contracts found</td></tr>';
        }
    } catch (error) {
        showAlert('Failed to fetch contracts: ' + error.message, 'error');
        contractTableBody.innerHTML = '<tr><td colspan="7" class="no-results">No contracts found</td></tr>';
    }
}

// Display contracts
function displayContracts(contracts, market, contractType, columnName) {
    const contractTableBody = document.getElementById('contractTableBody');
    if (!contractTableBody) {
        showAlert('Contract table body missing', 'error');
        return;
    }
    contractTableBody.innerHTML = '';
    if (!contracts || contracts.length === 0) {
        contractTableBody.innerHTML = '<tr><td colspan="7" class="no-results">No contracts found</td></tr>';
        return;
    }
    contracts.forEach((contract, index) => {
        const contractData = contract[columnName];
        const timeframe = contract.timeframe || 'N/A';
        const orderType = contract.order_type || 'N/A';
        if (!contractData) {
            return;
        }
        const parsedData = parseContractData(contractData);
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${parsedData.marketName}</td>
            <td>${timeframe}</td>
            <td>${orderType}</td>
            <td>${parsedData.entryPrice}</td>
            <td>${parsedData.exitPrice}</td>
            <td>${parsedData.exitLimitPrice}</td>
            <td><button class="action-button delete" onclick="showDeleteConfirm('${market}', '${contractType}', '${encodeURIComponent(contractData)}', ${index})">Delete</button></td>
        `;
        contractTableBody.appendChild(row);
    });
}

// Show delete confirmation popup
function showDeleteConfirm(market, contractType, contractData, index) {
    const popup = document.getElementById('deleteConfirmPopup');
    const message = document.getElementById('deleteConfirmMessage');
    if (!popup || !message) {
        showAlert('Popup elements missing', 'error');
        return;
    }
    message.textContent = `Are you sure you want to delete the ${market} market ${contractType} contract?`;
    popup.classList.remove('closing');
    popup.style.display = 'flex';
    setTimeout(() => popup.classList.add('active'), 10);

    const confirmButton = document.getElementById('confirmDelete');
    const cancelButton = document.getElementById('cancelDelete');
    if (!confirmButton || !cancelButton) {
        showAlert('Popup button elements missing', 'error');
        return;
    }
    confirmButton.onclick = () => deleteContract(market, contractType, contractData, index);
    cancelButton.onclick = () => {
        popup.classList.remove('active');
        popup.classList.add('closing');
        setTimeout(() => {
            popup.style.display = 'none';
            popup.classList.remove('closing');
        }, 300);
    };
}

// Delete contract
async function deleteContract(market, contractType, contractData, index) {
    const columnName = `${market}_${contractType}contracts`;
    const popup = document.getElementById('deleteConfirmPopup');
    try {
        const response = await fetch('contracts_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=delete_contract&column=${encodeURIComponent(columnName)}&index=${index}`
        });
        const data = await response.json();
        if (data.status === 'success') {
            showAlert(data.message || 'Contract deleted successfully');
            popup.classList.remove('active');
            popup.classList.add('closing');
            setTimeout(() => {
                popup.style.display = 'none';
                popup.classList.remove('closing');
                fetchContracts();
                updatePairOptions();
            }, 300);
        } else {
            showAlert(data.message || 'Error deleting contract: ' + (data.error || 'Unknown error'), 'error');
        }
    } catch (error) {
        showAlert('Failed to delete contract: ' + error.message, 'error');
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('fetchMarketSelect')) {
        const urlParams = new URLSearchParams(window.location.search);
        const market = urlParams.get('market') || 'forex';
        const contract = urlParams.get('contract') || 'bouncestream';
        const timeframe = urlParams.get('timeframe') || 'all';
        const marketSelect = document.getElementById('fetchMarketSelect');
        const contractSelect = document.getElementById('fetchContractSelect');
        const timeframeSelect = document.getElementById('fetchTimeframeSelect');
        if (marketSelect && contractSelect && timeframeSelect) {
            marketSelect.value = market;
            contractSelect.value = contract;
            timeframeSelect.value = timeframe;
            updatePairOptions();
            fetchContracts();
        }
    }
});
</script>