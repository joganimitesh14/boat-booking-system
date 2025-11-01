<?php
session_start();
// Error Reporting को On करें ताकि गलतियाँ दिखें
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database Connection
include('includes/config.php');

//Validating Session
if(strlen($_SESSION['aid'])==0) { 
    header('location:index.php');
    exit();
} else {

    $errors = []; // ભૂલો સ્ટોર કરવા માટે

    // Code for Add New Sub Admin
    if(isset($_POST['submit'])){
        $username = $_POST['sadminusername'];
        $fname = $_POST['fullname'];
        $email = $_POST['emailid'];
        $mobileno = $_POST['mobilenumber'];
        $password = $_POST['inputpwd'];
        $usertype = '0';

        // --- SERVER-SIDE VALIDATION ADDED ---
        if (empty($username)) {
            $errors[] = "Username is required.";
        } elseif (!preg_match("/^[a-zA-Z][a-zA-Z0-9-_.]{5,12}$/", $username)) {
            $errors[] = "Username must be 6-12 chars, start with a letter, and can contain letters, numbers, -, _, .";
        }

        if (empty($fname)) {
            $errors[] = "Full Name is required.";
        }

        if (empty($email)) {
            $errors[] = "Email is required.";
        } elseif (!preg_match('/^[a-z0-9\.]+@gmail\.com$/', $email)) {
            $errors[] = "Email must be a valid, all-lowercase @gmail.com address.";
        }

        if (empty($mobileno)) {
            $errors[] = "Mobile number is required.";
        } elseif (!preg_match('/^[0-9]{10}$/', $mobileno)) {
            $errors[] = "Mobile number must be exactly 10 digits.";
        }
        
        // Password Validation
        if (empty($password)) {
            $errors[] = "Password is required.";
        } else {
            if (strlen($password) < 8) $errors[] = "Password must be at least 8 characters long.";
            if (!preg_match('/[A-Z]/', $password)) $errors[] = "Password must include an uppercase letter.";
            if (!preg_match('/[a-z]/', $password)) $errors[] = "Password must include a lowercase letter.";
            if (!preg_match('/[0-9]/', $password)) $errors[] = "Password must include a number.";
            if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]/', $password)) $errors[] = "Password must include a special character.";
        }

        // --- INSERT IF NO ERRORS ---
        if(empty($errors)){
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $con->prepare("INSERT INTO tbladmin(AdminuserName, AdminName, MobileNumber, Email, Password, UserType) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssi", $username, $fname, $mobileno, $email, $password_hashed, $usertype);
            
            if($stmt->execute()){
                echo "<script>alert('Sub-admin details added successfully.');</script>";
                echo "<script type='text/javascript'> document.location = 'manage-subadmins.php'; </script>";
                exit();
            } else {
                echo "<script>alert('Something went wrong. Please try again.');</script>";
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boat Booking System | Add Sub-admin</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    
    <style>
        .content-wrapper { background-color: #f4f6f9; }
        .card-primary .card-header { background: linear-gradient(45deg, #007bff, #17a2b8); }
        .input-group-custom { position: relative; }
        .input-icon { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #999; z-index: 5; }
        .form-control-with-icon { padding-left: 35px !important; }
        .card-footer { background-color: #f8f9fa; }
        #user-availability-status { font-size: 0.9rem; font-weight: bold; margin-top: 5px; display: block; }
        .invalid-feedback { display: none; width: 100%; margin-top: .25rem; font-size: 80%; color: #dc3545; }
        .is-invalid ~ .invalid-feedback, .form-control.is-invalid { border-color: #dc3545 !important; }
        .is-valid { border-color: #28a745 !important; }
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
                    <div class="col-sm-6">
                        <h1>Create Sub-Admin</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Add Sub-Admin</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">

                        <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> Please fix the following issues:
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        </div>
                        <?php endif; ?>

                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Fill the Sub-Admin Info</h3>
                            </div>
                            <form name="subadmin" id="addSubadminForm" method="post" novalidate>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="sadminusername">Username (for login)</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-user-shield input-icon"></i>
                                                <input type="text" placeholder="Enter Sub-Admin Username" name="sadminusername" id="sadminusername" class="form-control form-control-with-icon" onBlur="checkAvailability()" required>
                                            </div>
                                            <span id="user-availability-status"></span>
                                            <div class="invalid-feedback" id="usernameError"></div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="fullname">Full Name</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-user input-icon"></i>
                                                <input type="text" class="form-control form-control-with-icon" id="fullname" name="fullname" placeholder="Enter Sub-Admin Full Name" required>
                                                <div class="invalid-feedback" id="fullnameError"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="emailid">Email address</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-envelope input-icon"></i>
                                                <input type="email" class="form-control form-control-with-icon" id="emailid" name="emailid" placeholder="Enter email" required>
                                                <div class="invalid-feedback" id="emailError"></div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="mobilenumber">Mobile Number</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-phone input-icon"></i>
                                                <input type="text" class="form-control form-control-with-icon" id="mobilenumber" name="mobilenumber" placeholder="Enter 10-digit number" required maxlength="10">
                                                <div class="invalid-feedback" id="mobileError"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="inputpwd">Password</label>
                                        <div class="input-group-custom">
                                            <i class="fas fa-lock input-icon"></i>
                                            <input type="password" class="form-control form-control-with-icon" id="inputpwd" name="inputpwd" placeholder="Password" required>
                                            <div class="invalid-feedback" id="passwordError"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary" name="submit" id="submit"><i class="fas fa-plus-circle"></i> Add Sub-Admin</button>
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
function checkAvailability() {
    $("#loaderIcon").show();
    jQuery.ajax({
        url: "check_availability.php",
        data: 'username=' + $("#sadminusername").val(),
        type: "POST",
        success: function(data) {
            $("#user-availability-status").html(data);
            $("#loaderIcon").hide();
        },
        error: function() {}
    });
}

// --- JAVASCRIPT VALIDATION SCRIPT ---
document.getElementById('addSubadminForm').addEventListener('submit', function(event) {
    let isValid = true;

    // Helper function to show errors
    function showError(inputId, errorId, message) {
        document.getElementById(inputId).classList.add('is-invalid');
        document.getElementById(errorId).textContent = message;
        isValid = false;
    }

    // Helper function to clear errors and valid state
    function clearValidation(inputId, errorId) {
        const input = document.getElementById(inputId);
        input.classList.remove('is-invalid', 'is-valid');
        document.getElementById(errorId).textContent = '';
    }
    
    // Helper function to show success
    function showSuccess(inputId) {
        document.getElementById(inputId).classList.add('is-valid');
    }

    // Input elements and error divs
    const fields = [
        { id: 'sadminusername', errorId: 'usernameError' },
        { id: 'fullname', errorId: 'fullnameError' },
        { id: 'emailid', errorId: 'emailError' },
        { id: 'mobilenumber', errorId: 'mobileError' },
        { id: 'inputpwd', errorId: 'passwordError' }
    ];

    // Clear all previous validation states
    fields.forEach(field => clearValidation(field.id, field.errorId));

    // --- Validation Logic ---
    const username = document.getElementById('sadminusername');
    if (username.value.trim() === '') {
        showError('sadminusername', 'usernameError', 'Username is required.');
    } else if (!/^[a-zA-Z][a-zA-Z0-9-_.]{5,12}$/.test(username.value.trim())) {
        showError('sadminusername', 'usernameError', 'Username must be 6-12 chars and start with a letter.');
    } else {
        showSuccess('sadminusername');
    }

    const fullname = document.getElementById('fullname');
    if (fullname.value.trim() === '') {
        showError('fullname', 'fullnameError', 'Full Name is required.');
    } else {
        showSuccess('fullname');
    }
    
    const email = document.getElementById('emailid');
    if (email.value.trim() === '') {
        showError('emailid', 'emailError', 'Email is required.');
    } else if (!/^[a-z0-9\.]+@gmail\.com$/.test(email.value.trim())) {
        showError('emailid', 'emailError', 'Must be a valid, lowercase @gmail.com address.');
    } else {
        showSuccess('emailid');
    }

    const mobile = document.getElementById('mobilenumber');
    if (mobile.value.trim() === '') {
        showError('mobilenumber', 'mobileError', 'Mobile number is required.');
    } else if (!/^[0-9]{10}$/.test(mobile.value.trim())) {
        showError('mobilenumber', 'mobileError', 'Must be exactly 10 digits.');
    } else {
        showSuccess('mobilenumber');
    }

    const password = document.getElementById('inputpwd');
    const pwdErrors = [];
    if (password.value.length < 8) pwdErrors.push("at least 8 characters");
    if (!/[A-Z]/.test(password.value)) pwdErrors.push("an uppercase letter");
    if (!/[a-z]/.test(password.value)) pwdErrors.push("a lowercase letter");
    if (!/[0-9]/.test(password.value)) pwdErrors.push("a number");
    if (!/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password.value)) pwdErrors.push("a special symbol");

    if (pwdErrors.length > 0) {
        showError('inputpwd', 'passwordError', 'Password needs ' + pwdErrors.join(', ') + '.');
    } else {
        showSuccess('inputpwd');
    }

    if (!isValid) {
        event.preventDefault();
    }
});

</script>
</body>
</html>