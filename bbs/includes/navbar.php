<?php
// દરેક પેજ પર સેશન શરૂ કરવા માટે, આ લાઈન સૌથી ઉપર હોવી જરૂરી છે
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="site-mobile-menu site-navbar-target">
    <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close mt-3">
            <span class="icon-close2 js-menu-toggle"></span>
        </div>
    </div>
    <div class="site-mobile-menu-body"></div>
</div>

<div class="header-top-content">
    <div class="row header-top-content-block">
        <div class="col-12 col-md-6 header-left-content">
            <p class="mb-0">Designed for modern yachting & cruising businesses</p>
        </div>
        <div class="col-12 col-md-6 header-right-content">
            <a href="tel:+1234567890000" data-type="tel" data-id="tel:+1234567890000">+(123) 456-7890-000</a>
            <a href="mailto:aquatrip012@gmail.com">aquatrip012@gmail.com</a>
        </div>
    </div>
</div>
<div class="header-top bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-6 col-lg-3">
                <a href="index.php">
                    <img src="images/logo.png" alt="Image" class="img-fluid">
                </a>
            </div>
            <div class="col-lg-6 d-none d-lg-flex align-items-center">
                <nav class="navbar navbar-expand-lg navbar-light bg-light">
                    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                        <div class="navbar-nav">
                            <a class="nav-item nav-link <?= $currentPage == 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
                            <a class="nav-item nav-link <?= $currentPage == 'about.php' ? 'active' : '' ?>" href="about.php">About Us</a>
                            <a class="nav-item nav-link <?= $currentPage == 'services.php' ? 'active' : '' ?>" href="services.php">Services</a>
                            <a class="nav-item nav-link <?= $currentPage == 'status.php' ? 'active' : '' ?>" href="status.php">Booking Status</a>
                            <a class="nav-item nav-link <?= $currentPage == 'contact.php' ? 'active' : '' ?>" href="contact.php">Contact Us</a>
                        </div>
                    </div>
                </nav>
            </div>
            <div class="col-6 col-lg-3 account-btn">
                <div class="admin-content">
                    <a class="btn btn-admin" href="admin/index.php">Admin</a>
                </div>
                
                <div class="signin-block">
                    <?php if (isset($_SESSION['username'])): ?>
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle btn signin-btn" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-user"></i>
                                <?php echo htmlspecialchars($_SESSION['username']); ?>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <!-- *** અહીં સુધારો કરવામાં આવ્યો છે *** -->
                                <a class="dropdown-item" href="user-profile.php">My Profile</a>
                                <a class="dropdown-item" href="forgot-password.php">Change Password</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="logout.php">Logout</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a class="signin-link btn signin-btn" href="login.php">
                            <i class="fas fa-user"></i>
                            <span>Sign In</span>
                        </a>
                    <?php endif; ?>
                </div>

            </div>

            <div class="col-6 d-block d-lg-none text-right">
                <a href="#" class="d-inline-block d-lg-none site-menu-toggle js-menu-toggle text-black"><span class="icon-menu h3"></span></a>
            </div>
        </div>
    </div>
</div>
