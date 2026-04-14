<?php
// Authentication functions

function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        // Store current URL for redirect after login
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit();
    }
}

function adminLogin($username, $password) {
    global $pdo;
    
    try {
        // Prepare SQL statement with prepared statement
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verify password
        if ($admin && password_verify($password, $admin['password'])) {
            // Regenerate session ID for security
            session_regenerate_id(true);
            
            // Set session variables
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['login_time'] = time();
            
            // Clear any redirect URL
            unset($_SESSION['redirect_url']);
            
            return true;
        }
        return false;
    } catch (PDOException $e) {
        // Log error (in production, use proper logging)
        error_log("Login error: " . $e->getMessage());
        return false;
    }
}

function adminLogout() {
    // Unset all session variables
    $_SESSION = array();
    
    // Destroy session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy session
    session_destroy();
}

// Check for session timeout (optional)
function checkSessionTimeout($timeout_minutes = 30) {
    if (isset($_SESSION['login_time'])) {
        $elapsed_time = time() - $_SESSION['login_time'];
        if ($elapsed_time > ($timeout_minutes * 60)) {
            adminLogout();
            return false;
        }
        // Update last activity time
        $_SESSION['login_time'] = time();
    }
    return true;
}

// Check if user is admin (for authorization)
function isAdminUser($admin_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT id FROM admin WHERE id = ?");
        $stmt->execute([$admin_id]);
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        return false;
    }
}
?>