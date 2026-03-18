<?php
// ============================================================
// Uniformes — Editar
// ============================================================
$tituloPagina = 'Editar Uniforme';
require_once __DIR__ . '/../../includes/header.php';

$pdo = Conexao::getConexao();
$id  = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM uniformes WHERE id = :id");
$stmt->execute([':id' => $id]);
$uniforme = $stmt->fetch();

if (!$uniforme) {
    definirMensagem('danger', 'Uniforme não encontrado.');
    redirecionar(BASE_URL . 'modules/uniformes/listar.php');
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $tipo = $_POST['tipo'] ?? '';

    if (empty($nome)) $erros[] = 'O nome do uniforme é obrigatório.';
    if (!in_array($tipo, ['camisa', 'calção', 'meião'])) $erros[] = 'Tipo inválido.';

    $foto = $uniforme['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $novaFoto = uploadImagem($_FILES['foto']);
        if ($novaFoto) $foto = $novaFoto;
    }

    if (empty($erros)) {
        $stmt = $pdo->prepare("UPDATE uniformes SET tipo = :tipo, nome = :nome, foto = :foto WHERE id = :id");
        $stmt->execute([':tipo' => $tipo, ':nome' => $nome, ':foto' => $foto, ':id' => $id]);
        definirMensagem('success', 'Uniforme atualizado com sucesso!');
        redirecionar(BASE_URL . 'modules/uniformes/listar.php');
    }
    $uniforme = array_merge($uniforme, $_POST);
}
?>

<div class="page-header">
    <h1>&#128084; Editar Uniforme</h1>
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
                <input type="text" id="nome" name="nome" class="form-control" value="<?= limpar($uniforme['nome']) ?>" required>
            </div>
            <div class="form-group">
                <label for="tipo">Tipo <span class="obrigatorio">*</span></label>
                <select id="tipo" name="tipo" class="form-control" required>
                    <option value="">— Selecione —</option>
                    <option value="camisa"  <?= ($uniforme['tipo'] === 'camisa')  ? 'selected' : '' ?>>Camisa</option>
                    <option value="calção"  <?= ($uniforme['tipo'] === 'calção')  ? 'selected' : '' ?>>Calção</option>
                    <option value="meião"   <?= ($uniforme['tipo'] === 'meião')   ? 'selected' : '' ?>>Meião</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Foto Atual</label><br>
            <?= exibirFoto($uniforme['foto'], $uniforme['nome'], 'foto-preview') ?>
        </div>

        <div class="form-group">
            <label for="foto">Substituir Foto</label>
            <input type="file" id="foto" name="foto" class="form-control" accept="image/*">
        </div>

        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Atualizar Uniforme</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
