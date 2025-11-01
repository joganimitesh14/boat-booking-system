<?php 
session_start();
// Database Connection
include('includes/config.php');

// -- VALIDATION LOGIC ADDED --
$errors = [];
$results = [];
$rowCount = 0;
$search_performed = false;

// === POST Request Handling (Validation & Redirect) ===
if (isset($_POST['submit'])) {
    $emailid = trim($_POST['emailid']);
    $phonenumber = trim($_POST['phonenumber']);

    // Email Validation
    if (empty($emailid)) {
        $errors[] = "Email address is required.";
    } elseif (!preg_match('/^[a-z0-9\.]+@gmail\.com$/', $emailid)) {
        $errors[] = "Please enter a valid, all-lowercase @gmail.com address.";
    }

    // Phone Number Validation
    if (empty($phonenumber)) {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match('/^[0-9]{10}$/', $phonenumber)) {
        $errors[] = "Mobile number must be exactly 10 digits.";
    }

    if (empty($errors)) {
        header("Location: status.php?emailid=" . urlencode($emailid) . "&phonenumber=" . urlencode($phonenumber));
        exit();
    }
}

// === GET Request Handling (Fetch & Display Results) ===
if (isset($_GET['emailid']) && isset($_GET['phonenumber'])) {
    $search_performed = true;
    $emailid = $_GET['emailid'];
    $phonenumber = $_GET['phonenumber'];

    $stmt = $con->prepare("SELECT * FROM tblbookings WHERE PhoneNumber = ? AND EmailId = ?");
    $stmt->bind_param("ss", $phonenumber, $emailid);
    $stmt->execute();
    $query = $stmt->get_result();
    $rowCount = $query->num_rows;
    if ($rowCount > 0) {
        while ($row = $query->fetch_assoc()) {
            $results[] = $row;
        }
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<?php include_once("includes/header.php");?>

<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* =================================
           NEW COLORFUL & SYMBOLIC DESIGN CSS
           ================================= */
        body {
            background-color: #f4f7f6;
        }
        .status-form-container { background: #ffffff; padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); margin-bottom: 40px; }
        .status-form-container .form-control { height: 50px; border-radius: 8px; padding-left: 45px; }
        .input-group-custom { position: relative; }
        .input-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #999; }
        .btn-check-now { background: linear-gradient(45deg, #0d6efd, #0dcaf0); border: none; font-weight: bold; transition: all 0.3s ease; }
        .btn-check-now:hover { transform: translateY(-2px); box-shadow: 0 4px 15px rgba(13, 110, 253, 0.4); }
        .results-area { margin-top: 2rem; }

        /* New Ticket Card Style */
        .booking-ticket-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            overflow: hidden;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        .booking-ticket-card:hover {
             transform: translateY(-5px);
             box-shadow: 0 15px 45px rgba(0,0,0,0.15);
        }

        .ticket-header {
            background: linear-gradient(45deg, #3a7bd5, #00d2ff);
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
        }
        .ticket-header h5 {
            margin: 0;
            font-weight: 700;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
        }
        .ticket-header h5 i {
            margin-right: 10px;
            font-size: 1.5rem;
        }
        
        .ticket-body { padding: 30px; }

        .detail-section h4 {
            font-size: 1rem;
            font-weight: 700;
            color: #3a7bd5;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 2px solid #f0f0f0;
        }

        .ticket-detail {
            display: flex;
            align-items: center;
            padding: 8px 0;
            font-size: 1rem;
        }
        .ticket-detail strong {
            color: #555;
            flex-basis: 40%;
            display: flex;
            align-items: center;
        }
        .ticket-detail strong i {
            color: #3a7bd5;
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }
        .ticket-detail span {
            color: #000;
            font-weight: 500;
            flex-basis: 60%;
        }

        .ticket-footer {
            padding: 20px 30px;
            text-align: center;
            background-color: #f8f9fa;
            border-top: 2px dashed #ddd;
        }

        .no-record-found { background-color: #fff3cd; border-left: 5px solid #ffc107; padding: 20px; border-radius: 8px; text-align: center; font-size: 1.1rem; color: #664d03; }
        .no-record-found i { margin-right: 10px; }
        .badge { font-size: 0.9rem; font-weight: 600; padding: 8px 15px !important; border-radius: 50px; }
        .badge.bg-warning { background-color: #ffc107 !important; color: #000 !important; }
        .badge.bg-success { background-color: #198754 !important; }
        .badge.bg-danger { background-color: #dc3545 !important; }
        .intro-section h1, .intro-section p { text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7); }
        .error-box { border-left: 4px solid #dc3545; background:#ffe8ea; padding:12px 14px; border-radius:8px; color:#a30012; margin-bottom: 20px; }
    </style>
</head>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

  <div class="site-wrap">
    <?php include_once("includes/navbar.php");?>
    
    <div class="intro-section" style="background-image: url('images/hero_2.jpg');">
        <div class="container">
            <div class="row align-items: center">
                <div class="col-lg-7 mx-auto text-center" data-aos="fade-up">
                    <h1>Booking Status</h1>
                    <p>Check the current status of your boat booking below.</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="site-section">
      <div class="container">
        <div class="row">

            <div class="col-lg-8 col-md-10 mx-auto">
                <div class="status-form-container">
                    <h3 class="heading-92913 text-black mb-4 text-center">Check Your Booking</h3>
                    
                    <?php if (!empty($errors)) : ?>
                        <div class="error-box">
                            <strong>Please fix the following errors:</strong>
                            <ul>
                                <?php foreach ($errors as $error) : ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="status.php" class="row" method="post" novalidate>
                        <div class="form-group col-md-6">
                            <label for="emailid">Email Address</label>
                            <div class="input-group-custom">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" id="emailid" class="form-control" name="emailid" required="true" placeholder="e.g., yourname@gmail.com" value="<?php echo isset($_POST['emailid']) ? htmlspecialchars($_POST['emailid']) : ''; ?>">
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="phonenumber">Phone Number</label>
                            <div class="input-group-custom">
                                <i class="fas fa-phone input-icon"></i>
                                <input type="text" id="phonenumber" class="form-control" name="phonenumber" maxlength="10" pattern="[0-9]{10}" required="true" placeholder="10-digit mobile number" value="<?php echo isset($_POST['phonenumber']) ? htmlspecialchars($_POST['phonenumber']) : ''; ?>"> 
                            </div>
                        </div>
                        <div class="form-group col-md-12 mt-3">
                            <input type="submit" name="submit" class="btn btn-primary py-3 px-5 btn-block btn-check-now" value="Check Status">
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($search_performed) : ?>
            <div class="col-md-12 results-area">
                <?php if($rowCount > 0){
                    foreach($results as $result){
                ?>
                <div class="booking-ticket-card">
                    <div class="ticket-header">
                        <h5><i class="fas fa-ticket-alt"></i> Booking #<?php echo htmlspecialchars($result['BookingNumber']); ?></h5>
                        <?php 
                        $statusClass = 'bg-warning'; $statusText = 'Not Processed Yet';
                        if($result['BookingStatus'] == 'Accepted'){ $statusClass = 'bg-success'; $statusText = 'Accepted'; } 
                        elseif($result['BookingStatus'] == 'Rejected'){ $statusClass = 'bg-danger'; $statusText = 'Rejected'; }
                        ?>
                        <span class="badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                    </div>
                    <div class="ticket-body">
                        <div class="detail-section">
                            <h4>Passenger Details</h4>
                            <div class="ticket-detail"><strong><i class="fas fa-user"></i> Full Name:</strong> <span><?php echo htmlspecialchars($result['FullName']); ?></span></div>
                            <div class="ticket-detail"><strong><i class="fas fa-envelope"></i> Email Address:</strong> <span><?php echo htmlspecialchars($result['EmailId']); ?></span></div>
                            <div class="ticket-detail"><strong><i class="fas fa-phone"></i> Mobile Number:</strong> <span><?php echo htmlspecialchars($result['PhoneNumber']); ?></span></div>
                        </div>
                        <hr class="my-4">
                        <div class="detail-section">
                            <h4>Trip Details</h4>
                            <div class="ticket-detail"><strong><i class="fas fa-users"></i> No. of People:</strong> <span><?php echo htmlspecialchars($result['NumberOfPeople']); ?></span></div>
                            <div class="ticket-detail"><strong><i class="fas fa-calendar-alt"></i> Booking Date:</strong> <span><?php echo htmlspecialchars($result['BookingDateFrom']); ?></span></div>
                            <div class="ticket-detail"><strong><i class="fas fa-clock"></i> Booking Time:</strong> <span><?php echo htmlspecialchars($result['BookingTime']); ?></span></div>
                            <div class="ticket-detail"><strong><i class="fas fa-info-circle"></i> Applied On:</strong> <span><?php echo date('d M, Y', strtotime($result['postingDate'])); ?></span></div>
                        </div>
                    </div>
                    <div class="ticket-footer">
                        <a href="booking-details.php?bookingNo=<?php echo htmlspecialchars($result['BookingNumber']);?>" title="View Details" class="btn btn-primary"> <i class="fas fa-eye"></i> View Full Details</a> 
                    </div>
                </div>
                <?php 
                    } // end foreach
                } else { 
                ?>
                <div class="no-record-found">
                    <i class="fas fa-exclamation-circle"></i> No booking records were found with the provided details.
                </div>
                <?php 
                } // end if-else
                ?>
            </div>
            <?php 
            endif; // end if search_performed
            ?>
        </div>
      </div>
    </div>
    
    <div class="site-section bg-image overlay" style="background-image: url('images/hero_2.jpg');">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-7 text-center">
            <h2 class="text-white">Get In Touch With Us</h2>
            <p class="mb-0"><a href="contact.php" class="btn btn-warning py-3 px-5 text-white">Contact Us</a></p>
          </div>
        </div>
      </div>
    </div>

    <?php include_once("includes/footer.php");?>
  </div>
  </body>
</html>