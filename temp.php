<?php
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') { 
    //fai include di quello che devi fare

    //http://localhost/main/progetto_SAW/index.php?/login/

    $uri = $_SERVER['REQUEST_URI'];
    $uri_parts = explode('/', $uri);
    $last_part = end($uri_parts);

    if ($last_part === 'login') {
        include 'login.php';
    } 
    else if ($last_part === 'register') {
        include 'register.php';
    }
}
if ($method === 'GET') {
    //fai include di quello che devi fare
}
if ($method === 'DELETE') {
    //fai include di quello che devi fare
}


?>