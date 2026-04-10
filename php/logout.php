<?php
    session_start();

    if(!isset($_SESSION['user'])){
        header("Location: /Food_Order_App/pages/login.html");
        exit;
    }

?>