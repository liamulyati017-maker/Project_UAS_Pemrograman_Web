<?php
declare(strict_types=1);

// Front controller: satu pintu masuk untuk semua request.
date_default_timezone_set('Asia/Jakarta');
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

$router->get('/keranjang', [CartController::class, 'index']);
$router->post('/keranjang/tambah/{id}', [CartController::class, 'add']);
$router->post('/keranjang/ubah/{id}', [CartController::class, 'update']);
$router->get('/checkout', [CartController::class, 'checkout']);
$router->post('/checkout', [CartController::class, 'store']);

$router->get('/pesanan', [OrderController::class, 'index']);
$router->get('/pesanan/cek', [OrderController::class, 'check']);
$router->get('/pesanan/{id}', [OrderController::class, 'show']);
$router->post('/pesanan/bayar/{id}', [OrderController::class, 'pay']);
$router->post('/pesanan/konfirmasi/{id}', [OrderController::class, 'confirm']);
$router->post('/pesanan/selesai/{id}', [OrderController::class, 'finish']);
$router->post('/pesanan/batal/{id}', [OrderController::class, 'cancel']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
