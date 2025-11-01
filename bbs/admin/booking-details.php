<?php 
session_start();
// Error Reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

include('includes/config.php');

// Validating Session
if(strlen($_SESSION['aid']) == 0) { 
    header('location:index.php');
    exit();
}

// Get Booking ID safely
$bid = isset($_GET['bid']) ? intval($_GET['bid']) : 0;
if ($bid == 0) {
    die("Error: Invalid or missing Booking ID.");
}

// Code to Update Booking Status
if(isset($_POST['submit'])){
    $estatus = $_POST['status'];
    $oremark = $_POST['officialremak'];

    $stmt_update = $con->prepare("UPDATE tblbookings SET AdminRemark=?, BookingStatus=?, UpdationDate=NOW() WHERE ID=?");
    $stmt_update->bind_param("ssi", $oremark, $estatus, $bid);

    if($stmt_update->execute()){
        echo "<script>alert('Booking Details Updated successfully.');</script>";
        echo "<script>document.location = 'all-bookings.php';</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again.');</script>";
    }
    $stmt_update->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin | Booking Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">

    <style>
        /* ===== Original Page Styles ===== */
        .content-wrapper { 
            background-color: #eef2f7;
        }
        .row.match-height {
            display: flex;
            flex-wrap: wrap;
        }
        .match-height > [class*='col-'] {
            display: flex;
            flex-direction: column;
        }
        .details-card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            border: none;
            flex-grow: 1;
        }
        .details-card .card-header {
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            color: #fff;
            font-weight: 600;
            border-bottom: none;
            border-radius: 15px 15px 0 0;
            padding: 1rem 1.5rem;
        }
        .details-card .card-header .fas { margin-right: 12px; }
        .details-card .card-body { padding: 1.5rem; }
        .detail-item {
            display: flex;
            align-items: center;
            padding: 1rem 0.5rem;
            border-bottom: 1px solid #e9ecef;
        }
        .detail-item:last-child { border-bottom: none; }
        .detail-item .icon {
            color: #8f94fb;
            margin-right: 15px;
            font-size: 1.1rem;
            width: 20px; text-align: center;
        }
        .detail-item .label { font-weight: 600; color: #343a40; }
        .detail-item .value { color: #6c757d; margin-left: auto; text-align: right; }
        
        .boat-details-card img {
            width: 100%;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .boat-details-card img:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .boat-details-card h4{ font-weight: 700; margin-bottom: 1rem; color: #4e54c8;}
        
        .status-section { text-align: center; }
        .status-badge {
            font-size: 1rem; padding: .7rem 1.5rem; border-radius: 50px; 
            font-weight: bold; display: inline-flex; align-items: center;
            color: #fff; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .status-badge i { margin-right: 8px; }

        .status-accepted { background-color: #28a745; animation: pulse-green 2s infinite; }
        .status-rejected { background-color: #dc3545; animation: pulse-red 2s infinite; }
        .status-pending { background-color: #ffc107; color: #212529; }
        
        .admin-remark-section {
            background-color: #f8f9fa; padding: 1.25rem;
            border-radius: 10px; margin-top: 1.5rem; border: 1px solid #e9ecef;
        }
        
        .btn-action-glow {
            animation: pulse-blue 2s infinite;
        }

        @keyframes pulse-green, @keyframes pulse-red, @keyframes pulse-blue {
            0% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(255, 255, 255, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
        }
        .status-accepted { animation-name: pulse-green; box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7); }
        .status-rejected { animation-name: pulse-red; box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
        .btn-action-glow { animation-name: pulse-blue; box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.7); }

        /* ================================================= */
        /* === START: NEW MODAL STYLE (અહીં ફેરફાર કરેલ છે) === */
        /* ================================================= */
        #myModal .modal-content {
            border-radius: 0.8rem;
            border: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        #myModal .modal-header {
            background-color: #0d6efd; /* Blue background */
            color: #fff; /* White text */
            border-bottom: none;
            padding: 1rem 1.5rem;
        }
        #myModal .modal-header .modal-title {
            font-weight: 600;
        }
        #myModal .modal-header .close {
            color: #fff;
            opacity: 0.9;
            text-shadow: none;
        }
         #myModal .modal-header .close:hover {
            opacity: 1;
        }
        #myModal .modal-body {
            padding: 2rem;
        }
        #myModal .modal-body label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        #myModal .modal-footer {
            background-color: #f8f9fa; /* Light grey footer */
            border-top: 1px solid #dee2e6;
            padding: 0.75rem 1.5rem;
        }
        #myModal .modal-footer .btn {
            font-weight: 600;
            padding: 0.5rem 1.2rem;
            border-radius: 0.5rem;
        }
        /* ======================================= */
        /* === END: NEW MODAL STYLE === */
        /* ======================================= */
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
                    <div class="col-sm-6"><h1>Booking Details</h1></div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">Booking Details</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <?php 
                $stmt = $con->prepare("SELECT tblbookings.*, tblboat.Image as boatImage, tblboat.BoatName, tblboat.Price, tblboat.Capacity FROM tblbookings JOIN tblboat ON tblboat.ID = tblbookings.BoatId WHERE tblbookings.ID=?");
                $stmt->bind_param("i", $bid);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($row = $result->fetch_assoc()) {
                ?>
                <div class="row match-height">
                    <div class="col-lg-7">
                        <div class="card details-card">
                            <div class="card-header"><h3 class="card-title"><i class="fas fa-file-invoice"></i>Booking #<?php echo htmlentities($row['BookingNumber'] ?? ''); ?></h3></div>
                            <div class="card-body">
                                <div class="detail-item"><i class="fas fa-user icon"></i><span class="label">Customer Name</span><span class="value"><?php echo htmlentities($row['FullName'] ?? ''); ?></span></div>
                                <div class="detail-item"><i class="fas fa-envelope icon"></i><span class="label">Email</span><span class="value"><?php echo htmlentities($row['EmailId'] ?? ''); ?></span></div>
                                <div class="detail-item"><i class="fas fa-phone icon"></i><span class="label">Phone</span><span class="value"><?php echo htmlentities($row['PhoneNumber'] ?? ''); ?></span></div>
                                <div class="detail-item"><i class="fas fa-calendar-alt icon"></i><span class="label">Booking Date Range</span><span class="value"><?php echo date('d-m-Y', strtotime($row['BookingDateFrom'])); ?> to <?php echo date('d-m-Y', strtotime($row['BookingDateTo'])); ?></span></div>
                                <div class="detail-item"><i class="fas fa-clock icon"></i><span class="label">Time</span><span class="value"><?php echo htmlentities($row['BookingTime'] ?? ''); ?></span></div>
                                <div class="detail-item"><i class="fas fa-users icon"></i><span class="label">Number of People</span><span class="value"><?php echo htmlentities($row['NumberOfPeople'] ?? ''); ?></span></div>
                                <div class="detail-item"><i class="fas fa-calendar-check icon"></i><span class="label">Request Posted On</span><span class="value"><?php echo date('d-m-Y H:i', strtotime($row['postingDate'])); ?></span></div>
                                
                                <?php if($row['BookingStatus'] != ''): ?>
                                <div class="admin-remark-section">
                                    <p class="mb-1"><strong><i class="fas fa-user-shield"></i> Admin Remark:</strong> <?php echo htmlentities($row['AdminRemark'] ?? 'N/A'); ?></p>
                                    <small class="text-muted">Last Updated: <?php echo date('d-m-Y H:i', strtotime($row['UpdationDate'])); ?></small>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-5">
                        <div class="card details-card">
                            <div class="card-header"><h3 class="card-title"><i class="fas fa-ship"></i>Booking Summary</h3></div>
                            <div class="card-body boat-details-card">
                                <img src="images/<?php echo htmlentities($row['boatImage'] ?? 'default.jpg');?>" alt="Boat Image" onerror="this.onerror=null; this.src='images/default.jpg';">
                                <h4><?php echo htmlentities($row['BoatName'] ?? ''); ?></h4>
                                <div class="detail-item"><i class="fas fa-users-cog icon"></i><span class="label">Capacity</span><span class="value"><?php echo htmlentities($row['Capacity'] ?? ''); ?> People</span></div>
                                <div class="detail-item"><i class="fas fa-tag icon"></i><span class="label">Price/Person</span><span class="value">₹<?php echo htmlentities(number_format($row['Price'], 2) ?? '0.00'); ?></span></div>
                                
                                <hr class="my-4">
                                <div class="status-section">
                                    <h5 class="mb-3"><strong>Current Status</strong></h5>
                                    <?php 
                                    if($row['BookingStatus'] == 'Accepted') {
                                        echo '<span class="status-badge status-accepted"><i class="fas fa-check-circle"></i> Accepted</span>';
                                    } elseif($row['BookingStatus'] == 'Rejected') {
                                        echo '<span class="status-badge status-rejected"><i class="fas fa-ban"></i> Rejected</span>';
                                    } else {
                                        echo '<span class="status-badge status-pending mb-3"><i class="fas fa-hourglass-half"></i> Not Processed Yet</span>';
                                        echo '<button type="button" class="btn btn-primary btn-block mt-3 btn-action-glow" data-toggle="modal" data-target="#myModal"><i class="fas fa-tasks"></i> Take Action</button>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } else { echo "<div class='alert alert-warning'>No booking found with this ID.</div>"; } $stmt->close(); ?>
            </div>
        </section>
    </div>
    <?php include_once('includes/footer.php'); ?>
</div>

<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <form method="post" name="takeaction">
      <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title">Update Booking Status</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Status</label>
                <select class="form-control" name="status" required>
                    <option value="">Select Booking Status</option>
                    <option value="Accepted">Accepted</option>
                    <option value="Rejected">Rejected</option>
                </select>
            </div>
            <div class="form-group">
                <label>Official Remark</label>
                <textarea class="form-control" name="officialremak" placeholder="Enter remark" rows="5" required></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary" name="submit">Update</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>