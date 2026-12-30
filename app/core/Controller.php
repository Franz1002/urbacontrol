<?php
class Controller {

    // ─── Verificación de licencia ──────────────────────────────────────────────
    protected function verificarLicencia(): void {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
                DB_USER,
                DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            $stmt = $pdo->query("SELECT fecha_expiracion, activo FROM _cfg_sys WHERE id = 1 LIMIT 1");
            $row  = $stmt->fetch(PDO::FETCH_ASSOC);

            $vencida = !$row
                    || (int)$row['activo'] === 0
                    || strtotime($row['fecha_expiracion']) < time();

            if ($vencida) {
                // Limpia sesión y redirige a pantalla de licencia
                session_unset();
                session_destroy();
                header('Location: ' . APP_URL . '/licencia.php');
                exit;
            }
        } catch (PDOException $e) {
            // Si la tabla no existe aún (instalación nueva), se deja pasar
            // para que setup.php pueda correr sin bloquearse
        }
    }

    // ─── Vistas ───────────────────────────────────────────────────────────────
    protected function view(string $view, array $data = []): void {
        $this->verificarLicencia();
        extract($data);
        $content = __DIR__ . '/../views/' . $view . '.php';
        if (!file_exists($content)) die("Vista no encontrada: $view");
        require __DIR__ . '/../views/layouts/main.php';
    }

    protected function redirect(string $path): void {
        header('Location: ' . APP_URL . $path); exit;
    }

    protected function json(mixed $data, int $code = 200): void {
        $this->verificarLicencia();
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data); exit;
    }

    protected function clean(string $v): string {
        // Se guarda el texto tal cual; se escapa al mostrarlo (htmlspecialchars / js() / esc())
        return trim($v);
    }

    // Valor listo para usarse como argumento JS dentro de un atributo HTML (onclick="...")
    protected function js(mixed $v): string {
        return htmlspecialchars(json_encode($v, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
    }

    // Primera letra de cada palabra en mayúscula, respetando tildes y ñ
    protected function nombrePropio(string $v): string {
        return preg_replace_callback(
            '/(^|[^\p{L}\p{N}])(\p{L})/u',
            fn($m) => $m[1] . mb_strtoupper($m[2], 'UTF-8'),
            mb_strtolower($v, 'UTF-8')
        ) ?? $v;
    }

    protected function post(string $key, string $default = ''): string {
        return $this->clean($_POST[$key] ?? $default);
    }

    protected function get(string $key, string $default = ''): string {
        return $this->clean($_GET[$key] ?? $default);
    }
}
