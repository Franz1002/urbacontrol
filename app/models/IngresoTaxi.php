<?php
class IngresoTaxi extends Model {
    public const MOTIVOS = [
        'dejar_pasajero'     => 'Dejar pasajero',
        'recoger_pasajero'   => 'Recoger pasajero',
        'moto_delivery'      => 'Moto delivery',
        'auto_delivery'      => 'Auto delivery',
        'repartidor_pedido'  => 'Repartidor de pedido',
        'entrega_encomienda' => 'Entrega de encomienda',
        'otro'               => 'Otro',
    ];
    public static function motivoLabel(?string $motivo): string {
        return self::MOTIVOS[$motivo ?? ''] ?? '—';
    }
    public function create(array $d, int $uid): int {
        $horaIngreso = $d['hora_ingreso'] ?? date('Y-m-d H:i:s');
        $horaSalida  = $d['hora_salida'] ?? null;
        $activo      = $horaSalida ? 0 : 1;
        return $this->execute(
            'INSERT INTO ingresos_taxi (numero_casa,placa,color,nombre_conductor,cedula,empresa,motivo,observaciones,hora_ingreso,hora_salida,activo,registrado_por) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)',
            [$d['numero_casa'], !empty($d['placa'])?strtoupper($d['placa']):null, $d['color']?:null, $d['nombre_conductor']?:null, $d['cedula']?:null, $d['empresa']?:null, $d['motivo']?:null, $d['observaciones']??'', $horaIngreso, $horaSalida, $activo, $uid]
        );
    }
    public function actualizarDatos(int $id, array $d): bool {
        return $this->run(
            'UPDATE ingresos_taxi SET placa=?,color=?,nombre_conductor=?,cedula=?,empresa=?,motivo=?,observaciones=? WHERE id=?',
            [!empty($d['placa'])?strtoupper($d['placa']):null, $d['color']?:null, $d['nombre_conductor']?:null, $d['cedula']?:null, $d['empresa']?:null, $d['motivo']?:null, $d['observaciones']??'', $id]
        ) > 0;
    }
    public function registrarSalida(int $id): bool {
        return $this->run('UPDATE ingresos_taxi SET hora_salida=NOW(),activo=0 WHERE id=? AND activo=1', [$id]) > 0;
    }
    public function getActivos(): array {
        return $this->query(
            "SELECT 'taxi' AS tipo,t.id,t.numero_casa AS casa,t.nombre_conductor AS nombre,
                    t.cedula AS ci,t.placa,t.color,t.empresa,t.motivo,t.observaciones,t.hora_ingreso,u.nombre AS guardia
             FROM ingresos_taxi t LEFT JOIN usuarios u ON t.registrado_por=u.id
             WHERE t.activo=1 ORDER BY t.hora_ingreso"
        );
    }
    public function buscarPlaca(string $q): array {
        return $this->query(
            "SELECT placa,color,nombre_conductor,cedula,
                    (SELECT t2.empresa FROM ingresos_taxi t2 WHERE t2.placa=t.placa AND t2.empresa IS NOT NULL AND t2.empresa<>'' ORDER BY t2.hora_ingreso DESC LIMIT 1) AS empresa
             FROM ingresos_taxi t WHERE placa LIKE ? OR cedula LIKE ?
             GROUP BY placa,color,nombre_conductor,cedula ORDER BY MAX(hora_ingreso) DESC LIMIT 8",
            ["%$q%", "%$q%"]
        );
    }
    public function buscarEmpresas(string $q): array {
        return $this->query(
            "SELECT empresa FROM ingresos_taxi WHERE empresa IS NOT NULL AND empresa<>'' AND empresa LIKE ?
             GROUP BY empresa ORDER BY MAX(hora_ingreso) DESC LIMIT 8",
            ["%$q%"]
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
                    t.cedula AS ci,t.placa,t.color,t.empresa,t.motivo,t.observaciones,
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
