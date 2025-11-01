<?php
session_start();
// Error Reporting को On करें ताकि गलतियाँ दिखें
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database Connection
include('includes/config.php');

// Validating Session
if (strlen($_SESSION['aid']) == 0) {
    header('location:index.php');
    exit();
}

// Code For Deletion
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $bid = intval($_GET['bid']);

    // Start a transaction to ensure both deletions succeed or fail together
    mysqli_begin_transaction($con);

    try {
        // First, delete associated bookings
        $stmt1 = mysqli_prepare($con, "DELETE FROM tblbookings WHERE BoatID = ?");
        mysqli_stmt_bind_param($stmt1, "i", $bid);
        mysqli_stmt_execute($stmt1);
        mysqli_stmt_close($stmt1);

        // Then, delete the boat itself
        $stmt2 = mysqli_prepare($con, "DELETE FROM tblboat WHERE ID = ?");
        mysqli_stmt_bind_param($stmt2, "i", $bid);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_close($stmt2);

        // If both are successful, commit the transaction
        mysqli_commit($con);
        $_SESSION['success_message'] = "Boat and all its bookings have been deleted successfully.";

    } catch (mysqli_sql_exception $exception) {
        // If anything fails, roll back
        mysqli_rollback($con);
        $_SESSION['error_message'] = "Could not delete the boat. Please try again.";
    }

    header("Location: manage-boat.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boat Booking | Manage Boat</title>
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
            background: linear-gradient(45deg, #17a2b8, #007bff);
            color: #fff;
            border-bottom: none;
            border-top-left-radius: .5rem;
            border-top-right-radius: .5rem;
        }
        .card-header .card-title {
            font-weight: 600;
        }
        .card-header .btn-primary {
            background-color: #fff;
            color: #007bff;
            border-color: #fff;
            font-weight: bold;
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
        .action-btn-edit {
            background-color: #17a2b8; /* Info color */
        }
        .action-btn-edit:hover {
            background-color: #138496;
            color: #fff;
            transform: scale(1.1);
        }
        .action-btn-delete {
            background-color: #dc3545; /* Danger color */
        }
        .action-btn-delete:hover {
            background-color: #c82333;
            color: #fff;
            transform: scale(1.1);
        }
        .alert {
            border-radius: .5rem;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <?php include_once("includes/navbar.php"); ?>
    <?php include_once("includes/sidebar.php"); ?>
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6"><h1>Manage Boats</h1></div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">Manage Boats</li>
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
                        if (isset($_SESSION['success_message'])) {
                            echo '<div class="alert alert-success">' . $_SESSION['success_message'] . '</div>';
                            unset($_SESSION['success_message']);
                        }
                        if (isset($_SESSION['error_message'])) {
                            echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
                            unset($_SESSION['error_message']);
                        }
                        ?>
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">All Available Boats</h3>
                                <a href="add-boat.php" class="btn btn-primary float-right"><i class="fas fa-plus-circle"></i> Add New Boat</a>
                            </div>
                            <div class="card-body">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Boat Title</th>
                                        <th>Price</th>
                                        <th>Managed By</th>
                                        <th>Creation Date</th>
                                        <th style="text-align: center;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    // --- *** અહીં ફેરફાર કરેલ છે: SQL ક્વેરી સુધારી *** ---
                                    $query_text = "
                                        SELECT 
                                            b.ID as bid, 
                                            b.BoatName, 
                                            b.Price, 
                                            b.Size, 
                                            b.CreationDate,
                                            a.AdminName 
                                        FROM 
                                            tblboat AS b
                                        LEFT JOIN 
                                            tbladmin AS a ON a.ID = COALESCE(b.LastUpdatedBy, b.AddedBy)
                                    ";
                                    $query = mysqli_query($con, $query_text);
                                    $cnt = 1;
                                    while ($result = mysqli_fetch_array($query)) {
                                    ?>
                                        <tr>
                                            <td><?php echo $cnt; ?></td>
                                            <td><?php echo htmlspecialchars($result['BoatName'] ?? ''); ?> (<?php echo htmlspecialchars($result['Size'] ?? ''); ?>)</td>
                                            <td>$<?php echo htmlspecialchars($result['Price'] ?? '0'); ?></td>
                                            <td><?php echo htmlspecialchars($result['AdminName'] ?? 'N/A'); ?></td>
                                            <td><?php echo date('d-m-Y', strtotime($result['CreationDate'])); ?></td>
                                            <td style="text-align: center;">
                                                <a href="edit-boat.php?bid=<?php echo $result['bid']; ?>" class="action-btn action-btn-edit" title="Edit/View Details"><i class="fas fa-pencil-alt"></i></a>
                                                <a href="manage-boat.php?action=delete&bid=<?php echo $result['bid']; ?>" class="action-btn action-btn-delete" title="Delete this record" onclick="return confirm('Do you really want to delete this record and all its bookings?');"><i class="fas fa-trash-alt"></i></a>
                                            </td>
                                        </tr>
                                    <?php $cnt++; } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php include_once('includes/footer.php'); ?>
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