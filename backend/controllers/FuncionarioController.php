<?php
require_once __DIR__ . '/../models/Funcionario.php';

class FuncionarioController
{
    private $funcionarioModel;

    public function __construct($db)
    {
        $this->funcionarioModel = new Funcionario($db);
    }

    public function criar()
    {
        // Ler e decodificar o JSON do corpo da requisição
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        error_log("Raw input: " . $json);
        error_log("Content-Type: " . $_SERVER['CONTENT_TYPE']);

        $data = json_decode($json, true);

        // Verificar se o JSON foi decodificado corretamente
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("JSON error: " . json_last_error_msg());
            http_response_code(400);
            echo json_encode([
                'error' => 'JSON inválido',
                'raw_input' => $json, // Mostrar o que chegou para debug
                'json_error' => json_last_error_msg()
            ]);
            return;
        }
        // Validar dados obrigatórios
        if (empty($data['nome']) || empty($data['cargo']) || empty($data['setor'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Nome, cargo e setor são obrigatórios']);
            return;
        }

        try {
            $resultado = $this->funcionarioModel->criar($data);
            http_response_code(201);
            echo json_encode([
                'message' => 'Funcionário criado com sucesso',
                'id' => $resultado
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erro ao criar funcionário: ' . $e->getMessage()]);
        }
    }

    public function listar()
    {
        try {
            $funcionarios = $this->funcionarioModel->listar();
            http_response_code(200);
            echo json_encode($funcionarios);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erro ao listar funcionários: ' . $e->getMessage()]);
        }
    }
}
