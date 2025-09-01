<style>
    /* Core layout styles */
/* Core layout styles */
html, body {
    -webkit-user-select: none;
    -ms-user-select: none;
    margin: 0;
    padding: 0;
    height: 100vh;
    overflow: hidden; /* Disable body scrolling */
    font-family: 'Inter', sans-serif;
    -webkit-text-size-adjust: none;
    text-size-adjust: none;
    user-select: none;
    touch-action: manipulation;
    overscroll-behavior: none;
    background-color: var(--background-color);
    color: var(--text-color);
}

/* Define root variables for light mode */
:root {
    --background-color: #fff;
    --text-color: #333;
    --border-color: #ddd;
    --table-header-bg: #007bff;
    --table-header-text: #fff;
    --table-hover-bg: #f5f5f5;
    --no-results-color: #666;
    --contract-button-bg: #007bff;
    --contract-button-hover-bg: #0056b3;
    --input-bg: #fff;
    --input-border: #ddd;
    --input-text: #333;
    --suggestions-bg: #fff;
    --suggestions-hover-bg: #f0f0f0;
    --popup-bg: #fff;
    --popup-text: #333;
    --popup-overlay: rgba(0, 0, 0, 0.5);
    --delete-button-bg: #dc3545;
    --delete-button-hover-bg: #c82333;
    --confirm-button-bg: #28a745;
    --confirm-button-hover-bg: #218838;
    --cancel-button-bg: #dc3545;
    --cancel-button-hover-bg: #c82333;
    --table-bg: #fff;
    --table-shadow: rgba(0, 0, 0, 0.1);
    --table-border: #ddd;
    --title-color: #333;
}

/* Dark mode variables */
@media (prefers-color-scheme: dark) {
    :root {
        --background-color: #222;
        --text-color: #fff;
        --border-color: #666;
        --table-header-bg: #0056b3;
        --table-header-text: #fff;
        --table-hover-bg: #555;
        --no-results-color: #ccc;
        --contract-button-bg: #4da8ff;
        --contract-button-hover-bg: #2a8cff;
        --input-bg: #333;
        --input-border: #666;
        --input-text: #fff;
        --suggestions-bg: #333;
        --suggestions-hover-bg: #444;
        --popup-bg: #333;
        --popup-text: #fff;
        --popup-overlay: rgba(0, 0, 0, 0.7);
        --delete-button-bg: #dc3545;
        --delete-button-hover-bg: #c82333;
        --confirm-button-bg: #28a745;
        --confirm-button-hover-bg: #218838;
        --cancel-button-bg: #dc3545;
        --cancel-button-hover-bg: #c82333;
        --table-bg: #444;
        --table-shadow: rgba(0, 0, 0, 0.2);
        --table-border: #666;
        --title-color: #fff;
    }
}

/* Main content */
.main-content {
    width: 100%;
    height: 100vh;
    display: flex;
    overflow-y: hidden; /* hide vertical scrolling for main content */
    scrollbar-width: none; /* Hide scrollbar in Firefox */
    -ms-overflow-style: none; /* Hide scrollbar in IE/Edge */
}

.main-content::-webkit-scrollbar {
    display: none; /* Hide scrollbar in Chrome/Safari */
}

/* Admin panel styles */
.admin-panel {
    flex: 1;
    display: flex;
    flex-direction: column;
    height: 100%;
    width: 100%;
}

.admin-header {
    display: flex;
    max-width: 100%;
    align-items: center;
    padding: 15px;
    border-bottom: 1px solid var(--border-color);
}

.admin-title {
    margin: 0;
    font-size: 1.5em;
    color: var(--title-color);
    display: flex;
    width: 100%;
    justify-content: center;
}

/* Contracts container */
.contracts-container {
    padding: 20px;
    margin-bottom: 80px;
    max-width: 100%; /* Ensure full width of parent */
    overflow-x: auto; /* Allow horizontal scrolling */
    scrollbar-width: none; /* Hide scrollbar in Firefox */
    -ms-overflow-style: none; /* Hide scrollbar in IE/Edge */
}

.contracts-container::-webkit-scrollbar {
    display: none; /* Hide scrollbar in Chrome/Safari */
}

/* Update contract button to match input width */
.contract-button {
    width: 100%; /* Full width of parent */
    padding: 10px;
    background-color: var(--contract-button-bg);
    color: var(--table-header-text);
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 1em;
    box-sizing: border-box; /* Ensure padding doesn't affect width */
    transition: background-color 0.2s;
}

