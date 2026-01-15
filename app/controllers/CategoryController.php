<?php
declare(strict_types=1);

require __DIR__ . '/../models/CategoryRepository.php';

class CategoryController extends Controller
{
    public function index(): void
    {
        $userId = $this->requireLogin();

        $repo = new CategoryRepository($this->db());
        $categories = $repo->allByUser($userId);

        $this->view('categories/index', [
            'categories' => $categories
        ]);
    }

    public function create(): void
    {
        $this->requireLogin();
        $this->view('categories/create', ['error' => null]);
    }

    public function store(): void
    {
        $userId = $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?url=category/create');
            exit;
        }
 
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $this->view('categories/create', ['error' => 'Nom obligatoire']);
            return;
        }
        $type = $_POST['type'] ?? '';
        if (!in_array($type, ['income','expense'], true)) {
            $this->view('categories/create', ['error' => 'Type invalide']);
            return;
        }
        $repo = new CategoryRepository($this->db());
        $repo->create($userId, $name, $type);

        header('Location: ?url=category/index');
        exit;
    }

    public function delete(): void
    {
        $userId = $this->requireLogin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: ?url=category/index');
            exit;
        }

        $repo = new CategoryRepository($this->db());
        $repo->delete($userId, $id);

        header('Location: ?url=category/index');
        exit;
    }

    public function edit(): void
    {
        $userId = $this->requireLogin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: ?url=category/index');
            exit;
        }

        $repo = new CategoryRepository($this->db());
        $category = $repo->findById($userId, $id);

        if (!$category) {
            header('Location: ?url=category/index');
            exit;
        }

        $this->view('categories/edit', [
            'error' => null,
            'category' => $category
        ]);
    }

    public function update(): void
    {
        $userId = $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?url=category/index');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');

        if ($id <= 0 || $name === '') {
            header('Location: ?url=category/index');
            exit;
        }
        $type = $_POST['type'] ?? '';
        if (!in_array($type, ['income','expense'], true)) {
            $this->view('categories/create', ['error' => 'Type invalide']);
            return;
        }

        $repo = new CategoryRepository($this->db());
        $repo->update($userId, $id, $name);

        header('Location: ?url=category/index');
        exit;
    }

}
