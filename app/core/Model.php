<?php
class Model {
    protected PDO $db;
    private static ?PDO $pdo = null; // una sola conexión por página para todos los modelos
    public function __construct() {
        if (self::$pdo === null) {
            $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        $this->db = self::$pdo;
    }
    public function query(string $sql, array $p = []): array {
        $s = $this->db->prepare($sql); $s->execute($p); return $s->fetchAll();
    }
    protected function queryOne(string $sql, array $p = []): ?array {
        $s = $this->db->prepare($sql); $s->execute($p); $r = $s->fetch(); return $r ?: null;
    }
    protected function execute(string $sql, array $p = []): int {
        $s = $this->db->prepare($sql); $s->execute($p); return (int)$this->db->lastInsertId();
    }
    protected function run(string $sql, array $p = []): int {
        $s = $this->db->prepare($sql); $s->execute($p); return $s->rowCount();
    }
}
