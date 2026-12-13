<?php
/**
 * Front controller router.
 * URL format:  index.php?r=controller/action   (example: index.php?r=faculty/edit&id=3)
 * "faculty" becomes FacultyController and "edit" becomes the method edit().
 */
class Router
{
    public function dispatch(): void
    {
        $route = $_GET['r'] ?? 'directory/home';
        $parts = explode('/', $route);
        $controllerName = preg_replace('/[^a-z]/', '', strtolower($parts[0] ?? ''));
        $action         = preg_replace('/[^a-zA-Z]/', '', $parts[1] ?? 'index');

        $class = ucfirst($controllerName) . 'Controller';
        $file  = __DIR__ . '/../controllers/' . $class . '.php';

        if ($controllerName === '' || !is_file($file)) {
            $this->notFound();
            return;
        }
        require_once $file;
        $controller = new $class();

        if ($action === '' || !method_exists($controller, $action) || str_starts_with($action, '__')) {
            $this->notFound();
            return;
        }
        $controller->$action();
    }

    private function notFound(): void
    {
        http_response_code(404);
        $pageTitle = 'Page not found';
        require __DIR__ . '/../views/layout/header.php';
        echo '<div class="alert alert-warning">Page not found.</div>';
        require __DIR__ . '/../views/layout/footer.php';
    }
}
