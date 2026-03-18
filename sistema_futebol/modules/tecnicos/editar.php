<?php
// ============================================================
// Técnicos — Editar
// ============================================================
$tituloPagina = 'Editar Técnico';
require_once __DIR__ . '/../../includes/header.php';

$pdo = Conexao::getConexao();
$id  = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM tecnicos WHERE id = :id");
$stmt->execute([':id' => $id]);
$tecnico = $stmt->fetch();

if (!$tecnico) {
    definirMensagem('danger', 'Técnico não encontrado.');
    redirecionar(BASE_URL . 'modules/tecnicos/listar.php');
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome            = trim($_POST['nome'] ?? '');
    $descricao       = trim($_POST['descricao'] ?? '');
    $data_nascimento = $_POST['data_nascimento'] ?? null;
    $data_falecimento= $_POST['data_falecimento'] ?? null;

    if (empty($nome)) $erros[] = 'O nome do técnico é obrigatório.';

    $foto = $tecnico['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $novaFoto = uploadImagem($_FILES['foto']);
        if ($novaFoto) $foto = $novaFoto;
    }

    if (empty($erros)) {
        $stmt = $pdo->prepare("
            UPDATE tecnicos SET
                nome = :nome,
                descricao = :descricao,
                foto = :foto,
                data_nascimento = :data_nascimento,
                data_falecimento = :data_falecimento
            WHERE id = :id
        ");
        $stmt->execute([
            ':nome'             => $nome,
            ':descricao'        => $descricao ?: null,
            ':foto'             => $foto,
            ':data_nascimento'  => $data_nascimento ?: null,
            ':data_falecimento' => $data_falecimento ?: null,
            ':id'               => $id,
        ]);
        definirMensagem('success', 'Técnico atualizado com sucesso!');
        redirecionar(BASE_URL . 'modules/tecnicos/listar.php');
    }
    $tecnico = array_merge($tecnico, $_POST);
}
?>

<div class="page-header">
    <h1>&#128203; Editar Técnico</h1>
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
            <input type="text" id="nome" name="nome" class="form-control" value="<?= limpar($tecnico['nome']) ?>" required>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição</label>
            <input type="text" id="descricao" name="descricao" class="form-control" maxlength="100" value="<?= limpar($tecnico['descricao']) ?>">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="data_nascimento">Data de Nascimento</label>
                <input type="date" id="data_nascimento" name="data_nascimento" class="form-control" value="<?= $tecnico['data_nascimento'] ?>">
            </div>
            <div class="form-group">
                <label for="data_falecimento">Data de Falecimento</label>
                <input type="date" id="data_falecimento" name="data_falecimento" class="form-control" value="<?= $tecnico['data_falecimento'] ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Foto Atual</label><br>
            <?= exibirFoto($tecnico['foto'], $tecnico['nome'], 'foto-preview') ?>
        </div>

        <div class="form-group">
            <label for="foto">Substituir Foto</label>
            <input type="file" id="foto" name="foto" class="form-control" accept="image/*">
        </div>

        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Atualizar Técnico</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
