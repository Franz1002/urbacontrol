<?php
class Turno extends Model {
    // Turnos entregados por otra persona que nadie recibió todavía (el más reciente primero)
    public function porRecibir(int $uid): array {
        return $this->query(
            'SELECT * FROM turnos WHERE recibido_en IS NULL AND (entregado_por IS NULL OR entregado_por<>?)
             AND id>(SELECT COALESCE(MAX(t.id),0) FROM turnos t WHERE t.recibido_en IS NOT NULL)
             ORDER BY id DESC LIMIT 5', [$uid]
        );
    }
    // Para el aviso que sale en todas las pantallas: nunca debe romperlas si falta la tabla
    public function aviso(int $uid): ?array {
        try {
            return $this->porRecibir($uid)[0] ?? null;
        } catch (PDOException $e) {
            if ($e->getCode() !== '42S02') throw $e;
            return null;
        }
    }
    public function ultimo(): ?array {
        return $this->queryOne('SELECT * FROM turnos ORDER BY id DESC LIMIT 1');
    }
    // Lo ocurrido desde la última entrega; se guarda tal cual al entregar
    public function resumen(string $desde, string $hasta): array {
        $taxis = $this->query('SELECT numero_casa AS casa,placa,nombre_conductor AS nombre,cedula AS ci,hora_ingreso FROM ingresos_taxi WHERE hora_ingreso>? AND hora_ingreso<=?', [$desde, $hasta]);
        $pies  = $this->query("SELECT numero_casa AS casa,'' AS placa,nombre_visitante AS nombre,cedula AS ci,hora_ingreso FROM ingresos_pie WHERE hora_ingreso>? AND hora_ingreso<=?", [$desde, $hasta]);
        $salidas = 0;
        foreach (['ingresos_taxi', 'ingresos_pie'] as $t)
            $salidas += (int)$this->queryOne("SELECT COUNT(*) AS n FROM $t WHERE hora_salida>? AND hora_salida<=?", [$desde, $hasta])['n'];

        $dentro = [];
        foreach (array_merge((new IngresoTaxi())->getActivos(), (new IngresoPie())->getActivos()) as $a) {
            $dentro[] = ['tipo'=>$a['tipo'], 'casa'=>$a['casa'], 'nombre'=>$a['nombre'], 'placa'=>$a['placa'], 'hora'=>$a['hora_ingreso'],
                'larga'=>strtotime($hasta) - strtotime($a['hora_ingreso']) >= ActivosController::HORAS_AVISO * 3600];
        }
        usort($dentro, fn($a, $b) => strcmp($a['hora'], $b['hora']));

        $ingresos = array_merge($taxis, $pies); $alertados = [];
        $lista = (new Alerta())->buscar(array_merge(array_column($ingresos, 'placa'), array_column($ingresos, 'ci')));
        foreach ($lista ? $ingresos : [] as $i) foreach ($lista as $al) {
            if (in_array($al['valor'], [Alerta::normalizar($i['placa']), Alerta::normalizar($i['ci'])], true))
                $alertados[] = ['casa'=>$i['casa'], 'hora'=>$i['hora_ingreso'], 'quien'=>Alerta::etiqueta($al), 'motivo'=>$al['motivo']];
        }

        $hoy = substr($hasta, 0, 10); $visitas = [];
        foreach ((new Visita())->vigentes($hoy) as $v) {
            if (substr($v['ultimo_ingreso'] ?? '', 0, 10) !== $hoy)
                $visitas[] = ['casa'=>$v['casa'], 'nombre'=>$v['nombre'], 'autorizo'=>$v['autorizado_por'], 'nota'=>$v['nota']];
        }
        return ['taxi'=>count($taxis), 'pie'=>count($pies), 'salidas'=>$salidas, 'dentro'=>$dentro, 'alertados'=>$alertados, 'visitas'=>$visitas];
    }
    public function entregar(array $user, string $desde, string $hasta, string $novedades): int {
        return $this->execute(
            'INSERT INTO turnos (entregado_por,entrega_nombre,desde,entregado_en,novedades,resumen) VALUES (?,?,?,?,?,?)',
            [$user['id'], $user['nombre'], $desde, $hasta, $novedades, json_encode($this->resumen($desde, $hasta), JSON_UNESCAPED_UNICODE)]
        );
    }
    // Marca como recibidos los turnos que la persona tuvo en pantalla (hasta $id)
    public function recibir(int $id, array $user): bool {
        $ids = array_filter(array_column($this->porRecibir($user['id']), 'id'), fn($x) => $x <= $id);
        if (!$ids) return false;
        $marcas = implode(',', array_fill(0, count($ids), '?'));
        return $this->run(
            "UPDATE turnos SET recibido_por=?,recibe_nombre=?,recibido_en=? WHERE recibido_en IS NULL AND id IN ($marcas)",
            [$user['id'], $user['nombre'], date('Y-m-d H:i:s'), ...array_values($ids)]
        ) > 0;
    }
    public function contar(): int { return (int)$this->queryOne('SELECT COUNT(*) AS n FROM turnos')['n']; }
    public function historial(int $limite, int $salto): array {
        return $this->query("SELECT * FROM turnos ORDER BY id DESC LIMIT $limite OFFSET $salto");
    }
}
