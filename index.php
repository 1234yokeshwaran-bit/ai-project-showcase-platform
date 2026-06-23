<?php
/**
 * Portfolio Homepage — Yokeshwaran P
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/database/connection.php';

// ── Contact form handler ───────────────────────
$contact_success = $contact_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_form'])) {
    $c_name    = sanitize($_POST['c_name']    ?? '');
    $c_email   = sanitize($_POST['c_email']   ?? '');
    $c_subject = sanitize($_POST['c_subject'] ?? '');
    $c_message = sanitize($_POST['c_message'] ?? '');

    if (!$c_name || !$c_email || !$c_subject || !$c_message) {
        $contact_error = 'All fields are required.';
    } elseif (!filter_var($c_email, FILTER_VALIDATE_EMAIL)) {
        $contact_error = 'Please enter a valid email address.';
    } else {
        $contact_success = 'Thank you! Your message has been received. I\'ll get back to you soon.';
    }
}

// ── Fetch projects from DB ─────────────────────
$projects = [];
try {
    $pdo      = get_db_connection();
    $stmt     = $pdo->query("SELECT p.*, u.username FROM projects p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC");
    $projects = $stmt->fetchAll();
} catch (\PDOException $e) {
    // silent
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Yokeshwaran P — B.Tech AI Student and Full Stack Developer from Erode, Tamil Nadu. Portfolio of machine learning, computer vision, and web development projects.">
    <title>Yokeshwaran P — AI Portfolio Hub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- ═══════════════════════════════════════════════
     NAVIGATION
══════════════════════════════════════════════════ -->
<nav class="navbar navbar-expand-lg navbar-custom fixed-top" id="mainNav">
  <div class="container">
    <a class="navbar-brand-custom" href="#home">Yokeshwaran<span class="dot">.</span></a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
            style="color:var(--text-sub);">
      <i class="bi bi-list fs-4"></i>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item"><a class="nav-link-custom" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="#projects">Projects</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="#skills">Skills</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="#certificates">Certificates</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="#resume">Resume</a></li>
        <li class="nav-item"><a class="nav-link-custom" href="#contact">Contact</a></li>
      </ul>

      <div class="d-flex align-items-center gap-2">
        <?php if (is_logged_in()): ?>
          <span class="text-muted-custom small d-none d-xl-block">
            <i class="bi bi-person-circle me-1"></i><?= sanitize($_SESSION['username']) ?>
          </span>
          <a href="<?= BASE_URL ?>/projects/index.php" class="btn-secondary-custom">
            <i class="bi bi-speedometer2"></i> Dashboard
          </a>
          <a href="<?= BASE_URL ?>/auth/logout.php" class="btn-icon-custom">
            <i class="bi bi-box-arrow-right"></i> Logout
          </a>
        <?php else: ?>
          <a href="<?= BASE_URL ?>/auth/login.php"    class="btn-icon-custom">Login</a>
          <a href="<?= BASE_URL ?>/auth/register.php" class="btn-primary-custom">Sign Up</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>


<!-- ═══════════════════════════════════════════════
     HERO
══════════════════════════════════════════════════ -->
<section id="home" class="hero-section">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Left content -->
      <div class="col-lg-7">
        <div class="hero-badge">
          <span class="status-dot"></span>
          Open to internships & opportunities
        </div>

        <h1 class="hero-name">
          Yokeshwaran<br>
          <span class="highlight">P</span>
        </h1>

        <p class="hero-role">AI &amp; Full Stack Developer</p>

        <p class="hero-desc">
          B.Tech Artificial Intelligence &amp; Data Science student building machine learning models,
          computer vision systems, and modern web applications.
        </p>

        <!-- Quick meta -->
        <div class="hero-meta">
          <span class="meta-pill"><i class="bi bi-geo-alt"></i> Erode, Tamil Nadu</span>
          <span class="meta-pill"><i class="bi bi-mortarboard"></i> B.Tech AI &amp; DS</span>
          <span class="meta-pill"><i class="bi bi-briefcase"></i> AI &bull; ML &bull; Full Stack</span>
        </div>

        <!-- Action buttons -->
        <div class="hero-links">
          <a href="#projects" class="btn-primary-custom">
            <i class="bi bi-grid-3x3-gap"></i> View Projects
          </a>
          <a href="#resume" class="btn-secondary-custom">
            <i class="bi bi-download"></i> Download Resume
          </a>
        </div>

        <!-- Social links -->
        <div class="d-flex gap-2 flex-wrap">
          <a href="https://github.com/yokeshwaran" target="_blank" class="btn-icon-custom">
            <i class="bi bi-github"></i> GitHub
          </a>
          <a href="https://linkedin.com/in/yokeshwaran" target="_blank" class="btn-icon-custom">
            <i class="bi bi-linkedin"></i> LinkedIn
          </a>
          <a href="mailto:yokeshwaran@example.com" class="btn-icon-custom">
            <i class="bi bi-envelope"></i> Email
          </a>
        </div>
      </div>

      <!-- Right: Profile card -->
      <div class="col-lg-5">
        <div class="profile-card">
          <div class="profile-avatar-placeholder">
            <i class="bi bi-person-fill"></i>
          </div>

          <h5 style="font-weight:700; margin-bottom:4px;">Yokeshwaran P</h5>
          <p style="color:var(--text-sub); font-size:0.9rem; margin-bottom:20px;">
            B.Tech AI &amp; DS Student
          </p>

          <div style="background:var(--bg-card-2); border:1px solid var(--border-light); border-radius:8px; padding:12px 16px; text-align:left; margin-bottom:16px;">
            <div style="font-size:0.78rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.06em; margin-bottom:8px;">Specializations</div>
            <div class="d-flex flex-wrap gap-1">
              <span class="tech-tag">Machine Learning</span>
              <span class="tech-tag">Computer Vision</span>
              <span class="tech-tag">NLP</span>
              <span class="tech-tag">Web Development</span>
            </div>
          </div>

          <div class="stats-grid">
            <div class="stat-box">
              <div class="stat-value"><?= count($projects) ?>+</div>
              <div class="stat-label">Projects</div>
            </div>
            <div class="stat-box">
              <div class="stat-value">2+</div>
              <div class="stat-label">Internships</div>
            </div>
            <div class="stat-box">
              <div class="stat-value">4+</div>
              <div class="stat-label">Certificates</div>
            </div>
            <div class="stat-box">
              <div class="stat-value">8.0</div>
              <div class="stat-label">CGPA</div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<div class="section-divider"></div>


<!-- ═══════════════════════════════════════════════
     ABOUT ME
══════════════════════════════════════════════════ -->
<section id="about" class="section-pad">
  <div class="container">
    <div class="row g-5 align-items-start">

      <div class="col-lg-5">
        <div class="section-tag"><i class="bi bi-person"></i> About Me</div>
        <h2 class="section-title">Who am I?</h2>
        <p class="section-subtitle mb-4">
          Passionate about building intelligent systems that solve real-world problems.
          Currently pursuing my B.Tech in Artificial Intelligence &amp; Data Science.
        </p>

        <p style="color:var(--text-sub); line-height:1.8; margin-bottom:16px;">
          I am a dedicated AI and Full Stack Developer with hands-on experience in machine learning pipelines,
          deep learning models, and modern web application development. Through internship experiences at
          <strong style="color:var(--text)">Anti Gravity</strong> and <strong style="color:var(--text)">CodeAlpha</strong>,
          I have built production-ready systems including real-time object detection, FAQ chatbots, and intelligent web dashboards.
        </p>

        <p style="color:var(--text-sub); line-height:1.8;">
          My career objective is to join a forward-thinking organization where I can apply my expertise in
          AI and software engineering to build impactful solutions while continuing to grow as an engineer.
        </p>
      </div>

      <div class="col-lg-7">
        <div class="about-card">
          <div class="info-row">
            <div class="info-icon"><i class="bi bi-mortarboard-fill"></i></div>
            <div>
              <div class="info-label">Degree</div>
              <div class="info-value">B.Tech Artificial Intelligence &amp; Data Science</div>
            </div>
          </div>
          <div class="info-row">
            <div class="info-icon"><i class="bi bi-building"></i></div>
            <div>
              <div class="info-label">College</div>
              <div class="info-value">Your College Name Here <span style="color:var(--text-muted); font-size:0.85rem;">(Update this)</span></div>
            </div>
          </div>
          <div class="info-row">
            <div class="info-icon"><i class="bi bi-bar-chart-fill"></i></div>
            <div>
              <div class="info-label">CGPA</div>
              <div class="info-value">8.0 / 10.0</div>
            </div>
          </div>
          <div class="info-row">
            <div class="info-icon"><i class="bi bi-calendar3"></i></div>
            <div>
              <div class="info-label">Batch</div>
              <div class="info-value">2024 – 2028</div>
            </div>
          </div>
          <div class="info-row">
            <div class="info-icon"><i class="bi bi-geo-alt-fill"></i></div>
            <div>
              <div class="info-label">Location</div>
              <div class="info-value">Erode, Tamil Nadu, India</div>
            </div>
          </div>
          <div class="info-row">
            <div class="info-icon"><i class="bi bi-envelope-fill"></i></div>
            <div>
              <div class="info-label">Email</div>
              <div class="info-value">yokeshwaran@example.com</div>
            </div>
          </div>
          <div class="info-row">
            <div class="info-icon"><i class="bi bi-briefcase-fill"></i></div>
            <div>
              <div class="info-label">Looking For</div>
              <div class="info-value">AI / ML / Full Stack Internship or Entry-Level Role</div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<div class="section-divider"></div>


<!-- ═══════════════════════════════════════════════
     PROJECTS
══════════════════════════════════════════════════ -->
<section id="projects" class="section-pad">
  <div class="container">

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-5">
      <div>
        <div class="section-tag"><i class="bi bi-code-square"></i> Featured Projects</div>
        <h2 class="section-title mb-1">AI &amp; Development Projects</h2>
        <p class="section-subtitle">Projects built with Python, ML frameworks, and modern web technologies.</p>
      </div>
      <?php if (is_logged_in()): ?>
        <a href="<?= BASE_URL ?>/projects/index.php" class="btn-primary-custom">
          <i class="bi bi-plus-circle"></i> Manage Projects
        </a>
      <?php endif; ?>
    </div>

    <?php if (empty($projects)): ?>
      <div class="about-card text-center py-5">
        <i class="bi bi-folder2-open" style="font-size:3rem; color:var(--text-muted);"></i>
        <p style="color:var(--text-sub); margin-top:16px;">No projects yet. Login to add your first project.</p>
        <?php if (!is_logged_in()): ?>
          <a href="<?= BASE_URL ?>/auth/login.php" class="btn-primary-custom d-inline-flex mt-3">Login</a>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($projects as $p): ?>
          <div class="col-md-6 col-xl-3">
            <div class="project-card">
              <div class="project-card-header">
                <span class="category-chip"><?= sanitize($p['category']) ?></span>
                <?php if (!empty($p['github_link'])): ?>
                  <a href="<?= sanitize($p['github_link']) ?>" target="_blank"
                     style="color:var(--text-muted); font-size:1.3rem; line-height:1;" title="GitHub">
                    <i class="bi bi-github"></i>
                  </a>
                <?php endif; ?>
              </div>

              <div class="project-card-body">
                <h3 class="project-title"><?= sanitize($p['title']) ?></h3>
                <p class="project-desc"><?= sanitize($p['description']) ?></p>

                <div class="mb-4">
                  <?php foreach (explode(',', $p['technologies']) as $t): ?>
                    <?php if (trim($t)): ?><span class="tech-tag"><?= sanitize(trim($t)) ?></span><?php endif; ?>
                  <?php endforeach; ?>
                </div>

                <a href="<?= BASE_URL ?>/projects/view.php?id=<?= $p['id'] ?>" class="btn-secondary-custom d-inline-flex">
                  <i class="bi bi-arrow-right"></i> View Details
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<div class="section-divider"></div>


<!-- ═══════════════════════════════════════════════
     SKILLS
══════════════════════════════════════════════════ -->
<section id="skills" class="section-pad">
  <div class="container">
    <div class="section-tag"><i class="bi bi-lightning-charge"></i> Technical Skills</div>
    <h2 class="section-title mb-2">Skills &amp; Technologies</h2>
    <p class="section-subtitle mb-5">Core developer stack across AI, machine learning, and web technologies.</p>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <div class="skill-category-card">
          <div class="skill-cat-title"><i class="bi bi-cpu me-1"></i> AI / Machine Learning</div>
          <span class="skill-badge"><i class="bi bi-circle-fill" style="font-size:6px;color:var(--blue)"></i> Python</span>
          <span class="skill-badge">Machine Learning</span>
          <span class="skill-badge">Deep Learning</span>
          <span class="skill-badge">TensorFlow</span>
          <span class="skill-badge">PyTorch</span>
          <span class="skill-badge">Scikit-Learn</span>
          <span class="skill-badge">NumPy / Pandas</span>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="skill-category-card">
          <div class="skill-cat-title"><i class="bi bi-eye me-1"></i> Computer Vision / NLP</div>
          <span class="skill-badge">OpenCV</span>
          <span class="skill-badge">YOLOv8</span>
          <span class="skill-badge">NLTK</span>
          <span class="skill-badge">Hugging Face</span>
          <span class="skill-badge">BERT</span>
          <span class="skill-badge">TF-IDF</span>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="skill-category-card">
          <div class="skill-cat-title"><i class="bi bi-code-slash me-1"></i> Web Development</div>
          <span class="skill-badge">HTML / CSS</span>
          <span class="skill-badge">JavaScript</span>
          <span class="skill-badge">PHP</span>
          <span class="skill-badge">Bootstrap 5</span>
          <span class="skill-badge">Flask</span>
          <span class="skill-badge">REST APIs</span>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="skill-category-card">
          <div class="skill-cat-title"><i class="bi bi-database me-1"></i> Database &amp; Tools</div>
          <span class="skill-badge">MySQL</span>
          <span class="skill-badge">SQLite</span>
          <span class="skill-badge">Git / GitHub</span>
          <span class="skill-badge">Docker</span>
          <span class="skill-badge">XAMPP</span>
          <span class="skill-badge">VS Code</span>
          <span class="skill-badge">Jupyter</span>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="section-divider"></div>


<!-- ═══════════════════════════════════════════════
     CERTIFICATES
══════════════════════════════════════════════════ -->
<section id="certificates" class="section-pad">
  <div class="container">
    <div class="section-tag"><i class="bi bi-award"></i> Certifications</div>
    <h2 class="section-title mb-2">Certificates &amp; Internships</h2>
    <p class="section-subtitle mb-5">Professional training and recognized certifications in AI and development.</p>

    <div class="row g-4">

      <div class="col-md-6 col-lg-3">
        <div class="cert-card">
          <div class="cert-icon-wrap" style="background:rgba(47,129,247,0.1);">
            <i class="bi bi-building" style="color:#2f81f7;"></i>
          </div>
          <p class="cert-title">AI Developer Internship</p>
          <p class="cert-issuer">Anti Gravity — Task 2 Completion</p>
          <p class="cert-year"><i class="bi bi-calendar3 me-1"></i>2026</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="cert-card">
          <div class="cert-icon-wrap" style="background:rgba(63,185,80,0.1);">
            <i class="bi bi-shield-check" style="color:#3fb950;"></i>
          </div>
          <p class="cert-title">AI &amp; Security Internship</p>
          <p class="cert-issuer">CodeAlpha — SentinelAI Project</p>
          <p class="cert-year"><i class="bi bi-calendar3 me-1"></i>2025</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="cert-card">
          <div class="cert-icon-wrap" style="background:rgba(210,153,34,0.1);">
            <i class="bi bi-patch-check-fill" style="color:#d29922;"></i>
          </div>
          <p class="cert-title">NPTEL Certification</p>
          <p class="cert-issuer">NPTEL — IIT Courses</p>
          <p class="cert-year"><i class="bi bi-calendar3 me-1"></i>2024 – 2025</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="cert-card">
          <div class="cert-icon-wrap" style="background:rgba(248,81,73,0.1);">
            <i class="bi bi-laptop" style="color:#f85149;"></i>
          </div>
          <p class="cert-title">Machine Learning Specialization</p>
          <p class="cert-issuer">Coursera — DeepLearning.AI</p>
          <p class="cert-year"><i class="bi bi-calendar3 me-1"></i>2024</p>
        </div>
      </div>

    </div>
  </div>
</section>

<div class="section-divider"></div>


<!-- ═══════════════════════════════════════════════
     RESUME DOWNLOAD
══════════════════════════════════════════════════ -->
<section id="resume" class="section-pad">
  <div class="container" style="max-width:740px;">
    <div class="resume-cta">
      <div style="position:relative; z-index:1;">
        <div class="section-tag" style="justify-content:center;">
          <i class="bi bi-file-earmark-person"></i> Resume
        </div>
        <h2 class="section-title mb-3">Download My Resume</h2>
        <p style="color:var(--text-sub); margin-bottom:32px; font-size:1rem;">
          Get the full overview of my academic background, technical skills, internship experience,
          and project portfolio in a single PDF document.
        </p>

        <div class="d-flex justify-content-center gap-3 flex-wrap">
          <a href="<?= BASE_URL ?>/assets/Yokeshwaran_Resume.pdf" download class="btn-primary-custom" id="resume-download-btn">
            <i class="bi bi-download"></i> Download Resume (PDF)
          </a>
          <a href="mailto:yokeshwaran@example.com" class="btn-secondary-custom">
            <i class="bi bi-envelope"></i> Email Me Instead
          </a>
        </div>

        <p style="color:var(--text-muted); font-size:0.8rem; margin-top:20px;">
          <i class="bi bi-info-circle me-1"></i>
          Place your resume PDF at <code style="color:var(--blue);">assets/Yokeshwaran_Resume.pdf</code> to enable the download.
        </p>
      </div>
    </div>
  </div>
</section>

<div class="section-divider"></div>


<!-- ═══════════════════════════════════════════════
     CONTACT
══════════════════════════════════════════════════ -->
<section id="contact" class="section-pad">
  <div class="container" style="max-width:760px;">
    <div class="section-tag"><i class="bi bi-chat-dots"></i> Contact</div>
    <h2 class="section-title mb-2">Get In Touch</h2>
    <p class="section-subtitle mb-5">Have an opportunity or project? I'd love to hear from you.</p>

    <div class="contact-card">
      <?php if ($contact_success): ?>
        <div class="alert-custom-success d-flex align-items-center gap-2 mb-4">
          <i class="bi bi-check-circle-fill"></i> <?= $contact_success ?>
        </div>
      <?php endif; ?>
      <?php if ($contact_error): ?>
        <div class="alert-custom-error d-flex align-items-center gap-2 mb-4">
          <i class="bi bi-exclamation-triangle-fill"></i> <?= $contact_error ?>
        </div>
      <?php endif; ?>

      <form action="index.php#contact" method="POST">
        <input type="hidden" name="contact_form" value="1">

        <div class="row g-4 mb-4">
          <div class="col-md-6">
            <label class="form-label-custom" for="c_name">Full Name</label>
            <input type="text" class="form-input-custom" id="c_name" name="c_name"
                   placeholder="Jane Smith" value="<?= sanitize($_POST['c_name'] ?? '') ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label-custom" for="c_email">Email Address</label>
            <input type="email" class="form-input-custom" id="c_email" name="c_email"
                   placeholder="jane@example.com" value="<?= sanitize($_POST['c_email'] ?? '') ?>" required>
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label-custom" for="c_subject">Subject</label>
          <input type="text" class="form-input-custom" id="c_subject" name="c_subject"
                 placeholder="Internship opportunity / Project collaboration" value="<?= sanitize($_POST['c_subject'] ?? '') ?>" required>
        </div>

        <div class="mb-5">
          <label class="form-label-custom" for="c_message">Message</label>
          <textarea class="form-input-custom" id="c_message" name="c_message"
                    placeholder="Tell me about the opportunity or project..."><?= sanitize($_POST['c_message'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn-primary-custom w-100 justify-content-center">
          <i class="bi bi-send-fill"></i> Send Message
        </button>
      </form>
    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════════════
     FOOTER
══════════════════════════════════════════════════ -->
<footer class="footer-custom">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-4">
      <div>
        <div style="font-weight:800; font-size:1.1rem; margin-bottom:4px;">Yokeshwaran<span style="color:var(--blue)">.</span></div>
        <div style="font-size:0.85rem; color:var(--text-muted);">AI &amp; Full Stack Developer • Erode, Tamil Nadu</div>
      </div>
      <div class="d-flex gap-3">
        <a href="https://github.com/yokeshwaran"   target="_blank" class="btn-icon-custom"><i class="bi bi-github"></i></a>
        <a href="https://linkedin.com/in/yokeshwaran" target="_blank" class="btn-icon-custom"><i class="bi bi-linkedin"></i></a>
        <a href="mailto:yokeshwaran@example.com"   class="btn-icon-custom"><i class="bi bi-envelope"></i></a>
      </div>
    </div>
    <div class="section-divider my-4"></div>
    <p style="font-size:0.82rem; color:var(--text-muted); text-align:center; margin:0;">
      &copy; <?= date('Y') ?> Yokeshwaran P &mdash; AI Portfolio Hub. Built with PHP, MySQL &amp; Bootstrap 5.
    </p>
  </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Navbar scroll highlight
  const nav = document.getElementById('mainNav');
  window.addEventListener('scroll', () => {
    nav.style.background = window.scrollY > 40
      ? 'rgba(13,17,23,0.97)'
      : 'rgba(13,17,23,0.85)';
  });

  // Active nav link highlight on scroll
  const sections = document.querySelectorAll('section[id]');
  const links    = document.querySelectorAll('.nav-link-custom');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        links.forEach(l => l.classList.remove('active'));
        const active = document.querySelector(`.nav-link-custom[href="#${e.target.id}"]`);
        if (active) active.classList.add('active');
      }
    });
  }, { threshold: 0.4 });
  sections.forEach(s => observer.observe(s));
</script>
</body>
</html>
