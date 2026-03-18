<?php
// ============================================================
// Estados — Listar
// ============================================================
$tituloPagina = 'Estados';
require_once __DIR__ . '/../../includes/header.php';

$pdo  = Conexao::getConexao();
$stmt = $pdo->query("
    SELECT e.*, p.nome_pais, COUNT(c.id) AS total_cidades
    FROM estado e
    LEFT JOIN pais p ON e.pais_id = p.pais_id
    LEFT JOIN cidades c ON c.estado_id = e.estado_id
    GROUP BY e.estado_id
    ORDER BY p.nome_pais, e.nome_estado
");
$estados = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>&#128205; Estados</h1>
    <a href="<?= BASE_URL ?>modules/estados/criar.php" class="btn btn-primary">+ Novo Estado</a>
</div>

<?php exibirMensagem(); ?>

<?php if (empty($estados)): ?>
    <div class="alert alert-info">Nenhum estado cadastrado.</div>
<?php else: ?>
<div class="table-wrapper">
    <table class="tabela">
        <thead>
            <tr>
                <th>#</th>
                <th>Estado</th>
                <th>País</th>
                <th>Cidades</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($estados as $e): ?>
            <tr>
                <td><?= $e['estado_id'] ?></td>
                <td><strong><?= limpar($e['nome_estado']) ?></strong></td>
                <td><?= limpar($e['nome_pais']) ?></td>
                <td><span class="badge badge-blue"><?= $e['total_cidades'] ?></span></td>
                <td class="acoes">
                    <a href="editar.php?id=<?= $e['estado_id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="excluir.php?id=<?= $e['estado_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmarExclusao()">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
