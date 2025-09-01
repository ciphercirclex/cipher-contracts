<!-- adminpassauthentication.php -->
<div id="authOverlay" class="auth-overlay" style="display: flex;">
    <div class="auth-modal">
        <h2>Admin Authentication</h2>
        <form id="authForm" onsubmit="authenticateAdmin(event)">
            <div class="form-group">
                <label for="adminEmail">Email:</label>
                <input type="email" id="adminEmail" class="auth-input" placeholder="Enter admin email">
            </div>
            <div class="form-group">
                <label for="adminPassword">Password:</label>
                <input type="password" id="adminPassword" class="auth-input" placeholder="Enter admin password">
            </div>
            <button type="submit" class="auth-button">Login</button>
        </form>
    </div>
</div>

<style>
/* Root variables for light and dark themes */
:root {
    --background-color: #ffffff; /* Light theme background */
    --text-color: #1a1a1a; /* Light theme text */
    --secondary-text-color: #555; /* Light theme secondary text (labels) */
    --input-bg: #f5f5f5; /* Light theme input background */
    --input-border: #ddd; /* Light theme input border */
    --input-focus: #007bff; /* Light theme input focus border */
    --button-bg: #007bff; /* Light theme button background */
    --button-hover-bg: #0056b3; /* Light theme button hover */
    --shadow-color: rgba(0, 0, 0, 0.2); /* Light theme shadow */
    --overlay-bg: rgba(0, 0, 0, 0.5); /* Light theme overlay */
}

/* Dark theme */
@media (prefers-color-scheme: dark) {
    :root {
        --background-color: #1a1a1a; /* Dark theme background */
        --text-color: #ffffff; /* Dark theme text */
        --secondary-text-color: #ccc; /* Dark theme secondary text (labels) */
        --input-bg: #2a2a2a; /* Dark theme input background */
        --input-border: #666; /* Dark theme input border */
        --input-focus: #4da8ff; /* Dark theme input focus border */
        --button-bg: #4da8ff; /* Dark theme button background */
        --button-hover-bg: #2a8cff; /* Dark theme button hover */
        --shadow-color: rgba(0, 0, 0, 0.3); /* Dark theme shadow */
        --overlay-bg: rgba(0, 0, 0, 0.7); /* Dark theme overlay */
    }
}

.auth-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--overlay-bg);
    backdrop-filter: blur(5px);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.auth-modal {
    background: var(--background-color);
    padding: 20px;
    border-radius: 8px;
    width: 100%;
    max-width: 400px;
    box-shadow: 0 4px 8px var(--shadow-color);
    text-align: center;
}

.auth-modal h2 {
    margin: 0 0 20px;
    font-size: 1.5em;
    color: var(--text-color);
}

.form-group {
    margin-bottom: 15px;
    text-align: left;
}

.form-group label {
    display: block;
    font-size: 0.9em;
    color: var(--secondary-text-color);
    margin-bottom: 5px;
}

.auth-input {
    width: 100%;
    padding: 10px;
    font-size: 0.9em;
    background-color: var(--input-bg);
    color: var(--text-color);
    border: 1px solid var(--input-border);
    border-radius: 4px;
    box-sizing: border-box;
    transition: border-color 0.2s;
}

.auth-input:focus {
    border-color: var(--input-focus);
    outline: none;
}

.auth-button {
    width: 100%;
    padding: 10px;
    font-size: 0.9em;
    background-color: var(--button-bg);
    color: var(--text-color);
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.2s;
}

.auth-button:hover {
    background-color: var(--button-hover-bg);
}

@media (max-width: 437px) {
    .auth-modal {
        width: 90%;
        padding: 15px;
    }
    .auth-modal h2 {
        font-size: 1.2em;
    }
    .auth-input, .auth-button {
        font-size: 0.85em;
    }
}
</style>

<script>
    // Authentication function for form submission
    async function authenticateAdmin(event) {
        event.preventDefault();
        const email = document.getElementById('adminEmail').value.trim();
        const password = document.getElementById('adminPassword').value.trim();

        // Validate inputs
        if (!email) {
            showAlert('Email is required', 'error');
            return;
        }
        if (!password) {
            showAlert('Password is required', 'error');
            return;
        }

        try {
            const response = await fetch('adminpassdb.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=authenticate&email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
            });
            const data = await response.json();

            if (data.status === 'success') {
                // Store credentials in localStorage for manual authentication
                document.getElementById('authOverlay').style.display = 'none';
                document.getElementById('adminEmail').value = ''; // Clear email
                document.getElementById('adminPassword').value = ''; // Clear password
            } else {
                showAlert(data.message || 'Invalid email or password', 'error');
            }
        } catch (error) {
            showAlert('Authentication failed: ' + error.message, 'error');
        }
    }

    // Show alert function
    function showAlert(message, type) {
        alert(message); // Replace with custom alert method if needed
    }

    // Check localStorage for credentials on page load
    document.addEventListener('DOMContentLoaded', () => {
        const adminEmail = localStorage.getItem('admin_email');
        const adminPassword = localStorage.getItem('admin_password');
        const expectedEmail = 'ciphercirclex12@gmail.com';
        const expectedPassword = '@ciphercircleadminauthenticator#';

        if (adminEmail === expectedEmail && adminPassword === expectedPassword) {
            document.getElementById('authOverlay').style.display = 'none';
            localStorage.removeItem('admin_email');
            localStorage.removeItem('admin_password');
        } else {
            document.getElementById('authOverlay').style.display = 'flex';
        }
    });
</script>