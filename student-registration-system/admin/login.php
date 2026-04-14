<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

// Redirect if already logged in
if (isAdminLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$username = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Validate input
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password';
    } else {
        // Attempt login
        if (adminLogin($username, $password)) {
            // Login successful - redirect to dashboard
            header('Location: dashboard.php');
            exit();
        } else {
            // Login failed
            $error = 'Invalid username or password';
            // For security, don't specify which one was wrong
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Student Registration System</title>
    <link rel="stylesheet" href="../public/css/style.css">
    <style>
        .login-container {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            border-left: 4px solid #dc3545;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            border-left: 4px solid #28a745;
        }
        
        .credentials-info {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #ffc107;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
        }
        
        .demo-credentials {
            font-size: 0.85rem;
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin-top: 15px;
            border: 1px dashed #dee2e6;
        }
        
        .demo-credentials strong {
            color: #dc3545;
        }
        
        .form-footer {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container login-container">
        <header>
            <h1>🔐 Admin Login</h1>
        </header>
        
        <main>
            <?php 
            // Show setup message if database is empty
            try {
                $stmt = $pdo->query("SELECT COUNT(*) as count FROM admin");
                $result = $stmt->fetch();
                if ($result['count'] == 0): ?>
                    <div class="credentials-info">
                        <strong>⚠️ No admin users found!</strong><br>
                        Please run the setup script first:<br>
                        <a href="../setup-database.php" style="color: #856404; text-decoration: underline;">
                            Click here to setup database and create admin user
                        </a>
                    </div>
                <?php endif; 
            } catch (Exception $e) {
                // Database error - show setup link
                ?>
                <div class="error-message">
                    <strong>Database Error!</strong><br>
                    Please run setup first:<br>
                    <a href="../setup-database.php" style="color: #721c24; text-decoration: underline;">
                        Setup Database
                    </a>
                </div>
                <?php
            }
            ?>
            
            <?php if ($error): ?>
                <div class="error-message">
                    <strong>Login Failed!</strong><br>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php 
            // Show demo credentials for first-time users
            // Remove this section in production
            if (isset($_GET['demo']) && $_GET['demo'] == 1): ?>
                <div class="demo-credentials">
                    <strong>DEMO CREDENTIALS:</strong><br>
                    Username: <strong>admin</strong><br>
                    Password: <strong>admin123</strong><br>
                    <small>Change these credentials after first login!</small>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="loginForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required 
                           value="<?php echo htmlspecialchars($username); ?>"
                           placeholder="Enter admin username">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Enter your password">
                </div>
                
                <button type="submit" class="btn">Login</button>
                
                <div class="form-footer">
                    <div class="back-link">
                        <a href="../index.php">← Back to Home</a> | 
                        <a href="login.php?demo=1">Show Demo Credentials</a>
                    </div>
                </div>
            </form>
        </main>
    </div>
    
    <script>
        // Simple form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            
            if (username === '' || password === '') {
                e.preventDefault();
                alert('Please fill in both username and password fields');
                return false;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = 'Logging in...';
            submitBtn.disabled = true;
            
            return true;
        });
    </script>
</body>
</html>