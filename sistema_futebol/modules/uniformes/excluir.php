<?php
require_once __DIR__ . '/../../includes/header.php';
$pdo = Conexao::getConexao();
$id  = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    try {
        $pdo->prepare("DELETE FROM uniformes WHERE id = :id")->execute([':id' => $id]);
        definirMensagem('success', 'Uniforme excluído com sucesso!');
    } catch (PDOException $e) {
        definirMensagem('danger', 'Erro ao excluir: ' . $e->getMessage());
    }
} else {
    definirMensagem('danger', 'ID inválido.');
}
redirecionar(BASE_URL . 'modules/uniformes/listar.php');
