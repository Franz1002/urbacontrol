<?php
class Router
{
    private array $routes = [];

    public function get(string $path, string $ctrl, string $method): void
    {
        $this->routes['GET'][$path] = [$ctrl, $method];
    }
    public function post(string $path, string $ctrl, string $method): void
    {
        $this->routes['POST'][$path] = [$ctrl, $method];
    }
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $script = dirname($_SERVER['SCRIPT_NAME']);
        $base   = rtrim($script === '/' ? '' : $script, '/');
        $path   = '/' . ltrim(substr($uri, strlen($base)), '/');
        $path = ($path === '' ? '/' : rtrim($path, '/')) ?: '/';
        if (isset($this->routes[$method][$path])) {
            [$ctrl, $action] = $this->routes[$method][$path];
            $file = __DIR__ . '/../controllers/' . $ctrl . '.php';
            if (file_exists($file)) {
                require_once $file;
                $obj = new $ctrl();
                $obj->$action();
            } else {
                $this->error("Controlador no encontrado: $ctrl");
            }
        } else {
            // Intentar ruta sin trailing slash
            $alt = rtrim($path, '/') ?: '/';
            if ($alt !== $path && isset($this->routes[$method][$alt])) {
                [$ctrl, $action] = $this->routes[$method][$alt];
                require_once __DIR__ . '/../controllers/' . $ctrl . '.php';
                (new $ctrl())->$action();
            } else {
                http_response_code(404);
                $this->error("Ruta no encontrada: $method $path");
            }
        }
    }
    private function error(string $msg): void
    {
        echo '<div style="font-family:sans-serif;padding:40px;color:#f85149;background:#0d1117;min-height:100vh">
              <h2>Error 404</h2><p style="color:#8b949e">' . htmlspecialchars($msg) . '</p>
              <a href="' . APP_URL . '/dashboard" style="color:#58a6ff">← Volver al panel</a></div>';
    }
}
