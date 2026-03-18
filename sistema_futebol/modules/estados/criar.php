<?php
// ============================================================
// Estados — Criar
// ============================================================
$tituloPagina = 'Novo Estado';
require_once __DIR__ . '/../../includes/header.php';

$pdo    = Conexao::getConexao();
$paises = $pdo->query("SELECT * FROM pais ORDER BY nome_pais")->fetchAll();
$erros  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome    = trim($_POST['nome_estado'] ?? '');
    $pais_id = (int)($_POST['pais_id'] ?? 0);

    if (empty($nome))    $erros[] = 'O nome do estado é obrigatório.';
    if ($pais_id === 0)  $erros[] = 'Selecione um país.';

    if (empty($erros)) {
        $pdo->prepare("INSERT INTO estado (nome_estado, pais_id) VALUES (:nome, :pais_id)")
            ->execute([':nome' => $nome, ':pais_id' => $pais_id]);
        definirMensagem('success', 'Estado cadastrado com sucesso!');
        redirecionar(BASE_URL . 'modules/estados/listar.php');
    }
}
?>

<div class="page-header">
    <h1>&#128205; Novo Estado</h1>
    <a href="listar.php" class="btn btn-secondary">&#8592; Voltar</a>
</div>

<?php if (!empty($erros)): ?>
    <div class="alert alert-danger">
        <?php foreach ($erros as $e): ?><p><?= limpar($e) ?></p><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="form-card">
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label for="nome_estado">Nome do Estado <span class="obrigatorio">*</span></label>
                <input type="text" id="nome_estado" name="nome_estado" class="form-control" value="<?= limpar($_POST['nome_estado'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="pais_id">País <span class="obrigatorio">*</span></label>
                <select id="pais_id" name="pais_id" class="form-control" required>
                    <option value="">— Selecione —</option>
                    <?php foreach ($paises as $p): ?>
                        <option value="<?= $p['pais_id'] ?>" <?= (($_POST['pais_id'] ?? '') == $p['pais_id']) ? 'selected' : '' ?>>
                            <?= limpar($p['nome_pais']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Salvar Estado</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
