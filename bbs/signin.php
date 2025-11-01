<?php
// This block handles the form submission and database interaction.

$error_message = ''; // Error message variable

// Check if the form was submitted using the POST method.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- IMPORTANT: DATABASE CONNECTION DETAILS ---
    $servername = "localhost"; // Or your database server IP/hostname
    $username_db = "root";      // Your database username
    $password_db = "";          // Your database password
    $dbname = "bbsdb"; // The name of your database

    // Create a connection to the database.
    $conn = new mysqli($servername, $username_db, $password_db, $dbname);

    // Check if the connection was successful.
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // --- GET DATA FROM THE FORM ---
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phoneno = $_POST['phoneno'];
    $password = $_POST['password'];

    // --- PHP SERVER-SIDE VALIDATION ---
    // Note: The primary, stricter validation is now handled by JavaScript.
    // This PHP validation serves as a fallback.
    $errors = []; // Array to hold validation errors

    // 1. Username Validation: Stricter rule for only lowercase letters.
    if (!preg_match("/^[a-z]+$/", $username)) {
        $errors[] = "Username must contain only lowercase letters and no spaces.";
    }

    // 2. Email Validation.
    if (!preg_match("/^[a-z0-9\.]+@gmail\.com$/", $email)) {
        $errors[] = "Please enter a valid, all-lowercase @gmail.com address.";
    }
    
    // 3. Phone Number Validation.
    if (!preg_match("/^[0-9]{10}$/", $phoneno)) {
        $errors[] = "Mobile number must be exactly 10 digits.";
    }

    // 4. Password Validation (length check is sufficient here as JS handles complexity).
     if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }

    // --- PROCEED IF NO ERRORS ---
    if (empty($errors)) {
        // Check if email already exists
        $stmt_check = $conn->prepare("SELECT id FROM users WHERE email = ?"); // FIX: Added '$' before conn
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            $error_message = "This email address is already registered.";
        } else {
            // --- SECURE THE PASSWORD ---
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // --- PREPARE AND EXECUTE SQL QUERY ---
            $stmt = $conn->prepare("INSERT INTO users (username, email, phoneno, password) VALUES (?, ?, ?, ?)"); // FIX: Added '$' before conn
            $stmt->bind_param("ssss", $username, $email, $phoneno, $hashed_password);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit();
            } else {
                $error_message = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
        $stmt_check->close();
    } else {
        // If there are validation errors, combine them into one message.
        $error_message = implode("<br>", $errors);
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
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
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23374151" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>'),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23374151" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"></path></svg>'),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23374151" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><polyline points="17 11 19 13 23 9"></polyline></svg>'),
                /* Right Side Symbols */
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23374151" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>'),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23374151" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>'),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23374151" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>');
            background-repeat: no-repeat;
            background-position:
                top 20% left calc(50% - 340px), center left calc(50% - 380px), bottom 20% left calc(50% - 340px),
                top 20% right calc(50% - 340px), center right calc(50% - 380px), bottom 20% right calc(50% - 340px);
            background-size: 80px, 65px, 70px, 70px, 65px, 80px;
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
        
        /* PHP Error Message Styling */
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
            min-height: 15px; /* To prevent layout shift */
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

        /* Container for icon and input */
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
        
        /* "Already have an account?" link styles */
        .other-detail {
            text-align: center;
            margin-top: 25px;
            color: #9ca3af;
            font-size: 14px;
        }
        .other-detail .login-link {
            color: #60a5fa;
            text-decoration: none;
            font-weight: 500;
        }
        .other-detail .login-link:hover {
            text-decoration: underline;
        }
        
        /* Responsive Design for Mobile */
        @media (max-width: 900px) {
            body {
                background-image: none;
            }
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
        <h2>Create an Account</h2>
    </div>
    <div class="form-body">
        
        <?php
        if (!empty($error_message)) {
            echo "<div class='message error'>$error_message</div>";
        }
        ?>

        <form method="POST" action="" id="registrationForm" novalidate>
            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrapper">
                    <span class="icon"><i class="fas fa-user"></i></span>
                    <input type="text" id="username" name="username" placeholder="e.g., miteshjogani" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>
                <div class="error-message" id="usernameError"></div>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrapper">
                    <span class="icon"><i class="fas fa-envelope"></i></span>
                    <input type="email" id="email" name="email" placeholder="e.g., yourname@gmail.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <div class="error-message" id="emailError"></div>
            </div>

            <div class="form-group">
                <label for="phoneno">Mobile Number</label>
                <div class="input-wrapper">
                    <span class="icon"><i class="fas fa-mobile-alt"></i></span>
                    <input type="text" id="phoneno" name="phoneno" placeholder="Enter 10-digit mobile number" required value="<?php echo isset($_POST['phoneno']) ? htmlspecialchars($_POST['phoneno']) : ''; ?>">
                </div>
                <div class="error-message" id="phoneError"></div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <span class="icon"><i class="fas fa-lock"></i></span>
                    <input type="password" id="password" name="password" placeholder="Create a strong password" required>
                </div>
                <div class="error-message" id="passwordError"></div>
            </div>

            <button type="submit" name="submit" class="submit-btn">
                <i class="fas fa-arrow-right"></i> Register
            </button>
            
            <div class="other-detail">
                <span>Already have an account?</span>
                <a class="login-link" href="login.php">Log in</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Select form elements
    const form = document.getElementById('registrationForm');
    const username = document.getElementById('username');
    const email = document.getElementById('email');
    const phoneno = document.getElementById('phoneno');
    const password = document.getElementById('password');

    // Select error message containers
    const usernameError = document.getElementById('usernameError');
    const emailError = document.getElementById('emailError');
    const phoneError = document.getElementById('phoneError');
    const passwordError = document.getElementById('passwordError');

    // This function will run when the form is submitted
    form.addEventListener('submit', function (event) {
        // Prevent form submission if validation fails
        if (!validateAllFields()) {
            event.preventDefault();
        }
    });

    // --- VALIDATION FUNCTION ---
    function validateAllFields() {
        let isUsernameValid = validateUsername();
        let isEmailValid = validateEmail();
        let isPhoneValid = validatePhone();
        let isPasswordValid = validatePassword();
        
        // Form is valid only if all fields are valid
        return isUsernameValid && isEmailValid && isPhoneValid && isPasswordValid;
    }

    // --- INDIVIDUAL FIELD VALIDATION LOGIC ---

    function validateUsername() {
        const value = username.value.trim();
        // Rule: Must be only lowercase letters, no spaces, no numbers, no symbols.
        const pattern = /^[a-z]+$/;
        
        if (value === "") {
            usernameError.textContent = 'Username is required.';
            return false;
        } else if (!pattern.test(value)) {
            usernameError.textContent = 'Username must be all lowercase letters (a-z) with no spaces or numbers.';
            return false;
        } else {
            usernameError.textContent = ''; // Clear error
            return true;
        }
    }

    function validateEmail() {
        const value = email.value.trim();
        // Rule: Must be in the format: lowercase letters/numbers, followed by exactly '@gmail.com'.
        const pattern = /^[a-z0-9\.]+@gmail\.com$/;
        
        if (value === "") {
            emailError.textContent = 'Email is required.';
            return false;
        } else if (value !== value.toLowerCase()) {
            emailError.textContent = 'Email must be in all lowercase letters.';
            return false;
        } else if (!pattern.test(value)) {
            emailError.textContent = 'Must be a valid @gmail.com address (e.g., example@gmail.com).';
            return false;
        } else {
            emailError.textContent = ''; // Clear error
            return true;
        }
    }

    function validatePhone() {
        const value = phoneno.value.trim();
        // Rule: Must be exactly 10 digits. No spaces or other characters.
        const pattern = /^[0-9]{10}$/;
        
        if (value === "") {
            phoneError.textContent = 'Mobile number is required.';
            return false;
        } else if (!pattern.test(value)) {
            phoneError.textContent = 'Mobile number must be exactly 10 digits.';
            return false;
        } else {
            phoneError.textContent = ''; // Clear error
            return true;
        }
    }

    function validatePassword() {
        const value = password.value.trim();
        // Rules:
        // 1. Minimum 8 characters.
        // 2. Starts with an uppercase letter.
        // 3. Contains at least one lowercase letter.
        // 4. Contains at least one number.
        // 5. Contains at least one special symbol.

        if (value === "") {
            passwordError.textContent = 'Password is required.';
            return false;
        } else if (value.length < 8) {
            passwordError.textContent = 'Password must be at least 8 characters long.';
            return false;
        } else if (!/^[A-Z]/.test(value)) {
            passwordError.textContent = 'Password must start with an uppercase letter.';
            return false;
        } else if (!/[a-z]/.test(value)) {
            passwordError.textContent = 'Password must contain a lowercase letter.';
            return false;
        } else if (!/[0-9]/.test(value)) {
            passwordError.textContent = 'Password must contain a number.';
            return false;
        } else if (!/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?~]/.test(value)) {
            passwordError.textContent = 'Password must contain a special symbol.';
            return false;
        } else {
            passwordError.textContent = ''; // Clear error
            return true;
        }
    }
});
</script>

</body>
</html>