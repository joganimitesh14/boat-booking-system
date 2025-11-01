<?php
// The session should always be started at the beginning of the file
session_start();

// Database connection file
include('includes/config.php');

// If the user is already logged in and tries to open login.php, redirect them to index.php
if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$error_message = ''; // Error message variable

// When the user clicks the 'submit' button
if (isset($_POST['submit'])) {
    // Get email and password from the form
    $email = $_POST['email'];
    $password_input = $_POST['password'];

    // Query to find the user from the database
    $sql = "SELECT id, username, password FROM users WHERE email = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the user was found
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $hashed_password_from_db = $user['password'];

        // Compare the password only with password_verify()
        if (password_verify($password_input, $hashed_password_from_db)) {
            // If the password is correct...

            $_SESSION['user_id'] = $user['id']; 
            $_SESSION['username'] = $user['username'];
            $_SESSION['logintime'] = date('Y-m-d H:i:s'); 

            // Update the user's login time in the database
            $user_id = $user['id'];
            $update_query = "UPDATE users SET last_login = NOW() WHERE id = ?";
            $update_stmt = $con->prepare($update_query);
            $update_stmt->bind_param('i', $user_id);
            $update_stmt->execute();
            
            // Redirect the user to the main page of the website
            header("Location: index.php");
            exit();
        }
    }
    
    // Show an error if the email is not found or the password is wrong
    $error_message = "Your Email or Password is not valid. Please try again.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* General Body Styles */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #111827; /* Dark background */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
            background-image:
                /* Left Side Symbols */
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23374151" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>'),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23374151" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>'),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23374151" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"></path></svg>'),
                /* Right Side Symbols */
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23374151" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>'),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23374151" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>'),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23374151" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>');
            background-repeat: no-repeat;
            background-position:
                top 20% left calc(50% - 340px), center left calc(50% - 380px), bottom 20% left calc(50% - 340px),
                top 20% right calc(50% - 340px), center right calc(50% - 380px), bottom 20% right calc(50% - 340px);
            background-size: 80px, 70px, 65px, 70px, 65px, 80px;
        }

        /* Main Form Container */
        .form-container {
            background-color: #1f2937; /* Dark form background */
            border-radius: 12px;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            width: 100%;
            max-width: 480px;
            position: relative;
            z-index: 10;
            border: 1px solid #374151;
        }

        /* Form Header */
        .form-header {
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            color: #ffffff;
            padding: 25px;
            text-align: center;
        }
        .form-header h2 {
            margin: 0;
            font-size: 26px;
            font-weight: 600;
        }

        /* Form Body */
        .form-body {
            padding: 30px 40px;
        }
        
        /* Error Message Styling from PHP */
        .message.error {
            text-align: left;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
            background-color: #4c1d1d;
            color: #fca5a5;
            border: 1px solid #7f1d1d;
            font-size: 14px;
        }

        /* JavaScript Error Message Styling */
        .error-message {
            color: #fca5a5;
            font-size: 13px;
            margin-top: 6px;
            height: 15px; /* To prevent layout shift */
        }

        /* Each input row */
        .form-group {
            margin-bottom: 22px;
        }
        .form-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 8px;
            color: #d1d5db; /* Light grey text */
            font-size: 15px;
        }

        .input-wrapper {
            position: relative;
        }
        .input-wrapper .icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 16px;
        }
        .input-wrapper input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 1px solid #4b5563; /* Darker border */
            border-radius: 8px;
            font-size: 15px;
            color: #f9fafb; /* White text */
            background-color: #374151; /* Dark input background */
            box-sizing: border-box;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .input-wrapper input:focus {
            outline: none;
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.2);
        }
        .input-wrapper input::placeholder {
            color: #9ca3af;
        }
        
        .forgot-password {
            text-align: right;
            margin-top: -10px;
            margin-bottom: 20px;
        }
        .forgot-password a {
            color: #60a5fa;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        .forgot-password a:hover {
            text-decoration: underline;
        }

        /* Submit Button */
        .submit-btn {
            background: #3b82f6;
            color: #ffffff;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        .submit-btn:hover {
            background: #2563eb;
        }
        
        .other-detail {
            text-align: center;
            margin-top: 25px;
            color: #9ca3af;
            font-size: 14px;
        }
        .other-detail a {
            color: #60a5fa;
            text-decoration: none;
            font-weight: 500;
        }
        .other-detail a:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 900px) {
            body { background-image: none; }
        }
        
        @media (max-width: 520px) {
            .form-body { padding: 25px; }
            .form-header h2 { font-size: 22px; }
        }
    </style>
</head>
<body>

<div class="form-container">
    <div class="form-header">
        <h2>Login</h2>
    </div>
    <div class="form-body">
        <?php if (!empty($error_message)): ?>
            <div class="message error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <form method="POST" action="" id="loginForm" novalidate>
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrapper">
                    <span class="icon"><i class="fas fa-envelope"></i></span>
                    <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                </div>
                <div class="error-message" id="emailError"></div>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <span class="icon"><i class="fas fa-lock"></i></span>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <div class="error-message" id="passwordError"></div>
            </div>
            <div class="forgot-password">
                <a href="forgot-password.php">Forgot Password?</a>
            </div>
            <button type="submit" name="submit" class="submit-btn">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
            <div class="other-detail">
                <span>Don't have an account?</span>
                <a class="register-link" href="signin.php">Register</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('loginForm');
    const email = document.getElementById('email');
    const password = document.getElementById('password');

    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');

    form.addEventListener('submit', function(event) {
        // If validation fails, prevent the form from submitting.
        if (!validateForm()) {
            event.preventDefault();
        }
    });

    function validateForm() {
        let isValid = true;

        // Clear old error messages.
        emailError.textContent = '';
        passwordError.textContent = '';

        const emailValue = email.value.trim();
        const passwordValue = password.value.trim();

        // --- Email Validation ---
        // Rule: Must be lowercase, no spaces, and must be a @gmail.com address.
        const emailPattern = /^[a-z0-9.]+@gmail\.com$/;

        if (emailValue === '') {
            emailError.textContent = 'Please enter your email address.';
            isValid = false;
        } else if (emailValue !== emailValue.toLowerCase()) {
            emailError.textContent = 'Email must be in lowercase.';
            isValid = false;
        } else if (/\s/.test(emailValue)) {
            emailError.textContent = 'Email cannot contain spaces.';
            isValid = false;
        } else if (!emailPattern.test(emailValue)) {
            emailError.textContent = 'Please enter a valid @gmail.com address.';
            isValid = false;
        }

        // --- Password Validation ---
        // Rule: At least 8 characters, first letter Uppercase,
        // and must contain a lowercase letter, a number, and a special symbol.
        if (passwordValue === '') {
            passwordError.textContent = 'Please enter your password.';
            isValid = false;
        } else if (passwordValue.length < 8) {
            passwordError.textContent = 'Password must be at least 8 characters long.';
            isValid = false;
        } else if (!/^[A-Z]/.test(passwordValue)) {
            passwordError.textContent = 'Password must start with an uppercase letter.';
            isValid = false;
        } else if (!/[a-z]/.test(passwordValue)) {
            passwordError.textContent = 'Password must contain at least one lowercase letter.';
            isValid = false;
        } else if (!/\d/.test(passwordValue)) {
            passwordError.textContent = 'Password must contain at least one number.';
            isValid = false;
        } else if (!/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(passwordValue)) {
            passwordError.textContent = 'Password must contain at least one special symbol.';
            isValid = false;
        }

        return isValid;
    }
});
</script>

</body>
</html>