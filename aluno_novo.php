<?php
require_once __DIR__.'/includes/auth.php'; require_login(); require_once __DIR__.'/includes/conexao.php';
$page_title='Novo aluno'; $erro='';
$turmas=$pdo->query('SELECT id,nome,ano FROM turmas ORDER BY ano DESC,nome')->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){ validar_csrf(); try{
$nome=campo_obrigatorio('nome','Nome'); $email=trim($_POST['email']??''); $nascimento=$_POST['nascimento']?:null; $turma=$_POST['turma_id']!==''?(int)$_POST['turma_id']:null;
if($email!==''&&!filter_var($email,FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Informe um e-mail válido.');
$stmt=$pdo->prepare('INSERT INTO alunos(nome,email,nascimento,turma_id) VALUES(?,?,?,?)'); $stmt->execute([$nome,$email?:null,$nascimento,$turma]);
mensagem('sucesso','Aluno cadastrado com sucesso!'); redirecionar('alunos.php');
}catch(Throwable $e){$erro=$e instanceof RuntimeException?$e->getMessage():'Não foi possível cadastrar o aluno.';}}
require_once __DIR__.'/includes/header.php'; ?>
<section class="page-heading"><div><span class="eyebrow">CADASTRO</span><h1>Novo aluno</h1><p>Preencha as informações do estudante.</p></div><a class="btn btn-secondary" href="alunos.php">← Voltar</a></section>
<section class="panel form-panel"><?php if($erro): ?><div class="alert erro"><?= e($erro) ?></div><?php endif; ?><form method="POST" class="form-grid" data-validate><input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>"><label class="span-2">Nome completo *<input name="nome" required maxlength="150" value="<?= e($_POST['nome']??'') ?>"></label><label>E-mail<input type="email" name="email" value="<?= e($_POST['email']??'') ?>"></label><label>Data de nascimento<input type="date" name="nascimento" value="<?= e($_POST['nascimento']??'') ?>"></label><label class="span-2">Turma<select name="turma_id"><option value="">Sem turma</option><?php foreach($turmas as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['nome'].' - '.$t['ano']) ?></option><?php endforeach; ?></select></label><div class="form-actions span-2"><button class="btn btn-primary">Salvar aluno</button><a class="btn btn-secondary" href="alunos.php">Cancelar</a></div></form></section>
<?php require_once __DIR__.'/includes/footer.php'; ?>