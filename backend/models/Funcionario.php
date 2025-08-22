<?php
class Funcionario {
    private $db;
    private $table = 'funcionarios';

    public function __construct($db) {
        $this->db = $db;
    }

    public function criar($data) {
        $query = "INSERT INTO " . $this->table . " 
                 (nome, cargo, setor, foto) 
                 VALUES (:nome, :cargo, :setor, :foto) 
                 RETURNING id";
        
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':cargo', $data['cargo']);
        $stmt->bindParam(':setor', $data['setor']);
        $stmt->bindParam(':foto', $data['foto']);
        
        if ($stmt->execute()) {
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['id'];
        }
        
        throw new Exception("Erro ao criar funcionário");
    }

    public function listar() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY criado_em DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}