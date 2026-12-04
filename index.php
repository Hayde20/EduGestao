<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
$page_title = 'Início';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/conexao.php';

$total_alunos = (int)$pdo->query("SELECT COUNT(*) FROM alunos")->fetchColumn();
$total_turmas = (int)$pdo->query("SELECT COUNT(*) FROM turmas")->fetchColumn();
$total_notas = (int)$pdo->query("SELECT COUNT(*) FROM notas")->fetchColumn();
$ultimos = $pdo->query("SELECT a.nome, a.email, t.nome AS turma FROM alunos a LEFT JOIN turmas t ON t.id=a.turma_id ORDER BY a.id DESC LIMIT 5")->fetchAll();
?>
<section class="welcome">
  <div><span class="eyebrow">SISTEMA DE GESTÃO ESCOLAR</span><h1>Olá, <?= e($_SESSION['usuario_nome']) ?>!</h1>
  <p>Gerencie alunos, turmas e notas em um só lugar.</p></div>
  <a class="btn btn-light" href="aluno_novo.php">＋ Cadastrar aluno</a>
</section>
<section class="stats">
  <article class="stat-card"><span>Alunos cadastrados</span><strong><?= $total_alunos ?></strong><small>Registros no sistema</small></article>
  <article class="stat-card"><span>Turmas cadastradas</span><strong><?= $total_turmas ?></strong><small>Turmas disponíveis</small></article>
  <article class="stat-card"><span>Notas lançadas</span><strong><?= $total_notas ?></strong><small>Avaliações registradas</small></article>
</section>
<section class="panel">
  <div class="panel-heading"><div><h2>Alunos recentes</h2><p>Últimos alunos adicionados ao sistema.</p></div><a href="alunos.php" class="text-link">Ver todos →</a></div>
  <?php if ($ultimos): ?>
  <div class="table-wrap"><table><thead><tr><th>Nome</th><th>E-mail</th><th>Turma</th></tr></thead><tbody>
  <?php foreach ($ultimos as $aluno): ?><tr><td><?= e($aluno['nome']) ?></td><td><?= e($aluno['email'] ?: '—') ?></td><td><?= e($aluno['turma'] ?: 'Sem turma') ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
  <?php else: ?><div class="empty">Ainda não há alunos cadastrados. Comece adicionando o primeiro aluno.</div><?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>