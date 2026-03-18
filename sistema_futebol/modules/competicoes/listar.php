<?php
// ============================================================
// Competições — Listar
// ============================================================
$tituloPagina = 'Competições';
require_once __DIR__ . '/../../includes/header.php';

$pdo  = Conexao::getConexao();
$stmt = $pdo->query("SELECT * FROM competicoes ORDER BY nome");
$competicoes = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>&#127942; Competições</h1>
    <a href="<?= BASE_URL ?>modules/competicoes/criar.php" class="btn btn-primary">+ Nova Competição</a>
</div>

<?php exibirMensagem(); ?>

<?php if (empty($competicoes)): ?>
    <div class="alert alert-info">Nenhuma competição cadastrada.</div>
<?php else: ?>
<div class="table-wrapper">
    <table class="tabela">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Âmbito</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($competicoes as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><strong><?= limpar($c['nome']) ?></strong></td>
                <td>
                    <?php if ($c['internacional']): ?>
                        <span class="badge badge-green">Internacional</span>
                    <?php else: ?>
                        <span class="badge badge-blue">Nacional</span>
                    <?php endif; ?>
                </td>
                <td class="acoes">
                    <a href="editar.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="excluir.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmarExclusao()">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
