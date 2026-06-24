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
        foreach (['numero_casa', 'placa', 'color', 'nombre_conductor', 'cedula', 'motivo'] as $c)
            if (empty($_POST[$c]))
                $this->redirect('/registro?err=' . urlencode("Campo '$c' obligatorio.") . '&tipo=taxi');
        if (!in_array($_POST['motivo'], ['dejar_pasajero', 'recoger_pasajero']))
            $this->redirect('/registro?err=' . urlencode('Motivo no válido.') . '&tipo=taxi');
        $color = ucwords(strtolower($this->post('color')));
        $nombre = ucwords(strtolower($this->post('nombre_conductor')));
        (new IngresoTaxi())->create([
            'numero_casa' => $this->post('numero_casa'),
            'placa' => $this->post('placa'),
            'color' => $color,
            'nombre_conductor' => $nombre,
            'cedula' => $this->post('cedula'),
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
