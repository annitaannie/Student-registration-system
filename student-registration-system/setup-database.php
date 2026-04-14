<?php
/**
 * Complete Database Setup with Admin User Creation
 * Run this file once to set up everything
 */

// Database configuration
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'student_registration';

$success_messages = [];
$error_messages = [];

try {
    // Connect to MySQL (without database first)
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 1. Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    $pdo->exec("USE $dbname");
    $success_messages[] = "✅ Database '$dbname' created successfully!";
    
    // 2. Create students table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS students (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id VARCHAR(20) UNIQUE NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            phone VARCHAR(15) NOT NULL,
            course VARCHAR(50) NOT NULL,
            gender ENUM('Male', 'Female', 'Other') NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $success_messages[] = "✅ Students table created successfully!";
    
    // 3. Create admin table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admin (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $success_messages[] = "✅ Admin table created successfully!";
    
    // 4. Create default admin user
    $default_username = 'admin';
    $default_password = 'admin123';
    $hashed_password = password_hash($default_password, PASSWORD_DEFAULT);
    
    // Check if admin already exists
    $stmt = $pdo->prepare("SELECT id FROM admin WHERE username = ?");
    $stmt->execute([$default_username]);
    
    if ($stmt->rowCount() == 0) {
        $stmt = $pdo->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
        $stmt->execute([$default_username, $hashed_password]);
        $success_messages[] = "✅ Default admin user created!";
    } else {
        // Update with default password
        $stmt = $pdo->prepare("UPDATE admin SET password = ? WHERE username = ?");
        $stmt->execute([$hashed_password, $default_username]);
        $success_messages[] = "✅ Admin password reset to default!";
    }
    
    // 5. Create sample student data (optional)
    $sample_student = [
        'student_id' => 'STU001',
        'full_name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '1234567890',
        'course' => 'Computer Science',
        'gender' => 'Male',
        'password' => password_hash('student123', PASSWORD_DEFAULT)
    ];
    
    // Check if sample student exists
    $stmt = $pdo->prepare("SELECT id FROM students WHERE student_id = ?");
    $stmt->execute([$sample_student['student_id']]);
    
    if ($stmt->rowCount() == 0) {
        $stmt = $pdo->prepare("
            INSERT INTO students 
            (student_id, full_name, email, phone, course, gender, password) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $sample_student['student_id'],
            $sample_student['full_name'],
            $sample_student['email'],
            $sample_student['phone'],
            $sample_student['course'],
            $sample_student['gender'],
            $sample_student['password']
        ]);
        $success_messages[] = "✅ Sample student created (STU001)";
    }
    
} catch (PDOException $e) {
    $error_messages[] = "❌ Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - Student Registration System</title>
    <link rel="stylesheet" href="public/css/style.css">
    <style>
        .setup-container {
            max-width: 800px;
            margin: 50px auto;
        }
        
        .message-list {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .message-item {
            padding: 10px;
            margin: 5px 0;
            border-left: 4px solid transparent;
        }
        
        .message-item.success {
            border-left-color: #28a745;
            background: #d4edda;
        }
        
        .message-item.error {
            border-left-color: #dc3545;
            background: #f8d7da;
        }
        
        .credentials-box {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 10px;
            padding: 20px;
            margin: 30px 0;
        }
        
        .credentials-box h3 {
            color: #856404;
            margin-top: 0;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-setup {
            padding: 12px 25px;
            background: #4a00e0;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        
        .btn-setup.secondary {
            background: #6c757d;
        }
        
        .btn-setup:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        
        .system-ready {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            margin: 30px 0;
        }
        
        .system-ready h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container setup-container">
        <header>
            <h1>⚙️ Database Setup</h1>
        </header>
        
        <main>
            <?php if (!empty($error_messages)): ?>
                <div class="message-list">
                    <h3>Setup Errors:</h3>
                    <?php foreach ($error_messages as $error): ?>
                        <div class="message-item error">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success_messages)): ?>
                <div class="message-list">
                    <h3>Setup Results:</h3>
                    <?php foreach ($success_messages as $success): ?>
                        <div class="message-item success">
                            <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="system-ready">
                    <h2>🎉 System Ready!</h2>
                    <p>Your Student Registration System has been set up successfully.</p>
                </div>
                
                <div class="credentials-box">
                    <h3>📋 Default Login Credentials:</h3>
                    <p><strong>Admin Panel:</strong></p>
                    <ul>
                        <li><strong>URL:</strong> <a href="admin/login.php">admin/login.php</a></li>
                        <li><strong>Username:</strong> <code>admin</code></li>
                        <li><strong>Password:</strong> <code>admin123</code></li>
                    </ul>
                    
                    <p><strong>Sample Student:</strong></p>
                    <ul>
                        <li><strong>Student ID:</strong> STU001</li>
                        <li><strong>Password:</strong> student123</li>
                    </ul>
                    
                    <p style="margin-top: 15px; font-size: 0.9rem;">
                        <strong>⚠️ Important:</strong> Change these default credentials after first login!
                    </p>
                </div>
            <?php else: ?>
                <div class="credentials-box">
                    <h3>Ready to Setup?</h3>
                    <p>This script will:</p>
                    <ol>
                        <li>Create the database</li>
                        <li>Create students and admin tables</li>
                        <li>Create default admin user (admin/admin123)</li>
                        <li>Create a sample student record</li>
                    </ol>
                    <p>Click the button below to proceed.</p>
                </div>
            <?php endif; ?>
            
            <div class="action-buttons">
                <?php if (!empty($success_messages)): ?>
                    <a href="admin/login.php" class="btn-setup">Go to Admin Login</a>
                    <a href="public/index.html" class="btn-setup secondary">Go to Registration Form</a>
                    <a href="index.php" class="btn-setup secondary">Back to Home</a>
                <?php else: ?>
                    <a href="?run=1" class="btn-setup">Run Database Setup</a>
                    <a href="index.php" class="btn-setup secondary">Cancel</a>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($success_messages)): ?>
                <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                    <h3>Next Steps:</h3>
                    <ol>
                        <li>Login to admin panel with the credentials above</li>
                        <li>Change the default admin password</li>
                        <li>Test student registration</li>
                        <li>Explore the admin dashboard features</li>
                    </ol>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>