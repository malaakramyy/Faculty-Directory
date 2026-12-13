<div class="card border-danger shadow-sm">
  <div class="card-body">
    <h1 class="h4 text-danger">Delete <?= e($what) ?></h1>
    <p>Are you sure you want to delete <strong><?= e($label) ?></strong>? This cannot be undone.</p>
    <form method="post" action="<?= e($action) ?>" class="d-inline">
      <button class="btn btn-danger" type="submit">Yes, delete</button>
    </form>
    <a class="btn btn-secondary" href="<?= e($back) ?>">Cancel</a>
  </div>
</div>
