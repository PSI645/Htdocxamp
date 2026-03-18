<?php
// ============================================================
// Cidades — Criar
// ============================================================
$tituloPagina = 'Nova Cidade';
require_once __DIR__ . '/../../includes/header.php';

$pdo    = Conexao::getConexao();
$estados = $pdo->query("
    SELECT e.estado_id, e.nome_estado, p.nome_pais
    FROM estado e
    LEFT JOIN pais p ON e.pais_id = p.pais_id
    ORDER BY p.nome_pais, e.nome_estado
")->fetchAll();
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome      = trim($_POST['nome'] ?? '');
    $estado_id = (int)($_POST['estado_id'] ?? 0);

    if (empty($nome))     $erros[] = 'O nome da cidade é obrigatório.';
    if ($estado_id === 0) $erros[] = 'Selecione um estado.';

    if (empty($erros)) {
        $pdo->prepare("INSERT INTO cidades (estado_id, nome) VALUES (:estado_id, :nome)")
            ->execute([':estado_id' => $estado_id, ':nome' => $nome]);
        definirMensagem('success', 'Cidade cadastrada com sucesso!');
        redirecionar(BASE_URL . 'modules/cidades/listar.php');
    }
}
?>

<div class="page-header">
    <h1>&#127961; Nova Cidade</h1>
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
                <label for="nome">Nome da Cidade <span class="obrigatorio">*</span></label>
                <input type="text" id="nome" name="nome" class="form-control" value="<?= limpar($_POST['nome'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="estado_id">Estado <span class="obrigatorio">*</span></label>
                <select id="estado_id" name="estado_id" class="form-control" required>
                    <option value="">— Selecione —</option>
                    <?php foreach ($estados as $e): ?>
                        <option value="<?= $e['estado_id'] ?>" <?= (($_POST['estado_id'] ?? '') == $e['estado_id']) ? 'selected' : '' ?>>
                            <?= limpar($e['nome_estado']) ?> (<?= limpar($e['nome_pais']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Salvar Cidade</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
