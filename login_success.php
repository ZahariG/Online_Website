<?php
    session_start();
    require ("config.php");

    ta($_SESSION[""]);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login fehlgeschlagen!</title>
</head>
<body>
    <div class="card">
        <h2>Sie sind eingeloggt, Willkommen!</h2>
        <br>
        <a href="index.php"> Zurück zum Login </a>
        
        <a href="logout.php"> Logout </a>
    </div>
</body>
</html>