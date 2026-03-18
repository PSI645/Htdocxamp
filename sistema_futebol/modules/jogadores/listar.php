<?php
// ============================================================
// Jogadores — Listar
// ============================================================
$tituloPagina = 'Jogadores';
require_once __DIR__ . '/../../includes/header.php';

$pdo  = Conexao::getConexao();
$stmt = $pdo->query("
    SELECT j.*, p.nome AS posicao, c.nome AS cidade
    FROM jogadores j
    LEFT JOIN posicoes p ON j.posicao_id = p.id
    LEFT JOIN cidades c ON j.id_cid_nas = c.id
    ORDER BY j.nome
");
$jogadores = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>&#128100; Jogadores</h1>
    <a href="<?= BASE_URL ?>modules/jogadores/criar.php" class="btn btn-primary">+ Novo Jogador</a>
</div>

<?php exibirMensagem(); ?>

<?php if (empty($jogadores)): ?>
    <div class="alert alert-info">Nenhum jogador cadastrado.</div>
<?php else: ?>
<div class="table-wrapper">
    <table class="tabela">
        <thead>
            <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nome</th>
                <th>Nome Real</th>
                <th>Posição</th>
                <th>Cidade Natal</th>
                <th>Nascimento</th>
                <th>Falecimento</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($jogadores as $j): ?>
            <tr>
                <td><?= $j['id'] ?></td>
                <td><?= exibirFoto($j['foto'], $j['nome']) ?></td>
                <td><strong><?= limpar($j['nome']) ?></strong></td>
                <td><?= limpar($j['nome_real']) ?></td>
                <td><span class="badge badge-blue"><?= limpar($j['posicao']) ?></span></td>
                <td><?= limpar($j['cidade']) ?></td>
                <td><?= formatarData($j['data_nascimento']) ?></td>
                <td><?= formatarData($j['data_falecimento']) ?></td>
                <td class="acoes">
                    <a href="editar.php?id=<?= $j['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="excluir.php?id=<?= $j['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmarExclusao()">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
