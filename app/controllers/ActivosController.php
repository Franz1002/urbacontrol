<?php
class ActivosController extends Controller {
    // Desde cuántas horas dentro se resalta un ingreso
    private const HORAS_AVISO = 3;
    public function index(): void {
        Auth::require();
        $activos = array_merge((new IngresoTaxi())->getActivos(),(new IngresoPie())->getActivos());
        usort($activos, fn($a,$b)=>strtotime($a['hora_ingreso'])-strtotime($b['hora_ingreso']));
        $enAlerta=(new Alerta())->buscar(array_merge(array_column($activos,'placa'),array_column($activos,'ci')));
        foreach ($activos as &$a) {
            $valores=[Alerta::normalizar($a['placa']),Alerta::normalizar($a['ci'])];
            $a['mins']=max(0,intdiv(time()-strtotime($a['hora_ingreso']),60));
            $a['larga']=$a['mins']>=self::HORAS_AVISO*60;
            $a['alerta']=implode(' | ',array_column(array_filter($enAlerta,fn($x)=>in_array($x['valor'],$valores,true)),'motivo'));
        }
        unset($a);
        $largas=count(array_filter($activos,fn($a)=>$a['larga']));
        $horasAviso=self::HORAS_AVISO;
        $success=$_GET['ok']??''; $error=$_GET['err']??'';
        $this->view('activos', compact('activos','largas','horasAviso','success','error'));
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
            'color' => $this->nombrePropio($this->post('color')) ?: null,
            'nombre_conductor' => $this->nombrePropio($this->post('nombre_conductor')) ?: null,
            'cedula' => $this->post('cedula'),
            'empresa' => $this->nombrePropio($this->post('empresa')) ?: null,
            'motivo' => $this->post('motivo'),
            'observaciones' => $this->post('observaciones'),
        ]);
        $aviso=(new Alerta())->aviso([$this->post('placa'),$this->post('cedula')]);
        $this->redirect('/activos?ok='.urlencode('Datos actualizados ✓').($aviso?'&err='.urlencode($aviso):''));
    }
}
