<?php
declare(strict_types=1);

require __DIR__ . '/../models/Category.php';

class DashboardController extends Controller
{
    public function index(): void
    {
        // $categoryModel = new Category($this->db());
        if (empty($_SESSION['user_id'])) {
            header('Location: ?url=auth/showLogin');
            exit;
        }
        $this->view('dashboard/index', [
            'title' => 'Dashboard MVC',
            // 'categoriesCount' => $categoryModel->count(),
        ]);
    }
}
