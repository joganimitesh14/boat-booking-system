<?php 
session_start();
// Error Reporting को On करें ताकि गलतियाँ दिखें
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database Connection
include('includes/config.php');

// Validating Session
if(strlen($_SESSION['aid']) == 0) { 
    header('location:index.php');
    exit();
} else {
    if(isset($_POST['submit'])) {
        // Getting Post Values
        $boatname = $_POST['boatname'];
        $size = $_POST['size'];
        $capacity = $_POST['capacity'];
        $source = $_POST['source'];
        $destination = $_POST['destination'];
        $route = $_POST['route'];
        $price = $_POST['price'];
        $description = $_POST['description'];
        $addedby = $_SESSION['aid'];

        // Secure and Correct Image Handling
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $image = $_FILES['image']['name']; 
            $extension = pathinfo($image, PATHINFO_EXTENSION);
            $allowed_extensions = array("jpg", "jpeg", "png", "gif");

            if(in_array(strtolower($extension), $allowed_extensions)) {
                // Rename image to prevent conflicts
                $new_image_name = md5($image . time()) . '.' . $extension;
                $upload_path = "images/" . $new_image_name;

                if(move_uploaded_file($_FILES["image"]["tmp_name"], $upload_path)) {
                    // Use Prepared Statement for Security
                    $stmt = mysqli_prepare($con, "INSERT INTO tblboat(BoatName, Image, Size, Capacity, Source, Destination, Route, Price, Description, AddedBy) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    mysqli_stmt_bind_param($stmt, "sssisssdss", $boatname, $new_image_name, $size, $capacity, $source, $destination, $route, $price, $description, $addedby);

                    if(mysqli_stmt_execute($stmt)) {
                        $_SESSION['success_message'] = "Boat added successfully.";
                        header("Location: manage-boat.php"); 
                        exit();
                    } else {
                        $_SESSION['error_message'] = "Database insertion failed. Please try again.";
                    }
                } else {
                    $_SESSION['error_message'] = "Failed to upload image.";
                }
            } else {
                $_SESSION['error_message'] = "Invalid image format. Only JPG, PNG, GIF allowed.";
            }
        } else {
            $_SESSION['error_message'] = "Please select an image to upload.";
        }
        // If any error occurs, redirect back to the add-boat page to show it
        header("Location: add-boat.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Boat Booking System | Add Boat</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">

    <style>
        .content-wrapper {
            background-color: #f4f6f9;
        }
        .card-primary .card-header {
            background: linear-gradient(45deg, #007bff, #17a2b8);
        }
        .input-group-custom {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            z-index: 5;
        }
        .form-control-with-icon {
            padding-left: 35px !important;
        }
        .card-footer {
            background-color: #f8f9fa;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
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
                    <div class="col-sm-6"><h1>Add New Boat</h1></div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Add Boat</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <?php
                        if (isset($_SESSION['error_message'])) {
                            echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
                            unset($_SESSION['error_message']);
                        }
                        ?>
                        <div class="card card-primary">
                            <div class="card-header"><h3 class="card-title">Enter Boat Details</h3></div>
                            <form method="post" enctype="multipart/form-data">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <label>Name of Boat</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-ship input-icon"></i>
                                                <input type="text" class="form-control form-control-with-icon" name="boatname" placeholder="Enter Name of Boat" required>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Boat Image</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="customFile" name="image" required>
                                                <label class="custom-file-label" for="customFile">Choose image</label>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Price Per Person</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-dollar-sign input-icon"></i>
                                                <input type="text" class="form-control form-control-with-icon" name="price" placeholder="Enter Price Per Person" required>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Size</label>
                                            <select class="form-control" name="size" required>
                                                <option value="">Choose Size of Boat</option>
                                                <option value="Small">Small</option>
                                                <option value="Medium">Medium</option>
                                                <option value="Large">Large</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Capacity of Person</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-users input-icon"></i>
                                                <input type="number" class="form-control form-control-with-icon" name="capacity" placeholder="Enter Capacity" required>
                                            </div>
                                        </div>
                                        
                                         <div class="form-group col-md-4">
                                            <label>Route</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-route input-icon"></i>
                                                <input type="text" class="form-control form-control-with-icon" name="route" placeholder="e.g., Riverfront East to West" required>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Source</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-map-marker-alt input-icon"></i>
                                                <input type="text" class="form-control form-control-with-icon" name="source" placeholder="Enter Source" required>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Destination</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-map-marker-alt input-icon"></i>
                                                <input type="text" class="form-control form-control-with-icon" name="destination" placeholder="Enter Destination" required>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label>Description</label>
                                            <textarea class="form-control" name="description" rows="4" placeholder="Enter Description of Boat" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary" name="submit"><i class="fas fa-plus-circle"></i> Add Boat</button>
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
    // This script makes the selected file's name appear in the file input field.
    $('.custom-file-input').on('change', function () {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
</script>
</body>
</html>