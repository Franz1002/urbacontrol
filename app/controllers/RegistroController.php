<?php
class RegistroController extends Controller
{
    private function horasManuales(string $tipoRedirect): array
    {
        if (empty($_POST['manual'])) return [null, null];
        $hi = $this->post('hora_ingreso_manual');
        $hs = $this->post('hora_salida_manual');
        if (empty($hi))
            $this->redirect('/registro?err=' . urlencode('Falta la fecha y hora de ingreso.') . '&tipo=' . $tipoRedirect);
        $hiTs = strtotime($hi);
        if (!$hiTs || $hiTs > time())
            $this->redirect('/registro?err=' . urlencode('La fecha de ingreso no puede ser futura.') . '&tipo=' . $tipoRedirect);
        $horaIngreso = date('Y-m-d H:i:s', $hiTs);
        $horaSalida = null;
        if (!empty($hs)) {
            $hsTs = strtotime($hs);
            if (!$hsTs || $hsTs > time())
                $this->redirect('/registro?err=' . urlencode('La fecha de salida no puede ser futura.') . '&tipo=' . $tipoRedirect);
            if ($hsTs < $hiTs)
                $this->redirect('/registro?err=' . urlencode('La salida no puede ser antes del ingreso.') . '&tipo=' . $tipoRedirect);
            $horaSalida = date('Y-m-d H:i:s', $hsTs);
        }
        return [$horaIngreso, $horaSalida];
    }
    public function index(): void
    {
        Auth::require();
        $casas = (new Vivienda())->getNumeros();
        $success = $_GET['ok'] ?? '';
        $error = $_GET['err'] ?? '';
        $tipo = $_GET['tipo'] ?? 'taxi';
        $this->view('registro', compact('casas', 'success', 'error', 'tipo'));
    }
    public function guardarTaxi(): void
    {
        Auth::require();
        if (empty($_POST['numero_casa']))
            $this->redirect('/registro?err=' . urlencode('La casa de destino es obligatoria.') . '&tipo=taxi');
        $motivos = ['dejar_pasajero', 'recoger_pasajero', 'moto_delivery', 'auto_delivery', 'repartidor_pedido', 'entrega_encomienda', 'otro'];
        if (!empty($_POST['motivo']) && !in_array($_POST['motivo'], $motivos))
            $this->redirect('/registro?err=' . urlencode('Motivo no válido.') . '&tipo=taxi');
        [$horaIngreso, $horaSalida] = $this->horasManuales('taxi');
        $color = $this->nombrePropio($this->post('color')) ?: null;
        $nombre = $this->nombrePropio($this->post('nombre_conductor')) ?: null;
        $empresa = $this->nombrePropio($this->post('empresa')) ?: null;
        (new IngresoTaxi())->create([
            'numero_casa' => $this->post('numero_casa'),
            'placa' => $this->post('placa'),
            'color' => $color,
            'nombre_conductor' => $nombre,
            'cedula' => $this->post('cedula'),
            'empresa' => $empresa,
            'motivo' => $this->post('motivo'),
            'observaciones' => $this->post('observaciones'),
            'hora_ingreso' => $horaIngreso,
            'hora_salida' => $horaSalida,
        ], Auth::user()['id']);
        (new Visita())->marcarIngreso($this->post('numero_casa'), $horaIngreso ?? date('Y-m-d H:i:s'), (int)$this->post('visita_id'), '', $this->post('cedula'), $this->post('placa'));
        $aviso = (new Alerta())->aviso([$this->post('placa'), $this->post('cedula')]);
        $this->redirect('/registro?ok=' . urlencode('Ingreso en taxi registrado ✓') . '&tipo=taxi' . ($aviso ? '&err=' . urlencode($aviso) : ''));
    }
    public function guardarPie(): void
    {
        Auth::require();
        if (empty($_POST['numero_casa']) || empty($_POST['nombre_visitante']))
            $this->redirect('/registro?err=' . urlencode('Casa y nombre son obligatorios.') . '&tipo=pie');
        [$horaIngreso, $horaSalida] = $this->horasManuales('pie');
        $visitante = $this->nombrePropio($this->post('nombre_visitante'));
        $autorizado = $this->nombrePropio($this->post('autorizado_por'));
        (new IngresoPie())->create([
            'numero_casa' => $this->post('numero_casa'),
            'nombre_visitante'=>$visitante,
            'cedula' => $this->post('cedula'),
            'motivo_visita' => $this->post('motivo_visita'),
            'autorizado_por'=>$autorizado,
            'observaciones' => $this->post('observaciones'),
            'hora_ingreso' => $horaIngreso,
            'hora_salida' => $horaSalida,
        ], Auth::user()['id']);
        (new Visita())->marcarIngreso($this->post('numero_casa'), $horaIngreso ?? date('Y-m-d H:i:s'), (int)$this->post('visita_id'), $visitante, $this->post('cedula'), '');
        $aviso = (new Alerta())->aviso([$this->post('cedula')]);
        $this->redirect('/registro?ok=' . urlencode('Ingreso a pie registrado ✓') . '&tipo=pie' . ($aviso ? '&err=' . urlencode($aviso) : ''));
    }
}
