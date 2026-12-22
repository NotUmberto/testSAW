<?php

    //DA NON USARE

    if (!isset($_SESSION['login'])) {
        $_SESSION['login'] = false;
    }

    if ($_SESSION['login'] == true) { 
        //mostri il menu per i loggati
        echo <<<STAMPA
        <div class="header" id="header-logged">
                <a href="..."> primo link </a>
                <a href="..."> secondo link </a>
                <a href="..."> terzo link </a>
                <a href="logout.php"> Logout </a>
            </div>
        STAMPA;
    } else {
        //mostri il menu per i non loggati
        echo <<<STAMPA
        <div class="header" id="header-not-logged">
                <a href="login_form.php"> Login </a>
                <a href="register_form.php"> Registrati </a>
            </div>
        STAMPA;
    }
?>
