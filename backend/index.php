<?php
header("Content-Type: application/json; charset=UTF-8");

$path = $_SERVER["REQUEST_URI"];

switch (true) {
    case preg_match("#^/auth/login$#", $path):
        require __DIR__ . "/routes/auth.php";
        break;
    case preg_match("#^/funcionarios$#", $path):
        require __DIR__ . "/routes/funcionario.php";
        break;
    default:
        echo json_encode([
            "status" => "API rodando 🚀",
            "endpoints" => ["/auth/login", "/funcionarios"]
        ]);
}
