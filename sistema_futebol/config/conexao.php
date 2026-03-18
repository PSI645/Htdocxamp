<?php
// ============================================================
// Classe de Conexão PDO
// ============================================================

require_once __DIR__ . '/database.php';

class Conexao {
    private static $instancia = null;

    private function __construct() {}

    public static function getConexao(): PDO {
        if (self::$instancia === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $opcoes = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            try {
                self::$instancia = new PDO($dsn, DB_USER, DB_PASS, $opcoes);
            } catch (PDOException $e) {
                die('<div class="alert alert-danger">Erro de conexão: ' . htmlspecialchars($e->getMessage()) . '</div>');
            }
        }
        return self::$instancia;
    }
}
