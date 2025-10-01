<?php
// header.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<header class="admin-header py-2">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-6">
                <img src="../assets/img/moodbuddy-logo-white.png" alt="MoodBuddy" height="40">
            </div>
            <div class="col-md-6 text-end d-flex justify-content-end align-items-center">
                <div class="me-3 text-muted">
                    <a href="profile.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-user-shield me-1"></i> My Profile
                    </a>
                </div>
                <a href="logout.php" class="btn btn-sm btn-danger">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            </div>
        </div>
    </div>
</header>
