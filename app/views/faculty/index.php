<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Faculty members</h1>
  <a class="btn btn-primary" href="<?= e(url('faculty/create')) ?>">Add faculty member</a>
</div>
<?php if (!$items): ?><div class="alert alert-info">No faculty members yet.</div><?php else: ?>
<div class="table-responsive"><table class="table table-striped bg-white align-middle">
  <thead><tr><th>Name</th><th>Email</th><th>Department</th><th class="text-end">Actions</th></tr></thead>
  <tbody>
  <?php foreach ($items as $f): ?>
    <tr><td><?= e($f['academic_title'] . ' ' . $f['first_name'] . ' ' . $f['last_name']) ?></td>
      <td><?= e($f['email']) ?></td><td><?= e($f['department_name'] . ' (' . $f['university_name'] . ')') ?></td>
      <td class="text-end text-nowrap">
        <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('faculty/associations', ['id' => $f['faculty_id']])) ?>">Links</a>
        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('faculty/edit', ['id' => $f['faculty_id']])) ?>">Edit</a>
        <a class="btn btn-sm btn-outline-danger" href="<?= e(url('faculty/delete', ['id' => $f['faculty_id']])) ?>">Delete</a>
      </td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?php endif; ?>
