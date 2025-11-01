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
}

// URL से Boat ID को सुरक्षित रूप से प्राप्त करें
if (!isset($_GET['bid']) || !is_numeric($_GET['bid'])) {
    die("Error: Invalid or missing Boat ID.");
}
$bid = intval($_GET['bid']);

// नाव की जानकारी अपडेट करने का कोड
if(isset($_POST['submit'])) {
    // --- *** અહીં ફેરફાર કરેલ છે: વર્તમાન એડમિનનો ID મેળવો *** ---
    $admin_id = $_SESSION['aid'];

    // पोस्ट से वैल्यू प्राप्त करें
    $boatname = $_POST['boatname'];
    $size = $_POST['size'];
    $capacity = $_POST['capacity'];
    $source = $_POST['source'];
    $destination = $_POST['destination'];
    $route = $_POST['route'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    $new_image_name = '';
    // इमेज हैंडलिंग
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0 && $_FILES['image']['size'] > 0) {
        $image = $_FILES["image"]["name"];
        $extension = pathinfo($image, PATHINFO_EXTENSION);
        $allowed_extensions = array("jpg", "jpeg", "png", "gif");
        
        if(in_array(strtolower($extension), $allowed_extensions)) {
            $new_image_name = md5($image . time()) . '.' . $extension;
            if(!move_uploaded_file($_FILES["image"]["tmp_name"], "images/" . $new_image_name)) {
                $_SESSION['error_message'] = "Failed to upload new image.";
                $new_image_name = ''; // Reset on failure
            }
        } else {
            $_SESSION['error_message'] = "Invalid new image format. Only JPG, PNG, GIF allowed.";
        }
    }

    // SQL क्वेरी तैयार करें
    if (!empty($new_image_name)) {
        // --- *** અહીં ફેરફાર કરેલ છે: SQL ક્વેરીમાં LastUpdatedBy ઉમેરો *** ---
        $sql = "UPDATE tblboat SET BoatName=?, Size=?, Capacity=?, Source=?, Destination=?, Route=?, Price=?, Description=?, Image=?, LastUpdatedBy=? WHERE ID=?";
        $stmt = mysqli_prepare($con, $sql);
        // --- *** અહીં ફેરફાર કરેલ છે: bind_param માં એડમિન ID ઉમેરો *** ---
        mysqli_stmt_bind_param($stmt, "ssisssdssii", $boatname, $size, $capacity, $source, $destination, $route, $price, $description, $new_image_name, $admin_id, $bid);
    } else {
        // --- *** અહીં ફેરફાર કરેલ છે: SQL ક્વેરીમાં LastUpdatedBy ઉમેરો *** ---
        $sql = "UPDATE tblboat SET BoatName=?, Size=?, Capacity=?, Source=?, Destination=?, Route=?, Price=?, Description=?, LastUpdatedBy=? WHERE ID=?";
        $stmt = mysqli_prepare($con, $sql);
        // --- *** અહીં ફેરફાર કરેલ છે: bind_param માં એડમિન ID ઉમેરો *** ---
        mysqli_stmt_bind_param($stmt, "ssisssdsii", $boatname, $size, $capacity, $source, $destination, $route, $price, $description, $admin_id, $bid);
    }

    // क्वेरी चलाएँ
    if(mysqli_stmt_execute($stmt)) {
        $_SESSION['success_message'] = "Boat details updated successfully.";
        header("Location: manage-boat.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Something went wrong. Please try again.";
        header("Location: edit-boat.php?bid=" . $bid);
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Boat Booking | Update Boat</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    
    <style>
        .content-wrapper {
            background-color: #f4f6f9;
        }
        .card-primary .card-header {
            background: linear-gradient(45deg, #17a2b8, #28a745);
            color: #fff;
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
        .current-img-preview {
            width: 100%;
            max-width: 250px;
            height: auto;
            border-radius: .5rem;
            border: 3px solid #dee2e6;
            padding: 5px;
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
                    <div class="col-sm-6"><h1>Update Boat</h1></div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="manage-boat.php">Manage Boat</a></li>
                            <li class="breadcrumb-item active">Update Boat</li>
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
                            <div class="card-header"><h3 class="card-title">Update Boat Details</h3></div>
                            <form method="post" enctype="multipart/form-data">
                                <?php 
                                // --- *** અહીં ફેરફાર કરેલ છે: એડમિનનું નામ મેળવવા માટે JOIN ક્વેરી *** ---
                                $query = "SELECT b.*, a.AdminName FROM tblboat as b LEFT JOIN tbladmin as a ON b.LastUpdatedBy = a.ID WHERE b.ID=?";
                                $stmt_fetch = mysqli_prepare($con, $query);
                                mysqli_stmt_bind_param($stmt_fetch, "i", $bid);
                                mysqli_stmt_execute($stmt_fetch);
                                $result = mysqli_stmt_get_result($stmt_fetch);
                                if($row = mysqli_fetch_assoc($result)){
                                ?>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Name of Boat</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-ship input-icon"></i>
                                                <input type="text" class="form-control form-control-with-icon" name="boatname" value="<?php echo htmlspecialchars($row['BoatName']);?>" required>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Last Updated By</label>
                                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($row['AdminName'] ?? 'Not Available'); ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Current Image</label><br>
                                            <img src="images/<?php echo htmlspecialchars($row['Image']);?>" class="current-img-preview">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Upload New Image (Optional)</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="customFile" name="image">
                                                <label class="custom-file-label" for="customFile">Choose new image</label>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Size</label>
                                            <select class="form-control" name="size" required>
                                                <option value="Small" <?php if($row['Size'] == 'Small') echo 'selected'; ?>>Small</option>
                                                <option value="Medium" <?php if($row['Size'] == 'Medium') echo 'selected'; ?>>Medium</option>
                                                <option value="Large" <?php if($row['Size'] == 'Large') echo 'selected'; ?>>Large</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Capacity of Person</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-users input-icon"></i>
                                                <input type="number" class="form-control form-control-with-icon" name="capacity" value="<?php echo htmlspecialchars($row['Capacity']);?>" required>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Price Per Person</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-dollar-sign input-icon"></i>
                                                <input type="text" class="form-control form-control-with-icon" name="price" value="<?php echo htmlspecialchars($row['Price']);?>" required>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Source</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-map-marker-alt input-icon"></i>
                                                <input type="text" class="form-control form-control-with-icon" name="source" value="<?php echo htmlspecialchars($row['Source']);?>" required>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Destination</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-map-marker-alt input-icon"></i>
                                                <input type="text" class="form-control form-control-with-icon" name="destination" value="<?php echo htmlspecialchars($row['Destination']);?>" required>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Route</label>
                                            <div class="input-group-custom">
                                                <i class="fas fa-route input-icon"></i>
                                                <input type="text" class="form-control form-control-with-icon" name="route" value="<?php echo htmlspecialchars($row['Route']);?>" required>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label>Description</label>
                                            <textarea class="form-control" name="description" rows="4" required><?php echo htmlspecialchars($row['Description']);?></textarea>
                                        </div>
                                    </div>
                                </div>
                                <?php } else { echo "<div class='card-body'>Boat not found.</div>"; } ?>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary" name="submit"><i class="fas fa-save"></i> Update Details</button>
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
    $('.custom-file-input').on('change', function () {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
</script>
</body>
</html>