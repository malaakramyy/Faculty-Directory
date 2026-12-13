<h1 class="h3 mb-3">Faculty members</h1>
<?php foreach ($errors as $err): ?><div class="alert alert-warning"><?= e($err) ?></div><?php endforeach; ?>
<form class="card card-body shadow-sm mb-4" method="get" action="index.php">
  <input type="hidden" name="r" value="directory/faculty">
  <div class="row g-3">
    <div class="col-md-12">
      <label for="name" class="form-label">Name</label>
      <input type="text" class="form-control" id="name" name="name" maxlength="100" value="<?= e($filters['name']) ?>">
    </div>
    <div class="col-md-6 col-lg-3">
      <label for="university_id" class="form-label">University</label>
      <select class="form-select" id="university_id" name="university_id">
        <option value="">All</option>
        <?php foreach ($universities as $u): ?>
          <option value="<?= (int) $u['university_id'] ?>" <?= $filters['university_id'] == $u['university_id'] ? 'selected' : '' ?>><?= e($u['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6 col-lg-3">
      <label for="department_id" class="form-label">Department</label>
      <select class="form-select" id="department_id" name="department_id">
        <option value="">All</option>
        <?php foreach ($departments as $d): ?>
          <option value="<?= (int) $d['department_id'] ?>" <?= $filters['department_id'] == $d['department_id'] ? 'selected' : '' ?>><?= e($d['name'] . ' (' . $d['university_name'] . ')') ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6 col-lg-3">
      <label for="course_id" class="form-label">Course</label>
      <select class="form-select" id="course_id" name="course_id">
        <option value="">All</option>
        <?php foreach ($courses as $c): ?>
          <option value="<?= (int) $c['course_id'] ?>" <?= $filters['course_id'] == $c['course_id'] ? 'selected' : '' ?>><?= e($c['course_code'] . ' - ' . $c['course_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6 col-lg-3">
      <label for="expertise_id" class="form-label">Expertise</label>
      <select class="form-select" id="expertise_id" name="expertise_id">
        <option value="">All</option>
        <?php foreach ($expertise as $x): ?>
          <option value="<?= (int) $x['id'] ?>" <?= $filters['expertise_id'] == $x['id'] ? 'selected' : '' ?>><?= e($x['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary" type="submit">Search / Filter</button>
    <a class="btn btn-outline-secondary" href="<?= e(url('directory/faculty')) ?>">Clear</a>
  </div>
</form>

<?php if (!$faculty): ?>
  <div class="alert alert-info">No faculty members match your search.</div>
<?php else: ?>
  <p class="text-muted"><?= count($faculty) ?> result(s)</p>
  <div class="row g-3">
    <?php foreach ($faculty as $f): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h2 class="h5 card-title"><?= e($f['academic_title']) ?> <?= e($f['first_name'] . ' ' . $f['last_name']) ?></h2>
            <p class="card-text mb-0"><?= e($f['department_name']) ?></p>
            <p class="card-text text-muted"><?= e($f['university_name']) ?></p>
          </div>
          <div class="card-footer bg-white border-0">
            <a class="btn btn-outline-primary btn-sm" href="<?= e(url('directory/profile', ['id' => $f['faculty_id']])) ?>">View profile</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
