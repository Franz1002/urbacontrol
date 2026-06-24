<?php
class DashboardController extends Controller {
    public function index(): void {
        Auth::require();
        $taxi = new IngresoTaxi(); $pie = new IngresoPie();
        $taxiHoy = $taxi->countHoy(); $pieHoy = $pie->countHoy();
        $totalHoy = $taxiHoy + $pieHoy;
        $activos = array_merge($taxi->getActivos(), $pie->getActivos());
        $totalActivos = count($activos);
        $t = $taxi->filtrar([]); $p = $pie->filtrar([]);
        $ultimos = array_merge($t, $p);
        usort($ultimos, fn($a,$b) => strtotime($b['hora_ingreso']) - strtotime($a['hora_ingreso']));
        $ultimos = array_slice($ultimos, 0, 10);
        $this->view('dashboard', compact('taxiHoy','pieHoy','totalHoy','totalActivos','ultimos'));
    }
}
