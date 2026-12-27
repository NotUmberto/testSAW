<?php

    session_start();

    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'POST') {

        unset($_SESSION['login']);
        unset($_SESSION['id_utente']);
        unset($_SESSION['nickname']);
        unset($_SESSION['score']);
        unset($_SESSION['email']);

        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }

        session_destroy();
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Metodo non supportato']);
    }
?>