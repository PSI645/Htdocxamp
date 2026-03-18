<?php
// ============================================================
// Cidades — Listar
// ============================================================
$tituloPagina = 'Cidades';
require_once __DIR__ . '/../../includes/header.php';

$pdo  = Conexao::getConexao();
$stmt = $pdo->query("
    SELECT c.*, e.nome_estado, p.nome_pais
    FROM cidades c
    LEFT JOIN estado e ON c.estado_id = e.estado_id
    LEFT JOIN pais p ON e.pais_id = p.pais_id
    ORDER BY p.nome_pais, e.nome_estado, c.nome
");
$cidades = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>&#127961; Cidades</h1>
    <a href="<?= BASE_URL ?>modules/cidades/criar.php" class="btn btn-primary">+ Nova Cidade</a>
</div>

<?php exibirMensagem(); ?>

<?php if (empty($cidades)): ?>
    <div class="alert alert-info">Nenhuma cidade cadastrada.</div>
<?php else: ?>
<div class="table-wrapper">
    <table class="tabela">
        <thead>
            <tr>
                <th>#</th>
                <th>Cidade</th>
                <th>Estado</th>
                <th>País</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cidades as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><strong><?= limpar($c['nome']) ?></strong></td>
                <td><?= limpar($c['nome_estado']) ?></td>
                <td><?= limpar($c['nome_pais']) ?></td>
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
