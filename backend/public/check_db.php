<?php
// backend/public/check_db.php

// Habilitar exibição de erros
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<!DOCTYPE html><html><head><title>Diagnóstico de Banco de Dados</title>";
echo "<style>body{font-family:sans-serif;padding:20px;} .success{color:green;font-weight:bold;} .error{color:red;font-weight:bold;} .info{color:blue;}</style>";
echo "</head><body>";
echo "<h1>Diagnóstico de Conexão MySQL</h1>";

// 1. Verificar Extensões
echo "<h2>1. Verificando Extensões PHP</h2>";
if (extension_loaded('pdo')) {
    echo "<p class='success'>✓ PDO instalado</p>";
} else {
    echo "<p class='error'>✗ PDO NÃO instalado</p>";
}
if (extension_loaded('pdo_mysql')) {
    echo "<p class='success'>✓ PDO_MYSQL instalado</p>";
} else {
    echo "<p class='error'>✗ PDO_MYSQL NÃO instalado (Necessário para conectar ao MySQL)</p>";
}

// 2. Tentar ler config
echo "<h2>2. Configuração Atual</h2>";
$configFile = __DIR__ . '/../config/config.php';
if (file_exists($configFile)) {
    require_once $configFile;
    echo "<p>Arquivo de configuração encontrado.</p>";
    echo "<ul>";
    echo "<li>Host: <strong>" . DB_HOST . "</strong></li>";
    echo "<li>Nome do Banco: <strong>" . DB_NAME . "</strong></li>";
    echo "<li>Usuário: <strong>" . DB_USER . "</strong></li>";
    echo "<li>Senha: <strong>" . (empty(DB_PASS) ? '(vazia)' : '******') . "</strong></li>";
    echo "</ul>";
} else {
    echo "<p class='error'>✗ Arquivo config.php não encontrado!</p>";
    // Definir padrões para teste se não tiver config
    if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
    if (!defined('DB_USER')) define('DB_USER', 'root');
    if (!defined('DB_PASS')) define('DB_PASS', '');
}

// 3. Testes de Conexão
echo "<h2>3. Testes de Conexão</h2>";

$configs_to_test = [
    ['host' => DB_HOST, 'user' => DB_USER, 'pass' => DB_PASS, 'port' => 3306, 'desc' => 'Configuração Atual (Porta 3306)'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => '', 'port' => 3306, 'desc' => 'Padrão XAMPP (root/vazio)'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => 'root', 'port' => 3306, 'desc' => 'Padrão MAMP/Outros (root/root)'],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => '', 'port' => 3306, 'desc' => 'IP Local 127.0.0.1 (root/vazio)'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => '', 'port' => 3307, 'desc' => 'Porta Alternativa 3307 (MariaDB?)'],
];

$success = false;

foreach ($configs_to_test as $cfg) {
    echo "<hr><h3>Testando: " . $cfg['desc'] . "</h3>";
    echo "Host: {$cfg['host']} | User: {$cfg['user']} | Pass: " . ($cfg['pass'] ? '***' : '(vazio)') . " | Port: {$cfg['port']}<br>";
    
    try {
        $dsn = "mysql:host={$cfg['host']};port={$cfg['port']}";
        $pdo = new PDO($dsn, $cfg['user'], $cfg['pass']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p class='success'>✓ CONEXÃO BEM SUCEDIDA COM O SERVIDOR!</p>";
        
        // Verificar se o banco existe
        $stmt = $pdo->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '" . DB_NAME . "'");
        if ($stmt->fetch()) {
            echo "<p class='success'>✓ Banco de dados '" . DB_NAME . "' ENCONTRADO.</p>";
            $success = true;
        } else {
            echo "<p class='error'>✗ Banco de dados '" . DB_NAME . "' NÃO ENCONTRADO.</p>";
            echo "<p class='info'>ℹ️ O servidor está funcionando, mas você precisa criar o banco. <a href='setup.php'>Clique aqui para rodar o Setup</a>.</p>";
        }
        
        // Se conectou, não precisa testar os outros se for a config atual
        if ($cfg['host'] == DB_HOST && $cfg['user'] == DB_USER && $cfg['pass'] == DB_PASS) {
            break; 
        }

    } catch (PDOException $e) {
        echo "<p class='error'>✗ Falha: " . $e->getMessage() . "</p>";
    }
}

echo "<h2>4. Conclusão</h2>";
if ($success) {
    echo "<p class='success'>O banco de dados parece estar acessível. Se o site não carrega, verifique o Console do Navegador (F12) para erros de JavaScript ou Rede.</p>";
} else {
    echo "<p class='error'>Não foi possível conectar ao banco de dados com a configuração atual.</p>";
    echo "<p>Verifique se o XAMPP/MySQL está rodando (luz verde no painel).</p>";
}

echo "</body></html>";
