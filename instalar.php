<?php
require_once __DIR__ . '/includes/conexao.php';
$pdo->exec("CREATE TABLE IF NOT EXISTS usuarios (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(120) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 senha VARCHAR(255) NOT NULL,
 criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$pdo->exec("CREATE TABLE IF NOT EXISTS turmas (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(100) NOT NULL,
 ano INT NOT NULL,
 turno ENUM('Manhã','Tarde','Noite','Integral') NOT NULL DEFAULT 'Manhã',
 criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$pdo->exec("CREATE TABLE IF NOT EXISTS alunos (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(150) NOT NULL,
 email VARCHAR(150) NULL,
 nascimento DATE NULL,
 turma_id INT NULL,
 criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_aluno_turma FOREIGN KEY (turma_id) REFERENCES turmas(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$pdo->exec("CREATE TABLE IF NOT EXISTS notas (
 id INT AUTO_INCREMENT PRIMARY KEY,
 aluno_id INT NOT NULL,
 disciplina VARCHAR(100) NOT NULL,
 nota DECIMAL(4,2) NOT NULL,
 etapa VARCHAR(40) NOT NULL,
 criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_nota_aluno FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$verifica = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
$verifica->execute(['admin@escola.com']);
if (!$verifica->fetch()) {
    $stmt = $pdo->prepare('INSERT INTO usuarios (nome,email,senha) VALUES (?,?,?)');
    $stmt->execute(['Administrador','admin@escola.com',password_hash('Admin123!', PASSWORD_DEFAULT)]);
}
?>
<!DOCTYPE html><html lang="pt-BR"><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Instalação concluída</title><link rel="stylesheet" href="css/estilo.css"><body class="login-page"><main class="login-card"><span class="brand-mark">✓</span><h1>Instalação concluída!</h1><p>Banco de dados e tabelas criados. Acesse o sistema com:</p><p><strong>E-mail:</strong> admin@escola.com<br><strong>Senha:</strong> Admin123!</p><p class="alert erro">Por segurança, exclua o arquivo instalar.php depois de executar.</p><a class="btn btn-primary btn-full" href="login.php">Ir para o login</a></main></body></html>
