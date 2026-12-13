<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../repositories/UniversityRepository.php';

/** UC-12 Manage universities (FR-16) */
class UniversityController extends Controller
{
    private UniversityRepository $repo;

    public function __construct()
    {
        $this->repo = new UniversityRepository();
    }

    public function index(): void
    {
        $this->requireAdmin();
        $this->render('university/index', ['pageTitle' => 'Universities', 'items' => $this->repo->all()]);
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
            $this->notFound('University');
        }
        $this->save($id);
    }

    /** Shared by create and edit. $id = 0 means a new university. */
    private function save(int $id): void
    {
        $data = ['name' => '', 'city' => '', 'website' => ''];
        $errors = [];
        if ($id > 0) {
            $data = $this->repo->find($id);
        }
        if ($this->isPost()) {
            $data = [
                'name'    => Validator::clean($_POST['name'] ?? ''),
                'city'    => Validator::clean($_POST['city'] ?? ''),
                'website' => Validator::clean($_POST['website'] ?? ''),
            ];
            if (!Validator::required($data['name'])) {
                $errors[] = 'University name is required.';
            }
            if (!Validator::maxLength($data['name'], 150) || !Validator::maxLength($data['city'], 100)
                || !Validator::maxLength($data['website'], 255)) {
                $errors[] = 'One of the fields is too long.';
            }
            if (!Validator::url($data['website'])) {
                $errors[] = 'Website must be a valid URL (for example https://example.edu).';
            }
            if (!$errors) {
                if ($id > 0) {
                    $this->repo->update($id, $data);
                    $this->flash('success', 'University updated.');
                } else {
                    $this->repo->create($data);
                    $this->flash('success', 'University added.');
                }
                $this->redirect('university/index');
            }
        }
        $this->render('university/form', [
            'pageTitle' => $id > 0 ? 'Edit university' : 'Add university', 'data' => $data, 'errors' => $errors, 'id' => $id,
        ]);
    }

    /** GET shows the confirmation page, POST deletes. */
    public function delete(): void
    {
        $this->requireAdmin();
        $id = Validator::id($_REQUEST['id'] ?? 0);
        $item = $this->repo->find($id);
        if (!$item) {
            $this->notFound('University');
        }
        if ($this->isPost()) {
            if ($this->repo->hasDependents($id)) {
                $this->flash('danger', 'This university still has departments, so it cannot be deleted.');
            } else {
                $this->repo->delete($id);
                $this->flash('success', 'University deleted.');
            }
            $this->redirect('university/index');
        }
        $this->render('admin/confirm_delete', [
            'pageTitle' => 'Delete university', 'what' => 'university', 'label' => $item['name'],
            'action' => url('university/delete', ['id' => $id]), 'back' => url('university/index'),
        ]);
    }
}