.contract-button:hover {
    background-color: var(--contract-button-hover-bg);
}

/* Contract form group */
.contract-form-group {
    margin-bottom: 15px;
}

.contract-form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: var(--text-color);
}

.action-select, .contract-input {
    width: 100%; /* Full width of parent */
    padding: 8px;
    border: 1px solid var(--input-border);
    border-radius: 4px;
    font-size: 1em;
    background-color: var(--input-bg);
    color: var(--input-text);
    box-sizing: border-box; /* Ensure consistent width calculation */
}

/* Market suggestions */
.market-suggestions {
    position: absolute;
    background: var(--suggestions-bg);
    max-height: 200px;
    overflow-y: auto;
    width: calc(100% - 16px); /* Match input/select width minus padding */
    max-width: none; /* Ensure suggestions match form width */
    z-index: 1000;
    color: var(--text-color);
}

.suggestion-item {
    padding: 8px;
    cursor: pointer;
}

.suggestion-item:hover {
    background-color: var(--suggestions-hover-bg);
}

/* Contract table */
.contract-table {
    width: 100%;
    border-collapse: collapse;
    overflow-x: hidden;
    margin-top: 20px;
    background-color: var(--table-bg);
    box-shadow: 0 2px 4px var(--table-shadow);
}

/* Wrapper for table to enable horizontal scrolling */
.contract-list {
    overflow-x: auto;
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE/Edge */
}

.contract-list::-webkit-scrollbar {
    display: none; /* Chrome/Safari */
}

.contract-table th, .contract-table td {
    padding: 12px 20px;
    text-align: left;
    border-bottom: 1px solid var(--table-border);
    min-width: 120px;
    color: var(--text-color);
}

.contract-table th {
    background-color: var(--table-header-bg);
    color: var(--table-header-text);
    font-weight: bold;
    position: sticky;
    top: 0;
    z-index: 1;
}

.contract-table tr:hover {
    background-color: var(--table-hover-bg);
}

.contract-table .no-results {
    text-align: center;
    padding: 20px;
    color: var(--no-results-color);
}

.action-button.delete {
    padding: 6px 12px;
    background-color: var(--delete-button-bg);
    color: var(--table-header-text);
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.action-button.delete:hover {
    background-color: var(--delete-button-hover-bg);
}

/* Table title */
#contractTableTitle {
    font-size: 1.5em;
    margin-bottom: 10px;
    color: var(--title-color);
    position: sticky;
    top: 0;
    left: 0;
    background-color: inherit;
    z-index: 1;
}

/* Popup */
.popup {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--popup-overlay);
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.popup-content {
    background: var(--popup-bg);
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    max-width: 400px;
    width: 90%;
    box-shadow: 0 4px 8px var(--table-shadow);
    transform: scale(0);
    transition: transform 0.3s ease-in-out;
}

.popup.active .popup-content {
    transform: scale(1);
}

.popup.closing .popup-content {
    transform: scale(0);
}

/* Ensure popup text is readable */
.popup-content p {
    color: var(--popup-text);
}

.popup-buttons {
    margin-top: 20px;
}

.popup-button {
    padding: 10px 20px;
    margin: 0 10px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 1em;
}

.popup-button.confirm {
    background: var(--confirm-button-bg);
    color: var(--table-header-text);
}

.popup-button.confirm:hover {
    background: var(--confirm-button-hover-bg);
}

.popup-button.cancel {
    background: var(--cancel-button-bg);
    color: var(--table-header-text);
}

.popup-button.cancel:hover {
    background: var(--cancel-button-hover-bg);
}

.menu-button {
    cursor: pointer;
    font-size: 1.5em;
    display: none;
}

/* Responsive adjustments */
@media (max-width: 437px) {
    .contract-table th, .contract-table td {
        padding: 8px 12px;
        font-size: 0.9em;
        min-width: 80px;
    }
    .action-select, .contract-input {
        width: 100%; /* Ensure full width on small screens */
    }
    .contract-button {
        width: 100%; /* Ensure button matches on small screens */
    }
    .market-suggestions {
        width: calc(100% - 16px); /* Adjust for small screens */
        max-width: none; /* Remove max-width constraint */
    }
    .menu-button {
        cursor: pointer;
        font-size: 1.5em;
        display: flex;
        padding: 0px 5px;
    }
}
</style>