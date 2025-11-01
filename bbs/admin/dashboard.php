<?php
session_start();

// *** આ 3 લાઈન બ્રાઉઝરને કેશિંગ કરતા રોકશે અને હંમેશા નવો ડેટા બતાવશે ***
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
header("Pragma: no-cache"); // HTTP 1.0.
header("Expires: 0"); // Proxies.

// Database Connection
include('includes/config.php');

// Session validation
if (strlen($_SESSION['aid']) == 0) {
    header('location:index.php');
    exit();
} else {

    // Helper function for percentage calculation
    function calculatePercentageChange($current, $previous)
    {
        if ($previous > 0) {
            return (($current - $previous) / $previous) * 100;
        }
        return $current > 0 ? 100.0 : 0.0;
    }

    // --- 1. મુખ્ય ગણતરીઓ મેળવવી ---

    // A. Revenue Calculations (Current Periods)
    $revenue_query = "SELECT
        SUM(CASE WHEN DATE(b.postingDate) = CURDATE() THEN tb.Price * b.NumberOfPeople ELSE 0 END) as todayRevenue,
        SUM(CASE WHEN YEARWEEK(b.postingDate, 1) = YEARWEEK(CURDATE(), 1) THEN tb.Price * b.NumberOfPeople ELSE 0 END) as weekRevenue,
        SUM(CASE WHEN YEAR(b.postingDate) = YEAR(CURDATE()) AND MONTH(b.postingDate) = MONTH(CURDATE()) THEN tb.Price * b.NumberOfPeople ELSE 0 END) as monthRevenue,
        SUM(CASE WHEN YEAR(b.postingDate) = YEAR(CURDATE()) THEN tb.Price * b.NumberOfPeople ELSE 0 END) as yearRevenue,
        SUM(tb.Price * b.NumberOfPeople) as totalRevenue
        FROM tblbookings b
        JOIN tblboat tb ON b.BoatId = tb.ID
        WHERE b.BookingStatus='Accepted'";
    $stmt = $con->prepare($revenue_query);
    $stmt->execute();
    $revenue = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // B. Booking Counts (Totals and Current Periods)
    $counts_query = "SELECT
        COUNT(ID) as allbookings,
        SUM(CASE WHEN BookingStatus = 'New' THEN 1 ELSE 0 END) as newbookings,
        SUM(CASE WHEN BookingStatus = 'Accepted' THEN 1 ELSE 0 END) as acceptedbookings,
        SUM(CASE WHEN BookingStatus = 'Rejected' THEN 1 ELSE 0 END) as rejectedbookings,
        SUM(CASE WHEN BookingStatus = 'Accepted' AND YEAR(postingDate) = YEAR(CURDATE()) AND MONTH(postingDate) = MONTH(CURDATE()) THEN 1 ELSE 0 END) as acceptedThisMonth,
        SUM(CASE WHEN BookingStatus = 'Rejected' AND YEAR(postingDate) = YEAR(CURDATE()) AND MONTH(postingDate) = MONTH(CURDATE()) THEN 1 ELSE 0 END) as rejectedThisMonth,
        SUM(CASE WHEN BookingStatus = 'New' AND DATE(postingDate) = CURDATE() THEN 1 ELSE 0 END) as newToday
        FROM tblbookings";
    $stmt = $con->prepare($counts_query);
    $stmt->execute();
    $counts = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // C. Total Boats
    $stmt = $con->prepare("SELECT ID FROM tblboat");
    $stmt->execute();
    $stmt->store_result();
    $totalboats = $stmt->num_rows;
    $stmt->close();

    // --- 2. ટકાવારી ફેરફાર માટે પાછલા સમયગાળાનો ડેટા ---
    
    // A. Previous Revenue Data
    $prev_revenue_query = "SELECT
        SUM(CASE WHEN DATE(b.postingDate) = CURDATE() - INTERVAL 1 DAY THEN tb.Price * b.NumberOfPeople ELSE 0 END) as yesterdayRevenue,
        SUM(CASE WHEN YEARWEEK(b.postingDate, 1) = YEARWEEK(CURDATE() - INTERVAL 1 WEEK, 1) THEN tb.Price * b.NumberOfPeople ELSE 0 END) as previousWeekRevenue,
        SUM(CASE WHEN YEAR(b.postingDate) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) AND MONTH(b.postingDate) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) THEN tb.Price * b.NumberOfPeople ELSE 0 END) as lastMonthRevenue,
        SUM(CASE WHEN YEAR(b.postingDate) = YEAR(CURDATE()) - 1 THEN tb.Price * b.NumberOfPeople ELSE 0 END) as lastYearRevenue
        FROM tblbookings b
        JOIN tblboat tb ON b.BoatId = tb.ID
        WHERE b.BookingStatus='Accepted'";
    $stmt = $con->prepare($prev_revenue_query);
    $stmt->execute();
    $prev_revenue = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // B. Previous Booking Data
    $prev_counts_query = "SELECT
        SUM(CASE WHEN postingDate >= CURDATE() - INTERVAL 13 DAY AND postingDate < CURDATE() - INTERVAL 6 DAY THEN 1 ELSE 0 END) as previous_7_days_bookings,
        SUM(CASE WHEN BookingStatus = 'Accepted' AND YEAR(postingDate) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) AND MONTH(postingDate) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) THEN 1 ELSE 0 END) as acceptedLastMonth,
        SUM(CASE WHEN BookingStatus = 'Rejected' AND YEAR(postingDate) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) AND MONTH(postingDate) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) THEN 1 ELSE 0 END) as rejectedLastMonth,
        SUM(CASE WHEN BookingStatus = 'New' AND DATE(postingDate) = CURDATE() - INTERVAL 1 DAY THEN 1 ELSE 0 END) as newYesterday
        FROM tblbookings";
    $stmt = $con->prepare($prev_counts_query);
    $stmt->execute();
    $prev_counts = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // --- 3. ટકાવારીની ગણતરી ---
    $today_revenue_pc = calculatePercentageChange($revenue['todayRevenue'], $prev_revenue['yesterdayRevenue']);
    $week_revenue_pc = calculatePercentageChange($revenue['weekRevenue'], $prev_revenue['previousWeekRevenue']);
    $month_revenue_pc = calculatePercentageChange($revenue['monthRevenue'], $prev_revenue['lastMonthRevenue']);
    $year_revenue_pc = calculatePercentageChange($revenue['yearRevenue'], $prev_revenue['lastYearRevenue']);
    
    $stmt_7_days = $con->prepare("SELECT COUNT(ID) as current_7_days FROM tblbookings WHERE postingDate >= CURDATE() - INTERVAL 6 DAY");
    $stmt_7_days->execute();
    $current_7_days_bookings = $stmt_7_days->get_result()->fetch_assoc()['current_7_days'];
    $stmt_7_days->close();
    $bookings_7_days_pc = calculatePercentageChange($current_7_days_bookings, $prev_counts['previous_7_days_bookings']);
    
    $accepted_pc = calculatePercentageChange($counts['acceptedThisMonth'], $prev_counts['acceptedLastMonth']);
    $rejected_pc = calculatePercentageChange($counts['rejectedThisMonth'], $prev_counts['rejectedLastMonth']);
    $new_pc = calculatePercentageChange($counts['newToday'], $prev_counts['newYesterday']);

    // --- 4. ચાર્ટ માટે ડેટા ---
    
    // A. Bar Chart Data (Last 7 days bookings)
    $bar_chart_labels = []; $bar_chart_data_map = [];
    for ($i = 6; $i >= 0; $i--) { $date = date('Y-m-d', strtotime("-$i days")); $bar_chart_labels[] = date('D, M j', strtotime($date)); $bar_chart_data_map[$date] = 0; }
    
    // +++ સુધારેલ ક્વેરી (1) +++
    $stmt = $con->prepare("SELECT DATE(postingDate) as booking_date, COUNT(ID) as booking_count FROM tblbookings WHERE DATE(postingDate) BETWEEN (CURDATE() - INTERVAL 6 DAY) AND CURDATE() GROUP BY DATE(postingDate)");
    
    $stmt->execute(); $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) { $bar_chart_data_map[$row['booking_date']] = $row['booking_count']; }
    $stmt->close(); $bar_chart_data = array_values($bar_chart_data_map);
    
    // B. Doughnut Chart Data (Booking Status %)
    $doughnut_data_counts = [
        (int)($counts['acceptedbookings'] ?? 0),
        (int)($counts['rejectedbookings'] ?? 0),
        (int)($counts['newbookings'] ?? 0)
    ];

    // C. Line Chart Data (Daily Revenue - Last 7 days)
    $daily_revenue_labels = []; $daily_revenue_map = [];
    for ($i = 6; $i >= 0; $i--) { $date = date('Y-m-d', strtotime("-$i days")); $daily_revenue_labels[] = date('D, M j', strtotime($date)); $daily_revenue_map[$date] = 0; }
    
    // +++ સુધારેલ ક્વેરી (2) +++
    $stmt = $con->prepare("SELECT DATE(b.postingDate) as revenue_date, SUM(tb.Price * b.NumberOfPeople) as daily_revenue FROM tblbookings b JOIN tblboat tb ON b.BoatId = tb.ID WHERE b.BookingStatus='Accepted' AND DATE(b.postingDate) BETWEEN (CURDATE() - INTERVAL 6 DAY) AND CURDATE() GROUP BY DATE(b.postingDate)");
    
    $stmt->execute(); $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) { $daily_revenue_map[$row['revenue_date']] = $row['daily_revenue']; }
    $stmt->close(); $daily_revenue_data = array_values($daily_revenue_map);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boat Booking System | Dashboard</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <style>
        .small-box { color: #fff !important; border-radius: .5rem; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        .small-box .inner h3 { font-size: 2rem; font-weight: 700; margin-bottom: 0; }
        .small-box .inner p { margin-top: 0; }
        .small-box .icon { font-size: 50px; top: 20px; opacity: 0.8; }
        .bg-gradient-day { background: linear-gradient(45deg, #ffc107, #fd7e14) !important; }
        .bg-gradient-week { background: linear-gradient(45deg, #17a2b8, #20c997) !important; }
        .bg-gradient-month { background: linear-gradient(45deg, #007bff, #17a2b8) !important; }
        .bg-gradient-year { background: linear-gradient(45deg, #6610f2, #6f42c1) !important; }
        .bg-gradient-total { background: linear-gradient(45deg, #28a745, #20c997) !important; }
        .section-title { font-size: 1.5rem; font-weight: 600; margin-bottom: 20px; color: #495057; }
        .small-box .inner small { 
            display: block; 
            margin-top: 5px; 
            padding: 3px 5px; 
            border-radius: .25rem; 
            font-size: 0.85rem; 
            font-weight: bold; 
        }
        .small-box .inner .text-success { color: #c8ffc8 !important; }
        .small-box .inner .text-danger { color: #ffc8c8 !important; }
        .row-cards { display: flex; flex-wrap: wrap; }
        .row-cards > [class*='col-'] { display: flex; flex-direction: column; }
        .row-cards .small-box { flex-grow: 1; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <?php include_once('includes/navbar.php');?>
    <?php include_once('includes/sidebar.php');?>
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6"><h1 class="m-0">Dashboard</h1></div>
                    <div class="col-sm-6"><ol class="breadcrumb float-sm-right"><li class="breadcrumb-item"><a href="dashboard.php">Home</a></li><li class="breadcrumb-item active">Dashboard</li></ol></div>
                </div>
            </div>
        </div>
        <section class="content">
            <div class="container-fluid">

                <h5 class="section-title">Revenue Overview</h5>
                <div class="row row-cards"> <?php
                    function displayCard($value, $label, $pc, $comp_text, $icon, $color_class)
                    { ?>
                        <div class="col-lg col-md-4 col-6">
                            <div class="small-box <?php echo $color_class; ?>">
                                <div class="inner">
                                    <h3>₹<?php echo number_format($value ?? 0, 2); ?></h3>
                                    <p><?php echo $label; ?></p>
                                    <small class="<?php echo ($pc >= 0) ? 'text-success' : 'text-danger'; ?>">
                                        <i class="fas <?php echo ($pc >= 0) ? 'fa-arrow-up' : 'fa-arrow-down'; ?>"></i>
                                        <?php echo number_format(abs($pc), 2); ?>% <?php echo $comp_text; ?>
                                    </small>
                                </div>
                                <div class="icon"><i class="fas <?php echo $icon; ?>"></i></div>
                            </div>
                        </div>
                    <?php }
                    displayCard($revenue['todayRevenue'], "Today's Revenue", $today_revenue_pc, "vs Yesterday", "fa-calendar-day", "bg-gradient-day");
                    displayCard($revenue['weekRevenue'], "This Week's Revenue", $week_revenue_pc, "vs Previous 7 Days", "fa-calendar-week", "bg-gradient-week");
                    displayCard($revenue['monthRevenue'], "This Month's Revenue", $month_revenue_pc, "vs Last Month", "fa-calendar-alt", "bg-gradient-month");
                    displayCard($revenue['yearRevenue'], "This Year's Revenue", $year_revenue_pc, "vs Last Year", "fa-landmark", "bg-gradient-year");
                    ?>
                     <div class="col-lg col-md-4 col-6">
                         <div class="small-box bg-gradient-total">
                             <div class="inner">
                                 <h3>₹<?php echo number_format($revenue['totalRevenue'] ?? 0, 2); ?></h3>
                                 <p>Total Revenue</p>
                                 <small style="opacity:0;">Placeholder</small>
                             </div>
                             <div class="icon"><i class="fas fa-globe"></i></div>
                         </div>
                     </div>
                </div>

                <h5 class="section-title mt-4">Booking & Site Statistics</h5>
                <div class="row row-cards"> <?php
                    function displayStatCard($value, $label, $pc, $comp_text, $icon, $color_class, $link)
                    { ?>
                        <div class="col-lg col-md-4 col-6">
                            <a href="<?php echo $link; ?>" class="small-box <?php echo $color_class; ?>">
                                <div class="inner">
                                    <h3><?php echo htmlentities($value); ?></h3>
                                    <p><?php echo $label; ?></p>
                                     <small class="<?php echo ($pc >= 0) ? 'text-success' : 'text-danger'; ?>">
                                         <i class="fas <?php echo ($pc >= 0) ? 'fa-arrow-up' : 'fa-arrow-down'; ?>"></i>
                                         <?php echo number_format(abs($pc), 2); ?>% <?php echo $comp_text; ?>
                                     </small>
                                </div>
                                <div class="icon"><i class="fas <?php echo $icon; ?>"></i></div>
                            </a>
                        </div>
                       <?php }
                    displayStatCard($current_7_days_bookings, "Bookings in Last 7 Days", $bookings_7_days_pc, "vs Previous 7 Days", "fa-ship", "bg-info", "all-bookings.php");
                    displayStatCard($counts['acceptedbookings'], "Accepted", $accepted_pc, "This Month vs Last Month", "fa-check-circle", "bg-success", "accepted-bookings.php");
                    displayStatCard($counts['rejectedbookings'], "Rejected", $rejected_pc, "This Month vs Last Month", "fa-times-circle", "bg-danger", "rejected-bookings.php");
                    displayStatCard($counts['newbookings'], "New", $new_pc, "Today vs Yesterday", "fa-bell", "bg-warning", "new-bookings.php");
                    ?>
                    <div class="col-lg col-md-4 col-6">
                        <a href="manage-boat.php" class="small-box bg-secondary">
                            <div class="inner">
                                <h3><?php echo htmlentities($totalboats); ?></h3>
                                <p>Total Boats</p>
                                <small style="opacity:0;">Placeholder</small>
                            </div>
                            <div class="icon"><i class="fas fa-anchor"></i></div>
                        </a>
                    </div>
                </div>

                <div class="row mt-4">
                    <section class="col-lg-7 connectedSortable">
                        <div class="card card-primary card-outline"><div class="card-header"><h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i>Bookings in Last 7 Days</h3></div><div class="card-body"><canvas id="bookingsChart" style="height: 300px;"></canvas></div></div>
                    </section>
                    <section class="col-lg-5 connectedSortable">
                        <div class="card card-primary card-outline"><div class="card-header"><h3 class="card-title"><i class="fas fa-chart-pie mr-1"></i>Booking Status Overview (%)</h3></div><div class="card-body"><canvas id="statusDoughnutChart" style="height: 300px;"></canvas></div></div>
                    </section>
                </div>
                
                <div class="row">
                    <section class="col-lg-12 connectedSortable">
                        <div class="card card-primary card-outline">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-chart-line mr-1"></i>Daily Revenue (Last 7 Days)</h3>
                            </div>
                            <div class="card-body">
                                <canvas id="dailyRevenueChart" style="height: 300px;"></canvas>
                            </div>
                        </div>
                    </section>
                </div>
                
            </div>
        </section>
    </div>
    <?php include_once('includes/footer.php');?>
</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="plugins/chart.js/Chart.min.js"></script>
<script src="dist/js/adminlte.js"></script>

<script>
$(function () {
    // Bar Chart
    const barCtx = document.getElementById('bookingsChart').getContext('2d');
    new Chart(barCtx, { 
        type: 'bar', 
        data: { 
            labels: <?php echo json_encode($bar_chart_labels); ?>, 
            datasets: [{ 
                label: 'Bookings', 
                backgroundColor: 'rgba(0, 123, 255, 0.7)', 
                borderColor: 'rgba(0, 123, 255, 1)', 
                borderRadius: 5, 
                data: <?php echo json_encode($bar_chart_data); ?> 
            }] 
        }, 
        options: { 
            responsive: true, 
            maintainAspectRatio: false, 
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true,
                        min: 0,
                        // max: 10,  // <-- [સુધારો 1] આ લાઈન દૂર કરી. હવે બુકિંગ કાઉન્ટ ઓટોમેટિક થશે.
                        stepSize: 1 // આનાથી 1, 2, 3 એવા જ નંબર દેખાશે, 1.5, 2.5 નહીં.
                    }
                }]
            },
            plugins: { 
                legend: { 
                    display: false 
                }
            }
        } 
    });
    
    // Doughnut Chart
    const doughnutCtx = document.getElementById('statusDoughnutChart').getContext('2d');
    new Chart(doughnutCtx, { 
        type: 'doughnut', 
        data: { 
            labels: ['Accepted', 'Rejected', 'New'], 
            datasets: [{ 
                data: <?php echo json_encode($doughnut_data_counts); ?>, 
                backgroundColor: ['#28a745', '#dc3545', '#ffc107'] 
            }] 
        }, 
        options: { 
            responsive: true, 
            maintainAspectRatio: false, 
            cutout: '60%', 
            plugins: { 
                legend: { 
                    position: 'bottom' 
                }, 
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            let value = context.raw || 0;
                            if (label) {
                                label += ': ';
                            }
                            label += value;
                            return label;
                        }
                    }
                }
            } 
        } 
    });

    // Daily Revenue Chart (Line)
    const lineCtx = document.getElementById('dailyRevenueChart').getContext('2d');
    new Chart(lineCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($daily_revenue_labels); ?>,
            datasets: [{
                label: 'Daily Revenue',
                data: <?php echo json_encode($daily_revenue_data); ?>,
                backgroundColor: 'rgba(60, 141, 188, 0.2)',
                borderColor: 'rgba(60, 141, 188, 1)',
                borderWidth: 2,
                pointRadius: 5,
                pointBackgroundColor: 'rgba(60, 141, 188, 1)',
                pointBorderColor: '#fff',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true,
                        min: 0,
                        // max: 5000,      // <-- [સુધારો 2] આ લાઈન દૂર કરી.
                        // stepSize: 500,  // <-- [સુધારો 3] આ લાઈન દૂર કરી.
                        // હવે રેવન્યુ ચાર્ટ પણ ઓટોમેટિક બનશે.
                        callback: function(value, index, values) {
                            return '₹' + value;
                        }
                    }
                }],
                xAxes: [{
                    gridLines: {
                        display: false
                    }
                }]
            },
            plugins: { 
                legend: { 
                    display: true, 
                    position: 'top' 
                } 
            }
        }
    });
});
</script>

</body>
</html>