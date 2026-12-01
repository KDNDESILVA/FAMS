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
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .user-card {
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(128, 0, 128, 0.5);
            padding: 20px;
            background-color: #fff;
        }
        }
        .button-container {
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <?php
        require_once 'Classes/Dbh.php';
        require_once 'Classes/User.php';

        $dbh = new Dbh();
        $user = new User($dbh);

        $result = $user->getUserByName($_SESSION['username']);

        ?>
        <!-- User Card -->
        <div class="user-card container-fluid">
            <h4>User Information</h4>
            <p><strong>Name: </strong> <?php echo $result['name'];?></p>
            <p><strong>Username: </strong><?php echo $result['username'];?></p>
            <p><strong>Division/Estate: </strong><?php echo $result['location'];?></p>
            <p><strong>Created On: </strong><?php echo $result['created_on'];?></p>
        </div>
        <div class="container my-5">
        <div class="button-container">
            <button id="changeBtn" type="button" class="btn btn-primary changeUserModal" data-bs-toggle="modal"
                data-bs-target="#changeUserModal">
                Change Password
            </button>
        </div>
        <div class="container">
            <div class="modal fade container" id="changeUserModal" tabindex="-1" aria-labelledby="changeUserModal"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="changeUserModalLabel">Change User Credentials</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="changeUserForm">
                                <div class="form-group">
                                    <label for="userName">User Name </label>
                                    <input type="text" readonly class="form-control-plaintext" id="userName"
                                           value="<?php echo $result['username']; ?>"
                                        name="userName">
                                </div>
                                <div class="form-group">
                                    <label for="old_password">Current Password </label>
                                    <input type="text" class="form-control" id="old_password"
                                        name="old_password" required>
                                </div>
                                <div class="form-group">
                                    <label for="new_password">New Password </label>
                                    <input type="text" class="form-control" id="new_password" name="new_password"
                                        required>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" form="changeUserForm">Change</button>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>





        <!--Required JavaScript files -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
            integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- form handler-->
       <script src="Javascript/manageUsersReg.js"></script>
        
</body>

</html>