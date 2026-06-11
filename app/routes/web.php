<?php

require_once __DIR__ . '../../../config/app.php';

$uri    = strtok($_SERVER['REQUEST_URI'], '?'); // remove query string
$metodo = $_SERVER['REQUEST_METHOD'];

// ─── Rotas públicas ───────────────────────────────────────────────────────────

if ($uri === '/' || $uri === '/login') {
    if ($metodo === 'POST') {
        (new AcessoController())->processarLogin();
    } else {
        (new AcessoController())->exibirLogin();
    }

} elseif ($uri === '/cadastro') {
    if ($metodo === 'POST') {
        (new AcessoController())->processarCadastro();
    } else {
        (new AcessoController())->exibirCadastro();
    }

} elseif ($uri === '/logout') {
    (new AcessoController())->logout();

// ─── Rotas protegidas ────────────────────────────────────────────────────────

} elseif ($uri === '/painel') {
    AuthMiddleware::autenticado();
    require_once __DIR__ . '../../views/painel.php';

// ─── 404 ─────────────────────────────────────────────────────────────────────

} else {
    http_response_code(404);
    echo '<h1>404 — Página não encontrada</h1>';
}