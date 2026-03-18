<?php
// ============================================================
// Funções Auxiliares do Sistema
// ============================================================

require_once __DIR__ . '/../config/conexao.php';

/**
 * Formata uma data do formato Y-m-d para d/m/Y
 */
function formatarData(?string $data): string {
    if (empty($data) || $data === '0000-00-00') return '—';
    $dt = DateTime::createFromFormat('Y-m-d', $data);
    return $dt ? $dt->format('d/m/Y') : '—';
}

/**
 * Exibe uma mensagem de alerta e a remove da sessão
 */
function exibirMensagem(): void {
    if (!empty($_SESSION['msg'])) {
        $tipo  = $_SESSION['msg']['tipo']  ?? 'info';
        $texto = $_SESSION['msg']['texto'] ?? '';
        echo '<div class="alert alert-' . htmlspecialchars($tipo) . '">' . htmlspecialchars($texto) . '</div>';
        unset($_SESSION['msg']);
    }
}

/**
 * Define uma mensagem de sessão para ser exibida após redirect
 */
function definirMensagem(string $tipo, string $texto): void {
    $_SESSION['msg'] = ['tipo' => $tipo, 'texto' => $texto];
}

/**
 * Faz upload de uma imagem e retorna o nome do arquivo ou null
 */
function uploadImagem(array $arquivo, string $campoNome = 'foto'): ?string {
    if (!isset($arquivo['name']) || empty($arquivo['name'])) return null;

    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $extensoesPermitidas)) {
        definirMensagem('danger', 'Formato de imagem inválido. Use: JPG, PNG, GIF ou WEBP.');
        return null;
    }

    if ($arquivo['size'] > 5 * 1024 * 1024) {
        definirMensagem('danger', 'Imagem muito grande. Tamanho máximo: 5MB.');
        return null;
    }

    $nomeArquivo = uniqid('img_') . '.' . $ext;
    $destino = UPLOAD_DIR . $nomeArquivo;

    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);

    if (move_uploaded_file($arquivo['tmp_name'], $destino)) {
        return $nomeArquivo;
    }
    return null;
}

/**
 * Retorna a tag <img> para uma foto ou um placeholder
 */
function exibirFoto(?string $foto, string $alt = '', string $classe = 'foto-tabela'): string {
    if (!empty($foto) && file_exists(UPLOAD_DIR . $foto)) {
        $url = UPLOAD_URL . htmlspecialchars($foto);
    } else {
        $url = BASE_URL . 'assets/img/sem-foto.png';
    }
    return '<img src="' . $url . '" alt="' . htmlspecialchars($alt) . '" class="' . $classe . '">';
}

/**
 * Sanitiza entrada de texto
 */
function limpar(?string $valor): string {
    return htmlspecialchars(trim($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Redireciona para uma URL
 */
function redirecionar(string $url): void {
    header('Location: ' . $url);
    exit;
}
