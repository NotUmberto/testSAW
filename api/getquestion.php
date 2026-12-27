<?php

    session_start();

    $_SESSION['score'] = 0;

    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'POST') {
        
        $data = json_decode(file_get_contents('php://input'), true);

        $questionType = $data['questionType'];

        include __DIR__ . '/../includes/connection.php';

        $stmt = mysqli_prepare($conn, "SELECT titolo, link, id_quiz, domanda, risposta1, risposta2, risposta3, risposta4 FROM quiz WHERE id_argomento = ? ORDER BY RAND() LIMIT 5");
        mysqli_stmt_bind_param($stmt, "i", $questionType);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (!$result) {
            http_response_code(500);
            echo json_encode(['error' => 'Errore nella query al database']);
            exit();
        }

        $questions = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $questions[] = $row;
        }

        echo json_encode($questions);
        http_response_code(200);
        exit();
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Metodo non supportato']);
    }

?>