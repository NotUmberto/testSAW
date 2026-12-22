<?php
    session_start();    
?>
<DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../assets/css/style.css">
        <title>TestSAW</title>
    </head>
    <body>
        <div class="flex-container">
            <?php
                include __DIR__ . '/../includes/header.php';
            ?>

            <h1 id="welcomeMessage">♪ Bentornato su <span id="test">Test</span><span id="saw">SAW </span>♪</h1>

            <form id="login-form">
                <p class="form-label"> <i class="fas fa-user"></i> Email</p>
                <input type="text" class="form-input" id="emailInput" name="email" placeholder="Email" required>

                <p class="form-label"> <i class="fas fa-lock"></i> Password</p>
                <input type="password" class="form-input" id="passwordInput" name="password" placeholder="Password" required>

                <br>

                <button type="submit" class="form-button" id="loginButton">Suoniamo <i class="fas fa-music"></i></button>
            </form>

            <p id="feedbackMessage" class="feedbackMessage">feedback</p>

            <?php include __DIR__ . '/../includes/footer.php'; ?>
        </div>
        <script src="../assets/js/login_form.js"></script>
    </body>
</html>