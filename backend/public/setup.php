<?php
// backend/public/setup.php

require_once '../config/config.php';

echo "<h1>Configuração do Banco de Dados</h1>";

try {
    // 1. Conectar ao MySQL sem selecionar banco
    echo "<p>Tentando conectar ao MySQL...</p>";
    $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green'>Conectado ao MySQL com sucesso!</p>";

    // 2. Criar o banco de dados
    echo "<p>Verificando banco de dados '" . DB_NAME . "'...</p>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "`");
    echo "<p style='color: green'>Banco de dados verificado/criado.</p>";

    // 3. Selecionar o banco
    $pdo->exec("USE `" . DB_NAME . "`");

    // 4. Ler e executar o schema.sql
    $schemaFile = __DIR__ . '/../database/schema.sql';
    if (file_exists($schemaFile)) {
        $sql = file_get_contents($schemaFile);
        
        // Separar as queries (simples, por ponto e vírgula)
        $queries = explode(';', $sql);
        
        foreach ($queries as $query) {
            $query = trim($query);
            if (!empty($query)) {
                try {
                    $pdo->exec($query);
                } catch (PDOException $e) {
                    // Ignorar erros de tabela já existente
                    if (strpos($e->getMessage(), 'already exists') === false) {
                         echo "<p style='color: orange'>Aviso na query: " . htmlspecialchars(substr($query, 0, 50)) . "... - " . $e->getMessage() . "</p>";
                    }
                }
            }
        }
        echo "<p style='color: green'>Schema importado com sucesso!</p>";
    } else {
        echo "<p style='color: red'>Erro: Arquivo schema.sql não encontrado em $schemaFile</p>";
    }

    echo "<h2>Tudo pronto!</h2>";
    echo "<p><a href='" . BASE_URL . "'>Ir para a Home</a></p>";

} catch (PDOException $e) {
    echo "<h2 style='color: red'>Erro Fatal</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<hr>";
    echo "<h3>Verifique suas configurações em config/config.php:</h3>";
    echo "<ul>";
    echo "<li>Host: " . DB_HOST . "</li>";
    echo "<li>User: " . DB_USER . "</li>";
    echo "<li>Pass: " . (DB_PASS ? '******' : '(vazio)') . "</li>";
    echo "</ul>";
}
