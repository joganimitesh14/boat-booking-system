<?php
session_start();
include('includes/config.php');

$errors = []; // ભૂલો સ્ટોર કરવા માટે

if (isset($_POST['login'])) {
    $uname = $_POST['username']; // આ હવે ઈમેલ એડ્રેસ મેળવશે
    $password = $_POST['inputpwd'];

    // --- SERVER-SIDE VALIDATION ADDED ---
    // Email Validation
    if (empty($uname)) {
        $errors[] = "Email is required.";
    } elseif (!preg_match('/^[a-z0-9\.]+@gmail\.com$/', $uname)) {
        $errors[] = "Email must be a valid, all-lowercase @gmail.com address.";
    }

    // Password Validation
    if (empty($password)) {
        $errors[] = "Password is required.";
    } else {
        if (strlen($password) < 8) {
            $errors[] = "Password must be at least 8 characters long.";
        }
        if (!preg_match('/^[A-Z]/', $password)) {
            $errors[] = "Password must start with an uppercase letter.";
        }
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = "Password must include at least one lowercase letter.";
        }
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = "Password must include at least one number.";
        }
        if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]/', $password)) {
            $errors[] = "Password must include at least one special character.";
        }
    }

    // --- PROCESS LOGIN IF NO ERRORS ---
    if (empty($errors)) {
        $stmt = $con->prepare("SELECT ID, AdminuserName, UserType, Password FROM tbladmin WHERE Email=?");
        $stmt->bind_param("s", $uname);
        $stmt->execute();
        $result = $stmt->get_result();
        $ret = $result->fetch_assoc();
        $stmt->close();

        if ($ret) {
            if (password_verify($password, $ret['Password'])) {
                $_SESSION['aid'] = $ret['ID'];
                $_SESSION['uname'] = $ret['AdminuserName'];
                $_SESSION['utype'] = $ret['UserType'];
                header('location:dashboard.php');
                exit();
            } else {
                echo "<script>alert('Invalid Details: Incorrect password.');</script>";
            }
        } else {
            echo "<script>alert('Invalid Details: User not found.');</script>";
        }
    } else {
        // Show validation errors
        $error_string = implode("\\n", $errors); // Newline for JS alert
        echo "<script>alert('Please fix the following issues:\\n\\n" . $error_string . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Back | Admin Login</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        :root {
            --background-color: #e3e3e3; 
            --card-background: #FFFFFF;
            --text-primary: #1F2937;
            --text-secondary: #6B7280;
            --border-color: #E5E7EB;
            --button-primary-bg: #1F2937;
            --button-primary-text: #FFFFFF;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background-color);
            color: var(--text-primary);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 1rem;
            overflow: hidden; 
            position: relative; 
        }
        .icon-column { position: absolute; top: 50%; transform: translateY(-50%); width: 6rem; height: 36rem; z-index: 0; }
        .icon-column.left { left: calc(50% - 425px - 150px); }
        .icon-column.right { right: calc(50% - 425px - 150px); }
        .icon-column i { position: absolute; font-size: 5rem; color: rgba(59, 130, 246, 0.45); opacity: 0.9; }
        .icon-column.left i:nth-child(1) { top: 1rem; left: 1.5rem; transform: rotate(-25deg); }
        .icon-column.left i:nth-child(2) { top: 14rem; left: -1.5rem; transform: rotate(20deg); }
        .icon-column.left i:nth-child(3) { top: 28rem; left: 2rem; transform: rotate(10deg); }
        .icon-column.right i:nth-child(1) { top: 3rem; left: -1rem; transform: rotate(20deg); }
        .icon-column.right i:nth-child(2) { top: 16rem; left: 2rem; transform: rotate(-15deg); }
        .icon-column.right i:nth-child(3) { top: 27rem; left: -1.5rem; transform: rotate(-25deg); }
        .login-container { display: flex; width: 100%; max-width: 850px; background-color: var(--card-background); border-radius: 24px; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); position: relative; z-index: 1; }
        .form-section { flex: 1; padding: 48px; display: flex; flex-direction: column; justify-content: center; }
        .form-header h1 { font-size: 24px; font-weight: 600; color: var(--text-primary); }
        .form-header p { margin-top: 8px; color: var(--text-secondary); font-size: 14px; }
        .login-form { margin-top: 32px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 8px; }
        .form-group input { width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; }
        .form-group input::placeholder { color: #9CA3AF; }
        .form-group input:focus { outline: none; border-color: #3B82F6; box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2); }
        .btn { width: 100%; padding: 12px; border-radius: 8px; border: none; font-size: 14px; font-weight: 600; cursor: pointer; transition: opacity 0.2s; }
        .btn:hover { opacity: 0.9; }
        .login-form .btn-primary { margin-top: 24px; }
        .btn-primary { background-color: var(--button-primary-bg); color: var(--button-primary-text); }
        .separator { display: flex; align-items: center; text-align: center; color: var(--text-secondary); margin: 24px 0; font-size: 12px; }
        .separator::before, .separator::after { content: ''; flex: 1; border-bottom: 1px solid var(--border-color); }
        .separator:not(:empty)::before { margin-right: .5em; }
        .separator:not(:empty)::after { margin-left: .5em; }
        .social-login .btn { display: flex; align-items: center; justify-content: center; gap: 12px; background-color: var(--card-background); color: var(--text-primary); border: 1px solid var(--border-color); }
        .social-login .btn:first-child { margin-bottom: 12px; }
        .social-login .fab { font-size: 18px; }
        .footer { font-size: 12px; color: var(--text-secondary); text-align: center; margin-top: 2rem; }
        .image-section { flex: 1.2; display: block; }
        .image-section img { width: 100%; height: 100%; object-fit: cover; }
        @media (max-width: 1400px) { .icon-column { display: none; } }
        @media (max-width: 900px) { .image-section { display: none; } .form-section{ padding: 32px; } }
        @media (max-width: 768px) { body { padding: 0; } .login-container { flex-direction: column; border-radius: 0; min-height: 100vh; width: 100%; max-width: 100%; } .image-section { display: block; order: -1; height: 200px; } }
    </style>
</head>
<body>
    <div class="icon-column left">
        <i class="fas fa-anchor"></i>
        <i class="fas fa-ship"></i>
        <i class="fas fa-life-ring"></i>
    </div>

    <div class="login-container">
        <div class="form-section">
            <div>
                <div class="form-header">
                    <h1>Welcome Back, Admin</h1>
                    <p>Sign in to manage your boat booking system.</p>
                </div>

                <form id="adminLoginForm" class="login-form" method="post">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="username" placeholder="admin@gmail.com" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="inputpwd" placeholder="At least 8 characters" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary">Sign in</button>
                </form>

                <div class="separator">Or</div>

                <div class="social-login">
                    <button class="btn btn-social">
                        <i class="fab fa-google"></i> Sign in with Google
                    </button>
                    <button class="btn btn-social">
                        <i class="fab fa-facebook"></i> Sign in with Facebook
                    </button>
                </div>
            </div>
            
            <p class="footer">&copy; <?php echo date('Y'); ?> ALL RIGHTS RESERVED</p>
        </div>
        <div class="image-section">
            <img src="https://plus.unsplash.com/premium_photo-1663945778595-57a9bd1f2f54?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8Ym9hdCUyMDE2JTNBOHxlbnwwfHwwfHx8MA%3D%3D" alt="Boat on the water">
        </div>
    </div>

    <div class="icon-column right">
        <i class="fas fa-compass"></i>
        <i class="fas fa-dharmachakra"></i>
        <i class="fas fa-map-marked-alt"></i>
    </div>

    <script>
        const adminLoginForm = document.getElementById('adminLoginForm');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');

        adminLoginForm.addEventListener('submit', function(event) {
            const errors = [];
            
            const emailValue = emailInput.value.trim();
            const passwordValue = passwordInput.value.trim();

            // Email Validation
            const emailPattern = /^[a-z0-9\.]+@gmail\.com$/;
            if (emailValue === '') {
                errors.push("Email is required.");
            } else if (!emailPattern.test(emailValue)) {
                errors.push("Email must be a valid, all-lowercase @gmail.com address.");
            }

            // Password Validation
            if (passwordValue === '') {
                errors.push("Password is required.");
            } else {
                if (passwordValue.length < 8) {
                    errors.push("Password must be at least 8 characters long.");
                }
                if (!/^[A-Z]/.test(passwordValue)) {
                    errors.push("Password must start with an uppercase letter.");
                }
                if (!/[a-z]/.test(passwordValue)) {
                    errors.push("Password must contain at least one lowercase letter.");
                }
                if (!/[0-9]/.test(passwordValue)) {
                    errors.push("Password must contain at least one number.");
                }
                if (!/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(passwordValue)) {
                    errors.push("Password must contain at least one special character.");
                }
            }

            if (errors.length > 0) {
                event.preventDefault(); // Stop form submission
                alert('Please fix the following issues:\n\n' + errors.join('\n'));
            }
        });
    </script>
</body>
</html>