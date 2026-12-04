<?php
require_once __DIR__ . '/includes/auth.php'; require_login();
require_once __DIR__ . '/includes/conexao.php';
$page_title='Alunos';
$busca=trim($_GET['busca']??'');
$sql="SELECT a.*, t.nome AS turma FROM alunos a LEFT JOIN turmas t ON t.id=a.turma_id";
$params=[];
if($busca!==''){ $sql.=" WHERE a.nome LIKE ? OR a.email LIKE ?"; $params=["%$busca%","%$busca%"]; }
$sql.=" ORDER BY a.nome";
$stmt=$pdo->prepare($sql); $stmt->execute($params); $alunos=$stmt->fetchAll();
require_once __DIR__.'/includes/header.php';
?>
<section class="page-heading"><div><span class="eyebrow">GESTÃO ACADÊMICA</span><h1>Alunos</h1><p>Cadastre e gerencie os estudantes.</p></div><a class="btn btn-primary" href="aluno_novo.php">＋ Novo aluno</a></section>
<section class="panel"><form class="search-form" method="GET"><input type="search" name="busca" value="<?= e($busca) ?>" placeholder="Pesquisar por nome ou e-mail"><button class="btn btn-secondary">Pesquisar</button><?php if($busca!==''): ?><a class="text-link" href="alunos.php">Limpar</a><?php endif; ?></form>
<?php if($alunos): ?><div class="table-wrap"><table><thead><tr><th>Nome</th><th>E-mail</th><th>Turma</th><th>Ações</th></tr></thead><tbody>
<?php foreach($alunos as $a): ?><tr><td><strong><?= e($a['nome']) ?></strong></td><td><?= e($a['email']?:'—') ?></td><td><?= e($a['turma']?:'Sem turma') ?></td><td class="actions"><a href="aluno_editar.php?id=<?= (int)$a['id'] ?>">Editar</a><form method="POST" action="aluno_excluir.php" class="inline-form" data-confirm="Tem certeza que deseja excluir este aluno? As notas dele também serão excluídas."><input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']??'') ?>"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><button class="danger-link">Excluir</button></form></td></tr><?php endforeach; ?>
</tbody></table></div><?php else: ?><div class="empty">Nenhum aluno encontrado.</div><?php endif; ?></section>
<?php require_once __DIR__.'/includes/footer.php'; ?>