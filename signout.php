<?php

    session_start();

    //Clear everything in session except last_page
    $last_page = "";
    if(isset($_SESSION['last_page']))
        $last_page = $_SESSION['last_page'];

    $_SESSION = array();

    if($last_page != "")
        $_SESSION['last_page'] = $last_page;

    // Return to previous page
    if(isset($_SESSION['last_page']))
    {
        header('Location: '.$_SESSION['last_page']);
    }
    header('Location: index.php');

?>