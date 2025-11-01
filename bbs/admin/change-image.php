<?php 
session_start();
error_reporting(0);
include('includes/config.php');

// Validating Session
if(strlen($_SESSION['aid']) == 0) { 
    header('location:index.php');
    exit();
} else {

if(isset($_POST['submit'])) {
    $bid = intval($_GET['bid']);
    
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = $_FILES['image']['name'];
        $extension = pathinfo($image, PATHINFO_EXTENSION);
        $boatimage = md5($image . time()) . '.' . $extension;

        if(move_uploaded_file($_FILES["image"]["tmp_name"], "images/" . $boatimage)) {
            $query = "UPDATE tblboat SET Image = ?, UpdationDate = NOW() WHERE ID = ?";
            $stmt = mysqli_prepare($con, $query);
            mysqli_stmt_bind_param($stmt, "si", $boatimage, $bid);
            
            $result = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if($result) {
                $_SESSION['message'] = "Boat image updated successfully!";
                $_SESSION['msg_type'] = "success";
                header('location:manage-boat.php');
                exit();
            } else {
                $_SESSION['message'] = "Something went wrong. Please try again. Error: " . mysqli_error($con);
                $_SESSION['msg_type'] = "danger";
                header('location:change-image.php?bid=' . $bid);
                exit();
            }
        } else {
            $_SESSION['message'] = "Failed to upload the new image.";
            $_SESSION['msg_type'] = "danger";
            header('location:change-image.php?bid=' . $bid);
            exit();
        }
    } else {
        $_SESSION['message'] = "No new image was uploaded.";
        $_SESSION['msg_type'] = "danger";
        header('location:change-image.php?bid=' . $bid);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boat Booking System | Update Boat</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #6dd5ed, #2193b0);
            font-family: 'Poppins', sans-serif;
            color: #333;
        }
        .content-wrapper {
            background: transparent;
        }
        .content-header h1 {
            color: #fff;
            font-weight: bold;
        }
        .breadcrumb {
            background: transparent;
        }
        .breadcrumb a {
            color: #ffc107;
        }
        .breadcrumb-item.active {
            color: #fff;
        }
        .card {
            border-radius: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: none;
            overflow: hidden;
            background: #ffffff;
            transition: transform 0.3s ease-in-out;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }
        .card-header {
            background: linear-gradient(to right, #ff512f, #dd2476);
            color: white;
            font-weight: bold;
            font-size: 1.5rem;
            padding: 2rem;
            border-bottom: none;
            border-top-left-radius: 1.5rem;
            border-top-right-radius: 1.5rem;
        }
        .form-group label {
            font-weight: 600;
            color: #495057;
        }
        .form-control {
            border-radius: 0.75rem;
            border: 1px solid #ced4da;
            padding: 0.9rem 1.25rem;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.3rem rgba(255, 81, 47, 0.25);
            border-color: #ff512f;
        }
        .btn-primary { 
            background: linear-gradient(to right, #6a11cb, #2575fc);
            border: none;
            padding: 0.9rem 2.5rem;
            font-size: 1.1rem;
            font-weight: bold;
            border-radius: 0.75rem;
            transition: all 0.4s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(to right, #5e11b3, #1c62e5);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .alert {
            border-radius: 0.75rem;
            font-size: 1rem;
            font-weight: 500;
        }
        .image-container {
            display: flex;
            justify-content: space-around;
            align-items: center;
            flex-wrap: wrap;
            gap: 2rem;
        }
        .image-box {
            position: relative;
            width: 45%;
            height: 300px;
            overflow: hidden;
            border-radius: 1rem;
            background-color: #f8f9fa;
        }
        .image-box.placeholder {
            border: 2px dashed #ddd;
        }
        .image-box.image-display {
            border: 2px solid #28a745;
        }
        .image-box img {
            max-width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .image-box .img-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(248, 249, 250, 0.8);
        }
        .image-box .img-placeholder .fas {
            font-size: 3rem;
            color: #ccc;
            margin-bottom: 1rem;
        }
        .image-box .img-placeholder p {
            font-weight: 600;
            color: #7f8c8d;
            margin: 0;
            padding: 1.5rem;
        }
        @media (max-width: 767px) {
            .image-container {
                flex-direction: column;
            }
            .image-box {
                width: 100%;
            }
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
                        <h1>Update Boat Image</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Update Boat</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row d-flex justify-content-center">
                    <div class="col-md-8">
                        <?php if (isset($_SESSION['message'])): ?>
                            <div class="alert alert-<?php echo $_SESSION['msg_type']; ?> alert-dismissible fade show" role="alert">
                                <?php echo $_SESSION['message']; ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <?php 
                            unset($_SESSION['message']); 
                            unset($_SESSION['msg_type']);
                            ?>
                        <?php endif; ?>
                        
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Update Boat Image</h3>
                            </div>
                            <form method="post" enctype="multipart/form-data">
                                <?php 
                                $bid = intval($_GET['bid']);
                                $query = mysqli_query($con, "SELECT * FROM tblboat WHERE ID='$bid'");
                                $result = mysqli_fetch_array($query);
                                if($result){
                                ?>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="boatname">Name of Boat</label>
                                        <input type="text" class="form-control" id="boatname" name="boatname" value="<?php echo htmlspecialchars($result['BoatName']);?>" readonly>
                                    </div>
                                    
                                    <div class="image-container">
                                        <div class="image-box image-display">
                                            <img src="images/<?php echo htmlspecialchars($result['Image']);?>" alt="Current Boat Image">
                                        </div>
                                        <div id="new-image-box" class="image-box placeholder">
                                            <div class="img-placeholder">
                                                <i class="fas fa-image"></i>
                                                <p>New Image Preview</p>
                                            </div>
                                            <img id="image-preview" src="#" alt="New Image Preview" style="display: none;">
                                        </div>
                                    </div>
                                
                                    <div class="form-group mt-4">
                                        <label for="image">Choose New Image</label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="image" name="image" required>
                                                <label class="custom-file-label" for="image">Choose file</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php } else { ?>
                                    <div class="card-body">
                                        <div class="alert alert-danger">Boat not found.</div>
                                    </div>
                                <?php } ?>
                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="submit" id="submit">Update Image</button>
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
<script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
<script>
    $(function () {
        bsCustomFileInput.init();
        
        // Live image preview
        $("#image").change(function() {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#image-preview').attr('src', e.target.result).show();
                    $('#new-image-box').removeClass('placeholder').addClass('image-display');
                    $('#new-image-box .img-placeholder').hide();
                }
                reader.readAsDataURL(this.files[0]);
            } else {
                $('#image-preview').hide();
                $('#new-image-box').removeClass('image-display').addClass('placeholder');
                $('#new-image-box .img-placeholder').show();
            }
        });
    });
</script>
</body>
</html>
<?php } ?>