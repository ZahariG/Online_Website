<?php
    session_start();
    require ("config.php");
    ta("TEST");

    if (isset($_SESSION["ID"])) {
        ta($_SESSION);
    }
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>INDEX</title>
</head>
<body>
    <h1>Dies ist die INDEX Page</h1>
</body>
</html>