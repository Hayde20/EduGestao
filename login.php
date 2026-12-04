<?php
require_once __DIR__ . '/includes/funcoes.php';
require_once __DIR__ . '/includes/conexao.php';
if (!empty($_SESSION['usuario_id'])) redirecionar('index.php');
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf();
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $stmt = $pdo->prepare('SELECT id, nome, email, senha FROM usuarios WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        mensagem('sucesso', 'Login realizado com sucesso!');
        redirecionar('index.php');
    }
    $erro = 'E-mail ou senha incorretos.';
}
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Entrar | EduGestão</title><link rel="stylesheet" href="css/estilo.css"><script src="js/script.js" defer></script></head>
<body class="login-page"><main class="login-card"><a class="brand login-brand" href="login.php"><span class="brand-mark">E</span><span>EduGestão<small>SISTEMA ESCOLAR</small></span></a><span class="eyebrow">ÁREA RESTRITA</span><h1>Bem-vindo de volta!</h1><p class="muted">Entre com seus dados para acessar o painel.</p>
<?php if ($erro): ?><div class="alert erro"><?= e($erro) ?></div><?php endif; ?>
<form method="POST" class="form-stack" data-validate><input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>"><label>E-mail<input type="email" name="email" placeholder="admin@escola.com" required></label><label>Senha<div class="password-wrap"><input type="password" name="senha" id="senha" placeholder="Digite sua senha" required><button type="button" class="show-password" data-toggle-password="senha">Mostrar</button></div></label><button class="btn btn-primary btn-full" type="submit">Entrar no sistema</button></form>
<p class="login-note">Primeiro acesso? Execute o arquivo <strong>instalar.php</strong> uma única vez.</p></main></body></html>