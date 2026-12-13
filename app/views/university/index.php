<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Universities</h1>
  <a class="btn btn-primary" href="<?= e(url('university/create')) ?>">Add university</a>
</div>
<?php if (!$items): ?><div class="alert alert-info">No universities yet.</div><?php else: ?>
<div class="table-responsive"><table class="table table-striped bg-white align-middle">
  <thead><tr><th>Name</th><th>City</th><th>Website</th><th class="text-end">Actions</th></tr></thead>
  <tbody>
  <?php foreach ($items as $u): ?>
    <tr><td><?= e($u['name']) ?></td><td><?= e($u['city']) ?></td><td><?= e($u['website']) ?></td>
      <td class="text-end">
        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('university/edit', ['id' => $u['university_id']])) ?>">Edit</a>
        <a class="btn btn-sm btn-outline-danger" href="<?= e(url('university/delete', ['id' => $u['university_id']])) ?>">Delete</a>
      </td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?php endif; ?>
