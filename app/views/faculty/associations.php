<h1 class="h3 mb-1">Associations</h1>
<p class="text-muted"><?= e($member['first_name'] . ' ' . $member['last_name']) ?> &middot; <?= e($member['department_name']) ?></p>
<form method="post" action="<?= e(url('faculty/associations', ['id' => $member['faculty_id']])) ?>">
  <div class="row g-4">
    <div class="col-lg-4"><div class="card shadow-sm"><div class="card-header">Courses</div><div class="card-body" style="max-height:320px;overflow:auto">
      <?php if (!$courses): ?><span class="text-muted">No courses exist yet.</span><?php endif; ?>
      <?php foreach ($courses as $c): ?>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="courses[]" id="c<?= (int) $c['course_id'] ?>" value="<?= (int) $c['course_id'] ?>" <?= in_array($c['course_id'], $chosenCourses) ? 'checked' : '' ?>>
          <label class="form-check-label" for="c<?= (int) $c['course_id'] ?>"><?= e($c['course_code'] . ' - ' . $c['course_name']) ?></label>
        </div>
      <?php endforeach; ?></div></div></div>
    <div class="col-lg-4"><div class="card shadow-sm"><div class="card-header">Expertise areas</div><div class="card-body" style="max-height:320px;overflow:auto">
      <?php if (!$expertise): ?><span class="text-muted">No expertise areas exist yet.</span><?php endif; ?>
      <?php foreach ($expertise as $x): ?>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="expertise[]" id="e<?= (int) $x['id'] ?>" value="<?= (int) $x['id'] ?>" <?= in_array($x['id'], $chosenExpertise) ? 'checked' : '' ?>>
          <label class="form-check-label" for="e<?= (int) $x['id'] ?>"><?= e($x['name']) ?></label>
        </div>
      <?php endforeach; ?></div></div></div>
    <div class="col-lg-4"><div class="card shadow-sm"><div class="card-header">Professional interests</div><div class="card-body" style="max-height:320px;overflow:auto">
      <?php if (!$interests): ?><span class="text-muted">No interests exist yet.</span><?php endif; ?>
      <?php foreach ($interests as $i): ?>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="interests[]" id="i<?= (int) $i['id'] ?>" value="<?= (int) $i['id'] ?>" <?= in_array($i['id'], $chosenInterests) ? 'checked' : '' ?>>
          <label class="form-check-label" for="i<?= (int) $i['id'] ?>"><?= e($i['name']) ?></label>
        </div>
      <?php endforeach; ?></div></div></div>
  </div>
  <div class="mt-3"><button class="btn btn-primary" type="submit">Save associations</button>
    <a class="btn btn-secondary" href="<?= e(url('faculty/index')) ?>">Back</a></div>
</form>
