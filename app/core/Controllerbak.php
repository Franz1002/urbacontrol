<?php
class Controller {
    protected function view(string $view, array $data = []): void {
        extract($data);
        $content = __DIR__ . '/../views/' . $view . '.php';
        if (!file_exists($content)) die("Vista no encontrada: $view");
        require __DIR__ . '/../views/layouts/main.php';
    }
    protected function redirect(string $path): void {
        header('Location: ' . APP_URL . $path); exit;
    }
    protected function json(mixed $data, int $code = 200): void {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data); exit;
    }
    protected function clean(string $v): string {
        return trim(htmlspecialchars($v, ENT_QUOTES, 'UTF-8'));
    }
    protected function post(string $key, string $default = ''): string {
        return $this->clean($_POST[$key] ?? $default);
    }
    protected function get(string $key, string $default = ''): string {
        return $this->clean($_GET[$key] ?? $default);
    }
}
