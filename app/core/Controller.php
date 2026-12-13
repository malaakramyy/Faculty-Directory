<?php
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Validator.php';

/** Base class of all controllers: rendering views, redirects, flash messages, admin protection. */
abstract class Controller
{
    /** Show a view inside the page layout. $data keys become variables in the view. */
    protected function render(string $view, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    protected function redirect(string $route, array $params = []): void
    {
        header('Location: ' . url($route, $params));
        exit;
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /** Success / error message shown after the next page loads (FR-27). */
    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /** Route guard: only logged-in administrators may continue (FR-14). */
    protected function requireAdmin(): void
    {
        if (!Auth::check()) {
            $this->flash('warning', 'Please log in as administrator first.');
            $this->redirect('auth/login');
        }
    }

    protected function notFound(string $what = 'Record'): void
    {
        http_response_code(404);
        $this->render('layout/notfound', ['pageTitle' => 'Not found', 'what' => $what]);
        exit;
    }
}
