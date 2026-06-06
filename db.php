<?php
$serverName = 'DESKTOP-JQ7P53R\\SQLEXPRESS';
$connectionOptions = array(
    "Database" => "AdventureWorksDW2012",
    "Uid" => "",
    "PWD" => ""
);

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    error_log('[AdventureWorks DB] Unable to connect to SQL Server.');
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=UTF-8');
    }

    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdventureWorks Analytics</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #07111f;
            color: #ecf4ff;
            font-family: "Segoe UI", Arial, sans-serif;
            padding: 24px;
        }
        .card {
            max-width: 560px;
            width: 100%;
            padding: 28px;
            border-radius: 24px;
            background: rgba(10, 24, 40, 0.95);
            border: 1px solid rgba(154, 176, 204, 0.16);
            box-shadow: 0 20px 60px rgba(1, 10, 22, 0.45);
        }
        h1 {
            margin: 0 0 12px;
            font-size: 1.8rem;
        }
        p {
            margin: 0;
            line-height: 1.6;
            color: #8ea4bf;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Database connection unavailable</h1>
        <p>The dashboard could not connect to the AdventureWorks database.</p>
    </div>
</body>
</html>';
    exit;
}
