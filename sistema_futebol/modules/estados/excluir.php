<?php
require_once __DIR__ . '/../../includes/header.php';
$pdo = Conexao::getConexao();
$id  = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    try {
        $pdo->prepare("DELETE FROM estado WHERE estado_id = :id")->execute([':id' => $id]);
        definirMensagem('success', 'Estado excluído com sucesso!');
    } catch (PDOException $e) {
        definirMensagem('danger', 'Não é possível excluir: existem cidades vinculadas a este estado.');
    }
} else {
    definirMensagem('danger', 'ID inválido.');
}
redirecionar(BASE_URL . 'modules/estados/listar.php');
