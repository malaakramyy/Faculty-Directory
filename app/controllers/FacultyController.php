<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../repositories/FacultyRepository.php';
require_once __DIR__ . '/../repositories/DepartmentRepository.php';
require_once __DIR__ . '/../repositories/CourseRepository.php';
require_once __DIR__ . '/../repositories/CatalogRepository.php';

/** Faculty management: UC-09 add, UC-10 update, UC-11 delete, UC-15 associations (FR-19 to FR-22, FR-25, FR-26) */
class FacultyController extends Controller
{
    private FacultyRepository $repo;

    public function __construct()
    {
        $this->repo = new FacultyRepository();
    }

    public function index(): void
    {
        $this->requireAdmin();
        $this->render('faculty/index', ['pageTitle' => 'Faculty members', 'items' => $this->repo->search()]);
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
            $this->notFound('Faculty member');
        }
        $this->save($id);
    }

    /** Validates the form, then inserts (id = 0) or updates. */
    private function save(int $id): void
    {
        $departments = (new DepartmentRepository())->all();
        $data = ['department_id' => 0, 'first_name' => '', 'last_name' => '', 'academic_title' => '',
                 'email' => '', 'phone' => '', 'office' => '', 'biography' => ''];
        $errors = [];
        if ($id > 0) {
            $data = $this->repo->find($id);
        }
        if ($this->isPost()) {
            $data = [
                'department_id'  => Validator::id($_POST['department_id'] ?? 0),
                'first_name'     => Validator::clean($_POST['first_name'] ?? ''),
                'last_name'      => Validator::clean($_POST['last_name'] ?? ''),
                'academic_title' => Validator::clean($_POST['academic_title'] ?? ''),
                'email'          => strtolower(Validator::clean($_POST['email'] ?? '')),
                'phone'          => Validator::clean($_POST['phone'] ?? ''),
                'office'         => Validator::clean($_POST['office'] ?? ''),
                'biography'      => Validator::clean($_POST['biography'] ?? ''),
            ];
            $errors = $this->validate($data, $id);
            if (!$errors) {
                if ($id > 0) {
                    $this->repo->update($id, $data);
                    $this->flash('success', 'Faculty member updated.');
                    $this->redirect('faculty/index');
                }
                $newId = $this->repo->create($data);
                $this->flash('success', 'Faculty member added. You can now link courses, expertise and interests.');
                $this->redirect('faculty/associations', ['id' => $newId]);
            }
        }
        $this->render('faculty/form', [
            'pageTitle' => $id > 0 ? 'Edit faculty member' : 'Add faculty member',
            'data' => $data, 'errors' => $errors, 'id' => $id, 'departments' => $departments,
        ]);
    }

    private function validate(array $d, int $id): array
    {
        $errors = [];
        if (!Validator::required($d['first_name']) || !Validator::required($d['last_name'])) {
            $errors[] = 'First name and last name are required.';
        }
        if (!Validator::maxLength($d['first_name'], 100) || !Validator::maxLength($d['last_name'], 100)
            || !Validator::maxLength($d['academic_title'], 100) || !Validator::maxLength($d['office'], 100)) {
            $errors[] = 'Names, title and office must be at most 100 characters.';
        }
        if (!Validator::required($d['email']) || !Validator::email($d['email']) || !Validator::maxLength($d['email'], 255)) {
            $errors[] = 'A valid email address is required.';
        } elseif ($this->repo->emailExists($d['email'], $id)) {
            $errors[] = 'This email is already used by another faculty member.';      // FR-22
        }
        if (!Validator::phone($d['phone'])) {
            $errors[] = 'Phone may contain only digits, spaces, + - ( ).';
        }
        if ($d['department_id'] === 0 || !(new DepartmentRepository())->find($d['department_id'])) {
            $errors[] = 'Please choose an existing department.';
        }
        return $errors;
    }

    /** UC-11: GET = ask for confirmation, POST = delete (FR-21). */
    public function delete(): void
    {
        $this->requireAdmin();
        $id = Validator::id($_REQUEST['id'] ?? 0);
        $member = $this->repo->find($id);
        if (!$member) {
            $this->notFound('Faculty member');
        }
        if ($this->isPost()) {
            $this->repo->delete($id);
            $this->flash('success', 'Faculty member deleted.');
            $this->redirect('faculty/index');
        }
        $this->render('admin/confirm_delete', [
            'pageTitle' => 'Delete faculty member', 'what' => 'faculty member',
            'label' => $member['first_name'] . ' ' . $member['last_name'],
            'action' => url('faculty/delete', ['id' => $id]), 'back' => url('faculty/index'),
        ]);
    }

    /** UC-15: choose courses, expertise areas and interests of one faculty member. */
    public function associations(): void
    {
        $this->requireAdmin();
        $id = Validator::id($_GET['id'] ?? 0);
        $member = $this->repo->find($id);
        if (!$member) {
            $this->notFound('Faculty member');
        }
        $courseRepo    = new CourseRepository();
        $expertiseRepo = new CatalogRepository('expertise');
        $interestRepo  = new CatalogRepository('interest');

        if ($this->isPost()) {
            // keep only ids that really exist
            $courseIds    = array_filter(array_map('intval', (array) ($_POST['courses'] ?? [])), fn($v) => $courseRepo->find($v) !== null);
            $expertiseIds = array_filter(array_map('intval', (array) ($_POST['expertise'] ?? [])), fn($v) => $expertiseRepo->find($v) !== null);
            $interestIds  = array_filter(array_map('intval', (array) ($_POST['interests'] ?? [])), fn($v) => $interestRepo->find($v) !== null);
            try {
                $this->repo->saveAssociations($id, $courseIds, $expertiseIds, $interestIds);
                $this->flash('success', 'Associations saved.');
            } catch (Throwable $ex) {
                $this->flash('danger', 'Could not save the associations. Nothing was changed.');
            }
            $this->redirect('faculty/associations', ['id' => $id]);
        }

        $this->render('faculty/associations', [
            'pageTitle' => 'Associations', 'member' => $member,
            'courses' => $courseRepo->all(), 'expertise' => $expertiseRepo->all(), 'interests' => $interestRepo->all(),
            'chosenCourses'   => array_column($this->repo->getCourses($id), 'course_id'),
            'chosenExpertise' => array_column($this->repo->getExpertise($id), 'id'),
            'chosenInterests' => array_column($this->repo->getInterests($id), 'id'),
        ]);
    }
}
