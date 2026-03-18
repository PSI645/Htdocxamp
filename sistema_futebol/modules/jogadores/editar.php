<?php
// ============================================================
// Jogadores — Editar
// ============================================================
$tituloPagina = 'Editar Jogador';
require_once __DIR__ . '/../../includes/header.php';

$pdo = Conexao::getConexao();
$id  = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM jogadores WHERE id = :id");
$stmt->execute([':id' => $id]);
$jogador = $stmt->fetch();

if (!$jogador) {
    definirMensagem('danger', 'Jogador não encontrado.');
    redirecionar(BASE_URL . 'modules/jogadores/listar.php');
}

$posicoes = $pdo->query("SELECT * FROM posicoes ORDER BY nome")->fetchAll();
$cidades  = $pdo->query("
    SELECT c.id, c.nome AS cidade, e.nome_estado, p.nome_pais
    FROM cidades c
    LEFT JOIN estado e ON c.estado_id = e.estado_id
    LEFT JOIN pais p ON e.pais_id = p.pais_id
    ORDER BY p.nome_pais, e.nome_estado, c.nome
")->fetchAll();

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome            = trim($_POST['nome'] ?? '');
    $nome_real       = trim($_POST['nome_real'] ?? '');
    $descricao       = trim($_POST['descricao'] ?? '');
    $posicao_id      = (int)($_POST['posicao_id'] ?? 0);
    $id_cid_nas      = (int)($_POST['id_cid_nas'] ?? 0);
    $data_nascimento = $_POST['data_nascimento'] ?? null;
    $data_falecimento= $_POST['data_falecimento'] ?? null;

    if (empty($nome)) $erros[] = 'O nome do jogador é obrigatório.';

    $foto = $jogador['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $novaFoto = uploadImagem($_FILES['foto']);
        if ($novaFoto) $foto = $novaFoto;
    }

    if (empty($erros)) {
        $stmt = $pdo->prepare("
            UPDATE jogadores SET
                posicao_id = :posicao_id,
                nome = :nome,
                nome_real = :nome_real,
                descricao = :descricao,
                foto = :foto,
                data_nascimento = :data_nascimento,
                data_falecimento = :data_falecimento,
                id_cid_nas = :id_cid_nas
            WHERE id = :id
        ");
        $stmt->execute([
            ':posicao_id'       => $posicao_id ?: null,
            ':nome'             => $nome,
            ':nome_real'        => $nome_real ?: null,
            ':descricao'        => $descricao ?: null,
            ':foto'             => $foto,
            ':data_nascimento'  => $data_nascimento ?: null,
            ':data_falecimento' => $data_falecimento ?: null,
            ':id_cid_nas'       => $id_cid_nas ?: null,
            ':id'               => $id,
        ]);
        definirMensagem('success', 'Jogador atualizado com sucesso!');
        redirecionar(BASE_URL . 'modules/jogadores/listar.php');
    }
    // Atualiza dados para reexibir formulário
    $jogador = array_merge($jogador, $_POST);
}
?>

<div class="page-header">
    <h1>&#128100; Editar Jogador</h1>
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
                <label for="nome">Nome / Apelido <span class="obrigatorio">*</span></label>
                <input type="text" id="nome" name="nome" class="form-control" value="<?= limpar($jogador['nome']) ?>" required>
            </div>
            <div class="form-group">
                <label for="nome_real">Nome Real</label>
                <input type="text" id="nome_real" name="nome_real" class="form-control" value="<?= limpar($jogador['nome_real']) ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="posicao_id">Posição</label>
                <select id="posicao_id" name="posicao_id" class="form-control">
                    <option value="">— Selecione —</option>
                    <?php foreach ($posicoes as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= ($jogador['posicao_id'] == $p['id']) ? 'selected' : '' ?>>
                            <?= limpar($p['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="id_cid_nas">Cidade Natal</label>
                <select id="id_cid_nas" name="id_cid_nas" class="form-control">
                    <option value="">— Selecione —</option>
                    <?php foreach ($cidades as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($jogador['id_cid_nas'] == $c['id']) ? 'selected' : '' ?>>
                            <?= limpar($c['cidade']) ?> — <?= limpar($c['nome_estado']) ?> (<?= limpar($c['nome_pais']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="data_nascimento">Data de Nascimento</label>
                <input type="date" id="data_nascimento" name="data_nascimento" class="form-control" value="<?= $jogador['data_nascimento'] ?>">
            </div>
            <div class="form-group">
                <label for="data_falecimento">Data de Falecimento</label>
                <input type="date" id="data_falecimento" name="data_falecimento" class="form-control" value="<?= $jogador['data_falecimento'] ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" class="form-control" rows="3"><?= limpar($jogador['descricao']) ?></textarea>
        </div>

        <div class="form-group">
            <label>Foto Atual</label><br>
            <?= exibirFoto($jogador['foto'], $jogador['nome'], 'foto-preview') ?>
        </div>

        <div class="form-group">
            <label for="foto">Substituir Foto</label>
            <input type="file" id="foto" name="foto" class="form-control" accept="image/*">
        </div>

        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Atualizar Jogador</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
