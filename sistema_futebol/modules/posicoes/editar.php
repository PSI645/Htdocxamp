<?php
// ============================================================
// Posições — Editar
// ============================================================
$tituloPagina = 'Editar Posição';
require_once __DIR__ . '/../../includes/header.php';

$pdo = Conexao::getConexao();
$id  = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM posicoes WHERE id = :id");
$stmt->execute([':id' => $id]);
$posicao = $stmt->fetch();

if (!$posicao) {
    definirMensagem('danger', 'Posição não encontrada.');
    redirecionar(BASE_URL . 'modules/posicoes/listar.php');
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    if (empty($nome)) $erros[] = 'O nome da posição é obrigatório.';

    if (empty($erros)) {
        $pdo->prepare("UPDATE posicoes SET nome = :nome WHERE id = :id")->execute([':nome' => $nome, ':id' => $id]);
        definirMensagem('success', 'Posição atualizada com sucesso!');
        redirecionar(BASE_URL . 'modules/posicoes/listar.php');
    }
    $posicao['nome'] = $nome;
}
?>

<div class="page-header">
    <h1>&#9971; Editar Posição</h1>
    <a href="listar.php" class="btn btn-secondary">&#8592; Voltar</a>
</div>

<?php if (!empty($erros)): ?>
    <div class="alert alert-danger">
        <?php foreach ($erros as $e): ?><p><?= limpar($e) ?></p><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="form-card">
    <form method="POST">
        <div class="form-group">
            <label for="nome">Nome da Posição <span class="obrigatorio">*</span></label>
            <input type="text" id="nome" name="nome" class="form-control" value="<?= limpar($posicao['nome']) ?>" required>
        </div>
        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Atualizar Posição</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
