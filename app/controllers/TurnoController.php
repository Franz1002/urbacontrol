<?php
class TurnoController extends Controller {
    private const POR_PAGINA = 20;
    public function index(): void {
        Auth::require();
        $user=Auth::user(); $m=new Turno(); $ahora=date('Y-m-d H:i:s');
        $success=$_GET['ok']??''; $error=$_GET['err']??'';
        $pendientes=[]; $historial=[]; $resumen=null; $desde=''; $ultimo=null; $pag=$paginas=1;
        try {
            $pendientes=$m->porRecibir($user['id']);
            $ultimo=$m->ultimo();
            $desde=$ultimo['entregado_en']??date('Y-m-d 00:00:00');
            $resumen=$m->resumen($desde,$ahora);
            if (Auth::isAdmin()) {
                $paginas=max(1,(int)ceil($m->contar()/self::POR_PAGINA));
                $pag=min($paginas,max(1,(int)($_GET['pag']??1)));
                $historial=$m->historial(self::POR_PAGINA,($pag-1)*self::POR_PAGINA);
            }
        } catch (PDOException $e) {
            if ($e->getCode()!=='42S02') throw $e;
            $error='Falta la tabla de turnos. Ejecuta migracion_turnos.sql en phpMyAdmin.';
        }
        $this->view('turno',compact('user','pendientes','ultimo','desde','resumen','historial','pag','paginas','success','error'));
    }
    public function entregar(): void {
        Auth::require();
        $user=Auth::user(); $m=new Turno(); $ahora=date('Y-m-d H:i:s');
        $ultimo=$m->ultimo();
        // Evita entregas repetidas por doble clic
        if($ultimo&&(int)$ultimo['entregado_por']===(int)$user['id']&&time()-strtotime($ultimo['entregado_en'])<120)
            $this->redirect('/turno?err='.urlencode('Ya entregaste el turno hace un momento.'));
        $novedades=mb_substr($this->post('novedades'),0,2000)?:'Sin novedades.';
        $m->entregar($user,$ultimo['entregado_en']??date('Y-m-d 00:00:00'),$ahora,$novedades);
        $this->redirect('/turno?ok='.urlencode('Turno entregado. Pulsa "Salir" para que el siguiente guardia entre con su usuario.'));
    }
    public function recibir(): void {
        Auth::require();
        $ok=(new Turno())->recibir((int)($_POST['id']??0),Auth::user());
        $this->redirect($ok?'/turno?ok='.urlencode('Turno recibido ✓'):'/turno?err='.urlencode('Ese turno ya fue recibido.'));
    }
}
