<?php

    session_start();

    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'POST') {

        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['questionId']) || !isset($data['selectedOption'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Parametri mancanti']);
            exit();
        }

        $answerId = $data['questionId'];
        $selectedAnswer = $data['selectedOption'];

        include __DIR__ . '/../includes/connection.php';
        
        $stmt = mysqli_prepare($conn, "SELECT rispostacorretta FROM quiz WHERE id_quiz = ?");
        mysqli_stmt_bind_param($stmt, "i", $answerId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (!$result) {
            http_response_code(500);
            echo json_encode(['error' => 'Errore nella query al database']);
            exit();
        }

        $row = mysqli_fetch_assoc($result);
        $correctAnswer = $row['rispostacorretta'];

        if ((int)$selectedAnswer === (int)$correctAnswer) {
            $_SESSION['score']++;
            echo json_encode(['isCorrect' => true, 'score' => $_SESSION['score']]);
        } else {
            echo json_encode(['isCorrect' => false, 'score' => $_SESSION['score']]);
        }

    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Metodo non supportato']);
    }

?>