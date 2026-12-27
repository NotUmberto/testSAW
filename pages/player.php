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

        <title>Profilo</title>
    </head>
    <body>
        <?php include __DIR__ . '/../includes/header.php'; ?>

        <div id="profileDiv">
            <h1 id="profileH1">Ciao, <?php echo htmlspecialchars($_SESSION['nickname']); ?>!</h1>
            <p class="profileP" id="profileP">Ecco il tuo profilo:</p>
            <div id="profileInfo">
                
            </div>
        </div>
        <script src="../assets/js/player.js"></script>
    </body>
</html>