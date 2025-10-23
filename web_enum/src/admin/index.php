<?php
http_response_code(403);
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>403 Forbidden</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; background: #f5f5f5; }
        h1 { color: #d9534f; }
        p { color: #666; }
    </style>
</head>
<body>
    <h1>403 - Forbidden</h1>
    <p>Access to /admin is restricted.</p>
</body>
</html>

