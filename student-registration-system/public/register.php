<?php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $student_id = trim($_POST['student_id']);
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);
    $gender = trim($_POST['gender']);
    $password = $_POST['password'];
    
    // Server-side validation
    $errors = [];
    
    // Validate student ID
    if (strlen($student_id) < 3 || strlen($student_id) > 20) {
        $errors['student_id'] = "Student ID must be 3-20 characters";
    }
    
    // Validate full name
    if (strlen($full_name) < 2 || strlen($full_name) > 100) {
        $errors['full_name'] = "Full name must be 2-100 characters";
    }
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format";
    }
    
    // Validate phone (basic validation)
    if (!preg_match('/^[\d\s\-\+\(\)]{10,15}$/', $phone)) {
        $errors['phone'] = "Invalid phone number";
    }
    
    // Validate course
    if (empty($course)) {
        $errors['course'] = "Course is required";
    }
    
    // Validate gender
    $allowed_genders = ['Male', 'Female', 'Other'];
    if (!in_array($gender, $allowed_genders)) {
        $errors['gender'] = "Invalid gender selection";
    }
    
    // Validate password
    if (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters";
    }
    
    // Check if email or student ID already exists
    try {
        $stmt = $pdo->prepare("SELECT id FROM students WHERE email = ? OR student_id = ?");
        $stmt->execute([$email, $student_id]);
        if ($stmt->rowCount() > 0) {
            $errors['duplicate'] = "Email or Student ID already registered";
        }
    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
    
    // If no errors, insert into database
    if (empty($errors)) {
        try {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert student data
            $stmt = $pdo->prepare("
                INSERT INTO students 
                (student_id, full_name, email, phone, course, gender, password) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $student_id,
                $full_name,
                $email,
                $phone,
                $course,
                $gender,
                $hashed_password
            ]);
            
            // Redirect to success page
            header('Location: register-success.html');
            exit();
            
        } catch (PDOException $e) {
            die("Registration failed: " . $e->getMessage());
        }
    } else {
        // Display errors (in a real app, you'd redirect back with errors)
        echo "<h2>Validation Errors:</h2>";
        foreach ($errors as $error) {
            echo "<p style='color: red;'>$error</p>";
        }
        echo '<p><a href="index.html">Go back to form</a></p>';
    }
} else {
    // If not POST request, redirect to form
    header('Location: index.html');
    exit();
}
?>