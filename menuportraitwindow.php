<!-- menuportraitwindow.php -->
<div class="portrait-menu" id="portraitMenu">
    <div class="portrait-menu-content">
        <h2 class="portrait-menu-title">Contracts</h2>
        <button class="portrait-menu-button" onclick="location.href='contracthistory_fetch.php'">Contracts History</button>
        <button class="portrait-menu-button" onclick="location.href='contracts_fetch.php'">Contracts Signals</button>
        <button class="portrait-menu-button" onclick="location.href='contracts_lotsizeandrisk_fetch.php'">Lot Size and Risk</button>
        <button class="portrait-menu-button" onclick="location.href='contracthistory.php'">Update Contracts History</button>
        <button class="portrait-menu-button" onclick="location.href='index.php'">Submit Contracts Signals</button>
        <button class="portrait-menu-button" onclick="location.href='contracts_lotsizeandrisk.php'">Update Lot Size and Risk</button>
    </div>
</div>
<div class="portrait-menu-overlay" onclick="closeSidebar()"></div>

<style>
/* Root variables for dark and light themes */
:root {
    --background-color: #ffffff; /* Light theme background */
    --text-color: #1a1a1a; /* Light theme text */
    --button-bg: #f5f5f5; /* Light theme button background */
    --button-hover-bg: #e0e0e0; /* Light theme button hover */
    --shadow-color: rgba(0, 0, 0, 0.1); /* Light theme shadow */
    --overlay-bg: rgba(0, 0, 0, 0.5); /* Overlay background */
}

/* Dark theme */
@media (prefers-color-scheme: dark) {
    :root {
        --background-color: #1a1a1a; /* Dark theme background */
        --text-color: #ffffff; /* Dark theme text */
        --button-bg: #2a2a2a; /* Dark theme button background */
        --button-hover-bg: #3a3a3a; /* Dark theme button hover */
        --shadow-color: rgba(0, 0, 0, 0.3); /* Dark theme shadow */
    }
}

/* Portrait menu styles */
.portrait-menu {
    position: fixed;
    top: 0;
    left: -100%; /* Hidden off-screen by default */
    width: 100%;
    max-width: 250px; /* Fixed width for the menu */
    height: 100vh;
    background-color: var(--background-color);
    box-shadow: 2px 0 5px var(--shadow-color);
    z-index: 2000; /* Above other elements */
    transition: left 0.3s ease-in-out;
}

.portrait-menu.active {
    left: 0; /* Slide in when active */
}

/* Portrait menu overlay */
.portrait-menu-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background-color: var(--overlay-bg);
    opacity: 0;
    visibility: hidden;
    z-index: 1999; /* Below menu, above other content */
    transition: opacity 0.3s ease-in-out, visibility 0.3s ease-in-out;
}

.portrait-menu-overlay.active {
    opacity: 1;
    visibility: visible;
}

/* Menu content */
.portrait-menu-content {
    display: flex;
    flex-direction: column;
    padding: 20px;
    gap: 15px;
}

/* Menu title */
.portrait-menu-title {
    font-size: 1.5em;
    font-weight: bold;
    text-align: center;
    color: var(--text-color);
    margin: 0;
    padding: 10px 0;
}

/* Menu buttons */
.portrait-menu-button {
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

.portrait-menu-button:hover {
    background-color: var(--button-hover-bg);
    transform: translateY(-2px);
}

.portrait-menu-button:active {
    transform: translateY(0);
}

/* Exit button specific styling */
.portrait-menu-button.exit-button {
    background-color: #ff4d4d; /* Red for exit button */
    color: #ffffff;
    border: none;
}

.portrait-menu-button.exit-button:hover {
    background-color: #e04343; /* Darker red on hover */
}

/* Hide portrait menu by default, show only on small screens */
@media (min-width: 438px) {
    .portrait-menu, .portrait-menu-overlay {
        display: none;
    }
}

/* Ensure menu visibility on small screens */
@media (max-width: 437px) {
    .portrait-menu, .portrait-menu-overlay {
        display: block;
    }
}
</style>

<script>
// Toggle the portrait menu
function toggleSidebar() {
    const portraitMenu = document.getElementById('portraitMenu');
    const portraitOverlay = document.querySelector('.portrait-menu-overlay');
    portraitMenu.classList.toggle('active');
    portraitOverlay.classList.toggle('active');
}

// Close the portrait menu
function closeSidebar() {
    const portraitMenu = document.getElementById('portraitMenu');
    const portraitOverlay = document.querySelector('.portrait-menu-overlay');
    portraitMenu.classList.remove('active');
    portraitOverlay.classList.remove('active');
}
</script>