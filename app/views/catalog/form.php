<h1 class="h3 mb-3"><?= e($pageTitle) ?></h1>
<?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<form method="post" class="card card-body shadow-sm" action="<?= e($id > 0 ? url('catalog/edit', ['id' => $id, 'type' => $type]) : url('catalog/create', ['type' => $type])) ?>">
  <div class="mb-3"><label for="name" class="form-label">Name *</label>
    <input class="form-control" id="name" name="name" maxlength="150" required value="<?= e($data['name']) ?>"></div>
  <div><button class="btn btn-primary" type="submit">Save</button>
    <a class="btn btn-secondary" href="<?= e(url('catalog/index', ['type' => $type])) ?>">Cancel</a></div>
</form>
