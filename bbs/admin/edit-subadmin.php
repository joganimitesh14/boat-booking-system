<?php
session_start();
include('includes/config.php');

// Validating Session
if(strlen($_SESSION['aid'])==0){ 
    header('location:index.php');
    exit();
}
else{

$errors = []; // ભૂલો સ્ટોર કરવા માટે

// Code for Update Sub Admin Details
if(isset($_POST['update'])){
    $fname = $_POST['fullname'];
    $email = $_POST['emailid'];
    $mobileno = $_POST['mobilenumber'];
    $subadminid = intval($_GET['said']);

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
    if(empty($errors)){
        $query_update = mysqli_prepare($con, "UPDATE tbladmin SET AdminName=?, MobileNumber=?, Email=? WHERE UserType=0 AND ID=?");
        mysqli_stmt_bind_param($query_update, "sssi", $fname, $mobileno, $email, $subadminid);
        
        if(mysqli_stmt_execute($query_update)){
            echo "<script>alert('Sub-admin details updated successfully.');</script>";
            echo "<script type='text/javascript'> document.location = 'manage-subadmins.php'; </script>";
            exit();
        } else {
            echo "<script>alert('Something went wrong. Please try again.');</script>";
        }
        mysqli_stmt_close($query_update);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boat Booking System | Edit Sub-admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        .card.card-primary .card-header { background-color: #007bff; border-bottom: none; color: white; }
        .form-control { height: calc(2.25rem + 10px); }
        .input-group-text { background-color: #e9ecef; border: 1px solid #ced4da; }
        .form-label { font-weight: 500; margin-bottom: 0.5rem; }
        .btn-primary { background-color: #007bff; border-color: #007bff; padding: 10px 25px; font-weight: 600; }
        .content-header h1 { font-size: 1.8rem; font-weight: 600; }
        /* Style for client-side validation messages */
        .invalid-feedback { display: none; width: 100%; margin-top: .25rem; font-size: 80%; color: #dc3545; }
        .is-invalid ~ .invalid-feedback { display: block; }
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
                        <h1>Edit Sub-Admin</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="manage-subadmins.php">Sub-Admins</a></li>
                            <li class="breadcrumb-item active">Edit Sub-Admin</li>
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
                        $said = intval($_GET['said']);
                        $stmt_select = mysqli_prepare($con, "SELECT * FROM tbladmin WHERE UserType=0 AND ID=?");
                        mysqli_stmt_bind_param($stmt_select, "i", $said);
                        mysqli_stmt_execute($stmt_select);
                        $query_result = mysqli_stmt_get_result($stmt_select);
                        
                        // PHP Error Display Box
                        if (!empty($errors)) {
                            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
                            echo '<strong>Please fix the following issues:</strong><ul>';
                            foreach ($errors as $error) {
                                echo '<li>' . htmlspecialchars($error) . '</li>';
                            }
                            echo '</ul><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
                        }
                        
                        if($result = mysqli_fetch_array($query_result)){
                        ?>
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Fill the Sub-Admin Info</h3>
                            </div>
                            <form name="subadmin" id="editSubadminForm" method="post">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="sadminusername" class="form-label">Username (for login)</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                    <input type="text" id="sadminusername" class="form-control" value="<?php echo htmlentities($result['AdminuserName']);?>" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="fullname" class="form-label">Full Name</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user-tag"></i></span></div>
                                                    <input type="text" class="form-control" id="fullname" name="fullname" value="<?php echo htmlentities($result['AdminName']);?>" placeholder="Enter Sub-Admin Full Name" required>
                                                    <div class="invalid-feedback" id="fullnameError"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="emailid" class="form-label">Email address</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                                    <input type="email" class="form-control" id="emailid" name="emailid" placeholder="Enter email" required value="<?php echo htmlentities($result['Email']);?>">
                                                    <div class="invalid-feedback" id="emailError"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="mobilenumber" class="form-label">Mobile Number</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                                    <input type="text" class="form-control" id="mobilenumber" name="mobilenumber" placeholder="Enter 10-digit number" required value="<?php echo htmlentities($result['MobileNumber']);?>">
                                                    <div class="invalid-feedback" id="mobileError"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary" name="update" id="update">
                                        <i class="fas fa-save mr-2"></i>Update Sub-Admin
                                    </button>
                                </div>
                            </form>
                        </div>
                        <?php 
                        } else {
                            echo "<div class='alert alert-danger'>Error: Sub-admin not found.</div>";
                        }
                        mysqli_stmt_close($stmt_select);
                        ?>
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
document.getElementById('editSubadminForm').addEventListener('submit', function(event) {
    let isValid = true;

    // Helper function to show errors
    function showError(inputId, errorId, message) {
        document.getElementById(inputId).classList.add('is-invalid');
        document.getElementById(errorId).textContent = message;
        isValid = false;
    }

    // Helper function to clear errors
    function clearError(inputId, errorId) {
        document.getElementById(inputId).classList.remove('is-invalid');
        document.getElementById(errorId).textContent = '';
    }

    // --- Validation for Full Name ---
    const fullname = document.getElementById('fullname');
    clearError('fullname', 'fullnameError');
    if (fullname.value.trim() === '') {
        showError('fullname', 'fullnameError', 'Full Name is required.');
    }

    // --- Validation for Email ---
    const email = document.getElementById('emailid');
    const emailError = document.getElementById('emailError');
    const emailPattern = /^[a-z0-9\.]+@gmail\.com$/;
    clearError('emailid', 'emailError');
    if (email.value.trim() === '') {
        showError('emailid', 'emailError', 'Email is required.');
    } else if (!emailPattern.test(email.value.trim())) {
        showError('emailid', 'emailError', 'Must be a valid, lowercase @gmail.com address.');
    }
    
    // --- Validation for Mobile Number ---
    const mobile = document.getElementById('mobilenumber');
    const mobileError = document.getElementById('mobileError');
    const mobilePattern = /^[0-9]{10}$/;
    clearError('mobilenumber', 'mobileError');
    if (mobile.value.trim() === '') {
        showError('mobilenumber', 'mobileError', 'Mobile number is required.');
    } else if (!mobilePattern.test(mobile.value.trim())) {
        showError('mobilenumber', 'mobileError', 'Must be exactly 10 digits with no spaces.');
    }

    // If any validation fails, prevent form submission
    if (!isValid) {
        event.preventDefault();
    }
});
</script>

</body>
</html>
<?php } ?>