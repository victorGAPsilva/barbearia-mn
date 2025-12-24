<?php

class AgendamentoController extends Controller {
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $agendamentoModel = $this->model('Agendamento');
            
            $nome = $_POST['nome'];
            $telefone = $_POST['telefone'];
            $servico_id = $_POST['servico'];
            $data_hora = $_POST['data_hora'];
            
            if ($agendamentoModel->create($nome, $telefone, $servico_id, $data_hora)) {
                // Redirecionar com sucesso (em uma aplicação real usaria flash messages)
                header('Location: ' . BASE_URL . '/?status=success');
            } else {
                header('Location: ' . BASE_URL . '/?status=error');
            }
        }
    }

    public function updateStatus($id, $status) {
        $agendamentoModel = $this->model('Agendamento');
        $agendamentoModel->updateStatus($id, $status);
        header('Location: ' . BASE_URL . '/dashboard');
    }

    public function delete($id) {
        $agendamentoModel = $this->model('Agendamento');
        $agendamentoModel->delete($id);
        header('Location: ' . BASE_URL . '/dashboard');
    }
}
