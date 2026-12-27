<?php

class Controller
{
    // Menampilkan view di dalam layout (header + footer).
    public static function render(string $view, array $data = []): void
    {
        extract($data);
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        require ROOT . '/app/views/layout/header.php';
        require ROOT . "/app/views/$view.php";
        require ROOT . '/app/views/layout/footer.php';
    }
}
