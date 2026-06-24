<?php
class HistorialController extends Controller {
    public function index(): void {
        Auth::require();
        $f=['casa'=>$this->get('casa'),'nombre'=>$this->get('nombre'),'placa'=>$this->get('placa'),
            'ci'=>$this->get('ci'),'activo'=>$_GET['activo']??'','desde'=>$this->get('desde'),
            'hasta'=>$this->get('hasta'),'tipo'=>$this->get('tipo')];
        $registros=[];
        if($f['tipo']!=='pie')  $registros=array_merge($registros,(new IngresoTaxi())->filtrar($f));
        if($f['tipo']!=='taxi') $registros=array_merge($registros,(new IngresoPie())->filtrar($f));
        usort($registros,fn($a,$b)=>strtotime($b['hora_ingreso'])-strtotime($a['hora_ingreso']));
        $casas=(new Vivienda())->getNumeros();
        $success=$_GET['ok']??''; $error=$_GET['err']??'';
        $this->view('historial',compact('registros','casas','f','success','error'));
    }
    public function salida(): void {
        Auth::require();
        $id=(int)($_POST['id']??0); $tipo=$_POST['tipo']??'';
        if(!$id||!in_array($tipo,['taxi','pie'])) $this->redirect('/historial?err='.urlencode('Datos incorrectos.'));
        $tipo==='taxi'?(new IngresoTaxi())->registrarSalida($id):(new IngresoPie())->registrarSalida($id);
        $this->redirect('/historial?ok='.urlencode('Salida registrada ✓'));
    }
}
