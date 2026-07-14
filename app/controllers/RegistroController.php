<?php
class RegistroController extends Controller
{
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
        $motivos = ['dejar_pasajero', 'recoger_pasajero', 'moto_delivery', 'auto_delivery', 'repartidor_pedido', 'entrega_encomienda'];
        if (!empty($_POST['motivo']) && !in_array($_POST['motivo'], $motivos))
            $this->redirect('/registro?err=' . urlencode('Motivo no válido.') . '&tipo=taxi');
        $color = $this->post('color') ? ucwords(strtolower($this->post('color'))) : null;
        $nombre = $this->post('nombre_conductor') ? ucwords(strtolower($this->post('nombre_conductor'))) : null;
        $empresa = $this->post('empresa') ? ucwords(strtolower($this->post('empresa'))) : null;
        (new IngresoTaxi())->create([
            'numero_casa' => $this->post('numero_casa'),
            'placa' => $this->post('placa'),
            'color' => $color,
            'nombre_conductor' => $nombre,
            'cedula' => $this->post('cedula'),
            'empresa' => $empresa,
            'motivo' => $this->post('motivo'),
            'observaciones' => $this->post('observaciones'),
        ], Auth::user()['id']);
        $this->redirect('/registro?ok=' . urlencode('Ingreso en taxi registrado ✓') . '&tipo=taxi');
    }
    public function guardarPie(): void
    {
        Auth::require();
        if (empty($_POST['numero_casa']) || empty($_POST['nombre_visitante']))
            $this->redirect('/registro?err=' . urlencode('Casa y nombre son obligatorios.') . '&tipo=pie');
        $visitante = ucwords(strtolower($this->post('nombre_visitante')));
        $autorizado = ucwords(strtolower($this->post('autorizado_por')));
        (new IngresoPie())->create([
            'numero_casa' => $this->post('numero_casa'),
            'nombre_visitante'=>$visitante,
            'cedula' => $this->post('cedula'),
            'motivo_visita' => $this->post('motivo_visita'),
            'autorizado_por'=>$autorizado,
            'observaciones' => $this->post('observaciones'),
        ], Auth::user()['id']);
        $this->redirect('/registro?ok=' . urlencode('Ingreso a pie registrado ✓') . '&tipo=pie');
    }
}
