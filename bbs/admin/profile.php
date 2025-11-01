<?php
session_start();
include('includes/config.php');

// Validating Session
if(strlen($_SESSION['aid'])==0) { 
    header('location:index.php');
    exit();
} else {

$errors = []; // To store validation errors

// Code for Update Admin Details
if(isset($_POST['update'])){
    $fname = $_POST['fullname'];
    $email = $_POST['emailid'];
    $mobileno = $_POST['mobilenumber'];
    $adminid = intval($_SESSION['aid']);

    // --- SERVER-SIDE VALIDATION ADDED ---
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
        $errors[] = "Mobile number must be exactly 10 digits with no spaces.";
    }

    // --- UPDATE IF NO ERRORS ---
    if(empty($errors)) {
        // --- SECURITY FIX: Using Prepared Statements ---
        $stmt = mysqli_prepare($con, "UPDATE tbladmin SET AdminName=?, MobileNumber=?, Email=? WHERE ID=?");
        mysqli_stmt_bind_param($stmt, "sssi", $fname, $mobileno, $email, $adminid);
        
        if(mysqli_stmt_execute($stmt)){
            echo "<script>alert('Profile details updated successfully.');</script>";
            echo "<script type='text/javascript'> document.location = 'profile.php'; </script>";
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
    <title>Boat Booking System | My Profile</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');
        
        body { font-family: 'Poppins', sans-serif; }

        .custom-form-container {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 800px;
            margin: 20px auto;
        }
        .form-header {
            background: linear-gradient(90deg, #8E2DE2, #4A00E0);
            color: #ffffff;
            padding: 20px;
            text-align: left;
        }
        .form-header h2 { margin: 0; font-weight: 600; font-size: 22px; }
        .form-body { padding: 30px 40px; }
        .form-group-custom { margin-bottom: 25px; }
        .form-group-custom label { display: block; margin-bottom: 8px; font-weight: 500; color: #333; }
        .input-wrapper { position: relative; display: flex; align-items: center; flex-wrap: wrap; }
        .input-wrapper .input-icon { position: absolute; left: 15px; color: #888; }
        .input-wrapper input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        .input-wrapper input:read-only { background-color: #e9ecef; cursor: not-allowed; }
        .input-wrapper input:focus { outline: none; border-color: #4A00E0; }
        .btn-custom-update {
            width: auto; min-width: 150px; padding: 12px 25px; border: none;
            border-radius: 5px; background: linear-gradient(90deg, #FF416C, #FF4B2B);
            color: #ffffff; font-size: 18px; font-weight: 600; cursor: pointer;
            transition: opacity 0.3s; display: inline-flex; justify-content: center;
            align-items: center; gap: 10px;
        }
        .btn-custom-update:hover { opacity: 0.9; }
        
        /* Error message styles */
        .invalid-feedback { display: none; width: 100%; margin-top: .25rem; font-size: 80%; color: #dc3545; }
        input.is-invalid { border-color: #dc3545 !important; }
        input.is-invalid + .invalid-feedback,
        .input-wrapper > .is-invalid ~ .invalid-feedback {
             display: block;
        }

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
                        <h1>My Profile</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">My Profile</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <?php 
                        $adminid=intval($_SESSION['aid']);
                        $stmt_fetch = mysqli_prepare($con, "SELECT * FROM tbladmin WHERE ID=?");
                        mysqli_stmt_bind_param($stmt_fetch, "i", $adminid);
                        mysqli_stmt_execute($stmt_fetch);
                        $query = mysqli_stmt_get_result($stmt_fetch);
                        
                        if($result = mysqli_fetch_array($query)){
                        ?>
                        <div class="custom-form-container">
                            <div class="form-header">
                                <h2>Update Your Profile Information</h2>
                            </div>

                            <form class="form-body" method="post" name="profileform" id="profileForm" novalidate>
                                
                                <?php if (!empty($errors)) : ?>
                                <div class="alert alert-danger">
                                    <strong>Please fix the following issues:</strong>
                                    <ul>
                                    <?php foreach ($errors as $error) : ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                    </ul>
                                </div>
                                <?php endif; ?>

                                <div class="form-group-custom">
                                    <label for="username">Username (used for login)</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-user input-icon"></i>
                                        <input type="text" id="username" name="sadminusername" value="<?php echo htmlspecialchars($result['AdminuserName']);?>" readonly>
                                    </div>
                                </div>
                                
                                <div class="form-group-custom">
                                    <label for="fullname">Full Name</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-signature input-icon"></i>
                                        <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($result['AdminName']);?>" placeholder="Enter your full name" required>
                                        <div class="invalid-feedback" id="fullnameError"></div>
                                    </div>
                                </div>
                                
                                <div class="form-group-custom">
                                    <label for="emailid">Email address</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-envelope input-icon"></i>
                                        <input type="email" id="emailid" name="emailid" value="<?php echo htmlspecialchars($result['Email']);?>" placeholder="Enter email" required>
                                        <div class="invalid-feedback" id="emailError"></div>
                                    </div>
                                </div>
                                
                                <div class="form-group-custom">
                                    <label for="mobilenumber">Mobile Number</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-mobile-alt input-icon"></i>
                                        <input type="text" id="mobilenumber" name="mobilenumber" value="<?php echo htmlspecialchars($result['MobileNumber']);?>" maxlength="10" required>
                                        <div class="invalid-feedback" id="mobileError"></div>
                                    </div>
                                </div>

                                <div class="form-group-custom">
                                    <label for="regdate">Registration Date</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-calendar-alt input-icon"></i>
                                        <input type="text" id="regdate" name="regdate" value="<?php echo $result['AdminRegdate'];?>" readonly>
                                    </div>
                                </div>

                                <div style="text-align: left; margin-top: 30px;">
                                    <button type="submit" class="btn-custom-update" name="update" id="update">
                                        <i class="fas fa-save"></i> Update Profile
                                    </button>
                                </div>
                            </form>
                        </div>
                        <?php } ?>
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
<script src="dist/js/demo.js"></script>

<script>
document.getElementById('profileForm').addEventListener('submit', function(event) {
    let isValid = true;

    // Helper function to show/clear errors
    const validateField = (input, errorDiv, condition, message) => {
        input.classList.remove('is-invalid');
        errorDiv.textContent = '';
        if (condition) {
            input.classList.add('is-invalid');
            errorDiv.textContent = message;
            isValid = false;
        }
    };

    const fullname = document.getElementById('fullname');
    const fullnameError = document.getElementById('fullnameError');
    const email = document.getElementById('emailid');
    const emailError = document.getElementById('emailError');
    const mobile = document.getElementById('mobilenumber');
    const mobileError = document.getElementById('mobileError');

    // Perform validation
    validateField(fullname, fullnameError, fullname.value.trim() === '', 'Full Name is required.');
    
    const emailPattern = /^[a-z0-9\.]+@gmail\.com$/;
    validateField(email, emailError, email.value.trim() === '', 'Email is required.');
    if(isValid && email.value.trim() !== '') {
        validateField(email, emailError, !emailPattern.test(email.value.trim()), 'Must be a valid, lowercase @gmail.com address.');
    }

    const mobilePattern = /^[0-9]{10}$/;
    validateField(mobile, mobileError, mobile.value.trim() === '', 'Mobile number is required.');
    if(isValid && mobile.value.trim() !== '') {
        validateField(mobile, mobileError, !mobilePattern.test(mobile.value.trim()), 'Must be exactly 10 digits with no spaces.');
    }

    if (!isValid) {
        event.preventDefault();
    }
});
</script>

</body>
</html>
<?php } ?>