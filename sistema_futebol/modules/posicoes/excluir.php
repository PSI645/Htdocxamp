<?php
require_once __DIR__ . '/../../includes/header.php';
$pdo = Conexao::getConexao();
$id  = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    try {
        $pdo->prepare("DELETE FROM posicoes WHERE id = :id")->execute([':id' => $id]);
        definirMensagem('success', 'Posição excluída com sucesso!');
    } catch (PDOException $e) {
        definirMensagem('danger', 'Não é possível excluir: existem jogadores vinculados a esta posição.');
    }
} else {
    definirMensagem('danger', 'ID inválido.');
}
redirecionar(BASE_URL . 'modules/posicoes/listar.php');
