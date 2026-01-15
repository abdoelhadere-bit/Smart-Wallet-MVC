<?php
declare(strict_types=1);

require __DIR__ . '/../models/CategoryRepository.php';

class IncomeController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();
        $this->view('incomes/index', ['incomes' => []]);
    }

    public function create(): void
    {
        $userId = $this->requireLogin();

        $catRepo = new CategoryRepository($this->db());
        $categories = $catRepo->allByUser($userId);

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
        $this->requireLogin();
        echo "STORE income (à faire après)";
    }

    public function delete(): void
    {
        $this->requireLogin();
        echo "DELETE income (à faire après)";
    }
}
