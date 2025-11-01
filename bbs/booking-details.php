<?php 
session_start();
include('includes/config.php');
?>
<!DOCTYPE html>
<html lang="en">

<?php include_once("includes/header.php");?>
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
    /* =================================
       NEW VIBRANT & ICONIC DESIGN CSS
       ================================= */
    body {
        background-color: #eef2f5; 
    }
    
    /* FIX: CSS for Vertical Centering in Hero Section */
    .intro-section {
        display: flex;
        align-items: center;      /* Vertically centers the content */
        justify-content: center;  /* Horizontally centers the content */
        min-height: 400px;        /* Ensures it has a decent height */
    }

    .details-panel {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        border: none;
        overflow: hidden;
    }
    .details-panel .card-header {
        background: linear-gradient(45deg, #0d6efd, #0dcaf0);
        padding: 1.5rem 2rem;
        border-bottom: none;
        display: flex;
        align-items: center;
    }
    .details-panel .card-header h3 {
        color: #fff;
        font-weight: 700;
        margin: 0;
        font-size: 1.5rem;
    }
    .details-panel .card-header i {
        font-size: 1.8rem;
        margin-right: 15px;
        color: #fff;
        opacity: 0.8;
    }
    .details-panel .card-body {
        padding: 2rem 2.5rem;
    }
    .boat-image-wrapper {
        width: 100%;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 1rem;
    }
    .boat-image-wrapper img {
        width: 100%;
        height: auto;
        object-fit: cover;
    }
    .section-title {
        font-size: 1rem;
        font-weight: 700;
        color: #0d6efd;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 1.5rem;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e9ecef;
    }
    
    .detail-grid .detail-block {
        padding: 1rem;
        text-align: left;
    }
    .detail-block label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: #888;
        margin-bottom: 5px;
        text-transform: uppercase;
        display: flex;
        align-items: center;
    }
    .detail-block label i {
        margin-right: 8px;
        color: #0d6efd;
        width: 16px;
    }
    .detail-block .value {
        font-size: 1.1rem;
        font-weight: 600;
        color: #212529;
        word-wrap: break-word;
    }
    .status-accepted .value { color: #198754; }
    .status-rejected .value { color: #dc3545; }

    .details-panel .card-footer {
        background-color: #f8f9fa;
        text-align: center;
        padding: 1.5rem;
        border-top: 1px solid #e9ecef;
    }
    .pdf-download-btn {
        font-weight: 600;
        padding: 0.8rem 2rem;
        border-radius: 50px;
        background: linear-gradient(45deg, #6c757d, #343a40);
        border: none;
    }
     .pdf-download-btn:hover {
        opacity: 0.9;
    }

    .badge { font-size: 1rem; font-weight: 600; padding: 10px 18px !important; border-radius: 8px; }
    .badge.bg-success { background-color: #198754 !important; }
    .badge.bg-danger { background-color: #dc3545 !important; }

    .intro-section h1, .intro-section p {
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7);
    }
    </style>
</head>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

  <div class="site-wrap">
    <?php include_once("includes/navbar.php");?>

    <div class="intro-section" style="background-image: url('images/hero_2.jpg');">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 mx-auto text-center" data-aos="fade-up">
                    <h1>Booking Details</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="site-section">
        <div class="container">
            <div class="col-lg-10 col-md-12 mx-auto">

                <?php 
                if(isset($_GET['bookingNo'])){
                    $bookingNo = $_GET['bookingNo'];
                    $stmt = $con->prepare("SELECT tblbookings.*, tblboat.ID as BoatID, tblboat.BoatName, tblboat.Image as BoatImage 
                                           FROM tblbookings 
                                           JOIN tblboat ON tblboat.ID=tblbookings.BoatId   
                                           WHERE tblbookings.BookingNumber = ?");
                    $stmt->bind_param("s", $bookingNo);
                    $stmt->execute();
                    $query = $stmt->get_result();
                    $result = $query->fetch_assoc();

                    if($result){
                        if($result['BookingStatus'] == ''){
                ?>
                        <div class="alert alert-info text-center">
                            <h4><i class="fas fa-spinner fa-spin"></i> Your Booking is in Process</h4>
                            <p>Your booking details will be available once it has been processed by the admin. Please check back later.</p>
                        </div>
                <?php
                        } else { 
                ?>
                        <div class="card details-panel" id="booking-details-panel">
                            <div class="card-header">
                                <i class="fas fa-ship"></i>
                                <h3><?php echo htmlspecialchars($result['BoatName']);?></h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="boat-image-wrapper">
                                            <img src="admin/images/<?php echo htmlspecialchars($result['BoatImage']);?>" alt="Boat Image">
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="row detail-grid">
                                            <div class="col-md-6"><div class="detail-block"><label><i class="fas fa-hashtag"></i> Booking Number</label><p class="value"><?php echo htmlspecialchars($result['BookingNumber']);?></p></div></div>
                                            <div class="col-md-6"><div class="detail-block"><label><i class="fas fa-user"></i> Name</label><p class="value"><?php echo htmlspecialchars($result['FullName']);?></p></div></div>
                                            <div class="col-md-6"><div class="detail-block"><label><i class="fas fa-envelope"></i> Email</label><p class="value"><?php echo htmlspecialchars($result['EmailId']);?></p></div></div>
                                            <div class="col-md-6"><div class="detail-block"><label><i class="fas fa-phone"></i> Mobile Number</label><p class="value"><?php echo htmlspecialchars($result['PhoneNumber']);?></p></div></div>
                                        </div>
                                    </div>
                                </div>

                                <h5 class="section-title">Trip Information</h5>
                                
                                <div class="row detail-grid">
                                    <div class="col-lg-4 col-md-4 col-12"><div class="detail-block"><label><i class="fas fa-calendar-alt"></i> From</label><p class="value"><?php echo date('d M, Y', strtotime($result['BookingDateFrom']));?></p></div></div>
                                    <div class="col-lg-4 col-md-4 col-12"><div class="detail-block"><label><i class="fas fa-calendar-check"></i> To</label><p class="value"><?php echo date('d M, Y', strtotime($result['BookingDateTo']));?></p></div></div>
                                    <div class="col-lg-4 col-md-4 col-12"><div class="detail-block"><label><i class="fas fa-clock"></i> Time</label><p class="value"><?php echo date('h:i A', strtotime($result['BookingTime']));?></p></div></div>
                                </div>

                                <div class="row detail-grid">
                                    <div class="col-lg-4 col-md-4 col-12"><div class="detail-block"><label><i class="fas fa-users"></i> People</label><p class="value"><?php echo htmlspecialchars($result['NumberOfPeople']);?></p></div></div>
                                    <div class="col-lg-4 col-md-4 col-12">
                                        <div class="detail-block <?php echo ($result['BookingStatus']=='Accepted') ? 'status-accepted' : 'status-rejected'; ?>">
                                            <label><i class="fas fa-<?php echo ($result['BookingStatus']=='Accepted') ? 'check-circle' : 'times-circle'; ?>"></i> Status</label>
                                            <p class="value"><strong><?php echo htmlspecialchars($result['BookingStatus']);?></strong></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-12"><div class="detail-block"><label><i class="fas fa-comment-dots"></i> Admin Remark</label><p class="value"><?php echo $result['AdminRemark'] ? htmlspecialchars($result['AdminRemark']) : 'N/A';?></p></div></div>
                                </div>

                            </div>
                            
                            <?php if($result['BookingStatus'] == 'Accepted' || $result['BookingStatus'] == 'Rejected') { ?>
                            <div class="card-footer">
                                <button onclick="downloadBookingDetails()" class="btn btn-dark pdf-download-btn">
                                    <i class="fas fa-download me-2"></i> Download Booking Details (PDF)
                                </button>
                            </div>
                            <?php } ?>
                        </div>
                <?php 
                        } 
                    } else {
                        echo "<div class='alert alert-warning text-center'><h4>No Booking Found!</h4><p>We couldn't find any booking with the number <b>".htmlspecialchars($bookingNo)."</b>.</p></div>";
                    }
                    $stmt->close();
                } else {
                    echo "<div class='alert alert-danger text-center'><h4>Invalid Request!</h4><p>Booking Number is missing from the URL.</p></div>";
                } 
                ?>

            </div>
        </div>
    </div>

    <?php include_once("includes/footer.php");?>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script type="text/javascript">
    function downloadBookingDetails() {
      const { jsPDF } = window.jspdf;
      const element = document.querySelector('#booking-details-panel');
      const footer = element.querySelector('.card-footer');
      
      if (footer) { footer.style.display = 'none'; }

      html2canvas(element, { 
          scale: 2, 
          useCORS: true 
      }).then(canvas => {
        if (footer) { footer.style.display = 'block'; }
        
        const imgData = canvas.toDataURL('image/png');
        const pdf = new jsPDF('p', 'mm', 'a4');
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;
        
        pdf.addImage(imgData, 'PNG', 10, 10, pdfWidth - 20, pdfHeight - 20);
        pdf.save("booking-details-<?php echo $bookingNo; ?>.pdf");
      });
    }
  </script>
 </body>
 </html>