<?php
// ============================================================
// Técnicos — Criar
// ============================================================
$tituloPagina = 'Novo Técnico';
require_once __DIR__ . '/../../includes/header.php';

$pdo   = Conexao::getConexao();
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome            = trim($_POST['nome'] ?? '');
    $descricao       = trim($_POST['descricao'] ?? '');
    $data_nascimento = $_POST['data_nascimento'] ?? null;
    $data_falecimento= $_POST['data_falecimento'] ?? null;

    if (empty($nome)) $erros[] = 'O nome do técnico é obrigatório.';

    $foto = null;
    if (!empty($_FILES['foto']['name'])) {
        $foto = uploadImagem($_FILES['foto']);
    }

    if (empty($erros)) {
        $stmt = $pdo->prepare("
            INSERT INTO tecnicos (nome, descricao, foto, data_nascimento, data_falecimento)
            VALUES (:nome, :descricao, :foto, :data_nascimento, :data_falecimento)
        ");
        $stmt->execute([
            ':nome'             => $nome,
            ':descricao'        => $descricao ?: null,
            ':foto'             => $foto,
            ':data_nascimento'  => $data_nascimento ?: null,
            ':data_falecimento' => $data_falecimento ?: null,
        ]);
        definirMensagem('success', 'Técnico cadastrado com sucesso!');
        redirecionar(BASE_URL . 'modules/tecnicos/listar.php');
    }
}
?>

<div class="page-header">
    <h1>&#128203; Novo Técnico</h1>
    <a href="listar.php" class="btn btn-secondary">&#8592; Voltar</a>
</div>

<?php if (!empty($erros)): ?>
    <div class="alert alert-danger">
        <?php foreach ($erros as $e): ?><p><?= limpar($e) ?></p><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="form-card">
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nome">Nome <span class="obrigatorio">*</span></label>
            <input type="text" id="nome" name="nome" class="form-control" value="<?= limpar($_POST['nome'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição</label>
            <input type="text" id="descricao" name="descricao" class="form-control" maxlength="100" value="<?= limpar($_POST['descricao'] ?? '') ?>">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="data_nascimento">Data de Nascimento</label>
                <input type="date" id="data_nascimento" name="data_nascimento" class="form-control" value="<?= $_POST['data_nascimento'] ?? '' ?>">
            </div>
            <div class="form-group">
                <label for="data_falecimento">Data de Falecimento</label>
                <input type="date" id="data_falecimento" name="data_falecimento" class="form-control" value="<?= $_POST['data_falecimento'] ?? '' ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="foto">Foto</label>
            <input type="file" id="foto" name="foto" class="form-control" accept="image/*">
        </div>

        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Salvar Técnico</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
