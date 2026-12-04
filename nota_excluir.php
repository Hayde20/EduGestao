<?php
require_once __DIR__.'/includes/auth.php';require_login();require_once __DIR__.'/includes/conexao.php';if($_SERVER['REQUEST_METHOD']!=='POST')redirecionar('notas.php');validar_csrf();$s=$pdo->prepare('DELETE FROM notas WHERE id=?');$s->execute([(int)($_POST['id']??0)]);mensagem('sucesso','Nota excluída.');redirecionar('notas.php');
