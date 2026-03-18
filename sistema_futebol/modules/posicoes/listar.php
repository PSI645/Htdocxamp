<?php
// ============================================================
// Posições — Listar
// ============================================================
$tituloPagina = 'Posições';
require_once __DIR__ . '/../../includes/header.php';

$pdo  = Conexao::getConexao();
$stmt = $pdo->query("SELECT p.*, COUNT(j.id) AS total_jogadores FROM posicoes p LEFT JOIN jogadores j ON j.posicao_id = p.id GROUP BY p.id ORDER BY p.nome");
$posicoes = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>&#9971; Posições</h1>
    <a href="<?= BASE_URL ?>modules/posicoes/criar.php" class="btn btn-primary">+ Nova Posição</a>
</div>

<?php exibirMensagem(); ?>

<?php if (empty($posicoes)): ?>
    <div class="alert alert-info">Nenhuma posição cadastrada.</div>
<?php else: ?>
<div class="table-wrapper">
    <table class="tabela">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Jogadores</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($posicoes as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><strong><?= limpar($p['nome']) ?></strong></td>
                <td><span class="badge badge-blue"><?= $p['total_jogadores'] ?></span></td>
                <td class="acoes">
                    <a href="editar.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="excluir.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmarExclusao()">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
