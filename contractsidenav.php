<!-- contractsidenav.php -->
<div class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-title">Contracts and Stats</div>
    </div>
    <ul class="sidebar-menu">
        <li class="contracts-item fetch-contracts"><button onclick="location.href='contracthistory_fetch.php'"><i class="bi bi-reception-4"></i>Contracts History</button></li>
        <li class="contracts-item fetch-contracts"><button onclick="location.href='contracts_fetch.php'"><i class="bi bi-reception-4"></i>Contracts Signals</button></li>
        <li class="contracts-item fetch-contracts"><button onclick="location.href='contracts_lotsizeandrisk_fetch.php'"><i class="bi bi-reception-4"></i>Lot Size and Risk</button></li>
        <li class="home-item"><button onclick="location.href='contracthistory.php'"><i class="bi bi-house"></i>Update Contracts History</button></li>
        <li class="home-item"><button onclick="location.href='index.php'"><i class="bi bi-house"></i>Submit Contracts Signals</button></li>
        <li class="home-item"><button onclick="location.href='contracts_lotsizeandrisk.php'"><i class="bi bi-house"></i>Update Lot Size and Risk</button></li>
        <li style="display: none;"><button onclick="deleteAllData()"><i class="bi bi-trash"></i> Delete all Contracts</button></li>
    </ul>
</div>

<style>
    /* Define root variables for light theme (default) */
    :root {
        --sidebar-bg: #f8f9fa;
        --sidebar-header-border: #ddd;
        --text-color: #333;
        --button-hover-bg: #e9ecef;
        --active-button-bg: #e9ecef;
        --active-button-color: #007bff;
    }

    /* Dark mode variables based on system preference */
    @media (prefers-color-scheme: dark) {
        :root {
            --sidebar-bg: #333;
            --sidebar-header-border: #555;
            --text-color: #fff;
            --button-hover-bg: #444;
            --active-button-bg: #444;
            --active-button-color: #66b0ff;
        }
    }

    /* Sidebar styles */
    .sidebar {
        width: 250px;
        height: 100%;
        overflow-x: hidden;
        overflow-y: auto;
        flex-shrink: 0;
        transition: left 0.3s ease;
        display: flex;
        flex-direction: column;
        background-color: var(--sidebar-bg);
    }

    .sidebar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px;
        border-bottom: 1px solid var(--sidebar-header-border);
        position: sticky;
        top: 0;
        background-color: inherit;
        z-index: 1;
    }

    .sidebar-title {
        font-size: 1.2em;
        font-weight: bold;
        color: var(--text-color);
    }

    .sidebar-menu {
        list-style: none;
        padding: 0;
        margin: 0;
        width: 100%;
        overflow-x: hidden;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .sidebar-menu::-webkit-scrollbar {
        display: none;
    }

    .sidebar-menu li {
        padding: 10px 15px;
    }

    .sidebar-menu li button {
        text-decoration: none;
        color: var(--text-color);
        display: flex;
        align-items: center;
        gap: 10px;
        background: none;
        border: none;
        width: 100%;
        text-align: left;
        font-size: 1em;
        cursor: pointer;
        padding: 5px;
        padding-left: 10px;
    }

    .sidebar-menu li button:hover {
        background-color: var(--button-hover-bg);
    }

    .sidebar-menu li.active button {
        font-weight: bold;
        color: var(--active-button-color);
        background-color: var(--active-button-bg);
    }

    .exit-button {
        cursor: pointer;
        display: none;
        color: var(--text-color);
    }

    /* Responsive adjustments */
    @media (max-width: 437px) {
        .sidebar {
            position: fixed;
            left: -250px;
            top: 0;
            z-index: 1000;
            display: none;
        }
        .exit-button {
            display: block;
        }
        .sidebar.active {
            left: 0;
            display: flex;
        }
    }
</style>