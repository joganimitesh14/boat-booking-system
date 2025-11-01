<?php
session_start();
// Database Connection
include('includes/config.php');

// Message variables for displaying alerts on the page
$message = '';
$message_type = ''; // 'success' or 'danger'

//Validating Session
if (strlen($_SESSION['aid']) == 0) {
    header('location:index.php');
    exit(); // Always exit after a header redirect
} else {
    // Code for changing Password
    if (isset($_POST['change'])) {
        $admid = $_SESSION['aid'];
        $email = $_POST['email']; // ઇમેઇલ મેળવ્યો
        $newpassword = $_POST['newpassword'];
        $confirmpassword = $_POST['confirmpassword'];

        // 1. ડેટાબેઝમાંથી એડમિનનો સાચો ઇમેઇલ મેળવો
        $stmt_fetch = $con->prepare("SELECT Email FROM tbladmin WHERE ID = ?");
        $stmt_fetch->bind_param("i", $admid);
        $stmt_fetch->execute();
        $result = $stmt_fetch->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $db_email = $row['Email'];

            // 2. યુઝરે નાખેલો ઇમેઇલ સાચો છે કે નહીં તે ચકાસો (case-insensitive)
            if (strtolower($email) === strtolower($db_email)) {
                
                // 3. નવો પાસવર્ડ અને કન્ફર્મ પાસવર્ડ સરખા છે કે નહીં તે ચકાસો
                if ($newpassword !== $confirmpassword) {
                    $message = 'New Password and Confirm Password field does not match.';
                    $message_type = 'danger';
                } else {
                    // 4. પાસવર્ડની મજબૂતાઈ (Strength) ચકાસો
                    $pattern = '/^(?=.*[a-z])(?=.*\d)(?=.*[!@#$%^&*()_+{}|":>?\/.;\'\]\\\])[A-Z].{7,}$/';
                    if (!preg_match($pattern, $newpassword)) {
                        $message = "Password is not strong enough. Please follow all the rules.";
                        $message_type = 'danger';
                    } else {
                        // 5. જો બધું બરાબર હોય તો નવો પાસવર્ડ હેશ કરીને ડેટાબેઝમાં અપડેટ કરો
                        $new_hashed_password = password_hash($newpassword, PASSWORD_DEFAULT);

                        $update_stmt = $con->prepare("UPDATE tbladmin SET Password = ? WHERE ID = ?");
                        $update_stmt->bind_param("si", $new_hashed_password, $admid);
                        
                        if ($update_stmt->execute()) {
                            $message = 'Your password has been changed successfully!';
                            $message_type = 'success';
                        } else {
                            $message = 'Something went wrong. Please try again.';
                            $message_type = 'danger';
                        }
                        $update_stmt->close();
                    }
                }
            } else {
                $message = 'The entered email address does not match our records.';
                $message_type = 'danger';
            }
        } else {
            $message = 'User not found.';
            $message_type = 'danger';
        }
        $stmt_fetch->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boat Booking System | Change Password</title>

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
        .btn { border-radius: 8px; padding: 10px 25px; font-weight: 600; transition: all 0.3s ease; }
        .btn-primary { background: linear-gradient(45deg, #6f42c1, #8a42c1); border: none; box-shadow: 0 4px 10px rgba(111, 66, 193, 0.3); }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 6px 15px rgba(111, 66, 193, 0.4); }
        .toggle-password { cursor: pointer; }
        .card-footer .btn { margin: 0 5px; }
        #password-rules { font-size: 0.9em; color: #6c757d; margin-top: 10px; padding-left: 20px; }
    </style>
    
    <script type="text/javascript">
    function validatePasswordForm() {
        var email = document.changepassword.email.value;
        var newPassword = document.changepassword.newpassword.value;
        var confirmPassword = document.changepassword.confirmpassword.value;
        
        if (email === "" || newPassword === "" || confirmPassword === "") {
            alert("All fields are required.");
            return false;
        }

        if (newPassword !== confirmPassword) {
            alert('New Password and Confirm Password field does not match');
            document.changepassword.confirmpassword.focus();
            return false;
        }

        var strongRegex = new RegExp("^(?=.*[a-z])(?=.*\\d)(?=.*[!@#$%^&*()_+{}|\":>?/.;'\\\\\\])[A-Z].{7,}$");
        
        if (!strongRegex.test(newPassword)) {
            var errorMsg = "New password does not meet the security requirements.\n\n" +
                           "Please ensure your password has:\n" +
                           "- First letter as uppercase.\n" +
                           "- At least one lowercase letter.\n" +
                           "- At least one number.\n" +
                           "- At least one special symbol.\n" +
                           "- A minimum of 8 characters.";
            alert(errorMsg);
            document.changepassword.newpassword.focus();
            return false;
        }

        return true;
    }
    </script>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <?php include_once("includes/navbar.php");?>
    <?php include_once("includes/sidebar.php");?>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6"><h1>Change Password</h1></div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Change Password</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10">
                        
                        <?php if (!empty($message)) { ?>
                            <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($message); ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php } ?>

                        <div class="card card-primary">
                            <div class="card-header"><h3 class="card-title">Set a New Password</h3></div>
                            
                            <form method="post" name="changepassword" onsubmit="return validatePasswordForm();">
                                <div class="card-body">

                                    <div class="form-group row">
                                        <label for="email" class="col-md-3 col-form-label text-md-right">Registered Email</label>
                                        <div class="col-md-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                                <input class="form-control" id="email" type="email" name="email" required="true" placeholder="Enter your registered email to verify">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="newpassword" class="col-md-3 col-form-label text-md-right">New Password</label>
                                        <div class="col-md-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
                                                <input class="form-control" id="newpassword" type="password" name="newpassword" required="true" placeholder="Enter a new strong password">
                                                <div class="input-group-append">
                                                    <span class="input-group-text toggle-password"><i class="fas fa-eye"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="confirmpassword" class="col-md-3 col-form-label text-md-right">Confirm Password</label>
                                        <div class="col-md-9">
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
                                                <input class="form-control" id="confirmpassword" type="password" name="confirmpassword" required="true" placeholder="Confirm your new password">
                                                <div class="input-group-append">
                                                    <span class="input-group-text toggle-password"><i class="fas fa-eye"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-md-9 offset-md-3">
                                            <ul id="password-rules">
                                                <li>First letter must be uppercase.</li>
                                                <li>Must contain at least one lowercase letter.</li>
                                                <li>Must contain at least one number & one special symbol.</li>
                                                <li>Must be at least 8 characters long.</li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="card-footer text-center">
                                    <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-tachometer-alt mr-2"></i>Dashboard</a>
                                    <button type="submit" class="btn btn-primary" name="change" id="change">
                                        <i class="fas fa-sync-alt mr-2"></i>Change Password
                                    </button>
                                    <a href="logout.php" class="btn btn-danger"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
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