<nav aria-label="breadcrumb"><ol class="breadcrumb">
  <li class="breadcrumb-item"><a href="<?= e(url('directory/home')) ?>">Universities</a></li>
  <li class="breadcrumb-item active" aria-current="page"><?= e($university['name']) ?></li>
</ol></nav>
<h1 class="h3 mb-3">Departments - <?= e($university['name']) ?></h1>
<?php if (!$departments): ?>
  <div class="alert alert-info">This university has no departments yet.</div>
<?php else: ?>
  <div class="list-group">
    <?php foreach ($departments as $d): ?>
      <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
         href="<?= e(url('directory/department', ['id' => $d['department_id']])) ?>">
        <?= e($d['name']) ?>
        <span class="badge bg-primary rounded-pill"><?= (int) $d['faculty_count'] ?> faculty</span>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<a class="btn btn-outline-secondary mt-3"
   href="<?= e(url('directory/faculty', ['university_id' => $university['university_id']])) ?>">All faculty of this university</a>
