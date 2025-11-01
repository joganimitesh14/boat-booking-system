<?php
// ============================
// book-boat.php (FULL FILE - FINAL UPDATE)
// ============================
session_start();
include('includes/config.php');

// -----------------------------
// (Optional) User login check
// -----------------------------
if (!isset($_SESSION['user_id']) || strlen($_SESSION['user_id']) == 0) {
    $_SESSION['login_error'] = "Please login first to book a boat.";
    header('location:login.php');
    exit();
}

// -----------------------------
// 1) Boat ID from URL
// -----------------------------
$boat_id_from_url = isset($_GET['bid']) ? intval($_GET['bid']) : 0;
if ($boat_id_from_url <= 0) {
    die("Invalid boat id.");
}

// -----------------------------
// 2) Fetch Boat Details
// -----------------------------
$boat_details = [];
$stmt_boat = $con->prepare("SELECT * FROM tblboat WHERE ID = ?");
$stmt_boat->bind_param("i", $boat_id_from_url);
$stmt_boat->execute();
$res_boat = $stmt_boat->get_result();
if ($res_boat && $res_boat->num_rows > 0) {
    $boat_details = $res_boat->fetch_assoc();
} else {
    die("Boat not found.");
}
$stmt_boat->close();

$boat_price = isset($boat_details['Price']) ? (float)$boat_details['Price'] : 0;
$boat_capacity = isset($boat_details['Capacity']) ? (int)$boat_details['Capacity'] : 0;

// -----------------------------
// 3) Handle Form Submit
// -----------------------------
$errors = [];

