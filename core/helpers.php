<?php

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = '/'): string
{
    return BASE_URL . $path;
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function rupiah(int|float|string $number): string
{
    return 'Rp ' . number_format((float) $number, 0, ',', '.');
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . csrf_token() . '">';
}

// Ambil input teks dengan aman (array ditolak).
function input(array $source, string $key): string
{
    $value = $source[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = compact('type', 'message');
}

function abort(int $code): never
{
    http_response_code($code);
    $messages = [
        403 => 'Kamu tidak punya akses ke halaman ini.',
        404 => 'Halaman tidak ditemukan.',
        400 => 'Sesi form sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.',
    ];
    Controller::render('errors/error', ['title' => "Error $code", 'code' => $code, 'message' => $messages[$code] ?? '']);
    exit;
}

// Gambar kecil pengganti foto barang, sesuai kategori.
function icon(string $category): string
{
    return ['Kamera' => '📷', 'Lensa' => '🔭', 'Aksesori' => '🎀', 'Memori' => '💾'][$category] ?? '📦';
}
