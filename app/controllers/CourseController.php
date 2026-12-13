<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../repositories/CourseRepository.php';
require_once __DIR__ . '/../repositories/DepartmentRepository.php';

/** UC-14 Manage courses (FR-24) */
class CourseController extends Controller
{
    private CourseRepository $repo;

    public function __construct()
    {
        $this->repo = new CourseRepository();
    }

    public function index(): void
    {
        $this->requireAdmin();
        $this->render('course/index', ['pageTitle' => 'Courses', 'items' => $this->repo->all()]);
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
            $this->notFound('Course');
        }
        $this->save($id);
    }

    private function save(int $id): void
    {
        $departments = (new DepartmentRepository())->all();
        $data = ['department_id' => 0, 'course_code' => '', 'course_name' => ''];
        $errors = [];
        if ($id > 0) {
            $data = $this->repo->find($id);
        }
        if ($this->isPost()) {
            $data = [
                'department_id' => Validator::id($_POST['department_id'] ?? 0),
                'course_code'   => Validator::clean($_POST['course_code'] ?? ''),
                'course_name'   => Validator::clean($_POST['course_name'] ?? ''),
            ];
            if (!Validator::required($data['course_code']) || !Validator::maxLength($data['course_code'], 30)) {
                $errors[] = 'Course code is required (maximum 30 characters).';
            }
            if (!Validator::required($data['course_name']) || !Validator::maxLength($data['course_name'], 150)) {
                $errors[] = 'Course name is required (maximum 150 characters).';
            }
            if ($data['department_id'] === 0 || !(new DepartmentRepository())->find($data['department_id'])) {
                $errors[] = 'Please choose an existing department.';
            } elseif ($this->repo->codeExists($data['department_id'], $data['course_code'], $id)) {
                $errors[] = 'This course code already exists in the department.';
            }
            if (!$errors) {
                if ($id > 0) {
                    $this->repo->update($id, $data);
                    $this->flash('success', 'Course updated.');
                } else {
                    $this->repo->create($data);
                    $this->flash('success', 'Course added.');
                }
                $this->redirect('course/index');
            }
        }
        $this->render('course/form', [
            'pageTitle' => $id > 0 ? 'Edit course' : 'Add course',
            'data' => $data, 'errors' => $errors, 'id' => $id, 'departments' => $departments,
        ]);
    }

    public function delete(): void
    {
        $this->requireAdmin();
        $id = Validator::id($_REQUEST['id'] ?? 0);
        $item = $this->repo->find($id);
        if (!$item) {
            $this->notFound('Course');
        }
        if ($this->isPost()) {
            if ($this->repo->hasDependents($id)) {
                $this->flash('danger', 'This course is linked to faculty members, so it cannot be deleted.');
            } else {
                $this->repo->delete($id);
                $this->flash('success', 'Course deleted.');
            }
            $this->redirect('course/index');
        }
        $this->render('admin/confirm_delete', [
            'pageTitle' => 'Delete course', 'what' => 'course', 'label' => $item['course_code'] . ' - ' . $item['course_name'],
            'action' => url('course/delete', ['id' => $id]), 'back' => url('course/index'),
        ]);
    }
}
