<?php
    session_start();
    require("config.php");

    $vorname = $_POST["VN"];
    $nachname = $_POST["NN"];
    $benutzername = $_POST["BN"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], CRYPT_BLOWFISH);
    $telNr = $_POST["telNr"];

    ta ($_POST);

    $conn= new mysqli('localhost','root','','db_onlineFirma');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }else{
        $conn->set_charset("utf8");
    }

    if(isset($_POST["register"])){

        $sql = "INSERT INTO tbl_user (
                    Vorname, 
                    Nachname, 
                    Benutzername, 
                    Email, 
                    PW, 
                    TelNR
                ) VALUES (
                    '".$vorname."',
                    '".$nachname."',
                    '".$benutzername."',
                    '".$email."',
                    '".$password."',
                    '".$telNr."'
                )
        ";
        try{
            $result = $conn->query($sql);
            header("Location: register_success.php");
        }
        catch(mysqli_sql_exception $e){
        header("Location: register_fail.php");
        ta($result);
        }
    }

?>
