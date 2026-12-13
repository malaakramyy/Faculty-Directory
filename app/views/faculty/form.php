<h1 class="h3 mb-3"><?= e($pageTitle) ?></h1>
<?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<form method="post" class="card card-body shadow-sm" action="<?= e($id > 0 ? url('faculty/edit', ['id' => $id]) : url('faculty/create')) ?>">
  <div class="row g-3">
    <div class="col-md-6"><label for="first_name" class="form-label">First name *</label>
      <input class="form-control" id="first_name" name="first_name" maxlength="100" required value="<?= e($data['first_name']) ?>"></div>
    <div class="col-md-6"><label for="last_name" class="form-label">Last name *</label>
      <input class="form-control" id="last_name" name="last_name" maxlength="100" required value="<?= e($data['last_name']) ?>"></div>
    <div class="col-md-6"><label for="academic_title" class="form-label">Academic title</label>
      <input class="form-control" id="academic_title" name="academic_title" maxlength="100" placeholder="Professor, Lecturer..." value="<?= e($data['academic_title']) ?>"></div>
    <div class="col-md-6"><label for="department_id" class="form-label">Department *</label>
      <select class="form-select" id="department_id" name="department_id" required>
        <option value="">Choose...</option>
        <?php foreach ($departments as $d): ?>
          <option value="<?= (int) $d['department_id'] ?>" <?= $data['department_id'] == $d['department_id'] ? 'selected' : '' ?>><?= e($d['name'] . ' (' . $d['university_name'] . ')') ?></option>
        <?php endforeach; ?>
      </select></div>
    <div class="col-md-6"><label for="email" class="form-label">Email *</label>
      <input type="email" class="form-control" id="email" name="email" maxlength="255" required value="<?= e($data['email']) ?>"></div>
    <div class="col-md-3"><label for="phone" class="form-label">Phone</label>
      <input class="form-control" id="phone" name="phone" maxlength="30" value="<?= e($data['phone']) ?>"></div>
    <div class="col-md-3"><label for="office" class="form-label">Office</label>
      <input class="form-control" id="office" name="office" maxlength="100" value="<?= e($data['office']) ?>"></div>
    <div class="col-12"><label for="biography" class="form-label">Biography</label>
      <textarea class="form-control" id="biography" name="biography" rows="4"><?= e($data['biography']) ?></textarea></div>
  </div>
  <div class="mt-3"><button class="btn btn-primary" type="submit">Save</button>
    <a class="btn btn-secondary" href="<?= e(url('faculty/index')) ?>">Cancel</a></div>
</form>
