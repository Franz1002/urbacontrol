<?php
class Alerta extends Model {
    // "1234 abc" y "1234-ABC" son la misma placa; "7845123 LP" y "7845123" la misma cédula
    public static function normalizar(?string $v): string {
        $v = preg_replace('/[^A-Z0-9]/', '', strtoupper($v ?? ''));
        return preg_replace('/^(\d{5,10})(LP|CB|CBBA|SC|SCZ|OR|PT|CH|TJ|BE|BN|PD|PA)$/', '$1', $v);
    }
    // Alertas activas que coinciden con alguna de las placas o cédulas dadas
    public function buscar(array $valores): array {
        $valores = array_values(array_unique(array_filter(array_map([self::class, 'normalizar'], $valores))));
        if (!$valores) return [];
        try {
            $marcas = implode(',', array_fill(0, count($valores), '?'));
            return $this->query("SELECT tipo,valor,nombre,motivo FROM alertas WHERE activo=1 AND valor IN ($marcas)", $valores);
        } catch (PDOException $e) {
            // Si falta la tabla, el registro de ingresos debe seguir funcionando
            if ($e->getCode() !== '42S02') throw $e;
            error_log('Falta la tabla alertas: ejecuta migracion_alertas.sql');
            return [];
        }
    }
    // Texto del aviso para el guardia, o '' si no hay coincidencias
    public function aviso(array $valores): string {
        return implode(' | ', array_map(
            fn($a) => 'ALERTA — ' . self::etiqueta($a) . ': ' . $a['motivo'],
            $this->buscar($valores)
        ));
    }
    public static function etiqueta(array $a): string {
        return ($a['tipo'] === 'placa' ? 'Placa ' : 'CI ') . $a['valor'] . ($a['nombre'] ? " ({$a['nombre']})" : '');
    }
    public function getAll(): array {
        return $this->query(
            'SELECT a.*,u.nombre AS autor FROM alertas a LEFT JOIN usuarios u ON a.creado_por=u.id
             ORDER BY a.activo DESC, a.creado_en DESC, a.id DESC'
        );
    }
    public function existe(string $valor): bool {
        return (bool)$this->queryOne('SELECT id FROM alertas WHERE valor=?', [$valor]);
    }
    public function create(string $tipo, string $valor, string $nombre, string $motivo, int $uid): int {
        return $this->execute(
            'INSERT INTO alertas (tipo,valor,nombre,motivo,creado_por) VALUES (?,?,?,?,?)',
            [$tipo, $valor, $nombre ?: null, $motivo, $uid]
        );
    }
    public function toggle(int $id): void { $this->run('UPDATE alertas SET activo=NOT activo WHERE id=?', [$id]); }
    public function delete(int $id): void { $this->run('DELETE FROM alertas WHERE id=?', [$id]); }
}
