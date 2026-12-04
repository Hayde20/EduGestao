<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function e($valor): string {
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}
function redirecionar(string $destino): void {
    header("Location: $destino");
    exit;
}
function mensagem(string $tipo, string $texto): void {
    $_SESSION['flash'] = ['tipo' => $tipo, 'texto' => $texto];
}
function obter_mensagem(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
function validar_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(403);
            exit('Solicitação inválida. Atualize a página e tente novamente.');
        }
    }
}
function campo_obrigatorio(string $campo, string $rotulo): string {
    $valor = trim($_POST[$campo] ?? '');
    if ($valor === '') throw new RuntimeException("O campo $rotulo é obrigatório.");
    return $valor;
}
