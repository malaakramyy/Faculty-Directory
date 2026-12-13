<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Departments</h1>
  <a class="btn btn-primary" href="<?= e(url('department/create')) ?>">Add department</a>
</div>
<?php if (!$items): ?><div class="alert alert-info">No departments yet.</div><?php else: ?>
<div class="table-responsive"><table class="table table-striped bg-white align-middle">
  <thead><tr><th>Department</th><th>University</th><th class="text-end">Actions</th></tr></thead>
  <tbody>
  <?php foreach ($items as $d): ?>
    <tr><td><?= e($d['name']) ?></td><td><?= e($d['university_name']) ?></td>
      <td class="text-end">
        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('department/edit', ['id' => $d['department_id']])) ?>">Edit</a>
        <a class="btn btn-sm btn-outline-danger" href="<?= e(url('department/delete', ['id' => $d['department_id']])) ?>">Delete</a>
      </td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?php endif; ?>
