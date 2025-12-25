<?php

class DashboardController extends Controller {
    public function index() {
        // Aqui você adicionaria verificação de login
        
        $agendamentoModel = $this->model('Agendamento');
        $stats = $agendamentoModel->getStats();
        $agendamentos = $agendamentoModel->getAll();
        
        $this->view('dashboard/index', [
            'stats' => $stats,
            'agendamentos' => $agendamentos
        ]);
    }
}
