<?php
declare(strict_types=1);

require __DIR__ . '/../models/DashboardRepository.php';

class DashboardController extends Controller
{
    public function index(): void
    {
        $userId = $this->requireLogin();

        $repo = new DashboardRepository($this->db());

        $totalIncomes = $repo->totalIncomes($userId);
        $totalExpenses = $repo->totalExpenses($userId);
        $balance = $totalIncomes - $totalExpenses;

        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'totalIncomes' => $totalIncomes,
            'totalExpenses' => $totalExpenses,
            'balance' => $balance
        ]);
    }
}
