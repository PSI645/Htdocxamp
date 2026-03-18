<?php
// ============================================================
// Competições — Editar
// ============================================================
$tituloPagina = 'Editar Competição';
require_once __DIR__ . '/../../includes/header.php';

$pdo = Conexao::getConexao();
$id  = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM competicoes WHERE id = :id");
$stmt->execute([':id' => $id]);
$comp = $stmt->fetch();

if (!$comp) {
    definirMensagem('danger', 'Competição não encontrada.');
    redirecionar(BASE_URL . 'modules/competicoes/listar.php');
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome          = trim($_POST['nome'] ?? '');
    $internacional = isset($_POST['internacional']) ? 1 : 0;

    if (empty($nome)) $erros[] = 'O nome da competição é obrigatório.';

    if (empty($erros)) {
        $stmt = $pdo->prepare("UPDATE competicoes SET nome = :nome, internacional = :internacional WHERE id = :id");
        $stmt->execute([':nome' => $nome, ':internacional' => $internacional, ':id' => $id]);
        definirMensagem('success', 'Competição atualizada com sucesso!');
        redirecionar(BASE_URL . 'modules/competicoes/listar.php');
    }
    $comp = array_merge($comp, $_POST);
    $comp['internacional'] = $internacional;
}
?>

<div class="page-header">
    <h1>&#127942; Editar Competição</h1>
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
            <label for="nome">Nome <span class="obrigatorio">*</span></label>
            <input type="text" id="nome" name="nome" class="form-control" value="<?= limpar($comp['nome']) ?>" required>
        </div>

        <div class="form-group form-check">
            <input type="checkbox" id="internacional" name="internacional" class="form-check-input" value="1"
                <?= $comp['internacional'] ? 'checked' : '' ?>>
            <label for="internacional" class="form-check-label">Competição Internacional</label>
        </div>

        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Atualizar Competição</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
