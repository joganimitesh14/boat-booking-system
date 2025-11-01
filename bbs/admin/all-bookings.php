<?php
session_start();
// Database Connection
include('includes/config.php');
//Validating Session
if (strlen($_SESSION['aid']) == 0) {
    header('location:index.php');
    exit();
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boat Booking System | All Bookings</title>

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
        }
        .card-header {
            background: linear-gradient(135deg, #007bff 0%, #17a2b8 100%);
            color: #fff;
            border-bottom: none;
            border-top-left-radius: .75rem;
            border-top-right-radius: .75rem;
        }
        .card-header .card-title { font-weight: 600; font-size: 1.2rem; }
        #example1 thead th {
            background-color: #343a40;
            color: #fff;
        }
        
        /* ✅ સુધારો: સ્ટેટસ મુજબ અલગ અલગ hover કલર અને 3D ઇફેક્ટ માટેની સ્ટાઈલ */
        #example1 tbody tr {
            transition: all 0.2s ease-in-out;
            cursor: pointer;
            position: relative; /* z-index માટે જરૂરી */
        }

        #example1 tbody tr:hover {
            transform: translateY(-5px) scale(1.01);
            z-index: 10;
        }

        #example1 tbody tr.row-accepted:hover {
            box-shadow: 0 10px 20px rgba(40, 167, 69, 0.25); /* Green shadow */
            background-color: #e9f7ef !important; /* Light green */
        }

        #example1 tbody tr.row-rejected:hover {
            box-shadow: 0 10px 20px rgba(220, 53, 69, 0.25); /* Red shadow */
            background-color: #ffebee !important; /* Light red */
        }

        #example1 tbody tr.row-new:hover {
            box-shadow: 0 10px 20px rgba(255, 193, 7, 0.25); /* Yellow shadow */
            background-color: #fff8e1 !important; /* Light yellow */
        }

        .status-badge {
            padding: .4em .8em;
            font-size: 85%;
            font-weight: 600;
            border-radius: 50px;
            text-transform: capitalize;
        }
        .status-accepted { background-color: #28a745; color: #fff; }
        .status-rejected { background-color: #dc3545; color: #fff; }
        .status-new { background-color: #ffc107; color: #212529; }
        
        .action-btn-view {
            background-color: #007bff;
            color: #fff;
            padding: 8px 18px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        }
        .action-btn-view:hover {
            background-color: #0056b3;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,123,255,0.4);
        }
        .text-center-action {
            text-align: center;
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
                        <h1>All Bookings</h1>
                        <p class="text-muted">A complete history of all bookings.</p>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">All Bookings</li>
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
                                <h3 class="card-title"><i class="fas fa-list-alt mr-2"></i>Bookings Details</h3>
                            </div>
                            <div class="card-body">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Booking No</th>
                                            <th>Name</th>
                                            <th>Mobile No</th>
                                            <th>Posting Date</th>
                                            <th class="text-center-action">Status</th>
                                            <th class="text-center-action">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $stmt = $con->prepare("SELECT ID, BookingNumber, FullName, PhoneNumber, postingDate, BookingStatus FROM tblbookings ORDER BY ID DESC");
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $cnt = 1;
                                    while ($row = $result->fetch_assoc()) {
                                        // ✅ સુધારો: સ્ટેટસ મુજબ row માં class આપ્યો છે
                                        $status = $row['BookingStatus'];
                                        $rowClass = '';
                                        if ($status == 'Accepted') {
                                            $rowClass = 'row-accepted';
                                        } elseif ($status == 'Rejected') {
                                            $rowClass = 'row-rejected';
                                        } else {
                                            $rowClass = 'row-new';
                                        }
                                    ?>
                                        <tr class="<?php echo $rowClass; ?>">
                                            <td><?php echo $cnt; ?></td>
                                            <td><?php echo htmlspecialchars($row['BookingNumber']); ?></td>
                                            <td><?php echo htmlspecialchars($row['FullName']); ?></td>
                                            <td><?php echo htmlspecialchars($row['PhoneNumber']); ?></td>
                                            <td><?php echo date('d-m-Y', strtotime($row['postingDate'])); ?></td>
                                            <td class="text-center-action">
                                                <?php
                                                if ($status == 'Accepted') {
                                                    echo '<span class="status-badge status-accepted">Accepted</span>';
                                                } elseif ($status == 'Rejected') {
                                                    echo '<span class="status-badge status-rejected">Rejected</span>';
                                                } else {
                                                    echo '<span class="status-badge status-new">Not Processed</span>';
                                                }
                                                ?>
                                            </td>
                                            <td class="text-center-action">
                                                <a href="booking-details.php?bid=<?php echo htmlspecialchars($row['ID']); ?>" title="View Details" class="btn action-btn-view">
                                                    <i class="fas fa-eye mr-1"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                        $cnt++;
                                    }
                                    $stmt->close();
                                    ?>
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
      "responsive": true, 
      "lengthChange": false, 
      "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
</script>
</body>
</html>
<?php
}
?>