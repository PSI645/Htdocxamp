<?php
// ============================================================
// Página Inicial — Dashboard
// ============================================================
$tituloPagina = 'Painel Principal';
require_once __DIR__ . '/includes/header.php';

$pdo = Conexao::getConexao();

// Contadores para o dashboard
$tabelas = [
    'jogadores'  => ['label' => 'Jogadores',   'icone' => '&#128100;', 'link' => 'modules/jogadores/listar.php'],
    'tecnicos'   => ['label' => 'Técnicos',    'icone' => '&#128203;', 'link' => 'modules/tecnicos/listar.php'],
    'uniformes'  => ['label' => 'Uniformes',   'icone' => '&#128084;', 'link' => 'modules/uniformes/listar.php'],
    'competicoes'=> ['label' => 'Competições', 'icone' => '&#127942;', 'link' => 'modules/competicoes/listar.php'],
    'posicoes'   => ['label' => 'Posições',    'icone' => '&#9971;',   'link' => 'modules/posicoes/listar.php'],
    'pais'       => ['label' => 'Países',      'icone' => '&#127760;', 'link' => 'modules/paises/listar.php'],
    'estado'     => ['label' => 'Estados',     'icone' => '&#128205;', 'link' => 'modules/estados/listar.php'],
    'cidades'    => ['label' => 'Cidades',     'icone' => '&#127961;', 'link' => 'modules/cidades/listar.php'],
];

$contadores = [];
foreach ($tabelas as $tabela => $info) {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM `$tabela`");
        $contadores[$tabela] = $stmt->fetchColumn();
    } catch (PDOException $e) {
        $contadores[$tabela] = 0;
    }
}
?>

<div class="page-header">
    <h1>&#9917; Painel Principal</h1>
    <p class="subtitulo">Bem-vindo ao Sistema de Gestão de Futebol. Selecione um módulo para gerenciar.</p>
</div>

<div class="dashboard-grid">
    <?php foreach ($tabelas as $tabela => $info): ?>
    <a href="<?= BASE_URL . $info['link'] ?>" class="card-dashboard">
        <div class="card-icone"><?= $info['icone'] ?></div>
        <div class="card-info">
            <span class="card-numero"><?= $contadores[$tabela] ?></span>
            <span class="card-label"><?= $info['label'] ?></span>
        </div>
    </a>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
