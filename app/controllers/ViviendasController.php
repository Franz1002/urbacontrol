<?php
class ViviendasController extends Controller {
    public function index(): void {
        Auth::requireAdmin();
        $viviendas=(new Vivienda())->getAll();
        $success=$_GET['ok']??''; $error=$_GET['err']??'';
        $this->view('viviendas',compact('viviendas','success','error'));
    }
    public function crear(): void {
        Auth::requireAdmin();
        $numero=$this->post('numero');
        if(!$numero) $this->redirect('/viviendas?err='.urlencode('Número de casa obligatorio.'));
        $m=new Vivienda();
        if($m->existe($numero)) $this->redirect('/viviendas?err='.urlencode("Casa '$numero' ya existe."));
        $m->create($numero,$this->nombrePropio($this->post('propietario')),$this->post('telefono'));
        $this->redirect('/viviendas?ok='.urlencode('Vivienda agregada ✓'));
    }
    public function editar(): void {
        Auth::requireAdmin();
        $id=(int)($_POST['id']??0);
        if(!$id) $this->redirect('/viviendas?err='.urlencode('ID inválido.'));
        (new Vivienda())->update($id,$this->nombrePropio($this->post('propietario')),$this->post('telefono'));
        $this->redirect('/viviendas?ok='.urlencode('Vivienda actualizada ✓'));
    }
    public function eliminar(): void {
        Auth::requireAdmin();
        $id=(int)($_POST['id']??0);
        if($id)(new Vivienda())->delete($id);
        $this->redirect('/viviendas?ok='.urlencode('Vivienda eliminada.'));
    }
}
