<?php

class Controller {
    public function model($model) {
        require_once __DIR__ . '/../Models/' . $model . '.php';
        return new $model();
    }

    public function view($view, $data = []) {
        // Deprecated for API, but kept for backward compatibility if needed
        require_once __DIR__ . '/../Views/' . $view . '.php';
    }

    public function json($data, $status = 200) {
        header("Content-Type: application/json");
        http_response_code($status);
        echo json_encode($data);
        exit;
    }
    
    public function getInput() {
        return json_decode(file_get_contents('php://input'), true);
    }
}
