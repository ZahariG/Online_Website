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
    <title>Register</title>
</head>
<body>
    <form action="register_check.php" method="post" class="card">
        <h2>Registrieren</h2>
        <br>
        <label for="VN">Vorname:</label>
            <input type="text" name="VN" id="form_VN_register">
        <label for="NN">Nachname:</label>
            <input type="text" name="NN" id="form_NN_register">
            <label for="">Benutzername:</label>
                <input type="text" name="BN" id="form_BN_register">

        <label for="email">Email</label>
            <input type="email" name="email" id="form_email_register">
        <label for="password">Passwort:</label>
            <input type="password" name="password" id="form_password_register">
        <label for="telNr">Telefonnummer:</label>
            <input type="text" name="telNr" id="form_telNr_register">
        <br>
        <input type="submit" value="Registrieren" name="register">
    </form>
    <div class="card">
        <a href="index.php">Zurück zur Hauptseite</a>
    </div>
</body>
</html>