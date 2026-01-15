<?php
declare(strict_types=1);

require __DIR__ . '/../models/CategoryRepository.php';

class CategoryController extends Controller
{
    public function index(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ?url=auth/showLogin');
            exit;
        }

        $repo = new CategoryRepository($this->db());
        $categories = $repo->allByUser((int)$_SESSION['user_id']);

        $this->view('categories/index', [
            'categories' => $categories
        ]);
    }

    public function create(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ?url=auth/showLogin');
            exit;
        }

        $this->view('categories/create', ['error' => null]);
    }

    public function store(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ?url=auth/showLogin');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?url=category/create');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $this->view('categories/create', ['error' => 'Nom obligatoire']);
            return;
        }

        $repo = new CategoryRepository($this->db());
        $repo->create((int)$_SESSION['user_id'], $name);

        header('Location: ?url=category/index');
        exit;
    }

    public function delete(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ?url=auth/showLogin');
            exit;
        }

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: ?url=category/index');
            exit;
        }

        $repo = new CategoryRepository($this->db());
        $repo->delete((int)$_SESSION['user_id'], $id);

        header('Location: ?url=category/index');
        exit;
    }
}
