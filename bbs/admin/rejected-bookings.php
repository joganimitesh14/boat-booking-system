<?php session_start();
// Database Connection
include('includes/config.php');
//Validating Session
if(strlen($_SESSION['aid'])==0) { 
    header('location:index.php');
    exit();
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boat Booking System | Rejected Bookings</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">

    <style>
        .content-wrapper { background-color: #f4f6f9; }
        .content-header h1 {
            font-weight: 600;
            animation: fadeInDown 0.8s ease-out;
        }
        .card {
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: none;
            border-radius: 15px;
        }
        .card-header {
            background: linear-gradient(45deg, #dc3545, #fd7e14); /* Red-Orange Gradient */
            color: #fff;
            border-radius: 15px 15px 0 0;
            border-bottom: none;
        }
        .card-header .card-title {
            font-weight: 600;
            font-size: 1.2rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }
        .card-header .card-title i { margin-right: 10px; }

        /* ===== CHANGE HERE: Table header style updated to match the image ===== */
        #example1 thead th {
            font-weight: 600 !important;
            background-color: #343a40 !important; /* Dark Gray Background */
            color: white !important;             /* White Text */
            border-bottom: 2px solid #454d55 !important; /* Darker Border */
        }
        
        #example1 tbody tr {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInSlideUp 0.5s ease-out forwards;
        }
        
        #example1 tbody tr:hover {
            transform: translateY(-5px) scale(1.01);
            box-shadow: 0 10px 20px rgba(220, 53, 69, 0.25);
            z-index: 10;
            position: relative;
            background-color: #ffebee !important;
            cursor: pointer;
        }
        
        .status-badge {
            display: inline-flex; align-items: center;
            padding: .4em .8em; font-size: .9em; font-weight: 700;
            color: #fff; border-radius: 50px;
        }
        .status-rejected {
            background-color: #c82333;
            box-shadow: 0 0 0 0 rgba(220, 53, 69, 1);
            animation: pulse-red 2s infinite;
        }
        .status-rejected i { margin-right: 6px; }

        .btn-view-animated {
            background: linear-gradient(45deg, #007bff, #17a2b8);
            color: white; border: none; border-radius: 50px;
            padding: .375rem .9rem; font-weight: 600;
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3);
            transition: all 0.3s ease;
        }
        .btn-view-animated:hover {
            color: white;
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 123, 255, 0.4);
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInSlideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
            100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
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
                        <h1>Rejected Bookings</h1>
                        <p class="text-muted mb-0">A list of all declined bookings.</p>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">Rejected Bookings</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-ban"></i>Rejected Bookings Details</h3>
                            </div>
                            <div class="card-body">
                                <table id="example1" class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Booking No</th>
                                        <th>Name</th>
                                        <th>Mobile No</th>
                                        <th>No. People</th>
                                        <th>Booking Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                    $stmt = $con->prepare("SELECT ID, BookingNumber, FullName, PhoneNumber, NumberOfPeople, BookingDateFrom, BookingStatus FROM tblbookings WHERE BookingStatus='Rejected'");
                                    $stmt->execute();
                                    $query_result = $stmt->get_result();
                                    $cnt=1;
                                    while($row = $query_result->fetch_assoc()){
                                    ?>
                                    <tr style="animation-delay: <?php echo ($cnt * 0.05); ?>s;">
                                        <td><?php echo $cnt;?></td>
                                        <td><?php echo htmlentities($row['BookingNumber']);?></td>
                                        <td><?php echo htmlentities($row['FullName']);?></td>
                                        <td><?php echo htmlentities($row['PhoneNumber']);?></td>
                                        <td><?php echo htmlentities($row['NumberOfPeople']);?></td>
                                        <td><?php echo date('d-m-Y', strtotime($row['BookingDateFrom']));?></td>
                                        <td>
                                            <?php if($row['BookingStatus']=='Rejected'): ?>
                                                <span class="status-badge status-rejected">
                                                    <i class="fas fa-times-circle"></i> Rejected
                                                </span>
                                            <?php endif;?>
                                        </td>
                                        <td>
                                            <a href="booking-details.php?bid=<?php echo $row['ID'];?>" class="btn btn-view-animated"> 
                                                <i class="fas fa-eye"></i> View
                                            </a> 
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
<?php } ?>