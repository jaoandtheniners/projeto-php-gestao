<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/FuncionarioController.php';

// Criar instância do controlador
$db = (new Database())->getConnection();
$funcionarioController = new FuncionarioController($db);

// Verificar método da requisição
$method = $_SERVER['REQUEST_METHOD'];

if ($method === "GET") {
    $funcionarioController->listar();
} elseif ($method === "POST") {
    $contentType = $_SERVER["CONTENT_TYPE"] ?? "";

    if (strpos($contentType, "application/json") !== false) {
        // JSON
        $dados = json_decode(file_get_contents("php://input"), true);
    } elseif (strpos($contentType, "multipart/form-data") !== false) {
        // Form-data
        $dados = $_POST;
        if (!empty($_FILES["foto"])) {
            $dados["foto"] = $_FILES["foto"]["name"];
            // Aqui você poderia mover o arquivo para /uploads com move_uploaded_file()
        }
    } else {
        http_response_code(400);
        echo json_encode(["erro" => "Formato não suportado"]);
        exit;
    }

    $funcionarioController->criar($dados);
} else {
    http_response_code(405);
    echo json_encode(["erro" => "Método não permitido"]);
}
