<?php
declare(strict_types=1);

class CategoryController extends Controller
{
    public function index(): void
    {
        // page liste 
        $this->view('categories/index', [
            'categories' => []
        ]);
    }

    public function create(): void
    {
        // page formulaire
        $this->view('categories/create', [
            'error' => null
        ]);
    }
}
