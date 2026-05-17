<?php
require_once "models/UserModel.php";
require_once "helpers/Mailer.php";
require_once "views/RegisterView.php";
require_once "views/LoginView.php";
require_once "views/ProfileView.php";

class RegisterController
{
    private UserModel $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new UserModel($pdo);
    }

    public function handleRequest(string $view): void
    {
        switch ($view) {

            case 'register':
                $this->handleRegister();
                break;

            case 'verify':
                $this->handleVerify();
                break;

            case 'login':
                $this->handleLogin();
                break;

            case 'logout':
                $this->handleLogout();
                break;

            case 'profile':
                $this->handleProfile();
                break;
        }
    }



    private function handleRegister(): void
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
            $name      = trim($_POST['name']      ?? '');
            $email     = trim($_POST['email']     ?? '');
            $password  = $_POST['password']       ?? '';
            $password2 = $_POST['password2']      ?? '';

            if ($name === '' || $email === '' || $password === '') {
                $error = 'Minden mező kitöltése kötelező.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Érvénytelen e-mail cím.';
            } elseif (strlen($password) < 6) {
                $error = 'A jelszónak legalább 6 karakter hosszúnak kell lennie.';
            } elseif ($password !== $password2) {
                $error = 'A két jelszó nem egyezik.';
            } elseif ($this->model->findByEmail($email) !== null) {
                $error = 'Ez az e-mail cím már regisztrált.';
            } else {
                $token = bin2hex(random_bytes(32));
                $this->model->create($name, $email, $password, $token);
                try {
                    Mailer::sendVerification($email, $name, $token);
                    RegisterView::renderSuccess($email);
                } catch (\Exception $e) {
                    RegisterView::renderSuccess($email, 'Az e-mail küldése sikertelen, de a fiók létrejött. Hiba: ' . $e->getMessage());
                }
                return;
            }
        }

        RegisterView::render($error);
    }



    private function handleVerify(): void
    {
        $token = $_GET['token'] ?? '';

        if ($token === '' || !$this->model->verify($token)) {
            RegisterView::renderVerifyFail();
            return;
        }

        RegisterView::renderVerifyOk();
    }



    private function handleLogin(): void
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
            $email    = trim($_POST['email']    ?? '');
            $password = $_POST['password']      ?? '';
            $user     = $this->model->findByEmail($email);

            if (!$user || !password_verify($password, $user['password'])) {
                $error = 'Hibás e-mail cím vagy jelszó.';
            } elseif (!$user['verified']) {
                $error = 'A fiók még nincs megerősítve. Ellenőrizze e-mail fiókját.';
            } else {
                $_SESSION['user_id']        = $user['id'];
                $_SESSION['user_name']      = $user['name'];
                $_SESSION['user_privilege'] = $user['privilege'];
                header("Location: index.php?view=home");
                exit;
            }
        }

        LoginView::render($error);
    }



    private function handleLogout(): void
    {
        session_destroy();
        header("Location: index.php?view=home");
        exit;
    }



    private function handleProfile(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?view=login");
            exit;
        }

        $userId  = (int)$_SESSION['user_id'];
        $message = null;
        $error   = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['update-name'])) {
                $name = trim($_POST['name'] ?? '');
                if ($name === '') {
                    $error = 'A név nem lehet üres.';
                } else {
                    $this->model->updateName($userId, $name);
                    $_SESSION['user_name'] = $name;
                    $message = 'A név sikeresen módosítva.';
                }
            }

            if (isset($_POST['update-password'])) {
                $currentPw = $_POST['current_password'] ?? '';
                $pw        = $_POST['password']         ?? '';
                $pw2       = $_POST['password2']        ?? '';
                $user      = $this->model->findById($userId);

                if (!password_verify($currentPw, $user['password'])) {
                    $error = 'A jelenlegi jelszó helytelen.';
                } elseif (strlen($pw) < 6) {
                    $error = 'Az új jelszónak legalább 6 karakter hosszúnak kell lennie.';
                } elseif ($pw !== $pw2) {
                    $error = 'A két új jelszó nem egyezik.';
                } else {
                    $this->model->updatePassword($userId, $pw);
                    $message = 'A jelszó sikeresen módosítva.';
                }
            }
        }

        $user = $this->model->findById($userId);
        ProfileView::render($user, $message, $error);
    }
}
