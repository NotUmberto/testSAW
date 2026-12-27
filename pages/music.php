<?php

    session_start();

    if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
        header('Location: ../index.php');
        exit();
    }
?>

<html>
    <head.>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../assets/css/style.css">

        <title>Musica</title>
    </head>
    <body>
        <?php include __DIR__ . '/../includes/header.php'; ?>

        <div id="gameDiv" style="display: none;">
            <div id="questionDiv">
                <h2 id="questionH2"></h2>
            </div>
            <div id="answersDiv">
                <button class="answerBtn" id="option1"></button>
                <button class="answerBtn" id="option2"></button>
                <button class="answerBtn" id="option3"></button>
                <button class="answerBtn" id="option4"></button>
            </div>
            <div id="resultDiv">
                <p id="resultP"></p>
            </div>
            <div id="endDiv">
                <p id="endP"></p>
            </div>
        </div>
        <script src="../assets/js/music.js"></script>
    </body>
</html>