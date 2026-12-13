<nav aria-label="breadcrumb"><ol class="breadcrumb">
  <li class="breadcrumb-item"><a href="<?= e(url('directory/home')) ?>">Universities</a></li>
  <li class="breadcrumb-item"><a href="<?= e(url('directory/departments', ['id' => $department['university_id']])) ?>"><?= e($department['university_name']) ?></a></li>
  <li class="breadcrumb-item active" aria-current="page"><?= e($department['name']) ?></li>
</ol></nav>
<h1 class="h3 mb-3"><?= e($department['name']) ?></h1>
<div class="row g-4">
  <div class="col-lg-6">
    <h2 class="h5">Courses</h2>
    <?php if (!$courses): ?>
      <div class="alert alert-info">No courses in this department.</div>
    <?php else: ?>
      <ul class="list-group">
        <?php foreach ($courses as $c): ?>
          <li class="list-group-item"><strong><?= e($c['course_code']) ?></strong> - <?= e($c['course_name']) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
  <div class="col-lg-6">
    <h2 class="h5">Faculty members</h2>
    <?php if (!$faculty): ?>
      <div class="alert alert-info">No faculty members in this department.</div>
    <?php else: ?>
      <div class="list-group">
        <?php foreach ($faculty as $f): ?>
          <a class="list-group-item list-group-item-action" href="<?= e(url('directory/profile', ['id' => $f['faculty_id']])) ?>">
            <?= e($f['academic_title']) ?> <?= e($f['first_name'] . ' ' . $f['last_name']) ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
