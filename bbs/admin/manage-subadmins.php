<?php session_start();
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
    //Code For Deletion the subadmin
    if(isset($_GET['action']) && $_GET['action']=='delete'){
        $subadminid=intval($_GET['said']);
        
        // ✅ FIX: Using a prepared statement for security
        $stmt = $con->prepare("DELETE FROM tbladmin WHERE ID = ? AND UserType = 0");
        $stmt->bind_param("i", $subadminid);
        
        if($stmt->execute()){
            echo "<script>alert('Sub-admin record deleted successfully.');</script>";
            // અહીં પહેલેથી જ 'manage-subadmins.php' નો સાચો ઉપયોગ થયો છે.
            echo "<script type='text/javascript'> document.location = 'manage-subadmins.php'; </script>";
        } else {
            echo "<script>alert('Something went wrong. Please try again.');</script>";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boat Booking System | Manage Sub-Admins</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">

    <style>
        .content-wrapper {
            background-color: #f4f6f9;
        }
        .card {
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            border: none;
            border-radius: .5rem;
        }
        .card-header {
            background: linear-gradient(45deg, #6f42c1, #007bff); /* Purple to Blue Gradient */
            color: #fff;
            border-bottom: none;
        }
        #example1 thead th {
            background-color: #343a40;
            color: #fff;
        }
        #example1 tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        #example1 tbody tr:hover {
            background-color: #e9ecef;
        }
        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            text-decoration: none;
            color: #fff;
            margin: 0 3px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        }
        .action-btn-edit { background-color: #17a2b8; } /* Info */
        .action-btn-delete { background-color: #dc3545; } /* Danger */
        .action-btn-reset { background-color: #ffc107; } /* Warning */
        
        .action-btn:hover {
            color: #fff;
            transform: scale(1.1);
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
                        <h1>Manage Sub-Admins</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">Manage Sub-Admins</li>
                        </ol>
                    </div>
                </div>
            </div></section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">All Sub-Admin Details</h3>
                            </div>
                            <div class="card-body">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Username</th>
                                        <th>Full Name</th>
                                        <th>Email ID</th>
                                        <th>Mobile Number</th>
                                        <th>Reg. Date</th>
                                        <th style="text-align: center;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                    // ✅ FIX 2: Using a secure prepared statement to fetch data.
                                    $stmt = $con->prepare("SELECT * FROM tbladmin WHERE UserType=0");
                                    $stmt->execute();
                                    $query_result = $stmt->get_result();
                                    $cnt=1;
                                    while($row = $query_result->fetch_assoc()){
                                    ?>
                                    <tr>
                                        <td><?php echo $cnt;?></td>
                                        <td><?php echo htmlspecialchars($row['AdminuserName']);?></td>
                                        <td><?php echo htmlspecialchars($row['AdminName']);?></td>
                                        <td><?php echo htmlspecialchars($row['Email']);?></td>
                                        <td><?php echo htmlspecialchars($row['MobileNumber']);?></td>
                                        <td><?php echo date('d-m-Y', strtotime($row['AdminRegdate']));?></td>
                                        <td style="text-align: center;">
                                            <a href="edit-subadmin.php?said=<?php echo $row['ID'];?>" class="action-btn action-btn-edit" title="Edit Details"><i class="fas fa-pencil-alt"></i></a>
                                            <a href="manage-subadmins.php?action=delete&said=<?php echo $row['ID']; ?>" class="action-btn action-btn-delete" title="Delete this record" onclick="return confirm('Do you really want to delete this record?');"><i class="fas fa-trash-alt"></i></a>
                                            <a href="reset-subadmin-pwd.php?said=<?php echo $row['ID']; ?>" class="action-btn action-btn-reset" title="Reset Password"><i class="fas fa-key"></i></a>
                                        </td>
                                    </tr>
                                    <?php $cnt++; } $stmt->close(); ?>
                                    </tbody>
                                </table>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    <?php include_once('includes/footer.php');?>

    <aside class="control-sidebar control-sidebar-dark"></aside>
    </div>
<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="plugins/jszip/jszip.min.js"></script>
<script src="plugins/pdfmake/pdfmake.min.js"></script>
<script src="plugins/pdfmake/vfs_fonts.js"></script>
<script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
<script src="dist/js/demo.js"></script>
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
</script>
</body>
</html>