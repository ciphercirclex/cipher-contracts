<?php
// adminpassdb.php

// Start session
session_start();

// Establish database connection
include 'cipherdb.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    error_log("Established PDO connection in adminpassdb.php");
} catch (PDOException $e) {
    error_log('Database connection error in adminpassdb.php: ' . $e->getMessage());
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Database connection error']);
    exit;
}

// Create adminauthentication table if it doesn't exist
try {
    $createTableQuery = "
        CREATE TABLE IF NOT EXISTS adminauthentication (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) NOT NULL DEFAULT 'ciphercirclex12@gmail.com',
            password VARCHAR(255) NOT NULL DEFAULT '@ciphercircleadminauthenticator#',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    $pdo->exec($createTableQuery);
    error_log("adminauthentication table checked/created successfully");

    // Check if default admin credentials exist, if not insert them
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM adminauthentication WHERE email = ?");
    $stmt->execute(['ciphercirclex12@gmail.com']);
    if ($stmt->fetchColumn() == 0) {
        $stmt = $pdo->prepare("INSERT INTO adminauthentication (email, password) VALUES (?, ?)");
        $stmt->execute(['ciphercirclex12@gmail.com', '@ciphercircleadminauthenticator#']);
        error_log("Inserted default admin credentials into adminauthentication table");
    }
} catch (PDOException $e) {
    error_log('Database error in adminpassdb.php: ' . $e->getMessage());
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')]);
    exit;
}

// Handle requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'authenticate') {
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';

        if (empty($email) || empty($password)) {
            echo json_encode(['status' => 'error', 'message' => 'Email and password are required']);
            exit;
        }

        try {
            $stmt = $pdo->prepare("SELECT password FROM adminauthentication WHERE email = ?");
            $stmt->execute([$email]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin && $admin['password'] === $password) {
                // Set session variables on successful authentication
                $_SESSION['admin_authenticated'] = true;
                $_SESSION['admin_email'] = $email;
                $_SESSION['last_activity'] = time(); // Track last activity time
                echo json_encode(['status' => 'success', 'message' => 'Authentication successful']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Invalid email or password']);
            }
        } catch (PDOException $e) {
            error_log('Authentication error in adminpassdb.php: ' . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => 'Authentication error']);
        }
    } elseif ($action === 'check_session') {
        // Check if session is active and not expired
        if (isset($_SESSION['admin_authenticated']) && $_SESSION['admin_authenticated'] === true) {
            $current_time = time();
            $last_activity = isset($_SESSION['last_activity']) ? $_SESSION['last_activity'] : 0;
            // Consider session active if last activity was within 5 minutes
            if (($current_time - $last_activity) < (5 * 60)) {
                $_SESSION['last_activity'] = $current_time; // Update last activity
                echo json_encode(['status' => 'success', 'message' => 'Session is active']);
            } else {
                // Session expired due to inactivity
                session_unset();
                session_destroy();
                echo json_encode(['status' => 'error', 'message' => 'Session expired']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No active session']);
        }
    } elseif ($action === 'logout') {
        // Invalidate session
        session_unset();
        session_destroy();
        echo json_encode(['status' => 'success', 'message' => 'Session terminated']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
    }
    exit;
}
?>