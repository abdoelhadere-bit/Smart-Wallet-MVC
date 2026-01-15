<?php
declare(strict_types=1);

require __DIR__ . '/../models/UserRepository.php';

class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->view('auth/login', ['error' => null]);
    }

    public function showRegister(): void
    {
        $this->view('auth/register', ['error' => null]);
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?url=auth/showRegister');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || $email === '' || $password === '') {
            $this->view('auth/register', ['error' => 'Tous les champs sont obligatoires.']);
            return;
        }

        $repo = new UserRepository($this->db());

        if ($repo->findByEmail($email)) {
            $this->view('auth/register', ['error' => 'Email déjà utilisé.']);
            return;
        }

        $user = $repo->create($name, $email, $password);

        $_SESSION['user_id'] = $user->getId();

        header('Location: ?url=dashboard/index');
        exit;
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?url=auth/showLogin');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $this->view('auth/login', ['error' => 'Email et mot de passe obligatoires.']);
            return;
        }

        $repo = new UserRepository($this->db());
        $user = $repo->findByEmail($email);

        if (!$user || !$user->verifyPassword($password)) {
            $this->view('auth/login', ['error' => 'Identifiants invalides.']);
            return;
        }

        $_SESSION['user_id'] = $user->getId();

        header('Location: ?url=dashboard/index');
        exit;
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: ?url=auth/showLogin');
        exit;
    }
}
