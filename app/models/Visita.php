<?php
class Visita extends Model {
    // Minúsculas y sin tildes, para que "Juan Perez" encuentre a "Juan Pérez"
    private static function plano(?string $v): string {
        return strtr(mb_strtolower(trim($v ?? ''), 'UTF-8'),
            ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u','ñ'=>'n']);
    }
    // Autorizaciones válidas en una fecha (Y-m-d)
    public function vigentes(string $fecha): array {
        try {
            return $this->query(
                'SELECT id,numero_casa AS casa,nombre,cedula,placa,desde,hasta,autorizado_por,nota,ultimo_ingreso
                 FROM visitas WHERE activo=1 AND desde<=? AND hasta>=? ORDER BY numero_casa,nombre',
                [$fecha, $fecha]
            );
        } catch (PDOException $e) {
            // Si falta la tabla, el registro de ingresos debe seguir funcionando
            if ($e->getCode() !== '42S02') throw $e;
            error_log('Falta la tabla visitas: ejecuta migracion_visitas.sql');
            return [];
        }
    }
    // Visitas de hoy que coinciden con lo que el guardia va llenando; primero las de la casa elegida
    public function buscar(array $d): array {
        $palabras = mb_strlen($d['nombre']) >= 3 ? preg_split('/\s+/', self::plano($d['nombre'])) : [];
        $ci = Alerta::normalizar($d['ci']); $placa = Alerta::normalizar($d['placa']);
        $res = array_filter($this->vigentes(date('Y-m-d')), function ($v) use ($d, $palabras, $ci, $placa) {
            if ($d['id']) return (int)$v['id'] === $d['id'];
            if ($d['casa'] !== '' && $v['casa'] === $d['casa']) return true;
            if ($ci !== '' && Alerta::normalizar($v['cedula']) === $ci) return true;
            if ($placa !== '' && Alerta::normalizar($v['placa']) === $placa) return true;
            $nombre = self::plano($v['nombre']);
            foreach ($palabras as $p) if (!str_contains($nombre, $p)) return false;
            return (bool)$palabras;
        });
        usort($res, fn($a, $b) => ($b['casa'] === $d['casa']) <=> ($a['casa'] === $d['casa']));
        return array_slice($res, 0, 6);
    }
    // Al registrar un ingreso: anota la hora en la autorización que le corresponde
    public function marcarIngreso(string $casa, string $hora, int $id, string $nombre, string $ci, string $placa): void {
        $nombre = self::plano($nombre); $ci = Alerta::normalizar($ci); $placa = Alerta::normalizar($placa);
        foreach ($this->vigentes(substr($hora, 0, 10)) as $v) {
            if ($v['casa'] !== $casa) continue;
            $coincide = $id ? (int)$v['id'] === $id
                : ($nombre !== '' && self::plano($v['nombre']) === $nombre)
                || ($ci !== '' && Alerta::normalizar($v['cedula']) === $ci)
                || ($placa !== '' && Alerta::normalizar($v['placa']) === $placa);
            if ($coincide) $this->run('UPDATE visitas SET ultimo_ingreso=? WHERE id=?', [$hora, $v['id']]);
        }
    }
    public function pendientes(): array {
        return $this->query(
            'SELECT v.*,u.nombre AS autor FROM visitas v LEFT JOIN usuarios u ON v.registrado_por=u.id
             WHERE v.activo=1 AND v.hasta>=? ORDER BY v.desde,v.numero_casa,v.nombre', [date('Y-m-d')]
        );
    }
    public function create(array $d, int $uid): int {
        return $this->execute(
            'INSERT INTO visitas (numero_casa,nombre,cedula,placa,desde,hasta,autorizado_por,nota,registrado_por) VALUES (?,?,?,?,?,?,?,?,?)',
            [$d['casa'], $d['nombre'], $d['cedula'] ?: null, $d['placa'] ?: null, $d['desde'], $d['hasta'], $d['autorizado_por'], $d['nota'] ?: null, $uid]
        );
    }
    // No se borra: queda en la base quién la anotó
    public function cancelar(int $id): void { $this->run('UPDATE visitas SET activo=0 WHERE id=?', [$id]); }
}
