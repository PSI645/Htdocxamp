<?php
// ============================================================
// Técnicos — Listar
// ============================================================
$tituloPagina = 'Técnicos';
require_once __DIR__ . '/../../includes/header.php';

$pdo  = Conexao::getConexao();
$stmt = $pdo->query("SELECT * FROM tecnicos ORDER BY nome");
$tecnicos = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>&#128203; Técnicos</h1>
    <a href="<?= BASE_URL ?>modules/tecnicos/criar.php" class="btn btn-primary">+ Novo Técnico</a>
</div>

<?php exibirMensagem(); ?>

<?php if (empty($tecnicos)): ?>
    <div class="alert alert-info">Nenhum técnico cadastrado.</div>
<?php else: ?>
<div class="table-wrapper">
    <table class="tabela">
        <thead>
            <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Nascimento</th>
                <th>Falecimento</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tecnicos as $t): ?>
            <tr>
                <td><?= $t['id'] ?></td>
                <td><?= exibirFoto($t['foto'], $t['nome']) ?></td>
                <td><strong><?= limpar($t['nome']) ?></strong></td>
                <td><?= limpar($t['descricao']) ?></td>
                <td><?= formatarData($t['data_nascimento']) ?></td>
                <td><?= formatarData($t['data_falecimento']) ?></td>
                <td class="acoes">
                    <a href="editar.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="excluir.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmarExclusao()">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
