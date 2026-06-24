<?php
class BuscarController extends Controller {
    public function index(): void {
        Auth::require();
        $f=['casa'=>$this->get('casa'),'nombre'=>$this->get('nombre'),'placa'=>$this->get('placa'),
            'ci'=>$this->get('ci'),'desde'=>$this->get('desde'),'hasta'=>$this->get('hasta')];
        $buscado=(bool)array_filter($f); $registros=[];
        if($buscado){
            $registros=array_merge((new IngresoTaxi())->filtrar($f),(new IngresoPie())->filtrar($f));
            usort($registros,fn($a,$b)=>strtotime($b['hora_ingreso'])-strtotime($a['hora_ingreso']));
        }
        $casas=(new Vivienda())->getNumeros();
        $this->view('buscar',compact('f','registros','buscado','casas'));
    }
}
