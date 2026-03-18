<?php
// ============================================================
// Países — Listar
// ============================================================
$tituloPagina = 'Países';
require_once __DIR__ . '/../../includes/header.php';

$pdo  = Conexao::getConexao();
$stmt = $pdo->query("
    SELECT p.*, COUNT(e.estado_id) AS total_estados
    FROM pais p
    LEFT JOIN estado e ON e.pais_id = p.pais_id
    GROUP BY p.pais_id
    ORDER BY p.nome_pais
");
$paises = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>&#127760; Países</h1>
    <a href="<?= BASE_URL ?>modules/paises/criar.php" class="btn btn-primary">+ Novo País</a>
</div>

<?php exibirMensagem(); ?>

<?php if (empty($paises)): ?>
    <div class="alert alert-info">Nenhum país cadastrado.</div>
<?php else: ?>
<div class="table-wrapper">
    <table class="tabela">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome do País</th>
                <th>Estados</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($paises as $p): ?>
            <tr>
                <td><?= $p['pais_id'] ?></td>
                <td><strong><?= limpar($p['nome_pais']) ?></strong></td>
                <td><span class="badge badge-blue"><?= $p['total_estados'] ?></span></td>
                <td class="acoes">
                    <a href="editar.php?id=<?= $p['pais_id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="excluir.php?id=<?= $p['pais_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmarExclusao()">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
