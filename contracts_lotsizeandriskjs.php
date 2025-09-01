<?php
// contracts_lotsizeandriskjs.php
header('Content-Type: application/javascript');
?>
<script>
// Predefined pairs for each market
const marketPairs = {
    forex: [
        'USDJPY', 'USCAD', 'AUDJPY', 'USDCHF', 'NZDUSD', 'USDCAD', 'GBPUSD', 'NAS100', 'US30', 'Gold'
    ],
    deriv: [
        'Volatility 75 Index', 'Drift Switch Index 10', 'Drift Switch Index 20', 'Drift Switch Index 30', 'Step Index'
    ]
};

// Update pair options based on selected market
function updatePairOptions() {
    const marketSelect = document.getElementById('marketSelect');
    const pairSelect = document.getElementById('pairSelect');

    if (!marketSelect || !pairSelect) {
        console.warn('Market or Pair select element not found');
        return;
    }

    const market = marketSelect.value;
    pairSelect.innerHTML = '<option value="" disabled selected>Select a pair</option>';

    marketPairs[market].forEach(pair => {
        const option = document.createElement('option');
        option.value = pair;
        option.textContent = pair;
        pairSelect.appendChild(option);
    });
}

// Submit lot size and risk
function submitLotSizeAndRisk(event) {
    event.preventDefault();

    const market = document.getElementById('marketSelect').value;
    const pair = document.getElementById('pairSelect').value;
    const timeframe = document.getElementById('timeframeSelect').value;
    const lotSize = document.getElementById('lotSizeInput').value;
    const allowedRisk = document.getElementById('allowedRiskInput').value;

    if (!market || !pair || !timeframe || !lotSize || !allowedRisk) {
        alert('All fields are required');
        return;
    }

    if (!isNumeric(lotSize) || !isNumeric(allowedRisk)) {
        alert('Lot Size and Allowed Risk must be numeric');
        return;
    }

    fetch('submit_lotsizeandrisk.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            market,
            timeframe,
            pair,
            lot_size: lotSize,
            allowed_risk: allowedRisk
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            document.getElementById('lotSizeAndRiskForm').reset();
            updatePairOptions(); // Reset pair select
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        alert('Error submitting lot size and risk: ' + error.message);
    });
}

// Utility function to check if a value is numeric
function isNumeric(value) {
    return !isNaN(parseFloat(value)) && isFinite(value);
}

// Utility function to format number without trailing zeros
function formatNumber(num) {
    if (num === null || num === undefined || num === '') return '';
    const parsed = parseFloat(num);
    if (isNaN(parsed)) return num; // Return original if not a number
    return parsed.toFixed(3).replace(/\.?0+$/, ''); // Remove trailing zeros and decimal point if unnecessary
}

// Fetch lot size and risk history
function fetchLotSizeAndRisk() {
    const marketSelect = document.getElementById('fetchMarketSelect');
    const timeframeSelect = document.getElementById('fetchTimeframeSelect');
    const pairSelect = document.getElementById('fetchPairSelect');
    const tableBody = document.getElementById('lotSizeAndRiskTableBody');
    const tableTitle = document.getElementById('lotSizeAndRiskTableTitle');

    if (!marketSelect || !timeframeSelect || !pairSelect || !tableBody || !tableTitle) {
        console.error('Required elements for fetching lot size and risk history not found');
        return;
    }

    const market = marketSelect.value;
    const timeframe = timeframeSelect.value;
    const pair = pairSelect.value;

    fetch('fetch_lotsizeandrisk.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `market=${encodeURIComponent(market)}&timeframe=${encodeURIComponent(timeframe)}&pair=${encodeURIComponent(pair)}`
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        tableBody.innerHTML = '';
        if (data.success) {
            tableTitle.textContent = data.title;
            if (data.records.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="4" class="no-results">No records found</td></tr>';
            } else {
                data.records.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${record.pair || ''}</td>
                        <td>${record.timeframe || ''}</td>
                        <td>${formatNumber(record.lot_size)}</td>
                        <td>${formatNumber(record.allowed_risk)}</td>
                    `;
                    tableBody.appendChild(row);
                });
            }
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        alert('Error fetching lot size and risk history: ' + error.message);
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    updatePairOptions(); // Populate pair options on load
    const marketSelect = document.getElementById('fetchMarketSelect');
    if (marketSelect) {
        fetchLotSizeAndRisk();
    }
});
</script>