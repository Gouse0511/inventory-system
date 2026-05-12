<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logging out...</title>
    <style>
        body { background-color: #0f172a; color: #f1f5f9; display: flex; justify-content: center; align-items: center; height: 100vh; font-family: sans-serif; }
    </style>
</head>
<body>
    <h2>Logging out...</h2>
    <script>
        fetch('api/auth/logout.php', {
            method: 'POST'
        }).then(() => {
            window.location.href = 'login.php';
        }).catch(() => {
            window.location.href = 'login.php';
        });
    </script>
</body>
</html>
