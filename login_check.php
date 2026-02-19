<?php
    session_start();
    require ("config.php");

    $email = htmlspecialchars($_POST["email"]);
    $password = htmlspecialchars($_POST["password"]);

    $conn= new mysqli('localhost','root','','db_onlineFirma');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }else{
        $conn->set_charset("utf8");
    }
    
    if(isset($_POST["email"]) && isset($_POST['password'])){
        
        $sql ='SELECT * FROM tbl_user WHERE Email = "'.$email.'"';
        $result = $conn->query($sql);

        if( $result->num_rows > 0){

            while($row = $result->fetch_assoc()){
                $id      =  $row['IDUser'];
                $pw_hash =  $row['PW'];
                $username = $row['Vorname'];
            }
            $check = password_verify($password,$pw_hash);

            if($check){
                // echo "<br>PW und Email stimmen überein!";
                $_SESSION['ID']= $id;
                $_SESSION['Username']= $username;

                header("Location: login_success.php");
            }else{
                // echo "<br>PW oder Email leider falsch!";
                header("Location: login_fail.php");
            }

        }else{
            // echo "<br class='card'>Email leider nicht gefunden!";
            header("Location: login_fail.php");
        }
    }

?>