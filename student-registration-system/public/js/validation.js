function validateForm() {
    let isValid = true;
    
    // Clear previous errors
    document.querySelectorAll('.error').forEach(el => el.textContent = '');
    
    // Student ID validation
    const studentId = document.getElementById('student_id').value.trim();
    if (studentId.length < 3 || studentId.length > 20) {
        document.getElementById('student_id_error').textContent = 
            'Student ID must be 3-20 characters long';
        isValid = false;
    }
    
    // Full name validation
    const fullName = document.getElementById('full_name').value.trim();
    if (fullName.length < 2 || fullName.length > 100) {
        document.getElementById('full_name_error').textContent = 
            'Full name must be 2-100 characters long';
        isValid = false;
    }
    
    // Email validation
    const email = document.getElementById('email').value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        document.getElementById('email_error').textContent = 
            'Please enter a valid email address';
        isValid = false;
    }
    
    // Phone validation
    const phone = document.getElementById('phone').value.trim();
    const phoneRegex = /^[\d\s\-\+\(\)]{10,15}$/;
    if (!phoneRegex.test(phone)) {
        document.getElementById('phone_error').textContent = 
            'Please enter a valid phone number (10-15 digits)';
        isValid = false;
    }
    
    // Course validation
    const course = document.getElementById('course').value;
    if (!course) {
        document.getElementById('course_error').textContent = 
            'Please select a course';
        isValid = false;
    }
    
    // Gender validation
    const gender = document.querySelector('input[name="gender"]:checked');
    if (!gender) {
        document.getElementById('gender_error').textContent = 
            'Please select gender';
        isValid = false;
    }
    
    // Password validation
    const password = document.getElementById('password').value;
    if (password.length < 6) {
        document.getElementById('password_error').textContent = 
            'Password must be at least 6 characters long';
        isValid = false;
    }
    
    // Confirm password validation
    const confirmPassword = document.getElementById('confirm_password').value;
    if (password !== confirmPassword) {
        document.getElementById('confirm_password_error').textContent = 
            'Passwords do not match';
        isValid = false;
    }
    
    return isValid;
}

// Real-time validation
document.querySelectorAll('input, select').forEach(element => {
    element.addEventListener('blur', validateField);
});

function validateField(e) {
    const field = e.target;
    const value = field.value.trim();
    const fieldName = field.id;
    
    // Clear previous error
    document.getElementById(fieldName + '_error').textContent = '';
    
    switch(fieldName) {
        case 'student_id':
            if (value.length < 3 || value.length > 20) {
                document.getElementById('student_id_error').textContent = 
                    'Student ID must be 3-20 characters';
            }
            break;
            
        case 'full_name':
            if (value.length < 2 || value.length > 100) {
                document.getElementById('full_name_error').textContent = 
                    'Full name must be 2-100 characters';
            }
            break;
            
        case 'email':
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                document.getElementById('email_error').textContent = 
                    'Please enter a valid email';
            }
            break;
            
        case 'phone':
            const phoneRegex = /^[\d\s\-\+\(\)]{10,15}$/;
            if (!phoneRegex.test(value)) {
                document.getElementById('phone_error').textContent = 
                    'Please enter a valid phone number';
            }
            break;
            
        case 'password':
            if (value.length < 6) {
                document.getElementById('password_error').textContent = 
                    'Password must be at least 6 characters';
            }
            break;
            
        case 'confirm_password':
            const password = document.getElementById('password').value;
            if (value !== password) {
                document.getElementById('confirm_password_error').textContent = 
                    'Passwords do not match';
            }
            break;
    }
}