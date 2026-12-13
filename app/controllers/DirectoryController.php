<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../repositories/UniversityRepository.php';
require_once __DIR__ . '/../repositories/DepartmentRepository.php';
require_once __DIR__ . '/../repositories/CourseRepository.php';
require_once __DIR__ . '/../repositories/CatalogRepository.php';
require_once __DIR__ . '/../repositories/FacultyRepository.php';

/** Public directory for visitors (no login): UC-01 to UC-06. */
class DirectoryController extends Controller
{
    /** UC-01 Browse universities */
    public function home(): void
    {
        $universities = (new UniversityRepository())->all();
        $this->render('directory/home', ['pageTitle' => 'Universities', 'universities' => $universities]);
    }

    /** UC-03 Browse departments of one university */
    public function departments(): void
    {
        $id = Validator::id($_GET['id'] ?? 0);
        $university = (new UniversityRepository())->find($id);
        if (!$university) {
            $this->notFound('University');
        }
        $departments = (new DepartmentRepository())->byUniversity($id);
        $this->render('directory/departments', [
            'pageTitle' => $university['name'], 'university' => $university, 'departments' => $departments,
        ]);
    }

    /** UC-06 View one department with its courses and faculty */
    public function department(): void
    {
        $id = Validator::id($_GET['id'] ?? 0);
        $department = (new DepartmentRepository())->find($id);
        if (!$department) {
            $this->notFound('Department');
        }
        $courses = (new CourseRepository())->byDepartment($id);
        $faculty = (new FacultyRepository())->search(['department_id' => $id]);
        $this->render('directory/department', [
            'pageTitle' => $department['name'], 'department' => $department, 'courses' => $courses, 'faculty' => $faculty,
        ]);
    }

    /** UC-02 Search faculty by name + UC-04 Filter faculty (FR-03, FR-08, FR-09) */
    public function faculty(): void
    {
        $errors = [];
        $name = Validator::clean($_GET['name'] ?? '');
        if (!Validator::maxLength($name, 100)) {
            $errors[] = 'The name is too long (maximum 100 characters).';
            $name = '';
        }
        $filters = [
            'name'          => $name,
            'university_id' => Validator::id($_GET['university_id'] ?? 0),
            'department_id' => Validator::id($_GET['department_id'] ?? 0),
            'course_id'     => Validator::id($_GET['course_id'] ?? 0),
            'expertise_id'  => Validator::id($_GET['expertise_id'] ?? 0),
        ];
        $this->render('directory/faculty_list', [
            'pageTitle'    => 'Faculty members',
            'errors'       => $errors,
            'filters'      => $filters,
            'faculty'      => (new FacultyRepository())->search($filters),
            'universities' => (new UniversityRepository())->all(),
            'departments'  => (new DepartmentRepository())->all(),
            'courses'      => (new CourseRepository())->all(),
            'expertise'    => (new CatalogRepository('expertise'))->all(),
        ]);
    }

    /** UC-05 View faculty profile */
    public function profile(): void
    {
        $id = Validator::id($_GET['id'] ?? 0);
        $repo = new FacultyRepository();
        $member = $repo->find($id);
        if (!$member) {
            $this->notFound('Faculty profile');
        }
        $this->render('directory/profile', [
            'pageTitle' => $member['first_name'] . ' ' . $member['last_name'],
            'member'    => $member,
            'courses'   => $repo->getCourses($id),
            'expertise' => $repo->getExpertise($id),
            'interests' => $repo->getInterests($id),
        ]);
    }
}