if (isset($_POST['submit'])) {

    // Basic sanitization
    $fname          = trim($_POST['fname'] ?? '');
    $emailid        = trim($_POST['emailid'] ?? '');
    $phonenumber    = trim($_POST['phonenumber'] ?? '');
    $nopeople_input = $_POST['nopeople'] ?? '';
    $bookingdatefrom= $_POST['bookingdatefrom'] ?? '';
    $bookingdateto  = $_POST['bookingdateto'] ?? '';
    $bookingtime    = $_POST['bookingtime'] ?? '';

    // ---- Validations ----
    if ($fname === '') $errors[] = "Full Name is required.";
    if (!filter_var($emailid, FILTER_VALIDATE_EMAIL)) $errors[] = "Please enter a valid email address.";
    if (!preg_match('/^[0-9]{10}$/', $phonenumber)) $errors[] = "Mobile number must be exactly 10 digits.";
    
    $d1 = DateTime::createFromFormat('Y-m-d', $bookingdatefrom);
    $d2 = DateTime::createFromFormat('Y-m-d', $bookingdateto);
    $df_valid = $d1 && $d1->format('Y-m-d') === $bookingdatefrom;
    $dt_valid = $d2 && $d2->format('Y-m-d') === $bookingdateto;

    if (!$df_valid) $errors[] = "Invalid Date From (YYYY-MM-DD).";
    if (!$dt_valid) $errors[] = "Invalid Date To (YYYY-MM-DD).";
    if ($df_valid && $dt_valid && strtotime($bookingdateto) < strtotime($bookingdatefrom)) $errors[] = "'Date To' must be on or after 'Date From'.";
    if ($bookingtime === '') $errors[] = "Booking Time is required.";
    
    // --- કેપેસિટી માટે સુધારેલું વેલિડેશન ---
    $nopeople = filter_var($nopeople_input, FILTER_VALIDATE_INT);
    if (!$nopeople || $nopeople <= 0) {
        $errors[] = "Enter valid Number of People.";
    } elseif ($df_valid) { // જો તારીખ સાચી હોય તો જ કેપેસિટી તપાસો
        // Server-side પર ફરીથી ઉપલબ્ધ કેપેસિટી તપાસવી (સુરક્ષા માટે)
        $date_to_check = $bookingdatefrom;
        
        // અહીં પણ 'Accepted' ની સાથે 'Pending' અને 'NULL' પણ ચેક કરવું જરૂરી છે
        $stmt_booked = $con->prepare("
            SELECT SUM(NumberOfPeople) as total_booked 
            FROM tblbookings 
            WHERE BoatID = ? AND ? BETWEEN BookingDateFrom AND BookingDateTo 
            AND (BookingStatus = 'Accepted' OR BookingStatus = 'Pending' OR BookingStatus IS NULL)
        ");
        $stmt_booked->bind_param("is", $boat_id_from_url, $date_to_check);
        $stmt_booked->execute();
        $res_booked = $stmt_booked->get_result()->fetch_assoc();
        $stmt_booked->close();
        
        $booked_seats = (int)($res_booked['total_booked'] ?? 0);
        $available_capacity = $boat_capacity - $booked_seats;
        
        if ($nopeople > $available_capacity) {
            $errors[] = "Number of people exceeds available seats ($available_capacity) for the selected date.";
        }
    }


    // ---- If no errors, proceed ----
    if (empty($errors)) {
        $boatid   = $boat_id_from_url;
        $bno      = mt_rand(100000000, 999999999);
        $total_amount = $boat_price * $nopeople; // કુલ રકમની ગણતરી

        $stmt_insert = $con->prepare("
            INSERT INTO tblbookings (BoatID, BookingNumber, FullName, EmailId, PhoneNumber, BookingDateFrom, BookingDateTo, BookingTime, NumberOfPeople, TotalAmount)
            VALUES (?,?,?,?,?,?,?,?,?,?)
        ");
        $stmt_insert->bind_param("iissssssid", $boatid, $bno, $fname, $emailid, $phonenumber, $bookingdatefrom, $bookingdateto, $bookingtime, $nopeople, $total_amount);

        if ($stmt_insert->execute()) {
            header("Location: status.php?bookingNo=" . $bno);
            exit();
        } else {
            $errors[] = "Failed to create booking. DB Error: " . $stmt_insert->error;
        }
        $stmt_insert->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once("includes/header.php"); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css"/>

    <style>
        .booking-form-wrapper { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); padding: 40px; border-radius: 15px; box-shadow: 0 8px 30px rgba(0,0,0,0.12); height: 100%; }
        .booking-form-wrapper .form-group { margin-bottom: 1.1rem; }
        .input-group-custom { position: relative; }
        .input-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #999; }
        .form-control { padding-left: 45px; height: 50px; border-radius: 8px; border: 1px solid #ccc; box-shadow: inset 0 2px 4px rgba(0,0,0,0.06); }
        legend { font-family: serif; font-size: 1.4rem; font-weight: 700; color: #2c3e50; padding-bottom: 8px; border-bottom: 3px solid #0d6efd; margin-bottom: 18px; display: inline-block; }
        .btn-book-now { width: 100%; font-size: 1.1rem; padding: 12px; font-weight: bold; border-radius: 10px; background: linear-gradient(45deg, #0d6efd, #0dcaf0); border: none; transition: background 0.3s, opacity 0.3s; }
        /* બટન disable કરવા માટે સ્ટાઇલ */
        .btn-book-now:disabled { background: #ced4da; cursor: not-allowed; opacity: 0.7; }
        .boat-details-card { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); padding: 25px; border-radius: 15px; box-shadow: 0 8px 30px rgba(0,0,0,0.12); height: 100%; }
        .boat-details-card h3 { font-family: serif; color: #2c3e50; border-bottom: 2px solid #0d6efd; padding-bottom: 10px; margin-bottom: 20px; }
        .detail-item { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 1rem; }
        .error-box { border-left: 4px solid #dc3545; background:#ffe8ea; padding:12px 14px; border-radius:8px; color:#a30012; }
        .intro-section h1, .intro-section p { text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7); }
    </style>
</head>

<body>
<div class="site-wrap">
    <?php include_once("includes/navbar.php"); ?>

    <div class="intro-section" style="background-image: url('images/hero_2.jpg');">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 mx-auto text-center" data-aos="fade-up">
                    <?php if (isset($_POST['submit']) && !empty($errors)) : ?>
                        <h1 style="color: #ffc107;">Booking Failed</h1>
                        <p>Please review the errors in the form below.</p>
                    <?php else : ?>
                        <h1>Boat Booking</h1>
                        <p>Confirm your details to book this boat.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="site-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 mb-5 mb-lg-0">
                    <div class="boat-details-card">
                        <img src="admin/images/<?php echo htmlspecialchars($boat_details['Image']); ?>" alt="<?php echo htmlspecialchars($boat_details['BoatName']); ?>" class="img-fluid rounded mb-3">
                        <h3><?php echo htmlspecialchars($boat_details['BoatName']); ?></h3>
                        <div class="detail-item"><strong>Price (per person):</strong><span>₹<?php echo htmlspecialchars($boat_details['Price']); ?></span></div>
                        <div class="detail-item"><strong>Capacity:</strong><span id="capacity-display-text"><?php echo htmlspecialchars($boat_details['Capacity']); ?> People</span></div>
                        <?php if(!empty($boat_details['Size'])) { ?><div class="detail-item"><strong>Boat Size:</strong><span><?php echo htmlspecialchars($boat_details['Size']); ?></span></div><?php } ?>
                        <?php if(!empty($boat_details['Source'])) { ?><div class="detail-item"><strong>From:</strong><span><?php echo htmlspecialchars($boat_details['Source']); ?></span></div><?php } ?>
                        <?php if(!empty($boat_details['Destination'])) { ?><div class="detail-item"><strong>To:</strong><span><?php echo htmlspecialchars($boat_details['Destination']); ?></span></div><?php } ?>
                        <?php if(!empty($boat_details['Description'])) { ?><hr><p style="white-space: pre-line;"><?php echo htmlspecialchars($boat_details['Description']); ?></p><?php } ?>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="booking-form-wrapper">
                        <?php if (!empty($errors)) { ?>
                            <div class="error-box mb-3">
                                <strong>Please fix the following:</strong>
                                <ul style="margin:6px 0 0 18px;">
                                    <?php foreach($errors as $e){ echo "<li>".htmlspecialchars($e)."</li>"; } ?>
                                </ul>
                            </div>
                        <?php } ?>

                        <form action="book-boat.php?bid=<?php echo $boat_id_from_url; ?>" method="post" novalidate>
                            <legend>Your Trip Details</legend>
                            <div class="row">
                                <div class="form-group col-md-6"><label>Date From:</label><div class="input-group-custom"><i class="fas fa-calendar-alt input-icon"></i><input type="text" id="dateFrom" class="form-control" name="bookingdatefrom" required autocomplete="off" placeholder="YYYY-MM-DD" value="<?php echo htmlspecialchars($_POST['bookingdatefrom'] ?? ''); ?>"></div></div>
                                <div class="form-group col-md-6"><label>Date To:</label><div class="input-group-custom"><i class="fas fa-calendar-alt input-icon"></i><input type="text" id="dateTo" class="form-control" name="bookingdateto" required autocomplete="off" placeholder="YYYY-MM-DD" value="<?php echo htmlspecialchars($_POST['bookingdateto'] ?? ''); ?>"></div></div>
                                <div class="form-group col-md-6"><label>Time:</label><div class="input-group-custom"><i class="fas fa-clock input-icon"></i><input type="time" class="form-control" name="bookingtime" required value="<?php echo htmlspecialchars($_POST['bookingtime'] ?? ''); ?>"></div></div>
                                <div class="form-group col-md-6">
                                    <label>Number of People (Max: <span id="max-people-label"><?php echo $boat_capacity; ?></span>):</label>
                                    <div class="input-group-custom">
                                        <i class="fas fa-users input-icon"></i>
                                        <input type="number" id="nopeople" class="form-control" name="nopeople" required min="1" max="<?php echo $boat_capacity; ?>" placeholder="e.g., 5" value="<?php echo htmlspecialchars($_POST['nopeople'] ?? ''); ?>">
                                    </div>
                                    <small class="text-danger" id="capacity-error" style="display:none; margin-top: 5px;"></small>
                                </div>
                                <div class="form-group col-12" id="total-price-container" style="display: none; margin-top: 15px;">
                                    <hr><h4 style="text-align: center; font-weight: 600; color: #2c3e50;">Total Amount: <span id="total-price-value" style="color: #0d6efd; font-weight: bold;"></span></h4><hr>
                                </div>
                            </div>

                            <legend style="margin-top: 16px;">Your Contact Info</legend>
                            <div class="row">
                                <div class="form-group col-12"><label>Full Name:</label><div class="input-group-custom"><i class="fas fa-user input-icon"></i><input type="text" class="form-control" name="fname" required placeholder="Enter your full name" value="<?php echo htmlspecialchars($_POST['fname'] ?? ''); ?>"></div></div>
                                <div class="form-group col-md-6"><label>Email Address</label><div class="input-group-custom"><i class="fas fa-envelope input-icon"></i><input type="email" class="form-control" name="emailid" required placeholder="example@gmail.com" value="<?php echo htmlspecialchars($_POST['emailid'] ?? ''); ?>"></div></div>
                                <div class="form-group col-md-6"><label>Phone Number</label><div class="input-group-custom"><i class="fas fa-phone input-icon"></i><input type="text" class="form-control" name="phonenumber" maxlength="10" pattern="[0-9]{10}" required placeholder="10-digit mobile number" value="<?php echo htmlspecialchars($_POST['phonenumber'] ?? ''); ?>"></div></div>
                            </div>

                            <div class="form-group mt-3">
                                <input type="submit" name="submit" class="btn btn-primary btn-book-now" value="Confirm Booking">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include_once("includes/footer.php"); ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

<script type="text/javascript">
// ===============================================
// Datepicker setup (અહીં ફેરફાર કરેલ છે)
// ===============================================
var today = new Date();

var tomorrow = new Date(today);
tomorrow.setDate(today.getDate() + 1); // આવતીકાલથી શરૂ કરો

var fourMonthsFromNow = new Date(tomorrow);
fourMonthsFromNow.setMonth(tomorrow.getMonth() + 4); // આવતીકાલથી 4 મહિના સુધી

$('#dateFrom, #dateTo').datepicker({
    format: "yyyy-mm-dd",
    startDate: tomorrow,      // <- ફેરફાર અહીં (today ની જગ્યાએ tomorrow)
    endDate: fourMonthsFromNow, // <- નવો ફેરફાર (4 મહિનાની લિમિટ)
    autoclose: true
}).on('changeDate', function(e) {
    if (e.currentTarget.id === 'dateFrom') {
        $('#dateTo').datepicker('setStartDate', e.date);
    } else {
        $('#dateFrom').datepicker('setEndDate', e.date);
    }
});

// ===============================================
// નવી સુધારેલી સ્ક્રિપ્ટ (કિંમત અને કેપેસિટી માટે)
// ===============================================
$(document).ready(function(){
    // --- 1. જરૂરી કિંમતો PHP માંથી લેવી ---
    const BOAT_PRICE      = <?php echo json_encode($boat_price); ?>;
    const BOAT_ID         = <?php echo json_encode($boat_id_from_url); ?>;
    const initialCapacity = <?php echo json_encode($boat_capacity); ?>;

    const noPeopleInput       = $('#nopeople');
    const priceContainer      = $('#total-price-container');
    const priceValueSpan      = $('#total-price-value');
    const capacityDisplayText = $('#capacity-display-text');
    const maxPeopleLabel      = $('#max-people-label');
    const capacityError       = $('#capacity-error'); // એરર મેસેજ માટે
    const submitButton        = $('.btn-book-now');   // સબમિટ બટન માટે

    // --- 2. કુલ કિંમત અને કેપેસિટીની ઓટોમેટિક ગણતરી અને ચકાસણી ---
    noPeopleInput.on('input', function(){
        let people = parseInt($(this).val());
        // max કેપેસિટી હંમેશા ઇનપુટ ફિલ્ડ માંથી જ વાંચો
        let maxCapacity = parseInt($(this).attr('max')); 

        // ખાતરી કરો કે people અને maxCapacity સાચા નંબર છે
        if (isNaN(people)) people = 0;
        if (isNaN(maxCapacity)) maxCapacity = initialCapacity; 

        // --- કેપેસિટી ચકાસણી ---
        if (people > maxCapacity && maxCapacity > 0) {
            capacityError.text(`Capacity cannot exceed ${maxCapacity}.`).slideDown();
            submitButton.prop('disabled', true); // બટન બંધ કરો
        } else {
            capacityError.slideUp();
            submitButton.prop('disabled', false); // બટન ચાલુ કરો
        }
        
        // --- કુલ કિંમત ગણતરી (જો કેપેસિટી બરાબર હોય તો જ) ---
        // શરત બદલી: જો BOAT_PRICE 0 કે તેથી વધુ હોય તો ટોટલ બતાવો
        if (people > 0 && BOAT_PRICE >= 0 && (people <= maxCapacity || maxCapacity == 0)) {
            let total = people * BOAT_PRICE;
            let formattedTotal = new Intl.NumberFormat('en-IN', { 
                style: 'currency', 
                currency: 'INR',
                minimumFractionDigits: 0 
            }).format(total);

            priceValueSpan.text(formattedTotal);
            priceContainer.slideDown();
        } else {
            priceContainer.slideUp();
        }
    });
    
    // પેજ લોડ પર જો કોઈ વેલ્યુ હોય તો ગણતરી કરવી
    if(noPeopleInput.val()){
        noPeopleInput.trigger('input');
    }

    // --- 3. તારીખ પ્રમાણે કેપેસિટીની તપાસ (AJAX) ---
    $('#dateFrom').on('changeDate', function(e){
        let selectedDate = $(this).val();

        if (!selectedDate) {
            updateCapacityUI(initialCapacity);
            return;
        }

        capacityDisplayText.html('Checking...');

        $.ajax({
            url: 'get_available_capacity.php',
            type: 'GET',
            data: { 
                boat_id: BOAT_ID, 
                selected_date: selectedDate 
            },
            dataType: 'json',
            success: function(response) {
                if (response && typeof response.available_capacity !== 'undefined') {
                    updateCapacityUI(response.available_capacity);
                } else {
                    updateCapacityUI(initialCapacity, true);
                }
            },
            error: function() {
                updateCapacityUI(initialCapacity, true); // એરર આવે તો મૂળ કેપેસિટી બતાવો
            }
        });
    });

    // કેપેસિટી સંબંધિત બધી જગ્યાએ UI અપડેટ કરતું ફંક્શન
    function updateCapacityUI(capacity, isError = false) {
        let capacityInt = parseInt(capacity);
        if (isNaN(capacityInt) || capacityInt < 0) capacityInt = 0;
        
        let capacityText = isError 
            ? `${initialCapacity} People <small class='text-danger'>(Check failed)</small>`
            : `${capacityInt} People Available`;

        capacityDisplayText.html(capacityText);
        maxPeopleLabel.text(capacityInt);
        noPeopleInput.attr('max', capacityInt);

        // કેપેસિટી અપડેટ થયા પછી ફરીથી ઇનપુટ વેલ્યુ ચકાસો
        noPeopleInput.trigger('input');
    }
});
</script>
</body>
</html>