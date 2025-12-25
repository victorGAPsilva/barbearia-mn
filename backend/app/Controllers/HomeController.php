<?php

class HomeController extends Controller {
    public function index() {
        $servicoModel = $this->model('Servico');
        $servicos = $servicoModel->getAll();
        
        $this->view('home/index', ['servicos' => $servicos]);
    }
}
