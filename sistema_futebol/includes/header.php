<?php
// ============================================================
// Header padrão do sistema
// ============================================================
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../includes/funcoes.php';
$paginaAtual = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($tituloPagina) ? limpar($tituloPagina) . ' — ' : '' ?><?= SITE_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/responsive.css">
</head>
<body>

<!-- Barra de Topo -->
<header class="topo">
    <div class="topo-inner">
        <div class="topo-logo">
            <span class="icone-bola">&#9917;</span>
            <span class="topo-nome"><?= SITE_NAME ?></span>
        </div>
        <nav class="topo-nav">
            <a href="<?= BASE_URL ?>index.php" class="<?= ($paginaAtual === 'sistema_futebol') ? 'ativo' : '' ?>">Início</a>
            <a href="<?= BASE_URL ?>modules/jogadores/listar.php" class="<?= ($paginaAtual === 'jogadores') ? 'ativo' : '' ?>">Jogadores</a>
            <a href="<?= BASE_URL ?>modules/tecnicos/listar.php" class="<?= ($paginaAtual === 'tecnicos') ? 'ativo' : '' ?>">Técnicos</a>
            <a href="<?= BASE_URL ?>modules/uniformes/listar.php" class="<?= ($paginaAtual === 'uniformes') ? 'ativo' : '' ?>">Uniformes</a>
            <a href="<?= BASE_URL ?>modules/competicoes/listar.php" class="<?= ($paginaAtual === 'competicoes') ? 'ativo' : '' ?>">Competições</a>
            <a href="<?= BASE_URL ?>modules/posicoes/listar.php" class="<?= ($paginaAtual === 'posicoes') ? 'ativo' : '' ?>">Posições</a>
            <a href="<?= BASE_URL ?>modules/paises/listar.php" class="<?= ($paginaAtual === 'paises') ? 'ativo' : '' ?>">Países</a>
            <a href="<?= BASE_URL ?>modules/estados/listar.php" class="<?= ($paginaAtual === 'estados') ? 'ativo' : '' ?>">Estados</a>
            <a href="<?= BASE_URL ?>modules/cidades/listar.php" class="<?= ($paginaAtual === 'cidades') ? 'ativo' : '' ?>">Cidades</a>
        </nav>
    </div>
</header>

<!-- Conteúdo Principal -->
<main class="conteudo">
    <div class="container">
