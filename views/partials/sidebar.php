<?php
/*
  Sidebar partial - navigation links based on user role
Mufid Shehada  120220424
 */

$role = Auth::role();
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="<?= BASE_URL ?>/index.php?page=dashboard" class="brand-link">
        <span class="brand-text font-weight-light">
            <strong><?= APP_NAME ?></strong>
        </span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview" role="menu">

                <!-- dashboard link for all roles -->
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=dashboard"
                       class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- admin links -->
                <?php if ($role === 'admin'): ?>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=users"
                       class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Users</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=doctors"
                       class="nav-link">
                        <i class="nav-icon fas fa-user-md"></i>
                        <p>Doctors</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=appointments"
                       class="nav-link">
                        <i class="nav-icon fas fa-calendar-check"></i>
                        <p>Appointments</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=reports"
                       class="nav-link">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>Reports</p>
                    </a>
                </li>

                <?php endif; ?>

                <!-- doctor links -->
                <?php if ($role === 'doctor'): ?>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=appointments"
                       class="nav-link">
                        <i class="nav-icon fas fa-calendar-check"></i>
                        <p>My Schedule</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=prescriptions"
                       class="nav-link">
                        <i class="nav-icon fas fa-prescription-bottle-alt"></i>
                        <p>Prescriptions</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=doctors&action=profile"
                       class="nav-link">
                        <i class="nav-icon fas fa-user-md"></i>
                        <p>My Profile</p>
                    </a>
                </li>

                <?php endif; ?>

                <!-- patient links -->
                <?php if ($role === 'patient'): ?>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=appointments&action=book"
                       class="nav-link">
                        <i class="nav-icon fas fa-calendar-plus"></i>
                        <p>Book Appointment</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=appointments"
                       class="nav-link">
                        <i class="nav-icon fas fa-calendar-check"></i>
                        <p>My Appointments</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=prescriptions"
                       class="nav-link">
                        <i class="nav-icon fas fa-file-medical"></i>
                        <p>My Prescriptions</p>
                    </a>
                </li>

                <?php endif; ?>
                <!-- api token link for all roles -->
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php?page=api&action=token"
                       class="nav-link">
                        <i class="nav-icon fas fa-key"></i>
                        <p>API Token</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>