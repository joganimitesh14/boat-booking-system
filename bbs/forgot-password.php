<?php
include('includes/config.php');

$message = ''; // મેસેજ બતાવવા માટે

if(isset($_POST['resetpwd'])) {
    $email = $_POST['email'];
    $newpassword = $_POST['newpassword'];
    $confirmpassword = $_POST['confirmpassword'];

    // --- સર્વર-સાઇડ વેલિડેશન ---
    $errors = [];

    // Email Validation (Stricter: only @gmail.com)
    if (empty($email)) {
        $errors[] = "Email address is required.";
    } elseif (!preg_match('/^[a-z0-9\.]+@gmail\.com$/', $email)) {
        $errors[] = "Please enter a valid @gmail.com address.";
    }

    // Check if passwords match
    if ($newpassword !== $confirmpassword) {
        $errors[] = "New Password and Confirm Password do not match.";
    }

    // Password Complexity Validation
    if (strlen($newpassword) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }
    if (!preg_match('/^[A-Z]/', $newpassword)) {
        $errors[] = "Password must start with an uppercase letter.";
    }
    if (!preg_match('/[a-z]/', $newpassword)) {
        $errors[] = "Password must include at least one lowercase letter.";
    }
    if (!preg_match('/[0-9]/', $newpassword)) {
        $errors[] = "Password must include at least one number.";
    }
    if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]/', $newpassword)) {
        $errors[] = "Password must include at least one special character.";
    }


    if (!empty($errors)) {
        // જો વેલિડેશનમાં ભૂલો હોય, તો તેને એક મેસેજમાં ભેગા કરો
        $message = implode("<br>", $errors);
    } else {
        // જો બધું બરાબર હોય, તો ડેટાબેઝ ઓપરેશન કરો

        // સ્ટેપ 1: તપાસો કે યુઝરે આપેલું ઈમેલ ડેટાબેઝમાં છે કે નહીં
        $stmt_check = $con->prepare("SELECT id FROM users WHERE email = ?");
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $result = $stmt_check->get_result();

        if($result->num_rows == 1) {
            // સ્ટેપ 2: નવા પાસવર્ડને સુરક્ષિત રીતે હેશ કરો
            $hashed_password = password_hash($newpassword, PASSWORD_DEFAULT);
            
            // સ્ટેપ 3: નવા પાસવર્ડને ડેટાબેઝમાં અપડેટ કરો
            $stmt_update = $con->prepare("UPDATE users SET password = ? WHERE email = ?");
            $stmt_update->bind_param("ss", $hashed_password, $email);
            
            if($stmt_update->execute()){
                echo "<script>alert('Your password has been changed successfully. You can now log in.');</script>";
                echo "<script>document.location = 'login.php';</script>";
                exit();
            } else {
                $message = "Something went wrong. Please try again.";
            }
        } else {
            $message = "No account found with that email address.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boat Booking System | Password Recovery</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css">
    
    <style>
        html, body { height: 100%; }
        body { display: flex; align-items: center; justify-content: center; background-color: #f4f6f9; font-family: 'Source Sans Pro', sans-serif; }
        .form-wrapper { width: 100%; max-width: 900px; display: flex; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.15); overflow: hidden; }
        .form-image-panel { flex-basis: 50%; background-image: url('https://images.unsplash.com/photo-1510525009512-ad7fc13eefab?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8Ym9hdHxlbnwwfHwwfHx8MA%3D%3D'); background-size: cover; background-position: center; }
        .form-panel { flex-basis: 50%; padding: 50px 40px; background-color: #ffffff; }
        .form-header h1 { font-weight: 700; color: #0056b3; margin-bottom: 10px; }
        .form-header p { color: #6c757d; margin-bottom: 30px; }
        .form-control { height: 50px; border-radius: 10px; border: 1px solid #ced4da; padding-left: 15px; }
        .form-control:focus { border-color: #007bff; box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25); }
        .btn-primary { height: 50px; border-radius: 10px; font-weight: 600; background-color: #007bff; border: none; transition: all 0.3s ease; }
        .btn-primary:hover { background-color: #0056b3; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,123,255,.3); }
        .back-link { text-align: center; margin-top: 20px; }
        .back-link a { color: #007bff; font-weight: 600; }
        .input-group-text { cursor: pointer; }
        @media (max-width: 768px) {
            .form-wrapper { flex-direction: column; }
            .form-image-panel { display: none; }
            .form-panel { flex-basis: 100%; }
        }
    </style>
    
    <script type="text/javascript">
    function validatePassword() {
        var email = document.passwordrecovery.email.value;
        var newPassword = document.passwordrecovery.newpassword.value;
        var confirmPassword = document.passwordrecovery.confirmpassword.value;
        var errors = [];
        
        // --- *** JAVASCRIPT VALIDATION UPDATED *** ---

        // Email validation (Stricter: @gmail.com)
        if (email.trim() === "") {
            errors.push("Email address is required.");
        } else if (email !== email.toLowerCase()) {
            errors.push("Email must be in all lowercase letters.");
        } else {
            var emailPattern = /^[a-z0-9\.]+@gmail\.com$/;
            if (!emailPattern.test(email)) {
                errors.push("Must be a valid @gmail.com address (e.g., example@gmail.com).");
            }
        }

        // Password validation
        if (newPassword !== confirmPassword) {
            errors.push("New Password and Confirm Password do not match!");
        }
        if (newPassword.length < 8) {
            errors.push("Password must be at least 8 characters long.");
        }
        if (!/^[A-Z]/.test(newPassword)) {
            errors.push("Password must start with an uppercase letter.");
        }
        if (!/[a-z]/.test(newPassword)) {
            errors.push("Password must include at least one lowercase letter.");
        }
        if (!/[0-9]/.test(newPassword)) {
            errors.push("Password must include at least one number.");
        }
        if (!/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(newPassword)) {
            errors.push("Password must include at least one special character.");
        }
        
        // --- *** END OF UPDATED VALIDATION *** ---

        if (errors.length > 0) {
            alert(errors.join("\n"));
            // ભૂલ વાળા પ્રથમ ફિલ્ડ પર ફોકસ કરો
            if (errors[0].toLowerCase().includes("email")) {
                document.passwordrecovery.email.focus();
            } else {
                document.passwordrecovery.newpassword.focus();
            }
            return false;
        }
        return true;
    }
    </script>
</head>
<body>
<div class="form-wrapper">
    <div class="form-image-panel"></div>

    <div class="form-panel">
        <div class="form-header">
            <h1>Reset Password</h1>
            <p>Enter your email to reset your password.</p>
        </div>
        
        <?php if($message != ''): ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php endif; ?>

        <form name="passwordrecovery" method="post" onSubmit="return validatePassword();">
            <div class="form-group">
                <input type="email" class="form-control" placeholder="Enter your registered email" name="email" required>
            </div>
            
            <div class="form-group">
                 <div class="input-group">
                    <input type="password" class="form-control" placeholder="New Password" name="newpassword" id="newpassword" required>
                    <div class="input-group-append">
                        <span class="input-group-text" id="toggleNewPassword">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <div class="input-group">
                    <input type="password" class="form-control" placeholder="Confirm New Password" name="confirmpassword" id="confirmpassword" required>
                    <div class="input-group-append">
                        <span class="input-group-text" id="toggleConfirmPassword">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block" name="resetpwd">Reset Password</button>
        </form>

        <div class="back-link">
            <a href="login.php">Back to Login</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    // New Password field toggle
    $("#toggleNewPassword").click(function() {
        var input = $("#newpassword");
        var icon = $(this).find('i');
        if (input.attr("type") === "password") {
            input.attr("type", "text");
            icon.removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            input.attr("type", "password");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });

    // Confirm Password field toggle
    $("#toggleConfirmPassword").click(function() {
        var input = $("#confirmpassword");
        var icon = $(this).find('i');
        if (input.attr("type") === "password") {
            input.attr("type", "text");
            icon.removeClass("fa-eye-slash").addClass("fa-eye-slash");
        } else {
            input.attr("type", "password");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });
});
</script>

</body>
</html>