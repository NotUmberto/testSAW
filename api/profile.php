<?php

    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') { 
        session_start();

        $email = $_SESSION['email'];

        include __DIR__ . '/../includes/connection.php';

        //prendiamo nickname,nome,cognome,email,migliore partita
        $stmt = mysqli_prepare($conn, "SELECT nickname, nome, cognome, email, max(punteggio) as best_score FROM utenti LEFT JOIN partite on utenti.id_utente=partite.id_utente WHERE email = ? GROUP BY utenti.id_utente");

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        
        if (!$result) {
            http_response_code(500);
            echo json_encode(['error' => 'Errore nella query al database']);
            exit();
        }

        echo json_encode(mysqli_fetch_assoc($result));
        http_response_code(200);
        exit();
    }

?>