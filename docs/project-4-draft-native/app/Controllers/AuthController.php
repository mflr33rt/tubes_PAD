<?php
/**
 * File 17 — app/Controllers/AuthController.php
 * Halaman login dan proses logout.
 */

declare(strict_types=1);

class AuthController extends BaseController
{
    public function login(): void
    {
        if ($this->user !== null) {
            $this->redirect('dashboard');
        }

        $error = null;
        $email = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePost();
            $email = $this->input('email');
            if ($this->auth->login($email, (string) ($_POST['password'] ?? '')) !== null) {
                $this->redirect('dashboard');
            }
            $error = 'Email atau password salah, atau akun tidak aktif.';
        }

        $this->render('login_view', ['pageTitle' => 'Masuk', 'error' => $error, 'email' => $email]);
    }

    public function logout(): void
    {
        $this->requirePost();
        $this->auth->logout();
        $this->redirect('login');
    }
}
