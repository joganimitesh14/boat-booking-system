<?php
session_start();
include('includes/config.php');

// Redirect user to login.php if not logged in
if (empty($_SESSION['user_id'])) {
    header('location:login.php');
    exit();
}

// Get user ID from session
$userid = intval($_SESSION['user_id']);

// Fetch user details from the database
$stmt = $con->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $userid);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// If user not found for some reason, log them out
if (!$user) {
    header('location:logout.php');
    exit();
}

// Get login time from session and format it
$login_datetime_raw = $_SESSION['logintime'] ?? null;
if ($login_datetime_raw) {
    $login_date = date("d F Y", strtotime($login_datetime_raw)); 
    $login_time = date("h:i A", strtotime($login_datetime_raw)); 
} else {
    $login_date = 'Not Available';
    $login_time = 'Not Available';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #3a7bd5;
            --secondary-color: #00d2ff;
            --text-color: #343a40;
            --label-color: #6c757d;
            --bg-color: #f0f4f8;
            --card-bg: #ffffff;
            --shadow: 0 15px 45px rgba(0, 0, 0, 0.1);
            --border-radius: 20px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        .profile-container {
            display: flex;
            background: var(--card-bg);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 900px;
            overflow: hidden;
            animation: fadeIn 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.97); }
            to { opacity: 1; transform: scale(1); }
        }

        /* Left Column (Logo/Avatar Side) */
        .profile-left {
            flex-basis: 35%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .profile-avatar {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            border: 6px solid #fff;
            background-color: rgba(255, 255, 255, 0.2);
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        .profile-avatar i {
            font-size: 70px;
            color: #fff;
        }
        
        /* Right Column (Details Side) */
        .profile-right {
            flex-basis: 65%;
            padding: 40px;
        }

        .profile-right h3 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-color);
            margin-top: 0;
            margin-bottom: 30px;
            text-align: center;
        }
        
        /* Grid for Info Boxes */
        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .info-box {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .info-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            border-color: var(--primary-color);
        }
        
        .icon-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .icon-wrapper i {
            font-size: 24px;
        }

        /* Icon Colors */
        .icon-bg-1 { background-color: #e7f1ff; color: #3a7bd5; }
        .icon-bg-2 { background-color: #e4f8f0; color: #198754; }
        .icon-bg-3 { background-color: #fff0e7; color: #fd7e14; }
        .icon-bg-4 { background-color: #f1e7ff; color: #6f42c1; }

        .info-box .label {
            font-size: 13px;
            color: var(--label-color);
            font-weight: 500;
            margin-bottom: 5px;
        }
        .info-box .value {
            font-size: 16px;
            color: var(--text-color);
            font-weight: 600;
            word-wrap: break-word;
        }
        
        .profile-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            display: flex;
            gap: 15px;
        }

        .action-link {
            text-decoration: none; color: #fff; padding: 12px 25px; border-radius: 10px; font-weight: 600;
            transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); border: none;
            cursor: pointer; display: inline-flex; align-items: center; justify-content: center;
            gap: 10px; font-size: 15px; flex-grow: 1;
        }
        .home-link { background: linear-gradient(45deg, var(--primary-color), var(--secondary-color)); }
        .logout-link { background: #6c757d; }
        .action-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(0, 0, 0, 0.15);
        }

        @media (max-width: 850px) {
            .profile-container { flex-direction: column; }
            .profile-left { padding: 30px 20px; }
            .details-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="profile-container">
    <div class="profile-left">
        <div class="profile-avatar">
            <i class="fas fa-user-tie"></i>
        </div>
    </div>

    <div class="profile-right">
        <h3>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h3>

        <div class="details-grid">
            <div class="info-box">
                <div class="icon-wrapper icon-bg-1">
                    <i class="fas fa-user"></i>
                </div>
                <div class="label">Username</div>
                <div class="value"><?php echo htmlspecialchars($user['username']); ?></div>
            </div>
            <div class="info-box">
                <div class="icon-wrapper icon-bg-2">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="label">Email Address</div>
                <div class="value"><?php echo htmlspecialchars($user['email']); ?></div>
            </div>
            <div class="info-box">
                <div class="icon-wrapper icon-bg-3">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="label">Last Login Date</div>
                <div class="value"><?php echo $login_date; ?></div>
            </div>
            <div class="info-box">
                <div class="icon-wrapper icon-bg-4">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="label">Last Login Time</div>
                <div class="value"><?php echo $login_time; ?></div>
            </div>
        </div>
        
        <div class="profile-footer">
            <a href="index.php" class="action-link home-link"><i class="fas fa-home"></i> Back to Home</a>
            <a href="logout.php" class="action-link logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</div>

</body>
</html>