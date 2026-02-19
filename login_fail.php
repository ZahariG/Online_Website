<?php
    session_start();
    require ("config.php");
    ta("TEST");

    if (isset($_SESSION["ID"])) {
        ta($_SESSION["ID"]);
        ta($_SESSION["Username"]);
    }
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
        <h2>Password oder Email leider falsch, bitte versuchen Sie es erneut.</h2>
        <br>
        <a href="login.php">Zurück zum Login</a>
    </div>
</body>
</html>