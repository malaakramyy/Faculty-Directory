<h1 class="h3 mb-3"><?= e($pageTitle) ?></h1>
<?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<form method="post" class="card card-body shadow-sm" action="<?= e($id > 0 ? url('department/edit', ['id' => $id]) : url('department/create')) ?>">
  <div class="mb-3"><label for="university_id" class="form-label">University *</label>
    <select class="form-select" id="university_id" name="university_id" required>
      <option value="">Choose...</option>
      <?php foreach ($universities as $u): ?>
        <option value="<?= (int) $u['university_id'] ?>" <?= $data['university_id'] == $u['university_id'] ? 'selected' : '' ?>><?= e($u['name']) ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="mb-3"><label for="name" class="form-label">Department name *</label>
    <input class="form-control" id="name" name="name" maxlength="150" required value="<?= e($data['name']) ?>"></div>
  <div><button class="btn btn-primary" type="submit">Save</button>
    <a class="btn btn-secondary" href="<?= e(url('department/index')) ?>">Cancel</a></div>
</form>
