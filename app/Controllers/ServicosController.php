<?php

class ServicosController extends Controller {
    
    public function index() {
        $servicoModel = $this->model('Servico');
        $servicos = $servicoModel->getAll();
        $this->view('servicos/index', ['servicos' => $servicos]);
    }

    public function create() {
        $this->view('servicos/create');
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $servicoModel = $this->model('Servico');
            
            $nome = $_POST['nome'];
            $descricao = $_POST['descricao'];
            $preco = str_replace(',', '.', $_POST['preco']); // Corrige formato moeda
            $duracao = $_POST['duracao'];

            if ($servicoModel->create($nome, $descricao, $preco, $duracao)) {
                header('Location: ' . BASE_URL . '/servicos');
            } else {
                // Tratar erro
                header('Location: ' . BASE_URL . '/servicos/create?error=true');
            }
        }
    }

    public function edit($id) {
        $servicoModel = $this->model('Servico');
        $servico = $servicoModel->getById($id);
        
        if ($servico) {
            $this->view('servicos/edit', ['servico' => $servico]);
        } else {
            header('Location: ' . BASE_URL . '/servicos');
        }
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $servicoModel = $this->model('Servico');
            
            $nome = $_POST['nome'];
            $descricao = $_POST['descricao'];
            $preco = str_replace(',', '.', $_POST['preco']);
            $duracao = $_POST['duracao'];

            if ($servicoModel->update($id, $nome, $descricao, $preco, $duracao)) {
                header('Location: ' . BASE_URL . '/servicos');
            } else {
                header('Location: ' . BASE_URL . '/servicos/edit/' . $id . '?error=true');
            }
        }
    }

    public function delete($id) {
        $servicoModel = $this->model('Servico');
        $servicoModel->delete($id);
        header('Location: ' . BASE_URL . '/servicos');
    }
}
