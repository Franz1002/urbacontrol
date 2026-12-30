<?php
class UsuariosController extends Controller {
    public function index(): void {
        Auth::requireAdmin();
        $usuarios=(new Usuario())->getAll();
        $success=$_GET['ok']??''; $error=$_GET['err']??'';
        $this->view('usuarios',compact('usuarios','success','error'));
    }
    public function crear(): void {
        Auth::requireAdmin();
        $nombre=$this->nombrePropio($this->post('nombre')); $usuario=$this->post('usuario');
        $password=$_POST['password']??''; $rol=$this->post('rol');
        if(!$nombre||!$usuario||!$password) $this->redirect('/usuarios?err='.urlencode('Todos los campos son obligatorios.'));
        if(strlen($password)<4) $this->redirect('/usuarios?err='.urlencode('Contraseña mínimo 4 caracteres.'));
        if(!in_array($rol,['admin','guardia'])) $this->redirect('/usuarios?err='.urlencode('Rol inválido.'));
        $m=new Usuario();
        if($m->existe($usuario)) $this->redirect('/usuarios?err='.urlencode("Usuario '$usuario' ya existe."));
        $m->create($nombre,$usuario,$password,$rol);
        $this->redirect('/usuarios?ok='.urlencode('Usuario creado ✓'));
    }
    public function editar(): void {
        Auth::requireAdmin();
        $id=(int)($_POST['id']??0); $nombre=$this->nombrePropio($this->post('nombre')); $rol=$this->post('rol');
        if(!$id||!$nombre) $this->redirect('/usuarios?err='.urlencode('Datos inválidos.'));
        (new Usuario())->update($id,$nombre,$rol);
        $this->redirect('/usuarios?ok='.urlencode('Usuario actualizado ✓'));
    }
    public function toggleActivo(): void {
        Auth::requireAdmin();
        $id=(int)($_POST['id']??0);
        if($id===Auth::user()['id']) $this->redirect('/usuarios?err='.urlencode('No puedes desactivar tu propia cuenta.'));
        if($id)(new Usuario())->toggle($id);
        $this->redirect('/usuarios?ok='.urlencode('Estado actualizado ✓'));
    }
    public function cambiarPassword(): void {
        Auth::requireAdmin();
        $id=(int)($_POST['id']??0); $password=$_POST['password']??'';
        if(!$id||strlen($password)<4) $this->redirect('/usuarios?err='.urlencode('Contraseña inválida (mín. 4 caracteres).'));
        (new Usuario())->updatePassword($id,$password);
        $this->redirect('/usuarios?ok='.urlencode('Contraseña actualizada ✓'));
    }
    public function eliminar(): void {
        Auth::requireAdmin();
        $id=(int)($_POST['id']??0);
        if($id===Auth::user()['id']) $this->redirect('/usuarios?err='.urlencode('No puedes eliminar tu propia cuenta.'));
        if($id)(new Usuario())->delete($id);
        $this->redirect('/usuarios?ok='.urlencode('Usuario eliminado.'));
    }
}
