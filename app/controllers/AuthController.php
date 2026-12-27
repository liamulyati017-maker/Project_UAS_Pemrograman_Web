<?php

class AuthController extends Controller
{
    public function form(string $error = '', string $username = ''): void
    {
        if (Auth::user()) {
            redirect('/');
        }
        self::render('auth/login', ['title' => 'Masuk', 'error' => $error, 'username' => $username]);
    }

    public function login(): void
    {
        $username = input($_POST, 'username');
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $user = (new User())->findByUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->form('Username atau password salah.', $username);
            return;
        }

        Auth::login($user);
        flash('success', 'Selamat datang, ' . $user['name'] . '!');
        redirect('/');
    }

    public function logout(): void
    {
        Auth::logout();
        flash('success', 'Kamu sudah keluar.');
        redirect('/login');
    }
}
