<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Settings | Teztecch Naukri</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  
  <style>
    :root {
      --primary: #19c6b7;
      --accent: #ffcc00;
      --ink: #0b2239;
      --muted: #5b6b7a;
      --bg: #f7fbfc;
      --card: #ffffff;
      --border: #e0e0e0;
      --danger: #dc3545;
    }

    body {
      background-color: var(--bg);
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      color: var(--ink);
    }
    
    .main-wrapper {
      max-width: 900px;
      margin: 0 auto;
      padding: 0 20px 50px;
    }

    .sub-nav {
      position: sticky;
      top: 0;
      z-index: 99;
      background-color: var(--bg);
      border-bottom: 1px solid var(--border);
      display: flex;
      justify-content: center;
      padding: 15px 0;
      margin-bottom: 40px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }

    .sub-nav a {
      color: var(--muted);
      text-decoration: none;
      font-weight: 600;
      padding: 10px 20px;
      border-radius: 50px;
      transition: all 0.2s ease;
    }

    .sub-nav a:hover, .sub-nav a.active {
      background-color: var(--primary);
      color: var(--card);
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
      margin-bottom: 30px;
    }
    
    .card-header {
      background-color: transparent;
      border-bottom: 2px solid var(--primary);
      padding: 20px 25px;
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--primary);
    }
    
    .card-body {
        padding: 25px;
    }

    .setting-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 0;
      border-bottom: 1px solid var(--border);
    }
    
    .setting-item:last-child {
        border-bottom: none;
    }
    
    .setting-label {
      flex: 1;
    }
    
    .setting-label strong {
        display: block;
        font-size: 1.1rem;
    }
    
    .setting-label small {
        color: var(--muted);
        font-size: 0.9rem;
    }
    
    .btn-action {
      background-color: var(--primary);
      color: var(--card);
      border: none;
      padding: 10px 25px;
      border-radius: 50px;
      font-weight: 600;
      transition: transform 0.2s ease;
    }
    
    .btn-action:hover {
        transform: translateY(-2px);
        background-color: #16ad9e;
    }

    .form-control {
        border-radius: 8px;
        border: 1px solid var(--border);
        padding: 10px 15px;
        transition: border-color 0.2s ease;
    }
    
    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.25rem rgba(25, 198, 183, 0.25);
    }
    
    .form-switch .form-check-input {
      width: 3.5em;
      height: 2em;
      cursor: pointer;
      background-color: var(--muted);
      border-color: var(--muted);
    }
    
    .form-switch .form-check-input:checked {
      background-color: var(--primary);
      border-color: var(--primary);
    }
    
    .form-switch .form-check-input:focus {
        box-shadow: 0 0 0 0.25rem rgba(25, 198, 183, 0.25);
    }
    
    .text-danger-zone {
        color: var(--danger);
        font-weight: 600;
    }
    
    .btn-danger-action {
        background-color: var(--danger);
        color: var(--card);
        border-radius: 50px;
        padding: 10px 25px;
        font-weight: 600;
        border: none;
        transition: transform 0.2s ease;
    }
    
    .btn-danger-action:hover {
        transform: translateY(-2px);
        background-color: #c82333;
    }
  </style>
</head>
<body>

  <div class="sub-nav">
      <a href="#profile-section" class="active">Profile</a>
      <a href="#security-section">Security</a>
      <a href="#notifications-section">Notifications</a>
      <a href="#danger-zone-section">Danger Zone</a>
  </div>

  <div class="main-wrapper">
    <div class="card" id="profile-section" data-aos="fade-up">
      <div class="card-header">
        <i class="fa-solid fa-user-circle me-2"></i>Profile
      </div>
      <div class="card-body">
        <div class="setting-item">
          <div class="setting-label">
            <strong>Full Name</strong>
            <small>Your name as it appears on your profile.</small>
          </div>
          <div><a href="#" class="btn-action">Edit</a></div>
        </div>
        <div class="setting-item">
          <div class="setting-label">
            <strong>Email Address</strong>
            <small>Used for notifications and account recovery.</small>
          </div>
          <div><a href="#" class="btn-action">Change</a></div>
        </div>
        <div class="setting-item">
          <div class="setting-label">
            <strong>Phone Number</strong>
            <small>Used for account verification and updates.</small>
          </div>
          <div><a href="#" class="btn-action">Change</a></div>
        </div>
      </div>
    </div>
    
    <div class="card" id="security-section" data-aos="fade-up">
      <div class="card-header">
        <i class="fa-solid fa-lock me-2"></i>Security
      </div>
      <div class="card-body">
        <div class="setting-item">
          <div class="setting-label">
            <strong>Password</strong>
            <small>Keep your account secure by changing your password regularly.</small>
          </div>
          <div><a href="#" class="btn-action">Change</a></div>
        </div>
        <div class="setting-item">
          <div class="setting-label">
            <strong>Two-Factor Authentication (2FA)</strong>
            <small>Add an extra layer of security to your account.</small>
          </div>
          <div><a href="#" class="btn-action">Enable</a></div>
        </div>
      </div>
    </div>
    
    <div class="card" id="notifications-section" data-aos="fade-up">
      <div class="card-header">
        <i class="fa-solid fa-bell me-2"></i>Notifications
      </div>
      <div class="card-body">
        <div class="setting-item">
          <div class="setting-label">
            <strong>Email Notifications</strong>
            <small>Receive important alerts and updates via email.</small>
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="emailSwitch" checked>
          </div>
        </div>
        <div class="setting-item">
          <div class="setting-label">
            <strong>Push Notifications</strong>
            <small>Get instant alerts on your mobile device.</small>
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="pushSwitch">
          </div>
        </div>
        <div class="setting-item">
          <div class="setting-label">
            <strong>SMS Notifications</strong>
            <small>Receive job alerts and messages via text.</small>
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="smsSwitch" checked>
          </div>
        </div>
      </div>
    </div>
    
    <div class="card bg-light border-danger mb-5" id="danger-zone-section" data-aos="fade-up">
      <div class="card-header text-danger-zone">
        <i class="fa-solid fa-triangle-exclamation me-2"></i>Danger Zone
      </div>
      <div class="card-body">
        <div class="setting-item border-0">
          <div class="setting-label">
            <strong>Delete Account</strong>
            <small class="text-danger-zone">Permanently delete your account and all associated data.</small>
          </div>
          <div><a href="#" class="btn-danger-action">Delete Account</a></div>
        </div>
      </div>
    </div>
    
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 800,
      once: true
    });
    
    const navLinks = document.querySelectorAll('.sub-nav a');
    const sections = document.querySelectorAll('.card');

    function setActiveLink() {
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            if (pageYOffset >= sectionTop - 100) {
                current = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href').substring(1) === current) {
                link.classList.add('active');
            }
        });
    }

    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            window.scrollTo({
                top: targetElement.offsetTop - 80,
                behavior: 'smooth'
            });
        });
    });

    window.addEventListener('scroll', setActiveLink);
    document.addEventListener('DOMContentLoaded', setActiveLink);
  </script>
</body>
</html>
