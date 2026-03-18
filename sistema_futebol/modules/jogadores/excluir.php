<?php
// ============================================================
// Jogadores — Excluir
// ============================================================
require_once __DIR__ . '/../../includes/header.php';

$pdo = Conexao::getConexao();
$id  = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM jogadores WHERE id = :id");
        $stmt->execute([':id' => $id]);
        definirMensagem('success', 'Jogador excluído com sucesso!');
    } catch (PDOException $e) {
        definirMensagem('danger', 'Erro ao excluir: ' . $e->getMessage());
    }
} else {
    definirMensagem('danger', 'ID inválido.');
}

redirecionar(BASE_URL . 'modules/jogadores/listar.php');
