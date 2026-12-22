<?php
    session_start();    
?>
<DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="style.css">
        <title>TestSAW</title>
    </head>
    <body>
        <div class="flex-container">
            <?php
                include 'header.php';
            ?>

            <h1 id="welcomeMessage">♪ Benvenuto su <span id="test">Test</span><span id="saw">SAW </span>♪</h1>

            <form id="login-form">
                <div id="nameSurnameContainer">
                    <span id="registerLabel" class="form-label"> <i class="fas fa-drum"></i> Nome </span>
                    <input type="text" class="form-input" id="nameInput" name="name" placeholder="Nome" required>

                    <span id="registerLabel" class="form-label"> <i class="fas fa-guitar"></i> Cognome </span>
                    <input type="text" class="form-input" id="surnameInput" name="surname" placeholder="Cognome" required>
                </div>

                <p class="form-label"> <i class="fas fa-microphone"></i> Email</p>
                <input type="text" class="form-input" id="emailInput" name="email" placeholder="Email" required>

                <p class="form-label"> <i class="fas fa-sliders"></i> Nickname</p>
                <input type="text" class="form-input" id="nicknameInput" name="nickname" placeholder="Nickname" required>

                <div id="passwordContainer">
                    <p class="form-label"> <i class="fas fa-lock"></i> Password</p>
                    <input type="password" class="form-input" id="passwordInput" name="password" placeholder="Password" required>

                    <p class="form-label"> Conferma Password</p>
                    <input type="password" class="form-input" id="confirmPasswordInput" name="conf_password" placeholder="Conferma Password" required>
                </div>
                <br>

                <button type="submit" class="form-button" id="registerButton">Unisciti alla band <i class="fas fa-compact-disc"></i></button>
            </form>

            <p id="feedbackMessage" class="feedbackMessage">feedback</p>

            <footer class="footer" id="footer">
                <a href="under_construction.php">About</a>
                <a href="under_construction.php">Contatti</a>
                <a href="under_construction.php">Privacy</a>
            </footer>
        </div>
        <script src="register_form.js"></script>
    </body>
</html>