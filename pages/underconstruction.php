<?php 

    session_start();

?>

<html>
    <head>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../assets/css/style.css">

        <title>Pagina in costruzione</title>
    </head>
    <body>
        <?php include __DIR__ . '/../includes/header.php'; ?>

        <div id="underConstructionDiv">
            <h1 id="underConstructionH1"><i class="fas fa-tools"></i> Pagina in costruzione</h1>
            <p class="underConstructionP" id="underConstructionP">Questa pagina è attualmente in costruzione. Torna presto per ulteriori aggiornamenti!</p>
        </div>

        <?php include __DIR__ . '/../includes/footer.php'; ?>
    </body>
</html>