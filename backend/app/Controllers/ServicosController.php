<?php

class ServicosController extends Controller {
    
    public function index() {
        $servicoModel = $this->model('Servico');
        $servicos = $servicoModel->getAll();
        $this->json($servicos);
    }

    public function show($id) {
        $servicoModel = $this->model('Servico');
        $servico = $servicoModel->getById($id);
        if ($servico) {
            $this->json($servico);
        } else {
            $this->json(['error' => 'Serviço não encontrado'], 404);
        }
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $input = $this->getInput();
            
            // Segurança: Sanitização
            $nome = filter_var($input['nome'], FILTER_SANITIZE_SPECIAL_CHARS);
            $descricao = filter_var($input['descricao'], FILTER_SANITIZE_SPECIAL_CHARS);
            $preco = filter_var($input['preco'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $duracao = filter_var($input['duracao'], FILTER_SANITIZE_NUMBER_INT);

            $servicoModel = $this->model('Servico');
            
            if ($servicoModel->create($nome, $descricao, $preco, $duracao)) {
                $this->json(['message' => 'Serviço criado com sucesso']);
            } else {
                $this->json(['error' => 'Erro ao criar serviço'], 500);
            }
        }
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' || $_SERVER['REQUEST_METHOD'] == 'PUT') {
            $input = $this->getInput();
            
            // Segurança: Sanitização
            $nome = filter_var($input['nome'], FILTER_SANITIZE_SPECIAL_CHARS);
            $descricao = filter_var($input['descricao'], FILTER_SANITIZE_SPECIAL_CHARS);
            $preco = filter_var($input['preco'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $duracao = filter_var($input['duracao'], FILTER_SANITIZE_NUMBER_INT);

            $servicoModel = $this->model('Servico');
            
            if ($servicoModel->update($id, $nome, $descricao, $preco, $duracao)) {
                $this->json(['message' => 'Serviço atualizado com sucesso']);
            } else {
                $this->json(['error' => 'Erro ao atualizar serviço'], 500);
            }
        }
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'DELETE' || $_SERVER['REQUEST_METHOD'] == 'POST') {
            $servicoModel = $this->model('Servico');
            if ($servicoModel->delete($id)) {
                $this->json(['message' => 'Serviço excluído com sucesso']);
            } else {
                $this->json(['error' => 'Erro ao excluir serviço'], 500);
            }
        }
    }
}
