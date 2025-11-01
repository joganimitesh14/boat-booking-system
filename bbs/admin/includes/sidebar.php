<?php
// હાલના પેજની ફાઈલનું નામ મેળવો જેથી 'active' ક્લાસ સેટ કરી શકાય
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="main-sidebar sidebar-dark-teal elevation-4">
    <a href="dashboard.php" class="brand-link">
        <span class="brand-text font-weight-light">Boat Booking System | Admin</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                <div class="img-circle elevation-2 d-flex justify-content-center align-items-center" style="width: 34px; height: 34px; background-color: #6c757d;">
                    <i class="fas fa-user-shield text-white"></i>
                </div>
            </div>
            <div class="info">
                <a href="profile.php" class="d-block"><?php echo htmlspecialchars($_SESSION['uname']); ?></a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <?php if ($_SESSION['utype'] == 1) : ?>
                    <?php
                    // તપાસો કે હાલનું પેજ Sub-Admin ના મેનુનો ભાગ છે કે નહીં
                    $isSubAdminPage = in_array($currentPage, ['add-subadmin.php', 'manage-subadmins.php']);
                    ?>
                    <li class="nav-item <?php echo $isSubAdminPage ? 'menu-open' : ''; ?>">
                        <a href="#" class="nav-link <?php echo $isSubAdminPage ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-users-cog"></i>
                            <p>
                                Sub-Admins
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="add-subadmin.php" class="nav-link <?php echo ($currentPage == 'add-subadmin.php') ? 'active' : ''; ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="manage-subadmins.php" class="nav-link <?php echo ($currentPage == 'manage-subadmins.php') ? 'active' : ''; ?>">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Manage</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php
                // તપાસો કે હાલનું પેજ Boats ના મેનુનો ભાગ છે કે નહીં
                $isBoatPage = in_array($currentPage, ['add-boat.php', 'manage-boat.php']);
                ?>
                <li class="nav-item <?php echo $isBoatPage ? 'menu-open' : ''; ?>">
                    <a href="#" class="nav-link <?php echo $isBoatPage ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-anchor"></i>
                        <p>
                            Boats
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="add-boat.php" class="nav-link <?php echo ($currentPage == 'add-boat.php') ? 'active' : ''; ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Add</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="manage-boat.php" class="nav-link <?php echo ($currentPage == 'manage-boat.php') ? 'active' : ''; ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Manage</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <?php
                $isBookingPage = in_array($currentPage, ['new-bookings.php', 'accepted-bookings.php', 'rejected-bookings.php', 'all-bookings.php']);
                ?>
                <li class="nav-item <?php echo $isBookingPage ? 'menu-open' : ''; ?>">
                    <a href="#" class="nav-link <?php echo $isBookingPage ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-calendar-check"></i>
                        <p>
                            Bookings
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="new-bookings.php" class="nav-link <?php echo ($currentPage == 'new-bookings.php') ? 'active' : ''; ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>New</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="accepted-bookings.php" class="nav-link <?php echo ($currentPage == 'accepted-bookings.php') ? 'active' : ''; ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Accepted</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="rejected-bookings.php" class="nav-link <?php echo ($currentPage == 'rejected-bookings.php') ? 'active' : ''; ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Rejected</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="all-bookings.php" class="nav-link <?php echo ($currentPage == 'all-bookings.php') ? 'active' : ''; ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All Bookings</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="bw-dates-report.php" class="nav-link <?php echo ($currentPage == 'bw-dates-report.php') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-chart-pie"></i>
                        <p>B/w Dates Report</p>
                    </a>
                </li>

                <?php
                $isSettingsPage = in_array($currentPage, ['profile.php', 'change-password.php']);
                ?>
                <li class="nav-item <?php echo $isSettingsPage ? 'menu-open' : ''; ?>">
                    <a href="#" class="nav-link <?php echo $isSettingsPage ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-cogs"></i>
                        <p>
                            Account Settings
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="profile.php" class="nav-link <?php echo ($currentPage == 'profile.php') ? 'active' : ''; ?>">
                                <i class="far fa-user-circle nav-icon"></i>
                                <p>Profile</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="change-password.php" class="nav-link <?php echo ($currentPage == 'change-password.php') ? 'active' : ''; ?>">
                                <i class="fas fa-key nav-icon"></i>
                                <p>Change Password</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="logout.php" class="nav-link">
                                <i class="fas fa-sign-out-alt nav-icon"></i>
                                <p>Logout</p>
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </nav>
    </div>
</aside>