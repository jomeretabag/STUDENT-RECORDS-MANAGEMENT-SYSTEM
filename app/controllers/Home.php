<?php
declare(strict_types=1);

require_once APP_PATH . '/core/Controller.php';

final class Home extends Controller
{
    private Student $students;

    public function __construct()
    {
        $this->students = new Student();
    }

    public function index(): void
    {
        if (!$this->requireMethod('GET')) {
            return;
        }

        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'activeNav' => 'dashboard',
            'statistics' => $this->students->statistics(),
            'recentStudents' => $this->students->recent(),
        ]);
    }

    public function about(): void
    {
        if (!$this->requireMethod('GET')) {
            return;
        }

        $this->view('dashboard/about', [
            'title' => 'About System',
            'activeNav' => 'about',
        ]);
    }
}
