<h1 class="h3 mb-3"><?= e($pageTitle) ?></h1>
<?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<form method="post" class="card card-body shadow-sm" action="<?= e($id > 0 ? url('course/edit', ['id' => $id]) : url('course/create')) ?>">
  <div class="mb-3"><label for="department_id" class="form-label">Department *</label>
    <select class="form-select" id="department_id" name="department_id" required>
      <option value="">Choose...</option>
      <?php foreach ($departments as $d): ?>
        <option value="<?= (int) $d['department_id'] ?>" <?= $data['department_id'] == $d['department_id'] ? 'selected' : '' ?>><?= e($d['name'] . ' (' . $d['university_name'] . ')') ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="mb-3"><label for="course_code" class="form-label">Course code *</label>
    <input class="form-control" id="course_code" name="course_code" maxlength="30" required value="<?= e($data['course_code']) ?>"></div>
  <div class="mb-3"><label for="course_name" class="form-label">Course name *</label>
    <input class="form-control" id="course_name" name="course_name" maxlength="150" required value="<?= e($data['course_name']) ?>"></div>
  <div><button class="btn btn-primary" type="submit">Save</button>
    <a class="btn btn-secondary" href="<?= e(url('course/index')) ?>">Cancel</a></div>
</form>
