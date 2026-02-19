<?php
    define("TESTMODE", true);

    if(TESTMODE){
        error_reporting(1);
        ini_set("display_errors", 1);
    }else{
        error_reporting(0);
        ini_set("display_errors", 0);
    }

    function ta(mixed $input){
        if(TESTMODE){
            echo "<pre>";
            print_r($input);
            echo "</pre>";
        }
    }
?>