<?php
require_once "controllers/SubjectController.php";
require_once "controllers/ClassController.php";
require_once "controllers/StudentController.php";
require_once "controllers/MarkController.php";
require_once "controllers/MaintenanceController.php";
require_once "controllers/ListsController.php";
require_once "controllers/RegisterController.php";
require_once "controllers/UserController.php";
require_once "helpers/Auth.php";
require_once "views/HomeView.php";
require_once "views/RegisterView.php";

class Router
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function handle(string $view): void
    {
        switch ($view) {

            case 'subjects':
            case 'classes':
            case 'students':
            case 'marks':
            case 'lists':
                Auth::requireLogin();
                $this->dispatchDataView($view);
                break;

            case 'add-subject':
            case 'edit-subject':
            case 'add-class':
            case 'edit-class':
            case 'add-student':
            case 'edit-student':
            case 'add-mark':
            case 'edit-mark':
                Auth::requireEdit();
                $this->dispatchDataView($view);
                break;

            case 'maintenance':
            case 'maintenance-subjects':
            case 'maintenance-classes':
            case 'maintenance-students':
            case 'maintenance-marks':
                Auth::requireEdit();
                $controller = new MaintenanceController($this->pdo);
                $controller->handleRequest($view);
                break;

            case 'users':
            case 'edit-user':
                Auth::requireAdmin();
                $controller = new UserController($this->pdo);
                $controller->handleRequest($view);
                break;

            case 'register':
            case 'verify':
            case 'login':
            case 'logout':
            case 'profile':
                $controller = new RegisterController($this->pdo);
                $controller->handleRequest($view);
                break;

            default:
                HomeView::render();
        }
    }

    private function dispatchDataView(string $view): void
    {
        if (in_array($view, ['subjects', 'add-subject', 'edit-subject'])) {
            (new SubjectController($this->pdo))->handleRequest($view);
        } elseif (in_array($view, ['classes', 'add-class', 'edit-class'])) {
            (new ClassController($this->pdo))->handleRequest($view);
        } elseif (in_array($view, ['students', 'add-student', 'edit-student'])) {
            (new StudentController($this->pdo))->handleRequest($view);
        } elseif (in_array($view, ['marks', 'add-mark', 'edit-mark'])) {
            (new MarkController($this->pdo))->handleRequest($view);
        } elseif ($view === 'lists') {
            (new ListsController($this->pdo))->handleRequest($view);
        }
    }
}
