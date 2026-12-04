<?php
$host = '127.0.0.1';
$porta = 3307;
$banco = 'sistema_escolar';
$usuario = 'root';
$senha = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $erro) {
    http_response_code(500);
    exit('Não foi possível conectar ao banco de dados. Confira o XAMPP e importe o arquivo banco/banco.sql. Detalhe: ' . htmlspecialchars($erro->getMessage(), ENT_QUOTES, 'UTF-8'));
}
