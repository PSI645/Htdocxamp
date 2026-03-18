<?php
// ============================================================
// Posições — Criar
// ============================================================
$tituloPagina = 'Nova Posição';
require_once __DIR__ . '/../../includes/header.php';

$pdo   = Conexao::getConexao();
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    if (empty($nome)) $erros[] = 'O nome da posição é obrigatório.';

    if (empty($erros)) {
        $pdo->prepare("INSERT INTO posicoes (nome) VALUES (:nome)")->execute([':nome' => $nome]);
        definirMensagem('success', 'Posição cadastrada com sucesso!');
        redirecionar(BASE_URL . 'modules/posicoes/listar.php');
    }
}
?>

<div class="page-header">
    <h1>&#9971; Nova Posição</h1>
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
            <input type="text" id="nome" name="nome" class="form-control" value="<?= limpar($_POST['nome'] ?? '') ?>" required>
        </div>
        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Salvar Posição</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
