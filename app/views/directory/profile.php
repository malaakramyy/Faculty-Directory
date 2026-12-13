<nav aria-label="breadcrumb"><ol class="breadcrumb">
  <li class="breadcrumb-item"><a href="<?= e(url('directory/home')) ?>">Universities</a></li>
  <li class="breadcrumb-item"><a href="<?= e(url('directory/departments', ['id' => $member['university_id']])) ?>"><?= e($member['university_name']) ?></a></li>
  <li class="breadcrumb-item"><a href="<?= e(url('directory/department', ['id' => $member['department_id']])) ?>"><?= e($member['department_name']) ?></a></li>
  <li class="breadcrumb-item active" aria-current="page"><?= e($member['first_name'] . ' ' . $member['last_name']) ?></li>
</ol></nav>
<div class="card shadow-sm">
  <div class="card-body">
    <h1 class="h3"><?= e($member['academic_title']) ?> <?= e($member['first_name'] . ' ' . $member['last_name']) ?></h1>
    <p class="text-muted"><?= e($member['department_name']) ?> &middot; <?= e($member['university_name']) ?></p>
    <?php if ($member['biography']): ?><p><?= nl2br(e($member['biography'])) ?></p><?php endif; ?>
    <hr>
    <div class="row g-4">
      <div class="col-md-6">
        <h2 class="h6">Contact</h2>
        <ul class="list-unstyled mb-0">
          <li>Email: <a href="mailto:<?= e($member['email']) ?>"><?= e($member['email']) ?></a></li>
          <?php if ($member['phone']): ?><li>Phone: <?= e($member['phone']) ?></li><?php endif; ?>
          <?php if ($member['office']): ?><li>Office: <?= e($member['office']) ?></li><?php endif; ?>
        </ul>
      </div>
      <div class="col-md-6">
        <h2 class="h6">Courses</h2>
        <?php if (!$courses): ?><p class="text-muted mb-0">No courses.</p>
        <?php else: ?><ul class="mb-0"><?php foreach ($courses as $c): ?><li><?= e($c['course_code'] . ' - ' . $c['course_name']) ?></li><?php endforeach; ?></ul><?php endif; ?>
      </div>
      <div class="col-md-6">
        <h2 class="h6">Expertise</h2>
        <?php if (!$expertise): ?><p class="text-muted mb-0">None listed.</p>
        <?php else: foreach ($expertise as $x): ?><span class="badge bg-primary me-1"><?= e($x['name']) ?></span><?php endforeach; endif; ?>
      </div>
      <div class="col-md-6">
        <h2 class="h6">Professional interests</h2>
        <?php if (!$interests): ?><p class="text-muted mb-0">None listed.</p>
        <?php else: foreach ($interests as $i): ?><span class="badge bg-secondary me-1"><?= e($i['name']) ?></span><?php endforeach; endif; ?>
      </div>
    </div>
  </div>
</div>
<a class="btn btn-outline-secondary mt-3" href="<?= e(url('directory/faculty')) ?>">Back to faculty list</a>
