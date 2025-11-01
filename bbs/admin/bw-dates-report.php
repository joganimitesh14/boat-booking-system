<?php session_start();
// Database Connection
include('includes/config.php');
//Validating Session
if(strlen($_SESSION['aid'])==0) {
    header('location:index.php');
    exit(); // Always use exit() after header redirect
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Boat Booking System | B/w Dates Report</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">

  <style>
    body, h1, p, .btn, label, .card-title, .breadcrumb-item, .form-control {
        font-family: 'Poppins', sans-serif; /* સમગ્ર પેજ પર નવો ફોન્ટ લાગુ કર્યો */
    }
    .content-wrapper {
        background-color: #f4f6f9;
    }

    /* હેડિંગ માટે નવું સ્ટાઇલિશ કન્ટેનર */
    .page-title-container {
        background: linear-gradient(135deg, #ffffff 0%, #eef5ff 100%);
        padding: 25px 30px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.07);
        border: 1px solid #e9ecef;
        margin-bottom: 20px; /* નીચેની સામગ્રીથી અંતર માટે */
    }

    /* મુખ્ય હેડિંગ માટે ગ્રેડિયન્ટ ટેક્સ્ટ ઇફેક્ટ */
    .page-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 5px;
        background: linear-gradient(135deg, #0056b3 0%, #00a1ff 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-fill-color: transparent;
    }

    .page-subtitle {
        font-size: 1rem;
        color: #6c757d;
        margin: 0;
    }

    /* જૂની ડિઝાઇનના સ્ટાઇલ્સ */
    .card-modern {
        border-radius: 15px; border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .card-header-modern {
        background: linear-gradient(135deg, #007BFF 0%, #00C6FF 100%);
        color: #fff; border-bottom: none; padding: 20px;
    }
    .card-header-modern .card-title { font-weight: 600; font-size: 1.5rem; }
    .form-group label { font-weight: 600; color: #495057; margin-bottom: 0.5rem; }
    .input-group-text { background-color: #e9ecef; border: 1px solid #ced4da; border-right: none; }
    .form-control { border: 1px solid #ced4da; }
    .form-control:focus { border-color: #007bff; box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25) !important; }
    .btn-submit-modern {
        padding: 12px 30px; font-size: 1.1rem; font-weight: 600;
        border-radius: 8px; box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        transition: all 0.3s ease-in-out;
    }
    .btn-submit-modern:hover { transform: translateY(-3px); box-shadow: 0 7px 20px rgba(0, 123, 255, 0.4); }
  </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  
  <?php include_once("includes/navbar.php");?>
  
  <?php include_once("includes/sidebar.php");?>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-container">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="page-title">Booking Reports</h1>
                            <p class="page-subtitle">Select a date range to generate the report</p>
                        </div>
                        <ol class="breadcrumb bg-transparent p-0 m-0">
                            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">B/w Dates Report</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-8 offset-md-2">
            <div class="card card-modern">
              <div class="card-header card-header-modern">
                <h3 class="card-title"><i class="fas fa-calendar-alt mr-2"></i>Generate Report Between Dates</h3>
              </div>
              <form method="post" name="bwdatesreport" action="bwdates-report-details.php">
                <div class="card-body" style="padding: 2rem;">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="fdate">From Date</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar-day"></i></span>
                            </div>
                            <input class="form-control" id="fdate" name="fdate" type="date" required="true">
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tdate">To Date</label>
                             <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                </div>
                                <input class="form-control" id="tdate" name="tdate" type="date" required="true">
                            </div>
                        </div>
                    </div>
                  </div>
                </div>
                <div class="card-footer text-center" style="background-color: #fff; border-top: 1px solid #f4f4f4;">
                  <button type="submit" class="btn btn-primary btn-submit-modern" name="submit" id="submit">
                    <i class="fas fa-search mr-2"></i>Generate Report
                  </button>
                </div>
              </form>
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
<script src="dist/js/adminlte.min.js"></script>

<script>
// આ સ્ક્રિપ્ટ 'To Date' ને 'From Date' કરતાં પહેલાની તારીખ પસંદ કરવાથી રોકે છે.
document.addEventListener('DOMContentLoaded', function() {
    // બંને ડેટ ઇનપુટ એલિમેન્ટ્સને પસંદ કરો
    const fromDateInput = document.getElementById('fdate');
    const toDateInput = document.getElementById('tdate');

    // 'From Date' માં કોઈ ફેરફાર થાય ત્યારે આ ફંક્શન ચલાવો
    fromDateInput.addEventListener('change', function() {
        const selectedFromDate = fromDateInput.value;

        if (selectedFromDate) {
            // 'To Date' ની મિનિમમ વેલ્યુ 'From Date' તરીકે સેટ કરો
            toDateInput.min = selectedFromDate;

            // જો 'To Date' ની જૂની વેલ્યુ હવે અમાન્ય હોય, તો તેને પણ 'From Date' જેટલી કરી દો
            if (toDateInput.value < selectedFromDate) {
                toDateInput.value = selectedFromDate;
            }
        }
    });
});
</script>

</body>
</html>
<?php 
} 
?>