<h1 class="h3 mb-4">Dashboard</h1>
<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card text-center shadow-sm"><div class="card-body"><div class="display-6"><?= (int) $universities ?></div>Universities</div></div></div>
  <div class="col-md-4"><div class="card text-center shadow-sm"><div class="card-body"><div class="display-6"><?= (int) $departments ?></div>Departments</div></div></div>
  <div class="col-md-4"><div class="card text-center shadow-sm"><div class="card-body"><div class="display-6"><?= (int) $faculty ?></div>Faculty members</div></div></div>
</div>
<div class="row g-3">
  <?php
  $links = [
    ['Universities', url('university/index')], ['Departments', url('department/index')],
    ['Faculty members', url('faculty/index')], ['Courses', url('course/index')],
    ['Expertise areas', url('catalog/index', ['type' => 'expertise'])],
    ['Professional interests', url('catalog/index', ['type' => 'interest'])],
  ];
  foreach ($links as [$label, $href]): ?>
    <div class="col-6 col-md-4"><a class="btn btn-outline-primary w-100" href="<?= e($href) ?>">Manage <?= e($label) ?></a></div>
  <?php endforeach; ?>
</div>
