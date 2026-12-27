<?php

    session_start();

    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'POST') {

        $score = $_SESSION['score'] ?? 0;
        $id_utente = $_SESSION['id_utente'];

        include __DIR__ . '/../includes/connection.php';

        $stmt = mysqli_prepare($conn, "INSERT INTO partite (id_utente, punteggio) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ii", $id_utente, $score);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo json_encode(['success' => true, 'message' => 'Punteggio salvato con successo']);
            http_response_code(200);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Errore durante il salvataggio del punteggio']);
        }
        exit();

    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Metodo non supportato']);
    }

?>