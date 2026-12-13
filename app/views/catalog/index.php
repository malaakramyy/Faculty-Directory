<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0"><?= e($pageTitle) ?></h1>
  <a class="btn btn-primary" href="<?= e(url('catalog/create', ['type' => $type])) ?>">Add</a>
</div>
<div class="mb-3">
  <a class="btn btn-sm <?= $type === 'expertise' ? 'btn-secondary' : 'btn-outline-secondary' ?>" href="<?= e(url('catalog/index', ['type' => 'expertise'])) ?>">Expertise areas</a>
  <a class="btn btn-sm <?= $type === 'interest' ? 'btn-secondary' : 'btn-outline-secondary' ?>" href="<?= e(url('catalog/index', ['type' => 'interest'])) ?>">Professional interests</a>
</div>
<?php if (!$items): ?><div class="alert alert-info">Nothing here yet.</div><?php else: ?>
<div class="table-responsive"><table class="table table-striped bg-white align-middle">
  <thead><tr><th>Name</th><th class="text-end">Actions</th></tr></thead>
  <tbody>
  <?php foreach ($items as $x): ?>
    <tr><td><?= e($x['name']) ?></td>
      <td class="text-end">
        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('catalog/edit', ['id' => $x['id'], 'type' => $type])) ?>">Edit</a>
        <a class="btn btn-sm btn-outline-danger" href="<?= e(url('catalog/delete', ['id' => $x['id'], 'type' => $type])) ?>">Delete</a>
      </td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?php endif; ?>
