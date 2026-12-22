<?php

    include __DIR__ . '/../includes/connection.php';

    $stmt = mysqli_prepare($conn, "SELECT nickname, punteggio FROM partite join utenti on partite.id_utente = utenti.id_utente ORDER BY punteggio DESC LIMIT 10");

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $players = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $players[] = $row;
    }

    echo json_encode($players);
    exit();
?>