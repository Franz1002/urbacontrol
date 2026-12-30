<?php
class VisitasController extends Controller {
    private const MAX_DIAS = 31;
    public function index(): void {
        Auth::require();
        $success=$_GET['ok']??''; $error=$_GET['err']??'';
        try {
            $visitas=(new Visita())->pendientes();
        } catch (PDOException $e) {
            if ($e->getCode()!=='42S02') throw $e;
            $visitas=[]; $error='Falta la tabla de visitas. Ejecuta migracion_visitas.sql en phpMyAdmin.';
        }
        $casas=(new Vivienda())->getNumeros();
        $this->view('visitas',compact('visitas','casas','success','error'));
    }
    private function fecha(string $key): ?string {
        $f=DateTime::createFromFormat('!Y-m-d',$this->post($key));
        return $f && $f->format('Y-m-d')===$this->post($key) ? $this->post($key) : null;
    }
    public function crear(): void {
        Auth::require();
        $error=fn(string $m)=>$this->redirect('/visitas?err='.urlencode($m));
        $corto=fn(string $k,int $n)=>mb_substr($this->post($k),0,$n);
        $d=['casa'=>$this->post('numero_casa'),'nombre'=>$this->nombrePropio($corto('nombre',100)),
            'cedula'=>$corto('cedula',20),'placa'=>mb_strtoupper($corto('placa',20)),
            'autorizado_por'=>$this->nombrePropio($corto('autorizado_por',100)),'nota'=>$corto('nota',200),
            'desde'=>$this->fecha('desde'),'hasta'=>$this->fecha('hasta')];
        if(!(new Vivienda())->existe($d['casa'])) $error('Selecciona una casa de la lista.');
        if(!$d['nombre']||!$d['autorizado_por']) $error('El nombre del visitante y quién autoriza son obligatorios.');
        if(!$d['desde']||!$d['hasta']) $error('Fechas inválidas.');
        if($d['hasta']<$d['desde']) $error('La fecha final no puede ser antes de la inicial.');
        if($d['hasta']<date('Y-m-d')) $error('La autorización ya estaría vencida.');
        if((new DateTime($d['desde']))->diff(new DateTime($d['hasta']))->days>=self::MAX_DIAS) $error('Una autorización puede durar hasta '.self::MAX_DIAS.' días.');
        (new Visita())->create($d,Auth::user()['id']);
        $aviso=(new Alerta())->aviso([$d['cedula'],$d['placa']]);
        $this->redirect('/visitas?ok='.urlencode('Visita anotada ✓').($aviso?'&err='.urlencode($aviso):''));
    }
    public function cancelar(): void {
        Auth::require();
        $id=(int)($_POST['id']??0);
        if($id)(new Visita())->cancelar($id);
        $this->redirect('/visitas?ok='.urlencode('Visita cancelada.'));
    }
    // AJAX: autorizaciones de hoy para lo que el guardia está registrando
    public function vigentes(): void {
        Auth::require();
        $visitas=(new Visita())->buscar(['id'=>(int)$this->get('id'),'casa'=>$this->get('casa'),'nombre'=>$this->get('nombre'),
            'ci'=>$this->get('ci'),'placa'=>$this->get('placa')]);
        foreach($visitas as &$v){
            $v['alerta']=(new Alerta())->aviso([$v['cedula'],$v['placa']]);
            $v['ingreso_hoy']=$v['ultimo_ingreso']&&substr($v['ultimo_ingreso'],0,10)===date('Y-m-d')?substr($v['ultimo_ingreso'],11,5):'';
        }
        unset($v);
        $this->json(['success'=>true,'data'=>$visitas]);
    }
}
