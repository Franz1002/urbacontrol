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
}
