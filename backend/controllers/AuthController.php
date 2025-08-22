<?php
require_once __DIR__ . "/../models/Usuario.php";

class AuthController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function login($dados) {
        $usuario = new Usuario($this->db);
        $user = $usuario->login($dados["email"], $dados["senha"]);

        if ($user) {
            echo json_encode([
                "status" => "sucesso",
                "usuario" => [
                    "id" => $user["id"],
                    "nome" => $user["nome"],
                    "email" => $user["email"],
                    "perfil" => $user["perfil"]
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode(["erro" => "Credenciais inválidas"]);
        }
    }
}
