<h1 class="h3 mb-3">Universities</h1>
<form class="row g-2 mb-4" method="get" action="index.php">
  <input type="hidden" name="r" value="directory/faculty">
  <div class="col-sm-9 col-md-10">
    <label for="q" class="visually-hidden">Search faculty by name</label>
    <input type="text" class="form-control" id="q" name="name" maxlength="100" placeholder="Search faculty by name...">
  </div>
  <div class="col-sm-3 col-md-2 d-grid"><button class="btn btn-primary" type="submit">Search</button></div>
</form>
<?php if (!$universities): ?>
  <div class="alert alert-info">No universities have been added yet.</div>
<?php else: ?>
  <div class="row g-3">
    <?php foreach ($universities as $u): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h2 class="h5 card-title"><?= e($u['name']) ?></h2>
            <p class="card-text text-muted mb-1"><?= e($u['city']) ?></p>
            <?php if ($u['website']): ?><p class="small mb-0"><?= e($u['website']) ?></p><?php endif; ?>
          </div>
          <div class="card-footer bg-white border-0">
            <a class="btn btn-outline-primary btn-sm" href="<?= e(url('directory/departments', ['id' => $u['university_id']])) ?>">View departments</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
