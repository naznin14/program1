<?php

$ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';


$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'Unknown';


$logEntry = date('Y-m-d H:i:s') . " - IP: $ipAddress - Method: $requestMethod" . PHP_EOL;


file_put_contents('request_log.txt', $logEntry, FILE_APPEND);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Request Logger</title>
</head>
<body>
    <h1>Request Information</h1>
    <p><strong>Your IP Address:</strong> <?= htmlspecialchars($ipAddress) ?></p>
    <p><strong>Request Method:</strong> <?= htmlspecialchars($requestMethod) ?></p>
</body>
</html>
