<?php
require_once "models/UserModel.php";
require_once "views/UserView.php";
require_once "helpers/Auth.php";

class UserController
{
    private UserModel $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new UserModel($pdo);
    }

    public function handleRequest(string $view): void
    {
        Auth::requireAdmin();

        if (isset($_GET['delete'])) {
            $id = (int)$_GET['delete'];
            if ($id !== (int)$_SESSION['user_id']) {
                $this->model->delete($id);
            }
            header("Location: index.php?view=users");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update-user'])) {
            $id        = (int)$_POST['id'];
            $privilege = $_POST['privilege'] ?? 'user';
            $name      = trim($_POST['name'] ?? '');

            if (in_array($privilege, ['admin', 'editor', 'user']) && $name !== '') {
                $this->model->updateName($id, $name);
                $this->model->updatePrivilege($id, $privilege);
            }
            header("Location: index.php?view=users");
            exit;
        }

        switch ($view) {

            case 'users':
                $users = $this->model->getAll();
                UserView::list($users);
                break;

            case 'edit-user':
                $user = $this->model->findById((int)$_GET['id']);
                UserView::editForm($user);
                break;
        }
    }
}
