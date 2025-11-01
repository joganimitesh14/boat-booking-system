<?php session_start();
// Database Connection
include('includes/config.php');
//Validating Session
if(strlen($_SESSION['aid'])==0) { 
    header('location:index.php');
    exit();
} else {

// ERROR SOLUTION for fdate/tdate: Check if form was submitted
if(isset($_POST['fdate']) && isset($_POST['tdate'])) {
    $fdate = $_POST['fdate'];
    $tdate = $_POST['tdate'];
} else {
    // If dates are not set, show an alert and redirect back to the form page
    echo "<script>alert('Please select a date range first.');</script>";
    echo "<script>window.location.href='bw-dates-report.php'</script>";
    exit(); // Stop the script from running further
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boat Booking System | B/w Dates Report Details</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">

    <style>
        .card-header-gradient {
            background: linear-gradient(90deg, #3c8dbc, #0073b7);
            color: #fff;
        }
        #example1 thead {
            background-color: #343a40;
            color: #fff;
        }
        .action-btn {
            display: inline-block;
            width: 35px;
            height: 35px;
            line-height: 35px;
            text-align: center;
            border-radius: 50%;
            color: #fff !important;
            margin: 0 3px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .action-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .btn-view { background-color: #007bff; }
        .btn-edit { background-color: #17a2b8; }
        .btn-delete { background-color: #dc3545; }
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
                        <h1>B/w Dates Report (<?php echo date("d-m-Y", strtotime($fdate)); ?> to <?php echo date("d-m-Y", strtotime($tdate)); ?>)</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">B/w Dates Report Details</li>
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
                            <div class="card-header card-header-gradient">
                                <h3 class="card-title"><i class="fas fa-list-ul mr-2"></i>Report Details</h3>
                            </div>
                            <div class="card-body">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Booking No</th>
                                            <th>Name</th>
                                            <th>Email ID</th>
                                            <th>Mobile No</th>
                                            <th>No. People</th>
                                            <th>Booking Date/Time</th>
                                            <th>Posting Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                    $query=mysqli_query($con,"select * from tblbookings where date(postingDate) between '$fdate' and '$tdate'");
                                    $cnt=1;
                                    while($result=mysqli_fetch_array($query)){
                                    ?>
                                        <tr>
                                            <td><?php echo $cnt;?></td>
                                            <td><?php echo $result['BookingNumber']?></td>
                                            <td><?php echo $result['FullName']?></td>
                                            <td><?php echo $result['EmailId']?></td>
                                            <td><?php echo $result['PhoneNumber']?></td>
                                            <td><?php echo $result['NumberOfPeople']?></td> 
                                            <td><?php echo $result['BookingDateFrom']?> / <?php echo $result['BookingTime']?></td>
                                            <td><?php echo $result['postingDate']?></td>
                                            <td>
                                                <?php if($result['BookingStatus']==''): ?>
                                                    <span class="badge bg-warning text-dark">Not Processed Yet</span>
                                                <?php elseif($result['BookingStatus']=='Accepted'): ?>
                                                    <span class="badge bg-success">Accepted</span>
                                                <?php elseif($result['BookingStatus']=='Rejected'): ?>
                                                    <span class="badge bg-danger">Rejected</span>
                                                <?php endif;?>
                                            </td>
                                            <td class="text-center">
                                                <a href="booking-details.php?bid=<?php echo $result['ID'];?>" title="View Details" class="action-btn btn-view">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php $cnt++;} ?>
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