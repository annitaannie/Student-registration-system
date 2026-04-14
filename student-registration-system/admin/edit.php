<!-- Continuing edit.php from gender section -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - Admin Dashboard</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>✏️ Edit Student Record</h1>
            <div style="text-align: right; margin-top: 10px;">
                <a href="dashboard.php" style="color: white; text-decoration: none;">← Back to Dashboard</a>
            </div>
        </header>
        
        <main>
            <?php if (isset($errors['duplicate'])): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                    <?php echo $errors['duplicate']; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="student_id">Student ID *</label>
                    <input type="text" id="student_id" name="student_id" required 
                           value="<?php echo htmlspecialchars($student['student_id']); ?>">
                    <?php if (isset($errors['student_id'])): ?>
                        <small class="error"><?php echo $errors['student_id']; ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" required 
                           value="<?php echo htmlspecialchars($student['full_name']); ?>">
                    <?php if (isset($errors['full_name'])): ?>
                        <small class="error"><?php echo $errors['full_name']; ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required 
                           value="<?php echo htmlspecialchars($student['email']); ?>">
                    <?php if (isset($errors['email'])): ?>
                        <small class="error"><?php echo $errors['email']; ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" required 
                           value="<?php echo htmlspecialchars($student['phone']); ?>">
                    <?php if (isset($errors['phone'])): ?>
                        <small class="error"><?php echo $errors['phone']; ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="course">Course *</label>
                    <select id="course" name="course" required>
                        <option value="">Select Course</option>
                        <option value="Computer Science" <?php echo $student['course'] == 'Computer Science' ? 'selected' : ''; ?>>Computer Science</option>
                        <option value="Engineering" <?php echo $student['course'] == 'Engineering' ? 'selected' : ''; ?>>Engineering</option>
                        <option value="Business" <?php echo $student['course'] == 'Business' ? 'selected' : ''; ?>>Business</option>
                        <option value="Medicine" <?php echo $student['course'] == 'Medicine' ? 'selected' : ''; ?>>Medicine</option>
                        <option value="Arts" <?php echo $student['course'] == 'Arts' ? 'selected' : ''; ?>>Arts</option>
                        <option value="Other" <?php echo $student['course'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                    <?php if (isset($errors['course'])): ?>
                        <small class="error"><?php echo $errors['course']; ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>Gender *</label>
                    <div class="radio-group">
                        <label><input type="radio" name="gender" value="Male" required <?php echo $student['gender'] == 'Male' ? 'checked' : ''; ?>> Male</label>
                        <label><input type="radio" name="gender" value="Female" <?php echo $student['gender'] == 'Female' ? 'checked' : ''; ?>> Female</label>
                        <label><input type="radio" name="gender" value="Other" <?php echo $student['gender'] == 'Other' ? 'checked' : ''; ?>> Other</label>
                    </div>
                    <?php if (isset($errors['gender'])): ?>
                        <small class="error"><?php echo $errors['gender']; ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>Registration Date</label>
                    <input type="text" value="<?php echo date('F d, Y H:i:s', strtotime($student['created_at'])); ?>" readonly style="background: #f5f5f5;">
                    <small>Cannot be modified</small>
                </div>

                <button type="submit" class="btn">Update Student</button>
                <a href="dashboard.php" class="btn" style="background: #6c757d; margin-top: 10px;">Cancel</a>
            </form>
        </main>
    </div>
</body>
</html>