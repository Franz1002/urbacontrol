<?php
class AuthController extends Controller {
    public function loginView(): void {
        if (Auth::check()) $this->redirect('/dashboard');
        $errorMsg = '';
        require __DIR__ . '/../views/layouts/login.php';
    }
    public function login(): void {
        $usuario  = $this->post('usuario');
        $password = $_POST['password'] ?? '';
        $errorMsg = '';
        if (!$usuario || !$password) {
            $errorMsg = 'Ingresa usuario y contraseña.';
        } else {
            $user = (new Usuario())->findByCredentials($usuario, $password);
            if ($user) {
                Auth::login(['id'=>$user['id'],'nombre'=>$user['nombre'],'usuario'=>$user['usuario'],'rol'=>$user['rol']]);
                $this->redirect('/dashboard');
            } else {
                $errorMsg = 'Usuario o contraseña incorrectos.';
            }
        }
        require __DIR__ . '/../views/layouts/login.php';
    }
    public function logout(): void { Auth::logout(); $this->redirect('/'); }
}
