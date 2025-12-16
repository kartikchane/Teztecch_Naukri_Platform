<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Professional Profile | Teztecch Naukri</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  
  <style>
    :root {
      --primary: #17a2b8; /* A professional cyan/teal */
      --accent: #f8b400;  /* A warm yellow for contrast */
      --ink: #212529;    /* Dark gray for text */
      --muted: #6c757d;  /* Muted gray for secondary text */
      --bg: #f8f9fa;      /* Light gray background */
      --card: #ffffff;    /* White card background */
      --border: #dee2e6;  /* Light border color */
      --shadow: rgba(0, 0, 0, 0.08);
    }

    body {
      background-color: var(--bg);
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      color: var(--ink);
    }
    
    .profile-header {
      background: linear-gradient(135deg, #1abc9c, #17a2b8);
      color: white;
      text-align: center;
      padding: 80px 20px 120px;
      position: relative;
    }

    .profile-header .container {
      position: relative;
      z-index: 10;
    }

    .profile-picture-container {
      width: 180px;
      height: 180px;
      border-radius: 50%;
      background-color: white;
      padding: 6px;
      margin: 0 auto;
      box-shadow: 0 0 0 8px rgba(255, 255, 255, 0.2);
      position: absolute;
      bottom: -90px;
      left: 50%;
      transform: translateX(-50%);
    }

    .profile-picture {
      width: 100%;
      height: 100%;
      border-radius: 50%;
      object-fit: cover;
    }

    .profile-name {
      font-size: 2.8rem;
      font-weight: 700;
      margin-top: 25px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }

    .profile-headline {
      font-size: 1.3rem;
      color: #e0f4f2;
    }

    .main-wrapper {
      max-width: 960px;
      margin: 110px auto 50px;
      padding: 0 15px;
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 8px 25px var(--shadow);
      margin-bottom: 30px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }

    .card-header {
      background-color: var(--card);
      border-bottom: 2px solid var(--primary);
      padding: 20px 25px;
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--primary);
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
    }
    
    .card-body {
      padding: 25px;
    }

    .section-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 0;
      border-bottom: 1px solid var(--border);
    }
    
    .section-item:last-child {
      border-bottom: none;
    }
    
    .section-label {
      flex: 1;
      font-size: 1.1rem;
    }
    
    .section-label strong {
      display: block;
      font-weight: 600;
      margin-bottom: 3px;
    }
    
    .section-label small {
      color: var(--muted);
      font-size: 0.9rem;
    }
    
    .btn-action {
      background-color: var(--primary);
      color: var(--card);
      border: none;
      padding: 10px 25px;
      border-radius: 8px; 
      font-weight: 600;
      transition: transform 0.2s ease, background-color 0.2s ease;
      text-decoration: none;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .btn-action:hover {
      transform: translateY(-2px);
      background-color: #16ad9e;
      color: white;
    }

    .progress-bar-container {
      width: 100%;
      background-color: #e9ecef;
      border-radius: 50px;
      margin-top: 10px;
      overflow: hidden;
    }

    .progress-bar {
      height: 10px;
      background-color: var(--primary);
      width: 0;
      transition: width 0.4s ease-in-out;
    }

    .badge-primary {
      background-color: var(--primary) !important;
      font-size: 0.9rem;
      padding: 8px 12px;
      border-radius: 50px;
      color: white;
    }

    .modal-content {
      border-radius: 12px;
      border: none;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    .modal-header {
      border-bottom: 2px solid var(--primary);
      background-color: #f7fbfc;
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
    }
    
  </style>
</head>
<body>

  <div class="profile-header" data-aos="fade-down">
    <div class="container">
      <h1 class="profile-name">John Doe</h1>
      <p class="profile-headline">Full Stack Developer | AI Enthusiast</p>
    </div>
    <div class="profile-picture-container" data-aos="zoom-in" data-aos-delay="200">
      <img src="https://placehold.co/180x180/17a2b8/ffffff?text=JD" alt="Profile Picture" class="profile-picture" />
    </div>
  </div>

  <div class="main-wrapper">

    <div class="card" id="about-me-section" data-aos="fade-up">
      <div class="card-header">
        <i class="fa-solid fa-address-card me-2"></i>About Me
      </div>
      <div class="card-body">
        <div class="section-item">
          <div class="section-label">
            <p id="about-text">I am a passionate developer with 5+ years of experience in building scalable web applications. My expertise lies in front-end frameworks like React and Angular, and I'm skilled in backend technologies such as Node.js and Python. I love solving complex problems and learning new technologies to stay ahead in the industry.</p>
          </div>
          <div><a href="#" class="btn-action edit-btn" data-bs-toggle="modal" data-bs-target="#editModal" data-section="about">Edit</a></div>
        </div>
      </div>
    </div>

    <div class="card" id="experience-section" data-aos="fade-up">
      <div class="card-header">
        <i class="fa-solid fa-briefcase me-2"></i>Work Experience
      </div>
      <div class="card-body">
        <div class="section-item">
          <div class="section-label">
            <strong>Senior Software Engineer</strong>
            <small>Teztecch Solutions | Jan 2022 - Present</small>
            <p class="mt-2 text-muted" style="font-size: 0.95rem;">Led the development of a client-facing dashboard, resulting in a 20% increase in user engagement. Managed a team of 3 junior developers.</p>
          </div>
        </div>
        <div class="section-item">
          <div class="section-label">
            <strong>Software Developer</strong>
            <small>Tech Innovators Inc. | June 2019 - Dec 2021</small>
            <p class="mt-2 text-muted" style="font-size: 0.95rem;">Developed and maintained key features for a B2B SaaS platform. Collaborated with product managers to define requirements and deliver solutions.</p>
          </div>
        </div>
        <div class="mt-3 text-end"><a href="#" class="btn-action edit-btn" data-bs-toggle="modal" data-bs-target="#editModal" data-section="experience">Add/Edit</a></div>
      </div>
    </div>

    <div class="card" id="education-section" data-aos="fade-up">
      <div class="card-header">
        <i class="fa-solid fa-graduation-cap me-2"></i>Education
      </div>
      <div class="card-body">
        <div class="section-item">
          <div class="section-label">
            <strong>M.Tech in Computer Science</strong>
            <small>Indian Institute of Technology (IIT) Delhi | 2017 - 2019</small>
          </div>
        </div>
        <div class="mt-3 text-end"><a href="#" class="btn-action edit-btn" data-bs-toggle="modal" data-bs-target="#editModal" data-section="education">Add/Edit</a></div>
      </div>
    </div>

    <div class="card" id="skills-section" data-aos="fade-up">
      <div class="card-header">
        <i class="fa-solid fa-code me-2"></i>Skills
      </div>
      <div class="card-body">
        <div class="d-flex flex-wrap gap-2">
          <span class="badge badge-primary">JavaScript</span>
          <span class="badge badge-primary">React</span>
          <span class="badge badge-primary">Angular</span>
          <span class="badge badge-primary">Python</span>
          <span class="badge badge-primary">Node.js</span>
          <span class="badge badge-primary">SQL</span>
          <span class="badge badge-primary">Git</span>
          <span class="badge badge-primary">Docker</span>
          <span class="badge badge-primary">AWS</span>
        </div>
        <div class="mt-3 text-end"><a href="#" class="btn-action edit-btn" data-bs-toggle="modal" data-bs-target="#editModal" data-section="skills">Edit Skills</a></div>
      </div>
    </div>

    <div class="card" id="contact-info-section" data-aos="fade-up">
      <div class="card-header">
        <i class="fa-solid fa-id-card-clip me-2"></i>Contact Information
      </div>
      <div class="card-body">
        <div class="section-item">
          <div class="section-label">
            <strong>Email Address</strong>
            <small id="email-text">johndoe@example.com</small>
          </div>
          <div><a href="#" class="btn-action edit-btn" data-bs-toggle="modal" data-bs-target="#editModal" data-section="email">Change</a></div>
        </div>
        <div class="section-item">
          <div class="section-label">
            <strong>Phone Number</strong>
            <small id="phone-text">+91 98765 43210</small>
          </div>
          <div><a href="#" class="btn-action edit-btn" data-bs-toggle="modal" data-bs-target="#editModal" data-section="phone">Change</a></div>
        </div>
        <div class="section-item">
          <div class="section-label">
            <strong>Location</strong>
            <small id="location-text">Bangalore, India</small>
          </div>
          <div><a href="#" class="btn-action edit-btn" data-bs-toggle="modal" data-bs-target="#editModal" data-section="location">Edit</a></div>
        </div>
      </div>
    </div>
    
  </div>

  <!-- Edit Modal -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Section</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>This is a placeholder for a form to edit the selected section. You would replace this with relevant input fields for the section being edited.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save Changes</button>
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

    // Handle resume upload progress
    document.getElementById('upload-btn').addEventListener('click', function(e) {
      e.preventDefault();
      document.getElementById('resume-upload').click();
    });

    document.getElementById('resume-upload').addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        const progressBar = document.getElementById('upload-progress');
        const filenameText = document.getElementById('resume-filename');

        // Reset progress bar
        progressBar.style.width = '0%';
        filenameText.textContent = `Uploading ${file.name}...`;

        // Simulate upload progress
        let progress = 0;
        const interval = setInterval(() => {
          progress += 10;
          if (progress <= 100) {
            progressBar.style.width = `${progress}%`;
          } else {
            clearInterval(interval);
            setTimeout(() => {
              progressBar.style.width = '0%';
              filenameText.textContent = file.name;
              // Using Bootstrap's modal for professional feedback
              const toast = new bootstrap.Toast(document.getElementById('upload-toast'));
              document.getElementById('toast-body').innerText = `Resume "${file.name}" uploaded successfully!`;
              toast.show();
            }, 500);
          }
        }, 100);
      }
    });
  </script>
  
  <!-- Upload Toast -->
  <div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="upload-toast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="toast-header">
        <strong class="me-auto">Notification</strong>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
      <div class="toast-body" id="toast-body">
        <!-- Message will be inserted here -->
      </div>
    </div>
  </div>

</body>
</html>
