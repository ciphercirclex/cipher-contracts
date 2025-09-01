<?php
header('Content-Type: application/javascript');
?>
<script>
//contracthistoryjs.php Update pair options for fetch page
function updatePairOptions() {
    const marketSelect = document.getElementById('fetchMarketSelect');
    const pairSelect = document.getElementById('fetchPairSelect');

    if (!marketSelect || !pairSelect) {
        console.warn('Market or Pair select element not found');
        return;
    }

    const market = marketSelect.value;

    fetch('fetch_contracthistory.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `market=${encodeURIComponent(market)}`
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            pairSelect.innerHTML = '<option value="all">All Pairs</option>';
            data.pairs.forEach(pair => {
                const option = document.createElement('option');
                option.value = pair;
                option.textContent = pair;
                pairSelect.appendChild(option);
            });
        } else {
            console.error('Error fetching pairs:', data.message);
        }
    })
    .catch(error => {
        console.error('Error fetching pairs:', error);
    });
}

// Update table headers based on contract agreement selection
function updateTableHeaders() {
    const contractAgreement = document.getElementById('fetchContractAgreementSelect').value;
    const candleStatusHeader = document.getElementById('candleStatusHeader');
    const riskRewardStatusHeader = document.getElementById('riskRewardStatusHeader');
    const candleFactorsHeader = document.getElementById('candleFactorsHeader');
    const riskRewardFactorsHeader = document.getElementById('riskRewardFactorsHeader');

    if (contractAgreement === 'both') {
        candleStatusHeader.style.display = '';
        riskRewardStatusHeader.style.display = '';
        candleFactorsHeader.style.display = '';
        riskRewardFactorsHeader.style.display = '';
    } else if (contractAgreement === 'candle') {
        candleStatusHeader.style.display = '';
        riskRewardStatusHeader.style.display = 'none';
        candleFactorsHeader.style.display = '';
        riskRewardFactorsHeader.style.display = 'none';
    } else if (contractAgreement === 'riskreward') {
        candleStatusHeader.style.display = 'none';
        riskRewardStatusHeader.style.display = '';
        candleFactorsHeader.style.display = 'none';
        riskRewardFactorsHeader.style.display = '';
    }
}

// Update status options label based on contract agreement selection
function updateStatusOptions() {
    const contractAgreement = document.getElementById('fetchContractAgreementSelect').value;
    const statusLabel = document.querySelector('label[for="fetchContractStatusSelect"]');
    if (contractAgreement === 'both') {
        statusLabel.textContent = 'Contract Status (Both)';
    } else if (contractAgreement === 'candle') {
        statusLabel.textContent = 'Candle Contract Status';
    } else if (contractAgreement === 'riskreward') {
        statusLabel.textContent = 'RiskReward Contract Status';
    }
    updateTableHeaders();
}

// Fetch contract history
function fetchContractHistory() {
    const marketSelect = document.getElementById('fetchMarketSelect');
    const timeframeSelect = document.getElementById('fetchTimeframeSelect');
    const pairSelect = document.getElementById('fetchPairSelect');
    const contractAgreementSelect = document.getElementById('fetchContractAgreementSelect');
    const contractStatusSelect = document.getElementById('fetchContractStatusSelect');
    const tableBody = document.getElementById('contractTableBody');
    const tableTitle = document.getElementById('contractTableTitle');

    if (!marketSelect || !timeframeSelect || !pairSelect || !contractAgreementSelect || 
        !contractStatusSelect || !tableBody || !tableTitle) {
        console.error('Required elements for fetching contract history not found');
        return;
    }

    const market = marketSelect.value;
    const timeframe = timeframeSelect.value;
    const pair = pairSelect.value;
    const contractAgreement = contractAgreementSelect.value;
    const contractStatus = contractStatusSelect.value;

    fetch('fetch_contracthistory.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `market=${encodeURIComponent(market)}&timeframe=${encodeURIComponent(timeframe)}&pair=${encodeURIComponent(pair)}&contract_agreement=${encodeURIComponent(contractAgreement)}&contract_status=${encodeURIComponent(contractStatus)}`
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
            if (data.contracts.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="9" class="no-results">No contracts found</td></tr>';
            } else {
                data.contracts.forEach(contract => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${contract.pair || ''}</td>
                        <td>${contract.timeframe || ''}</td>
                        <td>${contract.order_type || ''}</td>
                        <td>${contract.risk_amount || ''}</td>
                        <td>${contract.exited_amount || ''}</td>
                        ${contractAgreement === 'both' || contractAgreement === 'candle' ? `<td>${contract.candle_contract_status || ''}</td>` : ''}
                        ${contractAgreement === 'both' || contractAgreement === 'riskreward' ? `<td>${contract.riskreward_contract_status || ''}</td>` : ''}
                        ${contractAgreement === 'both' || contractAgreement === 'candle' ? `<td>${contract.candle_contract_status_factors || ''}</td>` : ''}
                        ${contractAgreement === 'both' || contractAgreement === 'riskreward' ? `<td>${contract.riskreward_contract_status_factors || ''}</td>` : ''}
                    `;
                    tableBody.appendChild(row);
                });
            }
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        alert('Error fetching contract history: ' + error.message);
    });
}


// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    const marketSelect = document.getElementById('fetchMarketSelect');
    if (marketSelect) {
        updatePairOptions();
        updateStatusOptions();
        fetchContractHistory();
    }
});
</script>