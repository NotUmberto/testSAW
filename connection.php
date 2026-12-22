<?php
    $conn = mysqli_connect("localhost", "umberto", "UmbertoSaw2026", "testSAW");

    if (!$conn) {
        echo json_encode(["message" => "Errore: " . mysqli_connect_error()]);
        http_response_code(501);
        exit();
    }
?>