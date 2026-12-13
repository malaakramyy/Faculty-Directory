<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../repositories/DepartmentRepository.php';
require_once __DIR__ . '/../repositories/UniversityRepository.php';

/** UC-13 Manage departments (FR-17, FR-18) */
class DepartmentController extends Controller
{
    private DepartmentRepository $repo;

    public function __construct()
    {
        $this->repo = new DepartmentRepository();
    }

    public function index(): void
    {
        $this->requireAdmin();
        $this->render('department/index', ['pageTitle' => 'Departments', 'items' => $this->repo->all()]);
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->save(0);
    }

    public function edit(): void
    {
        $this->requireAdmin();
        $id = Validator::id($_GET['id'] ?? 0);
        if (!$this->repo->find($id)) {
            $this->notFound('Department');
        }
        $this->save($id);
    }

    private function save(int $id): void
    {
        $universities = (new UniversityRepository())->all();
        $data = ['university_id' => 0, 'name' => ''];
        $errors = [];
        if ($id > 0) {
            $data = $this->repo->find($id);
        }
        if ($this->isPost()) {
            $data = [
                'university_id' => Validator::id($_POST['university_id'] ?? 0),
                'name'          => Validator::clean($_POST['name'] ?? ''),
            ];
            if (!Validator::required($data['name']) || !Validator::maxLength($data['name'], 150)) {
                $errors[] = 'Department name is required (maximum 150 characters).';
            }
            // every department must belong to an existing university (FR-18)
            if ($data['university_id'] === 0 || !(new UniversityRepository())->find($data['university_id'])) {
                $errors[] = 'Please choose an existing university.';
            }
            if (!$errors) {
                if ($id > 0) {
                    $this->repo->update($id, $data);
                    $this->flash('success', 'Department updated.');
                } else {
                    $this->repo->create($data);
                    $this->flash('success', 'Department added.');
                }
                $this->redirect('department/index');
            }
        }
        $this->render('department/form', [
            'pageTitle' => $id > 0 ? 'Edit department' : 'Add department',
            'data' => $data, 'errors' => $errors, 'id' => $id, 'universities' => $universities,
        ]);
    }

    public function delete(): void
    {
        $this->requireAdmin();
        $id = Validator::id($_REQUEST['id'] ?? 0);
        $item = $this->repo->find($id);
        if (!$item) {
            $this->notFound('Department');
        }
        if ($this->isPost()) {
            if ($this->repo->hasDependents($id)) {
                $this->flash('danger', 'This department still has faculty members or courses, so it cannot be deleted.');
            } else {
                $this->repo->delete($id);
                $this->flash('success', 'Department deleted.');
            }
            $this->redirect('department/index');
        }
        $this->render('admin/confirm_delete', [
            'pageTitle' => 'Delete department', 'what' => 'department', 'label' => $item['name'] . ' (' . $item['university_name'] . ')',
            'action' => url('department/delete', ['id' => $id]), 'back' => url('department/index'),
        ]);
    }
}
