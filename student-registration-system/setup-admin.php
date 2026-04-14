<?php
/**
 * Admin Setup Script
 * Run this to create/update admin user
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'student_registration');

$action = $_GET['action'] ?? 'setup';
$message = '';
$success = false;

try {
    // Connect to database
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME,
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validate
        if (empty($username) || empty($password)) {
            $message = 'Please fill all fields';
        } elseif ($password !== $confirm_password) {
            $message = 'Passwords do not match';
        } elseif (strlen($password) < 6) {
            $message = 'Password must be at least 6 characters';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Check if admin exists
            $stmt = $pdo->prepare("SELECT id FROM admin WHERE username = ?");
            $stmt->execute([$username]);
            
            if ($stmt->rowCount() > 0) {
                // Update existing
                $stmt = $pdo->prepare("UPDATE admin SET password = ? WHERE username = ?");
                $stmt->execute([$hashed_password, $username]);
                $message = "✅ Admin password updated successfully!";
            } else {
                // Create new
                $stmt = $pdo->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
                $stmt->execute([$username, $hashed_password]);
                $message = "✅ Admin user created successfully!";
            }
            $success = true;
        }
    }
    
} catch (PDOException $e) {
    $message = "Database Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Setup - Student Registration System</title>
    <link rel="stylesheet" href="public/css/style.css">
    <style>
        .setup-container {
            max-width: 500px;
            margin: 50px auto;
        }
        
        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        .info {
            background: #d1ecf1;
            color: #0c5460;
            border-left: 4px solid #17a2b8;
        }
        
        .actions {
            margin-top: 20px;
            text-align: center;
        }
        
        .actions a {
            display: inline-block;
            margin: 0 10px;
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        
        .actions a.primary {
            background: #4a00e0;
        }
        
        .default-credentials {
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border: 1px solid #ffc107;
        }
        
        .default-credentials strong {
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container setup-container">
        <header>
            <h1>⚙️ Admin User Setup</h1>
        </header>
        
        <main>
            <?php if ($message): ?>
                <div class="message <?php echo $success ? 'success' : 'error'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!$success): ?>
                <div class="default-credentials">
                    <strong>Default Credentials (if using auto-setup):</strong><br>
                    Username: <strong>admin</strong><br>
                    Password: <strong>admin123</strong><br>
                    <small>Or create your own credentials below:</small>
                </div>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="username">Admin Username</label>
                        <input type="text" id="username" name="username" required 
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : 'admin'; ?>"
                               placeholder="Enter admin username">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required 
                               placeholder="Enter password (min. 6 characters)">
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required 
                               placeholder="Confirm password">
                    </div>
                    
                    <button type="submit" class="btn">Create/Update Admin User</button>
                </form>
            <?php endif; ?>
            
            <div class="actions">
                <?php if ($success): ?>
                    <a href="admin/login.php" class="primary">Go to Admin Login</a>
                <?php endif; ?>
                <a href="index.php">Back to Home</a>
                <a href="setup-database.php">Setup Full Database</a>
            </div>
        </main>
    </div>
</body>
</html>