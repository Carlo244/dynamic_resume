<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login / Register — Resume CMS</title>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
  />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap"
    rel="stylesheet"
  />

  <style>
    :root {
      --bs-body-bg: #071725;
      --bs-body-color: #e6eef6;
      --card: #0b1220;
      --muted: #9aa4b2;
      --accent: #7c3aed;
      --accent-light: #9e73f4;
      --glass: rgba(255, 255, 255, 0.04);
      --shadow: 0 8px 30px rgba(2, 6, 23, 0.6);
      --shadow-hover: 0 12px 36px rgba(124, 58, 237, 0.15);
    }

    html, body {
      font-family: "Inter", sans-serif;
      background: linear-gradient(180deg, #071029 0%, #071725 100%);
      height: 100%;
      display: flex;
      justify-content: center;
      align-items: center;
      color: var(--bs-body-color);
    }

    .custom-card {
      background-color: var(--card);
      border: 1px solid var(--glass);
      padding: 32px;
      border-radius: 14px;
      box-shadow: var(--shadow);
      transition: box-shadow 0.3s ease, transform 0.3s ease;
      max-width: 450px;
      width: 100%;
    }
    .custom-card:hover {
      box-shadow: var(--shadow-hover);
    }

    .form-control, .btn {
      border-radius: 8px;
      font-weight: 500;
      padding: 10px 15px;
    }

    .form-control {
      background-color: rgba(255,255,255,0.05);
      border: 1px solid var(--glass);
      color: var(--bs-body-color);
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control:focus {
      background-color: rgba(255,255,255,0.08);
      border-color: var(--accent);
      box-shadow: 0 0 0 0.25rem rgba(124, 58, 237, 0.25);
      color: var(--bs-body-color);
    }

    .btn-accent {
      background-color: var(--accent);
      color: white;
      font-weight: 700;
      box-shadow: 0 4px 10px rgba(124, 58, 237, 0.4);
      transition: all 0.2s ease;
    }
    .btn-accent:hover {
      opacity: 0.9;
      transform: translateY(-1px);
      background: linear-gradient(90deg, #9e73f4, #2dd4bf);
    }

    .text-muted-custom {
      color: var(--muted);
    }

    .toggle-link {
      color: var(--accent-light);
      cursor: pointer;
      text-decoration: underline;
    }

    .alert-custom {
      background-color: var(--glass);
      border: 1px solid var(--accent);
      color: var(--accent-light);
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 16px;
      font-weight: 600;
    }
  </style>
</head>
<body>
  <div class="custom-card text-center">
    <i class="bi bi-person-circle fs-1 mb-2" style="color: var(--accent-light);"></i>
    <h2 class="h4 mb-2" id="formTitle">Welcome Back!</h2>
    <p class="text-muted-custom mb-4" id="formSubtitle">Sign in to continue to your dashboard.</p>

    <!-- Response message -->
    <div id="responseMessage"></div>

    <!-- Login Form -->
    <form id="loginForm">
      <div class="mb-3 text-start">
        <label for="loginUsername" class="form-label text-muted-custom">Username</label>
        <input type="text" class="form-control" id="loginUsername" required />
      </div>
      <div class="mb-3 text-start">
        <label for="loginPassword" class="form-label text-muted-custom">Password</label>
        <input type="password" class="form-control" id="loginPassword" required />
      </div>
      <button type="submit" class="btn btn-accent w-100 mb-3">
        <i class="bi bi-box-arrow-in-right me-2"></i> Login
      </button>
      <p class="text-muted-custom">
        Don't have an account? <span class="toggle-link" id="showRegister">Register here</span>
      </p>
    </form>

    <!-- Register Form -->
    <form id="registerForm" style="display: none;">
      <div class="mb-3 text-start">
        <label for="registerUsername" class="form-label text-muted-custom">Username</label>
        <input type="text" class="form-control" id="registerUsername" required />
      </div>
      <div class="mb-3 text-start">
        <label for="registerPassword" class="form-label text-muted-custom">Password</label>
        <input type="password" class="form-control" id="registerPassword" required />
      </div>
      <div class="mb-3 text-start">
        <label for="confirmPassword" class="form-label text-muted-custom">Confirm Password</label>
        <input type="password" class="form-control" id="confirmPassword" required />
      </div>
      <button type="submit" class="btn btn-accent w-100 mb-3">
        <i class="bi bi-person-plus-fill me-2"></i> Register
      </button>
      <p class="text-muted-custom">
        Already have an account? <span class="toggle-link" id="showLogin">Login here</span>
      </p>
    </form>
  </div>

  <script>
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const responseMessage = document.getElementById('responseMessage');
    const formTitle = document.getElementById('formTitle');
    const formSubtitle = document.getElementById('formSubtitle');

    document.getElementById('showRegister').addEventListener('click', () => {
      loginForm.style.display = 'none';
      registerForm.style.display = 'block';
      responseMessage.innerHTML = '';
      formTitle.textContent = 'Join the Team';
      formSubtitle.textContent = 'Create your new Full-Stack profile.';
    });

    document.getElementById('showLogin').addEventListener('click', () => {
      registerForm.style.display = 'none';
      loginForm.style.display = 'block';
      responseMessage.innerHTML = '';
      formTitle.textContent = 'Welcome Back!';
      formSubtitle.textContent = 'Sign in to continue to your dashboard.';
    });

    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const username = document.getElementById('loginUsername').value;
      const password = document.getElementById('loginPassword').value;

      const res = await fetch('api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'login', username, password })
      });
      const data = await res.json();
      responseMessage.innerHTML = `<div class="alert-custom">${data.message}</div>`;
      if (data.success) window.location.href = 'edit_resume.php';
    });

    registerForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const username = document.getElementById('registerUsername').value;
      const password = document.getElementById('registerPassword').value;
      const confirmPassword = document.getElementById('confirmPassword').value;

      if(password !== confirmPassword) {
        responseMessage.innerHTML = `<div class="alert-custom">Passwords do not match.</div>`;
        return;
      }

      const res = await fetch('api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'register', username, password })
      });
      const data = await res.json();
      responseMessage.innerHTML = `<div class="alert-custom">${data.message}</div>`;
      if (data.success) {
        registerForm.reset();
        registerForm.style.display = 'none';
        loginForm.style.display = 'block';
        formTitle.textContent = 'Welcome Back!';
        formSubtitle.textContent = 'Sign in to continue to your dashboard.';
      }
    });
  </script>
</body>
</html>
