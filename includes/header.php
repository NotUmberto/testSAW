<?php

    if (!isset($_SESSION['login'])) {
        $_SESSION['login'] = false;
    }

    if ($_SESSION['login'] == true) { 
        //mostri il menu per i loggati
        echo <<<STAMPA
        <div class="header" id="header-logged">
                <a href="player.php"> Profilo </a>
                <a href="intranet.php"> Intranet </a>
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

<script> 
    let logoutBtn = document.createElement('a');
    logoutBtn.innerHTML = 'Logout';
    logoutBtn.style.cursor = 'pointer';
    logoutBtn.addEventListener('click', async () => {
        const response = await fetch('../api/logout.php', {
            method: 'POST'
        });

        if (response.ok) {
            window.location.href = '../index.php';
        } else {
            console.error('Errore durante il logout');
        }
    });

    if (document.getElementById('header-logged')) {
        document.getElementById('header-logged').appendChild(logoutBtn);
    }
</script>
