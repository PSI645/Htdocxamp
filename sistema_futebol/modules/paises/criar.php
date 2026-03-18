<?php
// ============================================================
// Países — Criar
// ============================================================
$tituloPagina = 'Novo País';
require_once __DIR__ . '/../../includes/header.php';

$pdo   = Conexao::getConexao();
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome_pais'] ?? '');
    if (empty($nome)) $erros[] = 'O nome do país é obrigatório.';

    if (empty($erros)) {
        $pdo->prepare("INSERT INTO pais (nome_pais) VALUES (:nome)")->execute([':nome' => $nome]);
        definirMensagem('success', 'País cadastrado com sucesso!');
        redirecionar(BASE_URL . 'modules/paises/listar.php');
    }
}
?>

<div class="page-header">
    <h1>&#127760; Novo País</h1>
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
            <label for="nome_pais">Nome do País <span class="obrigatorio">*</span></label>
            <input type="text" id="nome_pais" name="nome_pais" class="form-control" value="<?= limpar($_POST['nome_pais'] ?? '') ?>" required>
        </div>
        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Salvar País</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
