<?php
session_start();


$timeoutDuration = 300; 

if (isset($_SESSION['last_activity'])) {

    $elapsedTime = time() - $_SESSION['last_activity'];

    if ($elapsedTime > $timeoutDuration) {

        session_unset();
        session_destroy();
        header("Location: logout.php"); 
        exit();
    }
}


$_SESSION['last_activity'] = time();

if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = 'johan'; 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Session Timeout Example</title>
</head>
<body>
    <h1>Welcome,  <?= htmlspecialchars($_SESSION['user']) ?></h1>
    <p>Your session will expire after 5 minutes of inactivity.</p>
    <p>Last activity time updated at: <?= date('H:i:s', $_SESSION['last_activity']) ?></p>
</body>
</html>
