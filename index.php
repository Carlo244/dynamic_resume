<?php
require_once 'dbconfig.php'; // Your existing PDO connection

$profile_id = 1; // Assuming single profile for now

// Fetch profile info
$stmt = $pdo->prepare("SELECT * FROM profile WHERE id = ?");
$stmt->execute([$profile_id]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch About Summary
$stmt = $pdo->prepare("SELECT summary FROM about_summary WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$about_summary = $stmt->fetchColumn();

// Fetch About Items
$stmt = $pdo->prepare("SELECT id, label, content FROM about_items WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$about_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Traits
$stmt = $pdo->prepare("SELECT id, type, description FROM traits WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$traits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Skill Categories & Skills
$stmt = $pdo->prepare("
    SELECT 
        s.id,
        sc.name AS category,
        s.skill_list
    FROM skill_categories sc
    JOIN skills s ON sc.id = s.category_id
");

$stmt->execute();
$skills = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Projects
$stmt = $pdo->prepare("SELECT id, title, description, project_url FROM projects WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Project Tags
$project_tags_stmt = $pdo->prepare("SELECT pt.name 
                                    FROM project_tag_map ptm
                                    JOIN project_tags pt ON pt.id = ptm.tag_id
                                    WHERE ptm.project_id = ?");

// Fetch Education
$stmt = $pdo->prepare("
  SELECT id, degree, institution, notes
  FROM education
  WHERE profile_id = ?
");
$stmt->execute([$profile_id]);
$education = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Fetch Certifications
$stmt = $pdo->prepare("SELECT id, name, status FROM certifications WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$certifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Contacts
$stmt = $pdo->prepare("SELECT id, type, value FROM contacts WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Quick Facts
$stmt = $pdo->prepare("SELECT id, fact FROM quick_facts WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$quick_facts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Availability
$stmt = $pdo->prepare("SELECT id, description, start_date FROM availability WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$availability = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch Resume Meta
$stmt = $pdo->prepare("SELECT footer_note, last_updated FROM resume_meta WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$resume_meta = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Resume — <?= htmlspecialchars($profile['full_name']) ?>, <?= htmlspecialchars($profile['job_title']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="styles.css">
</head>
<body class="bg-dark">
<div class="container py-4">
<header class="d-flex align-items-center resume-header">
    <div class="avatar me-4" aria-hidden="true">
        <img src="<?= htmlspecialchars($profile['avatar_url']) ?>" alt="Profile photo" loading="lazy">
    </div>
    <div>
    <h1 class="mb-0 editable"
    data-table="profile"
    data-field="full_name">
    <?= htmlspecialchars($profile['full_name']) ?>
    </h1> 
    <span class="editable"
    data-table="profile"
    data-field="job_title">
    <?= htmlspecialchars($profile['job_title']) ?>
    </span>
    <p class="lead text-muted-custom editable"
    data-table="profile"
    data-field="tagline">
    <?= htmlspecialchars($profile['tagline']) ?>
    </p>
        <div class="d-flex align-items-center mt-2" style="gap: 12px">
            <span class="pill editable" data-table="profile" data-field="status_badge"> <?= htmlspecialchars($profile['status_badge']) ?></span>
            <span class="text-muted-custom editable" data-table="profile" data-field="location"> <?= htmlspecialchars($profile['location']) ?></span>
        </div>
    </div>
</header>

<main class="row mt-4 g-4">
<div class="col-lg-8">
<section class="custom-card mb-4" id="about-me">
    <div class="section-title d-flex justify-content-between align-items-center">
        <h2>About Me</h2>
        <div class="text-muted-custom">Quick snapshot</div>
    </div>
    <p class="editable"
   data-table="about_summary"
   data-field="summary">
   <?= htmlspecialchars($about_summary) ?>
</p>
    <div class="row mt-3 g-3">
        <?php foreach ($about_items as $item): ?>
        <div class="col-md-6">
            <h4 class="mb-2 editable"
            data-table="about_items"
            data-field="label"
            data-id="<?= $item['id'] ?>">
            <?= htmlspecialchars($item['label']) ?>
            </h4>
    <p class="text-muted-custom mb-0 editable"
       data-table="about_items"
       data-field="content"
       data-id="<?= $item['id'] ?>">
       <?= htmlspecialchars($item['content']) ?>
    </p>
  </div>
<?php endforeach; ?>
    </div>

    <div class="row mt-3 g-3">
        <div class="col-md-6">
            <h4 class="mb-2">Strengths</h4>
            <ul class="text-muted-custom ps-3 mb-0">
<?php foreach ($traits as $t): ?>
  <?php if ($t['type'] === 'strength'): ?>
    <li class="editable"
        data-table="traits"
        data-field="description"
        data-id="<?= $t['id'] ?>">
        <?= htmlspecialchars($t['description']) ?>
    </li>
  <?php endif; ?>
<?php endforeach; ?>
</ul>

        </div>
        <div class="col-md-6">
            <h4 class="mb-2">Weaknesses (Growth Areas)</h4>
            <ul class="text-muted-custom ps-3 mb-0">
<?php foreach ($traits as $t): ?>
  <?php if ($t['type'] === 'weakness'): ?>
    <li class="editable"
        data-table="traits"
        data-field="description"
        data-id="<?= $t['id'] ?>">
        <?= htmlspecialchars($t['description']) ?>
    </li>
  <?php endif; ?>
<?php endforeach; ?>
</ul>

        </div>
    </div>
</section>

<section class="custom-card mb-4" id="technical-skills">
    <div class="section-title d-flex justify-content-between align-items-center">
        <h2>Technical Skills</h2>
        <div class="text-muted-custom">Languages, frameworks & tools</div>
    </div>
    <div class="skills row g-3">
        <?php foreach ($skills as $s): ?>
  <div class="col-12 col-sm-6 col-md-4">
    <div class="skill h-100">
      <h4><?= htmlspecialchars($s['category']) ?></h4>

      <p class="text-muted-custom mb-0 editable"
         data-table="skills"
         data-field="skill_list"
         data-id="<?= $s['id'] ?>">
         <?= htmlspecialchars($s['skill_list']) ?>
      </p>
    </div>
  </div>
<?php endforeach; ?>
    </div>
</section>

<section class="custom-card mb-4" id="projects">
    <div class="section-title d-flex justify-content-between align-items-center">
        <h2>Selected Projects</h2>
        <div class="text-muted-custom">End-to-end work & highlights</div>
    </div>
<?php foreach ($projects as $p): 
    $project_tags_stmt->execute([$p['id']]);
    $tags = $project_tags_stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<article class="project mt-3">

    <!-- TITLE -->
    <h3 class="editable"
        data-table="projects"
        data-field="title"
        data-id="<?= $p['id'] ?>">
        <?= htmlspecialchars($p['title']) ?>
    </h3>

    <!-- DESCRIPTION -->
    <p class="editable"
       data-table="projects"
       data-field="description"
       data-id="<?= $p['id'] ?>">
       <?= htmlspecialchars($p['description']) ?>
    </p>

    <!-- TAGS (READ-ONLY FOR NOW) -->
    <div class="meta d-flex flex-wrap tags-container mt-2">
        <?php foreach ($tags as $tag): ?>
            <span class="tag"><?= htmlspecialchars($tag) ?></span>
        <?php endforeach; ?>
    </div>

</article>
<?php endforeach; ?>

</section>

<section class="custom-card mb-4" id="education-certs">
    <div class="section-title d-flex justify-content-between align-items-center">
        <h2>Education & Certifications</h2>
        <div class="text-muted-custom">Formal study & credentials</div>
    </div>
    <div class="d-flex flex-column" style="gap: 18px">
        <?php foreach ($education as $edu): ?>
  <div role="listitem">
    <strong class="text-light editable"
      data-table="education"
      data-field="degree"
      data-id="<?= $edu['id'] ?>">
      <?= htmlspecialchars($edu['degree']) ?>
    </strong>
    —
    <span class="editable"
      data-table="education"
      data-field="institution"
      data-id="<?= $edu['id'] ?>">
      <?= htmlspecialchars($edu['institution']) ?>
    </span>

    <?php if ($edu['notes']): ?>
      <p class="text-muted-custom mb-0 mt-1 editable"
         data-table="education"
         data-field="notes"
         data-id="<?= $edu['id'] ?>">
         <?= htmlspecialchars($edu['notes']) ?>
      </p>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
<ul class="text-muted-custom ps-3 mb-0 mt-1" role="list">
    <?php foreach($certifications as $c): ?>
        <li class="editable"
            data-table="certifications"
            data-field="name"
            data-id="<?= $c['id'] ?>">
            <?= htmlspecialchars($c['name']) ?>
            <?php if($c['status']): ?>
                (<span class="editable"
                       data-table="certifications"
                       data-field="status"
                       data-id="<?= $c['id'] ?>">
                       <?= htmlspecialchars($c['status']) ?>
                   </span>)
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>

    </div>
</section>
</div>

<aside class="col-lg-4">
<section class="custom-card mb-4" id="contact-info">
    <div class="section-title d-flex justify-content-between align-items-center">
        <h2>Contact</h2>
        <div class="text-muted-custom">Contact me in:</div>
    </div>
    <div class="d-flex flex-column" style="gap: 12px">
      <?php foreach($contacts as $c): ?>
<div>
    <strong class="editable"
            data-table="contacts"
            data-field="type"
            data-id="<?= $c['id'] ?>">
        <?= ucfirst($c['type']) ?>
    </strong>
    <div class="text-muted-custom">
        <a href="<?= $c['type']=='email'?'mailto:'.$c['value']:'tel:'.$c['value'] ?>"
           class="text-muted-custom text-decoration-none">
            <span class="editable"
                  data-table="contacts"
                  data-field="value"
                  data-id="<?= $c['id'] ?>"
                  ondblclick="event.preventDefault(); event.stopPropagation();">
                <?= htmlspecialchars($c['value']) ?>
            </span>
        </a>
    </div>
</div>
<?php endforeach; ?>

    </div>
</section>

<section class="custom-card mb-4">
    <div class="section-title d-flex justify-content-between align-items-center">
        <h2>Quick Facts</h2>
        <div class="text-muted-custom">One-line highlights</div>
    </div>
    <ul class="text-muted-custom ps-3 mb-0">
    <?php foreach($quick_facts as $fact): ?>
        <li class="editable"
            data-table="quick_facts"
            data-field="fact"
            data-id="<?= $fact['id'] ?>">
            <?= htmlspecialchars($fact['fact']) ?>
        </li>
    <?php endforeach; ?>
</ul>

</section>

<section class="custom-card mb-4">
    <div class="section-title d-flex justify-content-between align-items-center">
        <h2>Availability</h2>
        <div class="text-muted-custom">Work preferences</div>
    </div>
    <p class="text-muted-custom mb-0">
    <span class="editable"
          data-table="availability"
          data-field="description"
          data-id="<?= $availability['id'] ?>">
          <?= htmlspecialchars($availability['description']) ?>
    </span>. 
    Available to start: 
    <span class="editable"
          data-table="availability"
          data-field="start_date"
          data-id="<?= $availability['id'] ?>">
          <?= htmlspecialchars($availability['start_date']) ?>
    </span>
</p>
</section>
</aside>
</main>
</div>

<footer>
    <?= htmlspecialchars($resume_meta['footer_note']) ?>
    <span class="text-muted-custom">•</span> Last updated: <?= htmlspecialchars($resume_meta['last_updated']) ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<script>
document.querySelectorAll('.editable').forEach(el => {
  el.addEventListener('dblclick', () => {
    if (el.querySelector('textarea')) return;

    const original = el.innerText.trim();
    const table = el.dataset.table;
    const field = el.dataset.field;
    const id = el.dataset.id ?? null;

    const textarea = document.createElement('textarea');
    textarea.value = original;
    textarea.style.width = '100%';
    textarea.style.fontSize = 'inherit';
    textarea.style.fontFamily = 'inherit';

    el.innerHTML = '';
    el.appendChild(textarea);
    textarea.focus();

    const save = () => {
      fetch('api.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({
          action: 'update',
          table, field, id,
          value: textarea.value
        })
      })
      .then(r => r.json())
      .then(res => {
        el.innerText = textarea.value;
        if (!res.success) alert(res.message);a
      });
    };

    textarea.addEventListener('blur', save);
    textarea.addEventListener('keydown', e => {
      if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        save();
      }
    });
  });
});

document.querySelectorAll('.editable').forEach(el => {
  el.addEventListener('dblclick', async () => {
    // Check if user is logged in
    const res = await fetch('api.php', {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify({action:'check'})
    });
    const data = await res.json();

    if(!data.success){
      // Not logged in → redirect to login
      window.location.href = 'loginregister.php';
      return;
    }

    // Otherwise, go to edit_resume.php
    window.location.href = 'edit_resume.php';
  });
});

</script>

</html>
