<?php
class ActivosController extends Controller {
    public function index(): void {
        Auth::require();
        $activos = array_merge((new IngresoTaxi())->getActivos(),(new IngresoPie())->getActivos());
        usort($activos, fn($a,$b)=>strtotime($a['hora_ingreso'])-strtotime($b['hora_ingreso']));
        $success=$_GET['ok']??''; $error=$_GET['err']??'';
        $this->view('activos', compact('activos','success','error'));
    }
    public function salida(): void {
        Auth::require();
        $id=(int)($_POST['id']??0); $tipo=$_POST['tipo']??'';
        if (!$id||!in_array($tipo,['taxi','pie'])) $this->redirect('/activos?err='.urlencode('Datos incorrectos.'));
        $ok = $tipo==='taxi'?(new IngresoTaxi())->registrarSalida($id):(new IngresoPie())->registrarSalida($id);
        $this->redirect($ok?'/activos?ok='.urlencode('Salida registrada ✓'):'/activos?err='.urlencode('Registro no encontrado.'));
    }
    public function editarTaxi(): void {
        Auth::require();
        $id=(int)($_POST['id']??0);
        if (!$id) $this->redirect('/activos?err='.urlencode('ID inválido.'));
        $motivos=['dejar_pasajero','recoger_pasajero','moto_delivery','auto_delivery','repartidor_pedido','entrega_encomienda','otro'];
        if (!empty($_POST['motivo']) && !in_array($_POST['motivo'],$motivos))
            $this->redirect('/activos?err='.urlencode('Motivo no válido.'));
        (new IngresoTaxi())->actualizarDatos($id,[
            'placa' => $this->post('placa'),
            'color' => $this->post('color') ? ucwords(strtolower($this->post('color'))) : null,
            'nombre_conductor' => $this->post('nombre_conductor') ? ucwords(strtolower($this->post('nombre_conductor'))) : null,
            'cedula' => $this->post('cedula'),
            'empresa' => $this->post('empresa') ? ucwords(strtolower($this->post('empresa'))) : null,
            'motivo' => $this->post('motivo'),
            'observaciones' => $this->post('observaciones'),
        ]);
        $this->redirect('/activos?ok='.urlencode('Datos actualizados ✓'));
    }
}
