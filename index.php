<?php
declare(strict_types=1);

// Front controller: satu pintu masuk untuk semua request.
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

define('ROOT', __DIR__);
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

require ROOT . '/core/helpers.php';

// Autoload class OOP dari folder core, controllers, dan models.
spl_autoload_register(function (string $class): void {
    foreach (['core', 'app/controllers', 'app/models'] as $dir) {
        $file = ROOT . "/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    http_response_code(500);
    echo 'Terjadi kesalahan pada server. Pastikan database sudah diimport dan config/config.php benar.';
});

$router = new Router();

$router->get('/', [ProductController::class, 'home']);

$router->get('/login', [AuthController::class, 'form']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/barang', [ProductController::class, 'index']);
$router->get('/barang/tambah', [ProductController::class, 'create']);
$router->post('/barang/tambah', [ProductController::class, 'store']);
$router->get('/barang/ubah/{id}', [ProductController::class, 'edit']);
$router->post('/barang/ubah/{id}', [ProductController::class, 'update']);
$router->post('/barang/hapus/{id}', [ProductController::class, 'destroy']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
