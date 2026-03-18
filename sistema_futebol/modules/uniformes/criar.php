<?php
// ============================================================
// Uniformes — Criar
// ============================================================
$tituloPagina = 'Novo Uniforme';
require_once __DIR__ . '/../../includes/header.php';

$pdo   = Conexao::getConexao();
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $tipo = $_POST['tipo'] ?? '';

    if (empty($nome)) $erros[] = 'O nome do uniforme é obrigatório.';
    if (!in_array($tipo, ['camisa', 'calção', 'meião'])) $erros[] = 'Tipo inválido.';

    $foto = null;
    if (!empty($_FILES['foto']['name'])) {
        $foto = uploadImagem($_FILES['foto']);
    }

    if (empty($erros)) {
        $stmt = $pdo->prepare("INSERT INTO uniformes (tipo, nome, foto) VALUES (:tipo, :nome, :foto)");
        $stmt->execute([':tipo' => $tipo, ':nome' => $nome, ':foto' => $foto]);
        definirMensagem('success', 'Uniforme cadastrado com sucesso!');
        redirecionar(BASE_URL . 'modules/uniformes/listar.php');
    }
}
?>

<div class="page-header">
    <h1>&#128084; Novo Uniforme</h1>
    <a href="listar.php" class="btn btn-secondary">&#8592; Voltar</a>
</div>

<?php if (!empty($erros)): ?>
    <div class="alert alert-danger">
        <?php foreach ($erros as $e): ?><p><?= limpar($e) ?></p><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="form-card">
    <form method="POST" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group">
                <label for="nome">Nome <span class="obrigatorio">*</span></label>
                <input type="text" id="nome" name="nome" class="form-control" value="<?= limpar($_POST['nome'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="tipo">Tipo <span class="obrigatorio">*</span></label>
                <select id="tipo" name="tipo" class="form-control" required>
                    <option value="">— Selecione —</option>
                    <option value="camisa"  <?= (($_POST['tipo'] ?? '') === 'camisa')  ? 'selected' : '' ?>>Camisa</option>
                    <option value="calção"  <?= (($_POST['tipo'] ?? '') === 'calção')  ? 'selected' : '' ?>>Calção</option>
                    <option value="meião"   <?= (($_POST['tipo'] ?? '') === 'meião')   ? 'selected' : '' ?>>Meião</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="foto">Foto</label>
            <input type="file" id="foto" name="foto" class="form-control" accept="image/*">
        </div>

        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Salvar Uniforme</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
