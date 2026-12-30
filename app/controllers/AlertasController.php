<?php
class AlertasController extends Controller {
    public function index(): void {
        Auth::requireAdmin();
        $success=$_GET['ok']??''; $error=$_GET['err']??'';
        try {
            $alertas=(new Alerta())->getAll();
        } catch (PDOException $e) {
            if ($e->getCode()!=='42S02') throw $e;
            $alertas=[]; $error='Falta la tabla de alertas. Ejecuta migracion_alertas.sql en phpMyAdmin.';
        }
        $this->view('alertas',compact('alertas','success','error'));
    }
    public function crear(): void {
        Auth::requireAdmin();
        $tipo=$this->post('tipo'); $valor=Alerta::normalizar($this->post('valor'));
        $nombre=mb_substr($this->nombrePropio($this->post('nombre')),0,100); $motivo=mb_substr($this->post('motivo'),0,200);
        if(!in_array($tipo,['placa','cedula'])) $this->redirect('/alertas?err='.urlencode('Tipo inválido.'));
        if(strlen($valor)<4||strlen($valor)>20) $this->redirect('/alertas?err='.urlencode('La placa o cédula debe tener entre 4 y 20 letras o números.'));
        if(!$motivo) $this->redirect('/alertas?err='.urlencode('El motivo es obligatorio.'));
        $m=new Alerta();
        if($m->existe($valor)) $this->redirect('/alertas?err='.urlencode("$valor ya está en la lista."));
        $m->create($tipo,$valor,$nombre,$motivo,Auth::user()['id']);
        $this->redirect('/alertas?ok='.urlencode('Alerta agregada ✓'));
    }
    public function toggleActivo(): void {
        Auth::requireAdmin();
        $id=(int)($_POST['id']??0);
        if($id)(new Alerta())->toggle($id);
        $this->redirect('/alertas?ok='.urlencode('Estado actualizado ✓'));
    }
    public function eliminar(): void {
        Auth::requireAdmin();
        $id=(int)($_POST['id']??0);
        if($id)(new Alerta())->delete($id);
        $this->redirect('/alertas?ok='.urlencode('Alerta eliminada.'));
    }
    // AJAX: lo consulta el guardia mientras escribe la placa o la cédula
    public function verificar(): void {
        Auth::require();
        $this->json(['success'=>true,'aviso'=>(new Alerta())->aviso([$this->get('placa'),$this->get('ci')])]);
    }
}
