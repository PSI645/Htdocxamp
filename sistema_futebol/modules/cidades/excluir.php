<?php
require_once __DIR__ . '/../../includes/header.php';
$pdo = Conexao::getConexao();
$id  = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    try {
        $pdo->prepare("DELETE FROM cidades WHERE id = :id")->execute([':id' => $id]);
        definirMensagem('success', 'Cidade excluída com sucesso!');
    } catch (PDOException $e) {
        definirMensagem('danger', 'Não é possível excluir: existem jogadores nascidos nesta cidade.');
    }
} else {
    definirMensagem('danger', 'ID inválido.');
}
redirecionar(BASE_URL . 'modules/cidades/listar.php');
