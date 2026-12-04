<?php
require_once __DIR__ . '/funcoes.php';
function require_login(): void {
    if (empty($_SESSION['usuario_id'])) {
        mensagem('erro', 'Faça login para acessar o sistema.');
        redirecionar('login.php');
    }
}
