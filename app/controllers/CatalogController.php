<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../repositories/CatalogRepository.php';

/**
 * UC-14 Manage expertise areas and professional interests (FR-25, FR-26).
 * One controller for both catalogs: the "type" parameter is "expertise" or "interest".
 */
class CatalogController extends Controller
{
    private string $type;
    private string $title;
    private CatalogRepository $repo;

    public function __construct()
    {
        $this->type  = (($_GET['type'] ?? $_POST['type'] ?? '') === 'interest') ? 'interest' : 'expertise';
        $this->title = $this->type === 'interest' ? 'Professional interests' : 'Expertise areas';
        $this->repo  = new CatalogRepository($this->type);
    }

    public function index(): void
    {
        $this->requireAdmin();
        $this->render('catalog/index', ['pageTitle' => $this->title, 'items' => $this->repo->all(), 'type' => $this->type]);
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
            $this->notFound('Entry');
        }
        $this->save($id);
    }

    private function save(int $id): void
    {
        $data = ['name' => ''];
        $errors = [];
        if ($id > 0) {
            $data = $this->repo->find($id);
        }
        if ($this->isPost()) {
            $data['name'] = Validator::clean($_POST['name'] ?? '');
            if (!Validator::required($data['name']) || !Validator::maxLength($data['name'], 150)) {
                $errors[] = 'Name is required (maximum 150 characters).';
            } elseif ($this->repo->nameExists($data['name'], $id)) {
                $errors[] = 'This name already exists.';
            }
            if (!$errors) {
                if ($id > 0) {
                    $this->repo->rename($id, $data['name']);
                    $this->flash('success', 'Entry updated.');
                } else {
                    $this->repo->create($data['name']);
                    $this->flash('success', 'Entry added.');
                }
                $this->redirect('catalog/index', ['type' => $this->type]);
            }
        }
        $this->render('catalog/form', [
            'pageTitle' => ($id > 0 ? 'Edit' : 'Add') . ' - ' . $this->title,
            'data' => $data, 'errors' => $errors, 'id' => $id, 'type' => $this->type,
        ]);
    }

    public function delete(): void
    {
        $this->requireAdmin();
        $id = Validator::id($_REQUEST['id'] ?? 0);
        $item = $this->repo->find($id);
        if (!$item) {
            $this->notFound('Entry');
        }
        if ($this->isPost()) {
            if ($this->repo->hasDependents($id)) {
                $this->flash('danger', 'This entry is linked to faculty members, so it cannot be deleted.');
            } else {
                $this->repo->delete($id);
                $this->flash('success', 'Entry deleted.');
            }
            $this->redirect('catalog/index', ['type' => $this->type]);
        }
        $this->render('admin/confirm_delete', [
            'pageTitle' => 'Delete entry', 'what' => 'entry', 'label' => $item['name'],
            'action' => url('catalog/delete', ['id' => $id, 'type' => $this->type]),
            'back' => url('catalog/index', ['type' => $this->type]),
        ]);
    }
}
