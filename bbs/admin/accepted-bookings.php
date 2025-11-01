<?php session_start();
// ini_set('display_errors', 1); // Enable error reporting for development
// error_reporting(E_ALL);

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
    <title>Boat Booking System | Accepted Bookings</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">

    <style>
        .content-wrapper { background-color: #f4f6f9; }
        .card {
            box-shadow: 0 10px 30px rgba(0,0,0,0.08), 0 1px 4px rgba(0,0,0,0.05);
            border: none;
            border-radius: .75rem;
            transition: all 0.3s ease-in-out;
        }
        .card:hover { transform: translateY(-5px); }
        .card-header {
            background: linear-gradient(45deg, #28a745, #20c997); /* Green Gradient for "Accepted" */
            color: #fff;
            border-bottom: none;
            border-top-left-radius: .75rem;
            border-top-right-radius: .75rem;
        }
        .card-header .card-title { font-weight: 600; font-size: 1.2rem; }
        #example1 thead th {
            background-color: #343a40;
            color: #fff;
            border-bottom: none;
        }
        #example1 tbody tr {
            transition: all 0.2s ease;
        }
        #example1 tbody tr:hover {
            background-color: #e6f7ec; /* Light green on hover */
            transform: scale(1.02);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            z-index: 10;
            position: relative;
        }
        .badge-accepted-glow {
            background-color: #28a745;
            color: #fff;
            padding: .4em .8em;
            font-size: 90%;
            font-weight: 600;
            border-radius: 50px;
            box-shadow: 0 0 10px rgba(40, 167, 69, 0.7);
        }
        .action-btn-gradient {
            background: linear-gradient(45deg, #007bff, #17a2b8);
            color: #fff;
            padding: 8px 18px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        }
        .action-btn-gradient:hover {
            color: #fff;
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.4);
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
                        <h1>Accepted Bookings</h1>
                        <p class="text-muted">A list of all confirmed bookings.</p>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">Accepted Bookings</li>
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
                                <h3 class="card-title"><i class="fas fa-check-circle mr-2"></i>Accepted Bookings Details</h3>
                            </div>
                            <div class="card-body">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Booking No</th>
                                        <th>Name</th>
                                        <th>Mobile No</th>
                                        <th>No. People</th>
                                        <th>Booking Date</th>
                                        <th style="text-align: center;">Status</th>
                                        <th style="text-align: center;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                    // ✅ FIX 2: Using a secure prepared statement to fetch data.
                                    $stmt = $con->prepare("SELECT * FROM tblbookings WHERE BookingStatus='Accepted'");
                                    $stmt->execute();
                                    $query_result = $stmt->get_result();
                                    $cnt=1;
                                    while($row = $query_result->fetch_assoc()){
                                    ?>
                                    <tr>
                                        <td><?php echo $cnt;?></td>
                                        <td><?php echo htmlspecialchars($row['BookingNumber']);?></td>
                                        <td><?php echo htmlspecialchars($row['FullName']);?></td>
                                        <td><?php echo htmlspecialchars($row['PhoneNumber']);?></td>
                                        <td><?php echo htmlspecialchars($row['NumberOfPeople']);?></td>
                                        <td><?php echo date('d-m-Y', strtotime($row['BookingDateFrom']));?></td>
                                        <td style="text-align: center;">
                                            <?php if($row['BookingStatus']=='Accepted'): ?>
                                                <span class="badge-accepted-glow">Accepted</span>
                                            <?php endif;?>
                                        </td>
                                        <td style="text-align: center;">
                                            <a href="booking-details.php?bid=<?php echo $row['ID'];?>" title="View Details" class="btn action-btn-gradient"> 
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