<?php require_once 'includes/config_session.inc.php';
if(!$_SESSION["isLoggedIn"]== "true"){
    header("location:login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="CSS/Dashboard.css">
    <link rel="stylesheet" href="CSS/dashboardContent.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="CSS/datatables.css">
<body>
    <div class="sidebar" id="sidebar">
        <div class="logo" id="logo">
            <img src="images/logo.png" alt="Logo">
            <span>FAMS</span>
        </div>
        <div class="sidebar-menu">
            <ul>
                <li class="active" onclick="showContent('dashboardContent.php')">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </li>
                <li onclick="showContent('dash_assets.php')">
                    <i class="fas fa-boxes"></i>
                    <span>Assets</span>
                </li>
                <li onclick="showContent('dash_location.php')">
                    <i class="fas fa-location-dot"></i>
                    <span>Locations</span>
                </li>
                <li onclick="showContent('dash_report.php')">
                    <i class="fas fa-chart-line"></i>
                    <span>Reports</span>
                </li>
                <li onclick="showContent('dash_users.php')">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </li>
            </ul>
        </div>
        <div class="sidebar-logout">
            <ul>
                <li onclick="showLogoutModal()">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </li>
            </ul>
        </div>
    </div>
</div>
<div class="content">
    <div class="header">
        <div class="toggle-btn" onclick="toggleSidebar()">
            <span>&#9776;</span> <!-- Hamburger menu icon -->
        </div>
        <div class="welcome" id="welcome-message">
            Welcome
        </div>
        <div class="username">
            <i class="fa-solid fa-user"></i>
            <?php
            echo "<strong>". $_SESSION["username"]."</Strong>" ;
            ?>
            <br>
            <i class="fa-solid fa-key"></i>
            <?php
            echo  $_SESSION["role"];
            ?>
        </div>
    </div>
    <div class="container" id="main-content"></div>
    <!-- Main content area -->
</div>
<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to logout?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="logout.php?action=logout" class="btn btn-primary">Logout</a>
            </div>
        </div>
    </div>
</div>
<!--logout function-->
<script>
function showLogoutModal() {
var logoutModal = new bootstrap.Modal(document.getElementById('logoutModal'));
logoutModal.show();
}
</script>
 <!--Required JavaScript files -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="Javascript/datatables.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

    <!-- form control and table loading js -->
    <script src="Javascript/dashboard-showContent.js"></script>
<script src="Javascript/dashboardContent.js"></script>
</body>
</html>
