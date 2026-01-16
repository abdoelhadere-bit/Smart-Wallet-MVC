<?php
declare(strict_types=1);

require __DIR__ . '/../models/ExpenseRepository.php';
require __DIR__ . '/../models/CategoryRepository.php';

class ExpenseController extends Controller
{
    public function index(): void
    {
        $userId = $this->requireLogin();

        $repo = new ExpenseRepository($this->db());
        $expenses = $repo->allByUser($userId);

        $this->view('expenses/index', [
            'expenses' => $expenses
        ]);
    }

    public function create(): void
    {
        $userId = $this->requireLogin();

        $catRepo = new CategoryRepository($this->db());
        $categories = $catRepo->allByUser($userId);

        // فقط expense
        $expenseCategories = array_values(array_filter(
            $categories,
            fn($c) => $c->getType() === 'expense'
        ));

        $this->view('expenses/create', [
            'categories' => $expenseCategories,
            'error' => null
        ]);
    }

    public function store(): void
    {
        $userId = $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?url=expense/create');
            exit;
        }

        $categoryId = (int)($_POST['category_id'] ?? 0);
        $amount = (float)($_POST['amount'] ?? 0);
        $label = trim($_POST['label'] ?? '');

        if ($categoryId <= 0 || $amount <= 0) {
            $this->view('expenses/create', ['error' => 'Données invalides']);
            return;
        }

        $repo = new ExpenseRepository($this->db());
        $repo->create($userId, $categoryId, $amount, $label);

        header('Location: ?url=expense/index');
        exit;
    }

    public function delete(): void
    {
        $userId = $this->requireLogin();
        $id = (int)($_GET['id'] ?? 0);

        if ($id > 0) {
            $repo = new ExpenseRepository($this->db());
            $repo->delete($userId, $id);
        }

        header('Location: ?url=expense/index');
        exit;
    }
}
