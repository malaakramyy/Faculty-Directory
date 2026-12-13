<?php
require_once __DIR__ . '/../core/Controller.php';

/** UC-07 Admin login and UC-08 Admin logout */
class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect('dashboard/index');
        }
        if ($this->isPost()) {
            $username = Validator::clean($_POST['username'] ?? '');
            $password = (string) ($_POST['password'] ?? '');
            if (Auth::login($username, $password)) {
                $this->flash('success', 'Welcome, ' . Auth::name() . '.');
                $this->redirect('dashboard/index');
            }
            // generic message: does not say which field was wrong (FR-13)
            $this->flash('danger', 'Invalid username or password.');
            $this->redirect('auth/login');
        }
        $this->render('auth/login', ['pageTitle' => 'Administrator login']);
    }

    public function logout(): void
    {
        Auth::logout();
        session_start();                       // new session only to carry the message
        $this->flash('success', 'You have been logged out.');
        $this->redirect('auth/login');
    }
}
