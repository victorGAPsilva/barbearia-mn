<?php

class AgendamentoController extends Controller {
    
    public function index() {
        $agendamentoModel = $this->model('Agendamento');
        $agendamentos = $agendamentoModel->getAll();
        $stats = $agendamentoModel->getStats();
        $serviceStats = $agendamentoModel->getServiceStats();
        $weekDayStats = $agendamentoModel->getWeekDayStats();
        $monthlyRevenue = $agendamentoModel->getMonthlyRevenue();
        
        $this->json([
            'stats' => $stats,
            'agendamentos' => $agendamentos,
            'charts' => [
                'services' => $serviceStats,
                'weekdays' => $weekDayStats,
                'revenue' => $monthlyRevenue
            ]
        ]);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $input = $this->getInput();
            
            // Segurança: Sanitização de Inputs
            $nome = filter_var($input['nome'], FILTER_SANITIZE_SPECIAL_CHARS);
            $telefone = filter_var($input['telefone'], FILTER_SANITIZE_SPECIAL_CHARS);
            $servico = filter_var($input['servico'], FILTER_SANITIZE_NUMBER_INT);
            $data_hora = filter_var($input['data_hora'], FILTER_SANITIZE_SPECIAL_CHARS);

            if (empty($nome) || empty($telefone) || empty($servico) || empty($data_hora)) {
                $this->json(['error' => 'Dados inválidos ou incompletos'], 400);
                return;
            }

            $agendamentoModel = $this->model('Agendamento');
            
            if ($agendamentoModel->create($nome, $telefone, $servico, $data_hora)) {
                $this->json(['message' => 'Agendamento criado com sucesso']);
            } else {
                $this->json(['error' => 'Erro ao criar agendamento'], 500);
            }
        }
    }

    public function updateStatus($id, $status) {
        $agendamentoModel = $this->model('Agendamento');
        if ($agendamentoModel->updateStatus($id, $status)) {
            $this->json(['message' => 'Status atualizado']);
        } else {
            $this->json(['error' => 'Erro ao atualizar status'], 500);
        }
    }

    public function delete($id) {
        $agendamentoModel = $this->model('Agendamento');
        if ($agendamentoModel->delete($id)) {
            $this->json(['message' => 'Agendamento excluído']);
        } else {
            $this->json(['error' => 'Erro ao excluir'], 500);
        }
    }
}
