<?php
declare(strict_types=1);

require __DIR__ . '/../models/CategoryRepository.php';
require __DIR__ . '/../models/IncomeRepository.php';

class IncomeController extends Controller
{
    public function index(): void
    {
        $userId = $this->requireLogin();

        $repo = new IncomeRepository($this->db());
        $incomes = $repo->allByUser($userId);

        $this->view('incomes/index', [
            'incomes' => $incomes
        ]);
    }

    public function create(): void
    {
        $userId = $this->requireLogin();

        $catRepo = new CategoryRepository($this->db());
        $categories = $catRepo->allByUser($userId);

        // فقط income
        $incomeCategories = array_values(array_filter(
            $categories,
            fn($c) => $c->getType() === 'income'
        ));

        $this->view('incomes/create', [
            'categories' => $incomeCategories,
            'error' => null
        ]);
    }

    public function store(): void
    {
        $userId = $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?url=income/create');
            exit;
        }

        $categoryId = (int)($_POST['category_id'] ?? 0);
        $amount = (float)($_POST['amount'] ?? 0);
        $label = trim($_POST['label'] ?? '');

        if ($categoryId <= 0 || $amount <= 0) {
            $catRepo = new CategoryRepository($this->db());
            $categories = $catRepo->allByUser($userId);
            $incomeCategories = array_values(array_filter($categories, fn($c) => $c->getType() === 'income'));

            $this->view('incomes/create', [
                'categories' => $incomeCategories,
                'error' => 'Veuillez entrer un montant valide et choisir une catégorie.'
            ]);
            return;
        }

        $repo = new IncomeRepository($this->db());  
        $repo->create($userId, $categoryId, $amount, $label);

        header('Location: ?url=income/index');
        exit;
    }

    public function delete(): void
    {
        $userId = $this->requireLogin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $repo = new IncomeRepository($this->db());
            $repo->delete($userId, $id);
        }

        header('Location: ?url=income/index');
        exit;
    }

    public function edit(): void
    {
        $userId = $this->requireLogin();

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: ?url=income/index');
            exit;
        }

        $incomeRepo = new IncomeRepository($this->db());
        $income = $incomeRepo->findById($userId, $id);

        if (!$income) {
            header('Location: ?url=income/index');
            exit;
        }

        $catRepo = new CategoryRepository($this->db());
        $categories = $catRepo->allByUser($userId);
        $incomeCategories = array_values(array_filter($categories, fn($c) => $c->getType() === 'income'));

        $this->view('incomes/edit', [
            'income' => $income,
            'categories' => $incomeCategories,
            'error' => null
        ]);
    }

    public function update(): void
    {
        $userId = $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?url=income/index');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $amount = (float)($_POST['amount'] ?? 0);
        $label = trim($_POST['label'] ?? '');

        if ($id <= 0 || $categoryId <= 0 || $amount <= 0) {
            header('Location: ?url=income/index');
            exit;
        }

        $repo = new IncomeRepository($this->db());
        $repo->update($userId, $id, $categoryId, $amount, $label);

        header('Location: ?url=income/index');
        exit;
    }

}
