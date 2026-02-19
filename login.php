<?php
    session_start();
    require ("config.php");
    ta("TEST");

    if (isset($_SESSION["ID"])) {
        ta($_SESSION);
    }
?>
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Willkommen</title>
</head>
<body>

        <form action="login_check.php" method="post" class="card">
            <h2>Login</h2>
            <label for="email">Email:</label><br>
            <input type="email" name="email" id="email"><br>
            <label for="password">Passwort:</label><br>
            <input type="password" name="password" id="password"><br>
            <br>
            <input type="submit" value="Login">
        </form>
        <br>
        <div class="card">
            <p>Noch kein User?</p>
            <a href="register.php">Registriere dich hier!</a>
        </div>

</body>
</html>