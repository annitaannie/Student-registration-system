<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdminLogin();

// Check if ID is provided
if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$id = $_GET['id'];

// Handle delete confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirm_delete'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
            $stmt->execute([$id]);
            
            // Redirect to dashboard with success message
            header('Location: dashboard.php?deleted=1');
            exit();
        } catch (PDOException $e) {
            die("Delete failed: " . $e->getMessage());
        }
    } else {
        // User cancelled - redirect to dashboard
        header('Location: dashboard.php');
        exit();
    }
}

// Fetch student details for confirmation
try {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$id]);
    $student = $stmt->fetch();
    
    if (!$student) {
        header('Location: dashboard.php');
        exit();
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student - Admin Dashboard</title>
    <link rel="stylesheet" href="../public/css/style.css">
    <style>
        .confirmation-box {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 10px;
            padding: 30px;
            margin: 20px 0;
        }
        
        .student-info {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .student-info p {
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn-delete {
            background: #dc3545;
        }
        
        .btn-cancel {
            background: #6c757d;
        }
        
        .warning-icon {
            font-size: 4rem;
            color: #dc3545;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🗑️ Delete Student Record</h1>
            <div style="text-align: right; margin-top: 10px;">
                <a href="dashboard.php" style="color: white; text-decoration: none;">← Back to Dashboard</a>
            </div>
        </header>
        
        <main>
            <div class="confirmation-box">
                <div class="warning-icon">⚠️</div>
                <h2 style="text-align: center; color: #dc3545;">Warning: This action cannot be undone!</h2>
                
                <p style="text-align: center; font-size: 1.1rem; margin: 20px 0;">
                    You are about to permanently delete the following student record:
                </p>
                
                <div class="student-info">
                    <p><strong>Student ID:</strong> <?php echo htmlspecialchars($student['student_id']); ?></p>
                    <p><strong>Full Name:</strong> <?php echo htmlspecialchars($student['full_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
                    <p><strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?></p>
                    <p><strong>Registration Date:</strong> <?php echo date('F d, Y', strtotime($student['created_at'])); ?></p>
                </div>
                
                <form method="POST" action="">
                    <p style="text-align: center; font-size: 1.2rem; margin: 30px 0;">
                        <strong>Are you sure you want to delete this record?</strong>
                    </p>
                    
                    <div class="button-group">
                        <button type="submit" name="confirm_delete" class="btn btn-delete">
                            Yes, Delete Permanently
                        </button>
                        <button type="submit" name="cancel" class="btn btn-cancel">
                            No, Cancel
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>