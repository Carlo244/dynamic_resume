<?php
require_once 'dbconfig.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: loginregister.php'); // Redirect to login if not logged in
    exit;
}


$profile_id = 1; // Single profile for now

// --- FETCH DATA ---
// Profile
$stmt = $pdo->prepare("SELECT * FROM profile WHERE id = ?");
$stmt->execute([$profile_id]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

// About Summary
$stmt = $pdo->prepare("SELECT id, summary FROM about_summary WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$about_summary = $stmt->fetch(PDO::FETCH_ASSOC);

// About Items
$stmt = $pdo->prepare("SELECT id, label, content FROM about_items WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$about_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Traits
$stmt = $pdo->prepare("SELECT id, type, description FROM traits WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$traits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Skills
$stmt = $pdo->prepare("
    SELECT s.id, sc.name AS category, s.skill_list
    FROM skill_categories sc
    JOIN skills s ON sc.id = s.category_id
");
$stmt->execute();
$skills = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Projects
$stmt = $pdo->prepare("SELECT id, title, description, project_url FROM projects WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Project tags
$project_tags_stmt = $pdo->prepare("
    SELECT pt.id AS tag_id, pt.name
    FROM project_tag_map ptm
    JOIN project_tags pt ON pt.id = ptm.tag_id
    WHERE ptm.project_id = ?
");

// Education
$stmt = $pdo->prepare("SELECT id, degree, institution, notes FROM education WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$education = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Certifications
$stmt = $pdo->prepare("SELECT id, name, status FROM certifications WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$certifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Contacts
$stmt = $pdo->prepare("SELECT id, type, value FROM contacts WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Quick Facts
$stmt = $pdo->prepare("SELECT id, fact FROM quick_facts WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$quick_facts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Availability
$stmt = $pdo->prepare("SELECT id, description, start_date FROM availability WHERE profile_id = ?");
$stmt->execute([$profile_id]);
$availability = $stmt->fetch(PDO::FETCH_ASSOC);

// Resume Meta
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

<!-- HEADER -->
<header class="d-flex align-items-center resume-header">
    <div class="avatar me-4" aria-hidden="true">
        <img src="<?= htmlspecialchars($profile['avatar_url']) ?>" alt="Profile photo" loading="lazy">
    </div>
    <div>
        <h1 class="mb-0 editable" data-table="profile" data-field="full_name"><?= htmlspecialchars($profile['full_name']) ?></h1>
        <span class="editable" data-table="profile" data-field="job_title"><?= htmlspecialchars($profile['job_title']) ?></span>
        <p class="lead text-muted-custom editable" data-table="profile" data-field="tagline"><?= htmlspecialchars($profile['tagline']) ?></p>
        <div class="d-flex align-items-center mt-2" style="gap: 12px">
            <span class="pill editable" data-table="profile" data-field="status_badge"><?= htmlspecialchars($profile['status_badge']) ?></span>
            <span class="text-muted-custom editable" data-table="profile" data-field="location"><?= htmlspecialchars($profile['location']) ?></span>
        </div>
    </div>
</header>

<main class="row mt-4 g-4">
<div class="col-lg-8">

<!-- ABOUT ME -->
<section class="custom-card mb-4" id="about-me">
    <div class="section-title d-flex justify-content-between align-items-center">
        <h2>About Me</h2>
        <div class="text-muted-custom">Quick snapshot</div>
    </div>
    <p class="editable" data-table="about_summary" data-field="summary" data-id="<?= $about_summary['id'] ?>"><?= htmlspecialchars($about_summary['summary']) ?></p>

    <div class="row mt-3 g-3">
        <?php foreach ($about_items as $item): ?>
        <div class="col-md-6">
            <h4 class="mb-2 editable" data-table="about_items" data-field="label" data-id="<?= $item['id'] ?>"><?= htmlspecialchars($item['label']) ?></h4>
            <p class="text-muted-custom mb-0 editable" data-table="about_items" data-field="content" data-id="<?= $item['id'] ?>"><?= htmlspecialchars($item['content']) ?></p>
            <button class="btn btn-sm btn-outline-danger mt-1 delete-btn" data-table="about_items" data-id="<?= $item['id'] ?>">Delete</button>
        </div>
        <?php endforeach; ?>
        <div class="col-12">
            <button class="btn btn-sm btn-outline-success mt-2 add-btn" data-table="about_items" data-fields='{"label":"New Label","content":"New Content","profile_id":"<?= $profile_id ?>"}'>Add New About Item</button>
        </div>
    </div>

    <!-- TRAITS -->
    <div class="row mt-3 g-3">
        <div class="col-md-6">
            <h4 class="mb-2">Strengths</h4>
            <ul class="text-muted-custom ps-3 mb-0">
                <?php foreach ($traits as $t): if ($t['type']==='strength'): ?>
                <li class="editable" data-table="traits" data-field="description" data-id="<?= $t['id'] ?>"><?= htmlspecialchars($t['description']) ?></li>
                <button class="btn btn-sm btn-outline-danger mt-1 delete-btn" data-table="traits" data-id="<?= $t['id'] ?>">Delete</button>
                <?php endif; endforeach; ?>
            </ul>
            <button class="btn btn-sm btn-outline-success mt-1 add-btn" data-table="traits" data-fields='{"type":"strength","description":"New Strength","profile_id":"<?= $profile_id ?>"}'>Add Strength</button>
        </div>
        <div class="col-md-6">
            <h4 class="mb-2">Weaknesses (Growth Areas)</h4>
            <ul class="text-muted-custom ps-3 mb-0">
                <?php foreach ($traits as $t): if ($t['type']==='weakness'): ?>
                <li class="editable" data-table="traits" data-field="description" data-id="<?= $t['id'] ?>"><?= htmlspecialchars($t['description']) ?></li>
                <button class="btn btn-sm btn-outline-danger mt-1 delete-btn" data-table="traits" data-id="<?= $t['id'] ?>">Delete</button>
                <?php endif; endforeach; ?>
            </ul>
            <button class="btn btn-sm btn-outline-success mt-1 add-btn" data-table="traits" data-fields='{"type":"weakness","description":"New Weakness","profile_id":"<?= $profile_id ?>"}'>Add Weakness</button>
        </div>
    </div>
</section>

<!-- TECHNICAL SKILLS -->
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
                <p class="text-muted-custom mb-0 editable" data-table="skills" data-field="skill_list" data-id="<?= $s['id'] ?>"> <?= htmlspecialchars($s['skill_list']) ?> </p>
                <button class="btn btn-sm btn-outline-danger mt-1 delete-btn" data-table="skills" data-id="<?= $s['id'] ?>">Delete</button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- PROJECTS -->
<section class="custom-card mb-4" id="projects">
    <div class="section-title d-flex justify-content-between align-items-center">
        <h2>Selected Projects</h2>
        <div class="text-muted-custom">End-to-end work & highlights</div>
    </div>

    <?php foreach ($projects as $p): 
        // Fetch tags with ID and name
        $project_tags_stmt->execute([$p['id']]);
        $tags = $project_tags_stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <article class="project mt-3" data-id="<?= $p['id'] ?>">
        <!-- Project Title -->
        <h3 class="editable" data-table="projects" data-field="title" data-id="<?= $p['id'] ?>">
            <?= htmlspecialchars($p['title']) ?>
        </h3>

        <!-- Project Description -->
        <p class="editable" data-table="projects" data-field="description" data-id="<?= $p['id'] ?>">
            <?= htmlspecialchars($p['description']) ?>
        </p>

        <!-- Tags -->
<div class="meta d-flex flex-wrap tags-container mt-2">
    <?php foreach ($tags as $tag): ?>
        <span class="tag editable"
              data-table="project_tag_map"
              data-project-id="<?= $p['id'] ?>"
              data-tag-id="<?= $tag['tag_id'] ?>">
            <?= htmlspecialchars($tag['name']) ?>
            <i class="bi bi-x-circle-fill text-danger ms-1 delete-tag" style="cursor:pointer;"></i>
        </span>
    <?php endforeach; ?>
    <div class="d-flex gap-2 mt-1">
    <button class="btn btn-sm btn-outline-success add-tag-btn" data-project-id="<?= $p['id'] ?>">Add Tag</button>
</div>

           </div>

        <!-- Delete Project Button -->
        <button class="btn btn-sm btn-outline-danger mt-1 delete-btn" data-table="projects" data-id="<?= $p['id'] ?>">Delete Project</button>
    </article>
    <?php endforeach; ?>

    <!-- Add New Project Button -->
    <button class="btn btn-sm btn-outline-success mt-2 add-btn" 
            data-table="projects" 
            data-fields='{"title":"New Project","description":"Project description","project_url":"#","profile_id":"<?= $profile_id ?>"}'>
        Add New Project
    </button>
</section>





<!-- EDUCATION & CERTIFICATIONS -->
<section class="custom-card mb-4" id="education-certs">
    <div class="section-title d-flex justify-content-between align-items-center">
        <h2>Education & Certifications</h2>
        <div class="text-muted-custom">Formal study & credentials</div>
    </div>
    <div class="d-flex flex-column" style="gap: 18px">
        <?php foreach ($education as $edu): ?>
        <div role="listitem">
            <strong class="text-light editable" data-table="education" data-field="degree" data-id="<?= $edu['id'] ?>"><?= htmlspecialchars($edu['degree']) ?></strong> —
            <span class="editable" data-table="education" data-field="institution" data-id="<?= $edu['id'] ?>"><?= htmlspecialchars($edu['institution']) ?></span>
            <?php if($edu['notes']): ?>
            <p class="text-muted-custom mb-0 mt-1 editable" data-table="education" data-field="notes" data-id="<?= $edu['id'] ?>"><?= htmlspecialchars($edu['notes']) ?></p>
            <?php endif; ?>
            <button class="btn btn-sm btn-outline-danger mt-1 delete-btn" data-table="education" data-id="<?= $edu['id'] ?>">Delete</button>
        </div>
        <?php endforeach; ?>
        <button class="btn btn-sm btn-outline-success mt-1 add-btn" data-table="education" data-fields='{"degree":"New Degree","institution":"New Institution","notes":"","profile_id":"<?= $profile_id ?>"}'>Add New Education</button>

        <ul class="text-muted-custom ps-3 mb-0 mt-1" role="list">
            <?php foreach ($certifications as $c): ?>
            <li class="editable" data-table="certifications" data-field="name" data-id="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?>
                <?php if($c['status']): ?>
                (<span class="editable" data-table="certifications" data-field="status" data-id="<?= $c['id'] ?>"><?= htmlspecialchars($c['status']) ?></span>)
                <?php endif; ?>
                <button class="btn btn-sm btn-outline-danger ms-2 delete-btn" data-table="certifications" data-id="<?= $c['id'] ?>">Delete</button>
            </li>
            <?php endforeach; ?>
        </ul>
        <button class="btn btn-sm btn-outline-success mt-1 add-btn" data-table="certifications" data-fields='{"name":"New Certification","status":"","profile_id":"<?= $profile_id ?>"}'>Add New Certification</button>
    </div>
</section>
</div>

<!-- SIDEBAR -->
<aside class="col-lg-4">

<!-- CONTACT -->
<section class="custom-card mb-4" id="contact-info">
    <div class="section-title d-flex justify-content-between align-items-center">
        <h2>Contact</h2>
        <div class="text-muted-custom">Contact me in:</div>
    </div>
    <div class="d-flex flex-column" style="gap: 12px">
    <?php foreach($contacts as $c): ?>
    <div>
        <strong class="editable" data-table="contacts" data-field="type" data-id="<?= $c['id'] ?>"><?= ucfirst($c['type']) ?></strong>
        <div class="text-muted-custom">
            <a href="<?= $c['type']=='email'?'mailto:'.$c['value']:'tel:'.$c['value'] ?>" class="text-muted-custom text-decoration-none">
                <span class="editable" data-table="contacts" data-field="value" data-id="<?= $c['id'] ?>" ondblclick="event.preventDefault(); event.stopPropagation();"><?= htmlspecialchars($c['value']) ?></span>
            </a>
        </div>
        <button class="btn btn-sm btn-outline-danger mt-1 delete-btn" data-table="contacts" data-id="<?= $c['id'] ?>">Delete</button>
    </div>
    <?php endforeach; ?>
    <button class="btn btn-sm btn-outline-success mt-2 add-btn" data-table="contacts" data-fields='{"type":"email","value":"example@email.com","profile_id":"<?= $profile_id ?>"}'>Add New Contact</button>
    </div>
</section>

<!-- QUICK FACTS -->
<section class="custom-card mb-4">
    <div class="section-title d-flex justify-content-between align-items-center">
        <h2>Quick Facts</h2>
        <div class="text-muted-custom">One-line highlights</div>
    </div>
    <ul class="text-muted-custom ps-3 mb-0">
        <?php foreach($quick_facts as $fact): ?>
        <li class="editable" data-table="quick_facts" data-field="fact" data-id="<?= $fact['id'] ?>"><?= htmlspecialchars($fact['fact']) ?></li>
        <button class="btn btn-sm btn-outline-danger mt-1 delete-btn" data-table="quick_facts" data-id="<?= $fact['id'] ?>">Delete</button>
        <?php endforeach; ?>
    </ul>
    <button class="btn btn-sm btn-outline-success mt-1 add-btn" data-table="quick_facts" data-fields='{"fact":"New Fact","profile_id":"<?= $profile_id ?>"}'>Add New Fact</button>
</section>

<!-- AVAILABILITY -->
<section class="custom-card mb-4">
    <div class="section-title d-flex justify-content-between align-items-center">
        <h2>Availability</h2>
        <div class="text-muted-custom">Work preferences</div>
    </div>
    <p class="text-muted-custom mb-0">
        <span class="editable" data-table="availability" data-field="description" data-id="<?= $availability['id'] ?>"><?= htmlspecialchars($availability['description']) ?></span>.
        Available to start: 
        <span class="editable" data-table="availability" data-field="start_date" data-id="<?= $availability['id'] ?>"><?= htmlspecialchars($availability['start_date']) ?></span>
    </p>
</section>
<button id="logout-btn" class="btn btn-outline-warning">Logout</button>

</aside>
</main>
</div>

<footer>
    <?= htmlspecialchars($resume_meta['footer_note']) ?>
    <span class="text-muted-custom">•</span> Last updated: <?= htmlspecialchars($resume_meta['last_updated']) ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {

  // --- DOUBLE CLICK EDITABLE ---
  function makeEditable(el) {
    el.addEventListener('dblclick', () => {
      if (el.querySelector('textarea')) return;

      const original = el.innerText.replace(' ×','').trim();
      const table = el.dataset.table;
      const field = el.dataset.field;
      const id = el.dataset.id ?? null;

      const textarea = document.createElement('textarea');
      textarea.value = original;
      textarea.style.width='100%';
      textarea.style.fontSize='inherit';
      textarea.style.fontFamily='inherit';

      el.innerHTML='';
      el.appendChild(textarea);
      textarea.focus();

      const save = () => {
        fetch('api.php', {
          method:'POST',
          headers:{'Content-Type':'application/json'},
          body: JSON.stringify({ action:'update', table, field, id, value: textarea.value })
        }).then(r=>r.json())
        .then(res=>{
          if(res.success) el.innerText = textarea.value + (el.classList.contains('tag') ? ' ×' : '');
          else { alert(res.message); el.innerText = original + (el.classList.contains('tag') ? ' ×' : ''); }
          makeEditable(el); // re-enable editing
        });
      };

      textarea.addEventListener('blur', save);
      textarea.addEventListener('keydown', e => {
        if(e.key==='Enter' && !e.shiftKey){ e.preventDefault(); save(); }
      });
    });
  }

  document.querySelectorAll('.editable').forEach(makeEditable);

  // --- ADD TAG BUTTONS ---
  document.querySelectorAll('.add-tag-btn').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      const projectId = btn.dataset.projectId;
      const tagName = prompt('Enter new tag name:');
      if(!tagName) return;

      fetch('api.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({ action: 'insert_tag', project_id: projectId, tag_name: tagName })
      }).then(r=>r.json()).then(res=>{
        if(res.success) location.reload();
        else alert(res.message);
      });
    });
  });

  // --- DELETE TAGS ---
  document.querySelectorAll('.delete-tag').forEach(btn=>{
    btn.addEventListener('click', (e)=>{
      const tagSpan = e.target.closest('.tag');
      const projectId = tagSpan.dataset.projectId;
      const tagId = tagSpan.dataset.tagId;
      if(!confirm('Delete this tag?')) return;

      fetch('api.php',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify({ action: 'delete_tag', table: 'project_tag_map', project_id: projectId, tag_id: tagId })
      }).then(r=>r.json()).then(res=>{
        if(res.success) tagSpan.remove();
        else alert(res.message);
      });
    });
  });

  // --- LOGOUT BUTTON ---
  document.getElementById('logout-btn').addEventListener('click', () => {
    if(!confirm('Are you sure you want to logout?')) return;

    fetch('api.php', {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify({ action: 'logout' })
    })
    .then(r => r.json())
    .then(res => {
      if(res.success){
        alert('Logged out successfully!');
        window.location.href = 'index.php';
      } else {
        alert(res.message);
      }
    });
  });

  // --- UNIVERSAL DELETE BUTTON HANDLER ---
  document.addEventListener('click', e => {
    const btn = e.target.closest('.delete-btn');
    if (!btn) return;

    if(!confirm('Are you sure you want to delete this item?')) return;

    const id = btn.dataset.id;
    const table = btn.dataset.table;

    fetch('api.php', {
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify({ action:'delete', table, id })
    })
    .then(r=>r.json())
    .then(res => {
      if(res.success) {
        // Remove the correct parent element depending on the table
        if(table === 'projects') {
          btn.closest('article.project').remove();
        } else if(table === 'about_items' || table === 'traits' || table === 'contacts' || table === 'quick_facts' || table === 'education') {
          btn.closest('div[role="listitem"], div').remove();
        } else if(table === 'certifications') {
          btn.closest('li').remove();
        } else if(table === 'skills') {
          btn.closest('.skill').remove();
        }
      } else {
        alert(res.message);
      }
    });
  });

  // --- ADD BUTTONS (Projects, Education, Certifications, etc.) ---
  document.addEventListener('click', e => {
    if(e.target.classList.contains('add-btn')) {
      const btn = e.target;
      const table = btn.dataset.table;
      const fields = JSON.parse(btn.dataset.fields);

      fetch('api.php',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify({ action:'insert', table, fields })
      }).then(r=>r.json())
      .then(res=>{
        if(res.success) location.reload();
        else alert(res.message);
      });
    }
  });

});
// --- UNIVERSAL DELETE BUTTON HANDLER ---
document.addEventListener('click', e => {
  const btn = e.target.closest('.delete-btn');
  if (!btn) return;

  if(!confirm('Are you sure you want to delete this item?')) return;

  const id = btn.dataset.id;
  const table = btn.dataset.table;

  fetch('api.php', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({ action:'delete', table, id })
  })
  .then(r=>r.json())
  .then(res => {
    if(res.success) {
      // Remove the correct parent element depending on the table
      if(table === 'projects') {
        btn.closest('article.project').remove();
      } else if(table === 'about_items' || table === 'contacts' || table === 'quick_facts' || table === 'education') {
        btn.closest('div[role="listitem"], div').remove();
      } else if(table === 'certifications') {
        btn.closest('li').remove();
      } else if(table === 'skills') {
        btn.closest('.skill').remove();
      } else if(table === 'traits') {
        // For strengths and weaknesses, just reload to refresh the section
        location.reload();
      }
    } else {
      alert(res.message);
    }
  });
});


</script>


</body>
</html>
