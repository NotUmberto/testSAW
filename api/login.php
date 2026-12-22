<?php

//restituisce un json con il risultato della login

//QUA DENTRO SONO CREATE LE VARIABILI DI SESSIONE

//controlla tutto, cerca se esiste l'utente e le credenziali corrispondono, crea le variabili di sessione e restituisce un json con il risultato della login

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'POST') { 
    $data = json_decode(file_get_contents('php://input'), true);
    $email = htmlspecialchars($data['email']);
    $password = htmlspecialchars($data['password']);

    if (empty($email) || empty($password)) {
        echo json_encode(["message" => "Email e password sono obbligatorie"]);
        http_response_code(400);
        exit();
    }

    include __DIR__ . '/../includes/connection.php';

    $stmt = mysqli_prepare($conn, "SELECT * FROM utenti WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    
    try {
        mysqli_stmt_execute($stmt);
    } catch (Exception $e) {
        echo json_encode(["message" => "Errore: " . $e->getMessage()]);
        http_response_code(500);
        exit();
    }

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if (!$user) {
        echo json_encode(["message" => "Email o password errati"]);
        http_response_code(401);
        exit();
    }

    if (password_verify($password, $user['password'])) {
        session_start();
        $_SESSION['id_utente'] = $user['id_utente'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['nickname'] = $user['nickname'];
        $_SESSION['login'] = true;

        echo json_encode(["message" => "Login effettuato con successo"]);
        http_response_code(200);
    } else {
        echo json_encode(["message" => "Email o password errati"]);
        http_response_code(401);
    }
} else { 
    echo json_encode(["message" => "Metodo non supportato"]);
    http_response_code(405);
}
?>