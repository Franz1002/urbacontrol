<?php
class HistorialController extends Controller {
    private const POR_PAGINA = 50;
    private const FILTROS = ['casa','nombre','placa','ci','activo','desde','hasta','tipo'];
    public function index(): void {
        Auth::require();
        $f=['casa'=>$this->get('casa'),'nombre'=>$this->get('nombre'),'placa'=>$this->get('placa'),
            'ci'=>$this->get('ci'),'activo'=>$_GET['activo']??'','desde'=>$this->get('desde'),
            'hasta'=>$this->get('hasta'),'tipo'=>$this->get('tipo')];
        $registros=[];
        if($f['tipo']!=='pie')  $registros=array_merge($registros,(new IngresoTaxi())->filtrar($f));
        if($f['tipo']!=='taxi') $registros=array_merge($registros,(new IngresoPie())->filtrar($f));
        usort($registros,fn($a,$b)=>strtotime($b['hora_ingreso'])-strtotime($a['hora_ingreso']));
        $total=count($registros);
        $paginas=max(1,(int)ceil($total/self::POR_PAGINA));
        $pag=min($paginas,max(1,(int)($_GET['pag']??1)));
        $registros=array_slice($registros,($pag-1)*self::POR_PAGINA,self::POR_PAGINA);
        // Dirección de una página conservando los filtros
        $enlace=fn(int $n)=>http_build_query(array_filter($f,fn($v)=>$v!=='')+['pag'=>$n]);
        $casas=(new Vivienda())->getNumeros();
        $success=$_GET['ok']??''; $error=$_GET['err']??'';
        $this->view('historial',compact('registros','total','pag','paginas','enlace','casas','f','success','error'));
    }
    public function salida(): void {
        Auth::require();
        $id=(int)($_POST['id']??0); $tipo=$_POST['tipo']??'';
        if(!$id||!in_array($tipo,['taxi','pie'])) $this->redirect('/historial?err='.urlencode('Datos incorrectos.'));
        $tipo==='taxi'?(new IngresoTaxi())->registrarSalida($id):(new IngresoPie())->registrarSalida($id);
        // Volver a la misma página y filtros donde estaba el guardia
        parse_str($_POST['volver']??'',$q);
        $q=array_intersect_key($q,array_flip([...self::FILTROS,'pag']));
        $this->redirect('/historial?'.http_build_query($q+['ok'=>'Salida registrada ✓']));
    }
}
