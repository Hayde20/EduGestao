<?php
require_once __DIR__.'/includes/auth.php';require_login();require_once __DIR__.'/includes/conexao.php';if($_SERVER['REQUEST_METHOD']!=='POST')redirecionar('turmas.php');validar_csrf();$s=$pdo->prepare('DELETE FROM turmas WHERE id=?');$s->execute([(int)($_POST['id']??0)]);mensagem('sucesso','Operação de exclusão concluída.');redirecionar('turmas.php');
