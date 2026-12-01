<?php require_once 'includes/config_session.inc.php';
//if(!$_SESSION["isLoggedIn"]== "true"){
//    header("location:login.php");
//}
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
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.css">
    <!-- Alertify.js CSS -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
    <!-- Default theme -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css"/>
</head>

<body>
    <div class="container my-5">
        <div class="d-flex justify-content-end mb-3">
            <button id="addNewBtn" type="button" class="btn btn-primary addUserModal" data-bs-toggle="modal"
                data-bs-target="#addUserModal">
                Add New
            </button>
        </div>
        <div class="container">
            <table id="userTable" class="table table-striped table-hover table-bordered border-dark border-3 compact"
                style="width:100%">
                <thead class="table-dark">
                    <tr>
                        <th>User name</th>
                        <th>Name</th>
                        <th>Division/Estate</th>
                        <th>Password</th>
                        <th>Role</th>
                        <th>Created On</th>
                        <th>Last Logged on</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- will load dynamically here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade container" id="addUserModal" tabindex="-1" aria-labelledby="addUserModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm">
                        <div class="form-group">
                            <label for="userName">User name</label>
                            <input type="text" class="form-control" id="userName" name="userName" required aria-describedby="unameHelp">
                            <div id="unameHelp" class="form-text">
                                Username should be between 4 and 10 characters
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="location">Division/Estate</label>
                            <select class="form-control" id="location" name="location" required>
                                <option value="">Choose...</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select class="form-control" id="role" name="role" required>
                                <option value="">Choose...</option>
                                <option value="Administrator">Administrator</option>
                                <option value="Management">Management</option>
                                <option value="Regular">Regular</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="password">Default Password</label>
                            <input type="text" class="form-control" id="password" name="text" required aria-describedby="pwdHelp">
                            <div id="pwdHelp" class="form-text">
                                Password must be 6-18 characters long, contain at least one uppercase letter and one number
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" form="addUserForm">Add User</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->

    <div class="modal fade container" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editUserForm">
                        <div class="form-group">
                            <label for="editUserName">User name</label>
                            <input type="text" class="form-control" id="editUserName" name="editUserName">
                        </div>
                        <div class="form-group">
                            <label for="editName">Name</label>
                            <input type="text" class="form-control" id="editName" name="editName">
                        </div>
                        <div class="form-group">
                            <label for="editLocation">Division/Estate</label>
                            <select class="form-control" id="editLocation" name="editLocation">
                                <option value="">Choose...</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="editRole">Role</label>
                            <select class="form-control" id="editRole" name="editRole">
                                <option value="">Change...</option>
                                <option value="Administrator">Administrator</option>
                                <option value="Management">Management</option>
                                <option value="Regular">Regular</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="changePasswordCheck">
                                <label class="form-check-label" for="changePasswordCheck">
                                    Change this user's password
                                </label>
                            </div>
                            <div class="mt-2">
                                <label for="editPassword">New Password</label>
                                <input type="password" class="form-control" id="editPassword" name="editPassword" disabled>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="editButton" class="btn btn-primary">Edit User</button>
                </div>
            </div>
        </div>
    </div>


    <!--Required JavaScript files -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Alertify.js JavaScript -->
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>

    <!-- form control and table loading js -->
    <script src="Javascript/manageUsers.js"></script>
</body>

</html>