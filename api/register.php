
<?php
    //restituisce il json con il risultato della registrazione

    //controlla tutto, crea il valore nella tabella degli utenti e restituisce un json con il risultato della registrazione

    //creiamo uno stub
    //echo json_encode(['success' => false, 'message' => 'errore noooo!']);
    //http_response_code(200);
    //exit();

    $method = $_SERVER['REQUEST_METHOD'];

    if ($method == 'POST') { 
        $data = json_decode(file_get_contents('php://input'), true);
        $email = htmlspecialchars($data['email']);
        $password = htmlspecialchars($data['password']);
        $confirm_password = htmlspecialchars($data['conf_password']);
        $nickname = htmlspecialchars($data['nickname']);

        $name = htmlspecialchars($data['name']);
        $name = ucfirst($name);
        $surname = htmlspecialchars($data['surname']);
        $surname = ucfirst($surname);

        if (empty($email) || empty($password) || empty($confirm_password) || empty($nickname) || empty($name) || empty($surname)) {
            echo json_encode(["message" => "Tutti i campi sono obbligatori"]);
            http_response_code(400);
            exit();
        }

        if (strlen($password) < 8) {
            echo json_encode(["message" => "La password deve essere lunga almeno 8 caratteri"]);
            http_response_code(400);
            exit();
        }

        if (!preg_match('/[A-Z]/', $password)) {
            echo json_encode(["message" => "La password deve contenere almeno una lettera maiuscola"]);
            http_response_code(400);
            exit();
        }

        if (!preg_match('/[a-z]/', $password)) {
            echo json_encode(["message" => "La password deve contenere almeno una lettera minuscola"]);
            http_response_code(400);
            exit();
        }

        if (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
            echo json_encode(["message" => "La password deve contenere almeno un carattere speciale"]);
            http_response_code(400);
            exit();
        }

        if (!preg_match('/[0-9]/', $password)) {
            echo json_encode(["message" => "La password deve contenere almeno un numero"]);
            http_response_code(400);
            exit();
        }

        if ($password !== $confirm_password) {
            echo json_encode(["message" => "Le password non corrispondono"]);
            http_response_code(400);
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(["message" => "Email non valida"]);
            http_response_code(400);
            exit();
        }
        
        include __DIR__ . '/../includes/connection.php';

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn, "INSERT INTO utenti (nome,cognome,email,password,nickname) VALUES (?, ?, ?, ?, ?)");

        mysqli_stmt_bind_param($stmt, "sssss", $name, $surname, $email, $hashed_password, $nickname);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo json_encode(["message" => "Registrazione effettuata con successo"]);
            http_response_code(200);
        } else {
            echo json_encode(["message" => "Errore durante la registrazione"]);
            http_response_code(500);
        }
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        exit();

    } else { 
        echo json_encode(["message" => "Metodo non consentito"]);
        http_response_code(405);
        exit();
    }

?>