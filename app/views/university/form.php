<h1 class="h3 mb-3"><?= e($pageTitle) ?></h1>
<?php foreach ($errors as $err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endforeach; ?>
<form method="post" class="card card-body shadow-sm" action="<?= e($id > 0 ? url('university/edit', ['id' => $id]) : url('university/create')) ?>">
  <div class="mb-3"><label for="name" class="form-label">Name *</label>
    <input class="form-control" id="name" name="name" maxlength="150" required value="<?= e($data['name']) ?>"></div>
  <div class="mb-3"><label for="city" class="form-label">City</label>
    <input class="form-control" id="city" name="city" maxlength="100" value="<?= e($data['city']) ?>"></div>
  <div class="mb-3"><label for="website" class="form-label">Website</label>
    <input class="form-control" id="website" name="website" maxlength="255" placeholder="https://..." value="<?= e($data['website']) ?>"></div>
  <div><button class="btn btn-primary" type="submit">Save</button>
    <a class="btn btn-secondary" href="<?= e(url('university/index')) ?>">Cancel</a></div>
</form>
