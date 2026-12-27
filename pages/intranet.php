<?php

    session_start();

    if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
        header('Location: ../index.php');
        exit();
    }
?>

<html>
    <head>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../assets/css/style.css">
        <title>Intranet</title>
    </head>
    <body>

        <?php include __DIR__ . '/../includes/header.php'; ?>

        <h1 id="intranetH1">Ciao, <?php echo htmlspecialchars($_SESSION['nickname']); ?>, cosa suoniamo oggi?</h1>

        <div id="playDiv">
            <p id="playDivP">Suoni? Scegli il genere che preferisci!</p>
            <div id ="playDivFlex">
                <div id="playDivItem" class="flex-item">
                    <i class="fas fa-music"></i>
                    <a class="index-link" href="music.php">Musica</a>
                </div>
                <div id="playDivItem" class="flex-item">
                    <i class="fas fa-compact-disc"></i>
                    <a class="index-link" href="#">Album</a>
                </div>
                <div id="playDivItem" class="flex-item">
                    <i class="fas fa-calendar"></i>
                    <a class="index-link" href="#">Anno</a>
                </div>
            </div>
        </div>

        <i id="arrow" class="fas fa-arrow-down"></i>

        <div id="leaderboardDiv">
            <h2>Chi sono i migliori musicisti della zona?</h2>
            <div id="playersDiv">
                <!-- qui faremo una query al database per avere le migliori partite -->
            </div>
        </div>

        <?php include __DIR__ . '/../includes/footer.php'; ?>

        <script src="../assets/js/intranet.js"></script>
    </body>
</html>