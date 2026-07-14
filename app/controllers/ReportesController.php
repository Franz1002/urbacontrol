<?php
class ReportesController extends Controller {
    public function index(): void {
        Auth::requireAdmin();
        $f=['casa'=>$this->get('casa'),'nombre'=>$this->get('nombre'),'placa'=>$this->get('placa'),
            'ci'=>$this->get('ci'),'activo'=>$_GET['activo']??'','desde'=>$this->get('desde'),
            'hasta'=>$this->get('hasta'),'tipo'=>$this->get('tipo')];
        $taxi=new IngresoTaxi(); $pie=new IngresoPie();
        $totalTaxi=$taxi->countTotal(); $totalPie=$pie->countTotal();
        $hoyTaxi=$taxi->countHoy(); $hoyPie=$pie->countHoy();
        $registros=[];
        if($f['tipo']!=='pie')  $registros=array_merge($registros,$taxi->filtrar($f));
        if($f['tipo']!=='taxi') $registros=array_merge($registros,$pie->filtrar($f));
        usort($registros,fn($a,$b)=>strtotime($b['hora_ingreso'])-strtotime($a['hora_ingreso']));
        $topCasas=$this->topCasas();
        $casas=(new Vivienda())->getNumeros();
        $this->view('reportes',compact('f','registros','casas','totalTaxi','totalPie','hoyTaxi','hoyPie','topCasas'));
    }
    private function topCasas(): array {
        return (new IngresoTaxi())->query(
            "SELECT numero_casa AS casa,COUNT(*) AS total,SUM(tipo='taxi') AS taxi,SUM(tipo='pie') AS pie
             FROM (SELECT numero_casa,'taxi' AS tipo FROM ingresos_taxi
                   UNION ALL SELECT numero_casa,'pie' FROM ingresos_pie) t
             GROUP BY numero_casa ORDER BY total DESC LIMIT 10"
        );
    }
    public function datos(): void {
        Auth::requireAdmin();
        $f=['casa'=>$this->get('casa'),'nombre'=>$this->get('nombre'),'placa'=>$this->get('placa'),
            'ci'=>$this->get('ci'),'activo'=>$_GET['activo']??'','desde'=>$this->get('desde'),
            'hasta'=>$this->get('hasta'),'tipo'=>$this->get('tipo')];
        $taxi=new IngresoTaxi(); $pie=new IngresoPie();
        $data=[];
        if($f['tipo']!=='pie')  $data=array_merge($data,$taxi->filtrar($f));
        if($f['tipo']!=='taxi') $data=array_merge($data,$pie->filtrar($f));
        usort($data,fn($a,$b)=>strtotime($b['hora_ingreso'])-strtotime($a['hora_ingreso']));
        $this->json(['success'=>true,'data'=>$data]);
    }
    public function buscarPlaca(): void {
        Auth::require();
        $this->json(['success'=>true,'data'=>(new IngresoTaxi())->buscarPlaca($this->get('placa'))]);
    }
    public function buscarEmpresa(): void {
        Auth::require();
        $this->json(['success'=>true,'data'=>(new IngresoTaxi())->buscarEmpresas($this->get('q'))]);
    }
    public function buscarCI(): void {
        Auth::require();
        $this->json(['success'=>true,'data'=>(new IngresoPie())->buscarCI($this->get('q'),$this->get('tipo'))]);
    }
}
