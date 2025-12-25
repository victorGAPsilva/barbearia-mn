<?php

class Agendamento {
    private $conn;
    private $table_name = "agendamentos";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create($nome, $telefone, $servico_id, $data_hora) {
        if (!$this->conn) return false;
        
        $query = "INSERT INTO " . $this->table_name . " (cliente_nome, cliente_telefone, servico_id, data_hora) VALUES (:nome, :telefone, :servico_id, :data_hora)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nome", $nome);
        $stmt->bindParam(":telefone", $telefone);
        $stmt->bindParam(":servico_id", $servico_id);
        $stmt->bindParam(":data_hora", $data_hora);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function getAll() {
        if (!$this->conn) return [];

        $query = "SELECT a.*, s.nome as servico_nome, s.preco 
                  FROM " . $this->table_name . " a 
                  LEFT JOIN servicos s ON a.servico_id = s.id 
                  ORDER BY a.data_hora ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStats() {
        if (!$this->conn) return ['total' => 0, 'pendentes' => 0, 'confirmados' => 0, 'hoje' => 0];

        $query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'pendente' THEN 1 ELSE 0 END) as pendentes,
                    SUM(CASE WHEN status = 'confirmado' THEN 1 ELSE 0 END) as confirmados,
                    SUM(CASE WHEN DATE(data_hora) = CURDATE() THEN 1 ELSE 0 END) as hoje
                  FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getServiceStats() {
        if (!$this->conn) return [];

        $query = "SELECT s.nome, COUNT(*) as total 
                  FROM " . $this->table_name . " a 
                  JOIN servicos s ON a.servico_id = s.id 
                  GROUP BY s.id, s.nome 
                  ORDER BY total DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getWeekDayStats() {
        if (!$this->conn) return [];

        // MySQL returns 1=Sunday, 2=Monday, etc.
        $query = "SELECT DAYOFWEEK(data_hora) as dia_num, COUNT(*) as total 
                  FROM " . $this->table_name . " 
                  GROUP BY dia_num 
                  ORDER BY dia_num";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMonthlyRevenue() {
        if (!$this->conn) return [];

        $query = "SELECT DATE_FORMAT(data_hora, '%Y-%m') as mes, SUM(s.preco) as faturamento 
                  FROM " . $this->table_name . " a 
                  JOIN servicos s ON a.servico_id = s.id 
                  WHERE a.status != 'cancelado' 
                  GROUP BY mes 
                  ORDER BY mes DESC LIMIT 6";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table_name . " SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
