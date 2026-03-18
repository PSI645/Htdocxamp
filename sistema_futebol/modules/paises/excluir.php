<?php
require_once __DIR__ . '/../../includes/header.php';
$pdo = Conexao::getConexao();
$id  = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    try {
        $pdo->prepare("DELETE FROM pais WHERE pais_id = :id")->execute([':id' => $id]);
        definirMensagem('success', 'País excluído com sucesso!');
    } catch (PDOException $e) {
        definirMensagem('danger', 'Não é possível excluir: existem estados vinculados a este país.');
    }
} else {
    definirMensagem('danger', 'ID inválido.');
}
redirecionar(BASE_URL . 'modules/paises/listar.php');
