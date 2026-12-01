<?php
require_once 'includes/config_session.inc.php';

// Check if the session variable 'role' is set
if (isset($_SESSION['role'])) {
    $role = $_SESSION['role'];

    // Change the iframe source based on the session variable value
    if ($role === 'Administrator') {
        $iframeSource = 'users_admin.php';
    } else {
        $iframeSource = 'users_regular.php';
    }
} else {
    header('Location: login.php');
}
?>
<style>
    body {
    margin: 0;            
}
iframe {
    display: block;       
    background: #ffffff;
    border: none;         
    height: calc(100vh - 130px);
    width: 100%;
    overflow:hidden;
    margin:0px;
    padding:0px;    
}
</style>
<h1 hidden>Manage Users</h1>
<body>

<iframe src="<?php echo $iframeSource; ?>"  scrolling="Yes">
</iframe>

</body>
