<?php
require_once __DIR__ . '/funcoes.php';
$flash = obter_mensagem();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title ?? 'Sistema Escolar') ?> | EduGestão</title>
  <link rel="stylesheet" href="css/estilo.css">
  <script src="js/script.js" defer></script>
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <a class="brand" href="index.php"><span class="brand-mark">E</span><span>EduGestão<small>SISTEMA ESCOLAR</small></span></a>
    <nav>
      <span class="nav-label">MENU PRINCIPAL</span>
      <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">▦ <span>Visão geral</span></a>
      <a href="alunos.php" class="<?= str_contains(basename($_SERVER['PHP_SELF']), 'aluno') ? 'active' : '' ?>">♙ <span>Alunos</span></a>
      <a href="turmas.php" class="<?= basename($_SERVER['PHP_SELF']) === 'turmas.php' ? 'active' : '' ?>">▤ <span>Turmas</span></a>
      <a href="notas.php" class="<?= str_contains(basename($_SERVER['PHP_SELF']), 'nota') ? 'active' : '' ?>">✎ <span>Notas</span></a>
    </nav>
    <div class="sidebar-bottom"><div class="user-mini"><span class="avatar"><?= e(strtoupper(substr($_SESSION['usuario_nome'] ?? 'U', 0, 1))) ?></span><div><strong><?= e($_SESSION['usuario_nome'] ?? 'Usuário') ?></strong><small>Administrador</small></div></div><a class="logout" href="logout.php">↪ Sair</a></div>
  </aside>
  <main class="main-content">
    <header class="topbar"><span>Painel de gestão</span><span class="topbar-user">Olá, <?= e($_SESSION['usuario_nome'] ?? '') ?></span></header>
    <div class="content">
      <?php if ($flash): ?><div class="alert <?= e($flash['tipo']) ?>"><?= e($flash['texto']) ?></div><?php endif; ?>
