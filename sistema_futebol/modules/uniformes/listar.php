<?php
// ============================================================
// Uniformes — Listar
// ============================================================
$tituloPagina = 'Uniformes';
require_once __DIR__ . '/../../includes/header.php';

$pdo  = Conexao::getConexao();
$stmt = $pdo->query("SELECT * FROM uniformes ORDER BY tipo, nome");
$uniformes = $stmt->fetchAll();

$tipoLabels = ['camisa' => 'Camisa', 'calção' => 'Calção', 'meião' => 'Meião'];
$tipoBadge  = ['camisa' => 'badge-green', 'calção' => 'badge-blue', 'meião' => 'badge-orange'];
?>

<div class="page-header">
    <h1>&#128084; Uniformes</h1>
    <a href="<?= BASE_URL ?>modules/uniformes/criar.php" class="btn btn-primary">+ Novo Uniforme</a>
</div>

<?php exibirMensagem(); ?>

<?php if (empty($uniformes)): ?>
    <div class="alert alert-info">Nenhum uniforme cadastrado.</div>
<?php else: ?>
<div class="table-wrapper">
    <table class="tabela">
        <thead>
            <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nome</th>
                <th>Tipo</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($uniformes as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= exibirFoto($u['foto'], $u['nome']) ?></td>
                <td><strong><?= limpar($u['nome']) ?></strong></td>
                <td>
                    <span class="badge <?= $tipoBadge[$u['tipo']] ?? 'badge-blue' ?>">
                        <?= limpar($u['tipo']) ?>
                    </span>
                </td>
                <td class="acoes">
                    <a href="editar.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="excluir.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmarExclusao()">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
