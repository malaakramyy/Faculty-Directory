<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../repositories/UniversityRepository.php';
require_once __DIR__ . '/../repositories/DepartmentRepository.php';
require_once __DIR__ . '/../repositories/FacultyRepository.php';

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->render('admin/dashboard', [
            'pageTitle'    => 'Dashboard',
            'universities' => (new UniversityRepository())->count(),
            'departments'  => count((new DepartmentRepository())->all()),
            'faculty'      => (new FacultyRepository())->count(),
        ]);
    }
}
