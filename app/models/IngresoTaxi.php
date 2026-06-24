<?php
class IngresoTaxi extends Model {
    public function create(array $d, int $uid): int {
        return $this->execute(
            'INSERT INTO ingresos_taxi (numero_casa,placa,color,nombre_conductor,cedula,motivo,observaciones,registrado_por) VALUES (?,?,?,?,?,?,?,?)',
            [$d['numero_casa'], strtoupper($d['placa']), $d['color'], $d['nombre_conductor'], $d['cedula'], $d['motivo'], $d['observaciones']??'', $uid]
        );
    }
    public function registrarSalida(int $id): bool {
        return $this->run('UPDATE ingresos_taxi SET hora_salida=NOW(),activo=0 WHERE id=? AND activo=1', [$id]) > 0;
    }
    public function getActivos(): array {
        return $this->query(
            "SELECT 'taxi' AS tipo,t.id,t.numero_casa AS casa,t.nombre_conductor AS nombre,
                    t.cedula AS ci,t.placa,t.color,t.motivo,t.hora_ingreso,u.nombre AS guardia
             FROM ingresos_taxi t LEFT JOIN usuarios u ON t.registrado_por=u.id
             WHERE t.activo=1 ORDER BY t.hora_ingreso"
        );
    }
    public function buscarPlaca(string $placa): array {
        return $this->query(
            "SELECT placa,color,nombre_conductor,cedula FROM ingresos_taxi WHERE placa LIKE ?
             GROUP BY placa,color,nombre_conductor,cedula ORDER BY MAX(hora_ingreso) DESC LIMIT 8",
            ["%$placa%"]
        );
    }
    public function filtrar(array $f): array {
        $w = ['1=1']; $p = [];
        if (!empty($f['casa']))   { $w[]='t.numero_casa=?';           $p[]=$f['casa']; }
        if (!empty($f['nombre'])) { $w[]='t.nombre_conductor LIKE ?'; $p[]="%{$f['nombre']}%"; }
        if (!empty($f['placa']))  { $w[]='t.placa LIKE ?';            $p[]="%{$f['placa']}%"; }
        if (!empty($f['ci']))     { $w[]='t.cedula LIKE ?';           $p[]="%{$f['ci']}%"; }
        if (isset($f['activo']) && $f['activo']!=='') { $w[]='t.activo=?'; $p[]=(int)$f['activo']; }
        if (!empty($f['desde']))  { $w[]='DATE(t.hora_ingreso)>=?';   $p[]=$f['desde']; }
        if (!empty($f['hasta']))  { $w[]='DATE(t.hora_ingreso)<=?';   $p[]=$f['hasta']; }
        return $this->query(
            "SELECT 'taxi' AS tipo,t.id,t.numero_casa AS casa,t.nombre_conductor AS nombre,
                    t.cedula AS ci,t.placa,t.color,t.motivo,t.observaciones,
                    t.hora_ingreso,t.hora_salida,t.activo,u.nombre AS guardia
             FROM ingresos_taxi t LEFT JOIN usuarios u ON t.registrado_por=u.id
             WHERE ".implode(' AND ',$w)." ORDER BY t.hora_ingreso DESC LIMIT 1000", $p
        );
    }
    public function countHoy(): int {
        return (int)($this->queryOne("SELECT COUNT(*) AS n FROM ingresos_taxi WHERE DATE(hora_ingreso)=CURDATE()")['n']??0);
    }
    public function countTotal(): int {
        return (int)($this->queryOne("SELECT COUNT(*) AS n FROM ingresos_taxi")['n']??0);
    }
}
