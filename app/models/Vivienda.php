<?php
class Vivienda extends Model {
    public function getAll(): array {
        return $this->query(
            "SELECT v.*,
                (SELECT COUNT(*) FROM ingresos_taxi WHERE numero_casa=v.numero)+
                (SELECT COUNT(*) FROM ingresos_pie  WHERE numero_casa=v.numero) AS total_ingresos
             FROM viviendas v ORDER BY v.numero"
        );
    }
    public function getNumeros(): array {
        return $this->query('SELECT numero,propietario,telefono FROM viviendas ORDER BY numero');
    }
    public function create(string $numero, string $prop, string $tel): int {
        return $this->execute('INSERT INTO viviendas (numero,propietario,telefono) VALUES (?,?,?)', [$numero,$prop,$tel]);
    }
    public function update(int $id, string $prop, string $tel): void {
        $this->run('UPDATE viviendas SET propietario=?,telefono=? WHERE id=?', [$prop,$tel,$id]);
    }
    public function delete(int $id): void { $this->run('DELETE FROM viviendas WHERE id=?', [$id]); }
    public function existe(string $numero, int $excluir = 0): bool {
        return (bool)$this->queryOne('SELECT id FROM viviendas WHERE numero=? AND id!=?', [$numero,$excluir]);
    }
}
