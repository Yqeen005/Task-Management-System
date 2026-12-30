<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>403 - Access Denied</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            text-align: center;
            padding-top: 100px;
        }
        h1 {
            font-size: 80px;
            color: #dc2626;
        }
        a {
            color: #2563eb;
        }
    </style>
</head>
<body>
    <h1>403</h1>
    <h2>Access Denied</h2>
    <p>You do not have permission to access this page.</p>
    <a href="{{ url('/dashboard') }}">Back to Dashboard</a>
</body>
</html>