<?php
class IngresoPie extends Model {
    public function create(array $d, int $uid): int {
        $horaIngreso = $d['hora_ingreso'] ?? date('Y-m-d H:i:s');
        $horaSalida  = $d['hora_salida'] ?? null;
        $activo      = $horaSalida ? 0 : 1;
        return $this->execute(
            'INSERT INTO ingresos_pie (numero_casa,nombre_visitante,cedula,motivo_visita,autorizado_por,observaciones,hora_ingreso,hora_salida,activo,registrado_por) VALUES (?,?,?,?,?,?,?,?,?,?)',
            [$d['numero_casa'],$d['nombre_visitante'],$d['cedula']??'',$d['motivo_visita']??'',$d['autorizado_por']??'',$d['observaciones']??'',$horaIngreso,$horaSalida,$activo,$uid]
        );
    }
    public function registrarSalida(int $id): bool {
        return $this->run('UPDATE ingresos_pie SET hora_salida=NOW(),activo=0 WHERE id=? AND activo=1', [$id]) > 0;
    }
    public function getActivos(): array {
        return $this->query(
            "SELECT 'pie' AS tipo,p.id,p.numero_casa AS casa,p.nombre_visitante AS nombre,
                    p.cedula AS ci,'' AS placa,'' AS color,p.motivo_visita AS motivo,p.hora_ingreso,u.nombre AS guardia
             FROM ingresos_pie p LEFT JOIN usuarios u ON p.registrado_por=u.id
             WHERE p.activo=1 ORDER BY p.hora_ingreso"
        );
    }
    public function buscarCI(string $q, string $tipo): array {
        $col = $tipo==='ci' ? 'cedula' : 'nombre_visitante';
        return $this->query(
            "SELECT nombre_visitante AS nombre,cedula,motivo_visita,autorizado_por
             FROM ingresos_pie WHERE $col LIKE ?
             GROUP BY nombre_visitante,cedula,motivo_visita,autorizado_por
             ORDER BY MAX(hora_ingreso) DESC LIMIT 8",
            ["%$q%"]
        );
    }
    public function filtrar(array $f): array {
        // Los ingresos a pie no tienen placa: si se filtra por placa, no corresponde ninguno
        if (!empty($f['placa'])) return [];
        $w = ['1=1']; $p = [];
        if (!empty($f['casa']))   { $w[]='p.numero_casa=?';           $p[]=$f['casa']; }
        if (!empty($f['nombre'])) { $w[]='p.nombre_visitante LIKE ?'; $p[]="%{$f['nombre']}%"; }
        if (!empty($f['ci']))     { $w[]='p.cedula LIKE ?';           $p[]="%{$f['ci']}%"; }
        if (isset($f['activo']) && $f['activo']!=='') { $w[]='p.activo=?'; $p[]=(int)$f['activo']; }
        if (!empty($f['desde']))  { $w[]='DATE(p.hora_ingreso)>=?';   $p[]=$f['desde']; }
        if (!empty($f['hasta']))  { $w[]='DATE(p.hora_ingreso)<=?';   $p[]=$f['hasta']; }
        return $this->query(
            "SELECT 'pie' AS tipo,p.id,p.numero_casa AS casa,p.nombre_visitante AS nombre,
                    p.cedula AS ci,'' AS placa,'' AS color,p.motivo_visita AS motivo,p.observaciones,
                    p.hora_ingreso,p.hora_salida,p.activo,u.nombre AS guardia
             FROM ingresos_pie p LEFT JOIN usuarios u ON p.registrado_por=u.id
             WHERE ".implode(' AND ',$w)." ORDER BY p.hora_ingreso DESC LIMIT 1000", $p
        );
    }
    public function countHoy(): int {
        return (int)($this->queryOne("SELECT COUNT(*) AS n FROM ingresos_pie WHERE DATE(hora_ingreso)=CURDATE()")['n']??0);
    }
    public function countTotal(): int {
        return (int)($this->queryOne("SELECT COUNT(*) AS n FROM ingresos_pie")['n']??0);
    }
}
