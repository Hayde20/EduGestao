<?php
require_once __DIR__.'/includes/auth.php'; require_login(); require_once __DIR__.'/includes/conexao.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){redirecionar('alunos.php');} validar_csrf();
$id=(int)($_POST['id']??0);$stmt=$pdo->prepare('DELETE FROM alunos WHERE id=?');$stmt->execute([$id]);mensagem('sucesso',$stmt->rowCount()?'Aluno excluído.':'Aluno não encontrado.');redirecionar('alunos.php');
