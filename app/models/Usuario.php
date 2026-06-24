<?php
class Usuario extends Model {
    public function findByCredentials(string $usuario, string $password): ?array {
        $user = $this->queryOne('SELECT * FROM usuarios WHERE usuario=? AND activo=1 LIMIT 1', [$usuario]);
        if (!$user || !password_verify($password, $user['password'])) return null;
        return $user;
    }
    public function getAll(): array {
        return $this->query('SELECT id,nombre,usuario,rol,activo,creado_en FROM usuarios ORDER BY id');
    }
    public function create(string $nombre, string $usuario, string $pass, string $rol): int {
        return $this->execute(
            'INSERT INTO usuarios (nombre,usuario,password,rol) VALUES (?,?,?,?)',
            [$nombre, $usuario, password_hash($pass, PASSWORD_BCRYPT), $rol]
        );
    }
    public function update(int $id, string $nombre, string $rol): void {
        $this->run('UPDATE usuarios SET nombre=?,rol=? WHERE id=?', [$nombre, $rol, $id]);
    }
    public function updatePassword(int $id, string $pass): void {
        $this->run('UPDATE usuarios SET password=? WHERE id=?', [password_hash($pass, PASSWORD_BCRYPT), $id]);
    }
    public function toggle(int $id): void {
        $this->run('UPDATE usuarios SET activo=NOT activo WHERE id=?', [$id]);
    }
    public function delete(int $id): void {
        $this->run('DELETE FROM usuarios WHERE id=?', [$id]);
    }
    public function existe(string $usuario, int $excluir = 0): bool {
        return (bool)$this->queryOne('SELECT id FROM usuarios WHERE usuario=? AND id!=?', [$usuario, $excluir]);
    }
}
