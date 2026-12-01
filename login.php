<?php
require_once 'includes/config_session.inc.php'
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="CSS/login.css">
</head>
<body>
<div class="login-container">
    <div class="login-left">
        <img height="500" width="500" src="images/Icon Only Dark Transparent.png" alt="Logo">
        <h1>Welcome Back!</h1>
        <p>Please enter log in details below</p>
        <form action="includes/login.inc.php" method="post">
                <!-- Alert-->
            <?php
            // Check if there are any error messages in the session
            if (isset($_SESSION['login_errors'])) {
                foreach ($_SESSION['login_errors'] as $error) {
                    $alertType = ($error === 'Incorrect Password, Please Check Your Password Again!') ? 'danger' : 'warning';
                    echo '<div class="alert alert-' . $alertType . ' alert-dismissible fade show" role="alert">' . $error . '
                      </div>';
                }
                // Clear the error messages from the session
                unset($_SESSION['login_errors']);
            }
            ?>
            <input type="text" placeholder="Username" id="userName" name="userName" required>
            <input type="password" placeholder="Password" id="password" name="password" required>
            <button type="submit">Login</button>
        </form>
    </div>
    <div class="login-right">

        <h2>Fixed Assets Management System</h2>
        <p></p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!--making alert disappear after 2 sec-->
<script>
    window.addEventListener('DOMContentLoaded', function() {
        var alert = document.querySelector('.alert');
        if (alert) {
            dismissAlert(alert);
        }
    });

    function dismissAlert(alert) {
        setTimeout(function() {
            alert.remove();
        }, 2000); // Change the value (in milliseconds) to adjust the duration
    }
</script>
</body>
</html>