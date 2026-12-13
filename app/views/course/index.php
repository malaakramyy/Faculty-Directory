<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Courses</h1>
  <a class="btn btn-primary" href="<?= e(url('course/create')) ?>">Add course</a>
</div>
<?php if (!$items): ?><div class="alert alert-info">No courses yet.</div><?php else: ?>
<div class="table-responsive"><table class="table table-striped bg-white align-middle">
  <thead><tr><th>Code</th><th>Name</th><th>Department</th><th class="text-end">Actions</th></tr></thead>
  <tbody>
  <?php foreach ($items as $c): ?>
    <tr><td><?= e($c['course_code']) ?></td><td><?= e($c['course_name']) ?></td>
      <td><?= e($c['department_name'] . ' (' . $c['university_name'] . ')') ?></td>
      <td class="text-end">
        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('course/edit', ['id' => $c['course_id']])) ?>">Edit</a>
        <a class="btn btn-sm btn-outline-danger" href="<?= e(url('course/delete', ['id' => $c['course_id']])) ?>">Delete</a>
      </td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?php endif; ?>
