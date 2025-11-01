<?php 
session_start();
// Database Connection
include('includes/config.php');
//Validating Session
if(strlen($_SESSION['aid'])==0)
{ 
    header('location:index.php');
    exit();
}
else {

$errors = []; // To store validation errors

// Code for reset the password of sub admin
if(isset($_POST['reset'])){
    $sudadminid = intval($_GET['said']);
    $newpassword = $_POST['inputpwd'];
    $confirmpassword = $_POST['confirmpassword'];

    // --- SERVER-SIDE VALIDATION ADDED ---
    if ($newpassword !== $confirmpassword) {
        $errors[] = "New Password and Confirm Password do not match.";
    }
    if (strlen($newpassword) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }
    if (!preg_match('/[A-Z]/', $newpassword)) { // Check for at least one uppercase
        $errors[] = "Password must include at least one uppercase letter.";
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

    // --- UPDATE PASSWORD IF NO ERRORS ---
    if(empty($errors)){
        $password_hashed = password_hash($newpassword, PASSWORD_DEFAULT);
        
        // Using prepared statements for security
        $stmt = mysqli_prepare($con, "UPDATE tbladmin SET Password=? WHERE UserType=0 AND ID=?");
        mysqli_stmt_bind_param($stmt, "si", $password_hashed, $sudadminid);

        if(mysqli_stmt_execute($stmt)){
            echo "<script>alert('Sub-Admin password reset successfully.');</script>";
            echo "<script type='text/javascript'> document.location = 'manage-subadmins.php'; </script>";
            exit();
        } else {
            echo "<script>alert('Something went wrong. Please try again.');</script>";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boat Booking System | Reset Password</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    
    <style>
        .content-wrapper { background-color: #f4f6f9; }
        .card { box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-radius: 15px; border: none; }
        .card-header { background: linear-gradient(45deg, #6f42c1, #a963ff); color: #fff; border-top-left-radius: 15px; border-top-right-radius: 15px; border-bottom: none; font-weight: 600; }
        .form-control { border-radius: 8px; border: 1px solid #ced4da; padding: 20px 15px; transition: all 0.3s ease; }
        .form-control:focus { border-color: #6f42c1; box-shadow: 0 0 8px rgba(111, 66, 193, 0.25); }
        .form-group label { font-weight: 600; color: #495057; }
        .input-group-text { background-color: #e9ecef; border: 1px solid #ced4da; }
        .input-group .form-control { border-radius: 0 8px 8px 0; } /* Fix for input group */
        .input-group-prepend .input-group-text { border-radius: 8px 0 0 8px; }
        .btn-primary { background: linear-gradient(45deg, #6f42c1, #a963ff); border: none; border-radius: 8px; padding: 10px 25px; font-weight: 600; box-shadow: 0 4px 10px rgba(111, 66, 193, 0.3); transition: all 0.3s ease; }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 6px 15px rgba(111, 66, 193, 0.4); }
        .toggle-password { cursor: pointer; }
        /* Style for client-side validation messages */
        .invalid-feedback { display: none; width: 100%; margin-top: .25rem; font-size: 80%; color: #dc3545; }
        .is-invalid ~ .invalid-feedback, .form-control.is-invalid { border-color: #dc3545; }
        .is-invalid ~ .input-group-append .toggle-password { border-color: #dc3545; }
        .is-valid { border-color: #28a745; }
    </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <?php include_once("includes/navbar.php");?>
    <?php include_once("includes/sidebar.php");?>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6"><h1>Reset Subadmin Password</h1></div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Reset Password</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10">
                        
                        <?php if (!empty($errors)) : ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Error!</strong> Please fix the following issues:
                                <ul>
                                    <?php foreach ($errors as $error) : ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            </div>
                        <?php endif; ?>

                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Set a New Password</h3>
                            </div>
                            <form name="resetpassword" id="resetPasswordForm" method="post" novalidate>
                                <div class="card-body">
                                    <div class="form-group row">
                                        <label for="inputpwd" class="col-md-3 col-form-label text-md-right">New Password</label>
                                        <div class="col-md-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
                                                <input type="password" class="form-control" id="inputpwd" name="inputpwd" placeholder="Enter a new strong password" required>
                                                <div class="input-group-append"><button class="btn btn-outline-secondary toggle-password" type="button"><i class="fas fa-eye"></i></button></div>
                                                <div class="invalid-feedback" id="pwdError"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="confirmpassword" class="col-md-3 col-form-label text-md-right">Confirm Password</label>
                                        <div class="col-md-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
                                                <input type="password" class="form-control" id="confirmpassword" name="confirmpassword" placeholder="Confirm your new password" required>
                                                <div class="input-group-append"><button class="btn btn-outline-secondary toggle-password" type="button"><i class="fas fa-eye"></i></button></div>
                                                <div class="invalid-feedback" id="confirmPwdError"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="reset" id="reset">
                                        <i class="fas fa-sync-alt mr-2"></i>Reset Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php include_once('includes/footer.php');?>
</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>

<script>
// --- ADVANCED JAVASCRIPT VALIDATION ---
document.getElementById('resetPasswordForm').addEventListener('submit', function(event) {
    let isValid = true;

    const pwd = document.getElementById('inputpwd');
    const confirmPwd = document.getElementById('confirmpassword');
    const pwdError = document.getElementById('pwdError');
    const confirmPwdError = document.getElementById('confirmPwdError');

    // Clear previous states
    pwd.classList.remove('is-invalid', 'is-valid');
    confirmPwd.classList.remove('is-invalid', 'is-valid');
    pwdError.textContent = '';
    confirmPwdError.textContent = '';

    const password = pwd.value;
    let errors = [];
    if (password.length < 8) errors.push("at least 8 characters");
    if (!/[A-Z]/.test(password)) errors.push("an uppercase letter");
    if (!/[a-z]/.test(password)) errors.push("a lowercase letter");
    if (!/[0-9]/.test(password)) errors.push("a number");
    if (!/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) errors.push("a special symbol");

    if (errors.length > 0) {
        pwd.classList.add('is-invalid');
        pwdError.textContent = 'Password must contain ' + errors.join(', ') + '.';
        isValid = false;
    } else {
        pwd.classList.add('is-valid');
    }

    if (confirmPwd.value === '') {
        confirmPwd.classList.add('is-invalid');
        confirmPwdError.textContent = 'Please confirm your password.';
        isValid = false;
    } else if (password !== confirmPwd.value) {
        confirmPwd.classList.add('is-invalid');
        confirmPwdError.textContent = 'Passwords do not match.';
        isValid = false;
    } else if(isValid) { // Only show as valid if the first password is also valid
        confirmPwd.classList.add('is-valid');
    }

    if (!isValid) {
        event.preventDefault();
    }
});

// Script for Password Toggle
$(document).ready(function() {
    $(".toggle-password").click(function() {
        var icon = $(this).find('i');
        var input = $(this).closest('.input-group').find('input');
        if (input.attr("type") == "password") {
            input.attr("type", "text");
            icon.removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            input.attr("type", "password");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });
});
</script>

</body>
</html>
<?php } ?>