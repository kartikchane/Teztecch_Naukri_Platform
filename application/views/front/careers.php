<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Careers | Teztecch Naukri</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.cs" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  <link rel="icon" type="image/png" href="https://teztecch.com/assets/img/tez-logo.png" />
  
  <style>
    :root {
      --primary: #17a2b8; /* Professional Teal */
      --accent: #ffcc00;  /* Warm Yellow */
      --ink: #212529;    /* Dark Gray for text */
      --muted: #6c757d;  /* Muted Gray */
      --bg: #f7fbfc;      /* Soft Light Blue Background */
      --card-bg: #ffffff;
      --shadow: rgba(0, 0, 0, 0.08);
    }
    
    body {
      background-color: var(--bg);
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      color: var(--ink);
    }

    .careers-header {
      background: linear-gradient(135deg, #1abc9c, #17a2b8);
      color: white;
      padding: 80px 20px;
      text-align: center;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .careers-header h1 {
      font-size: 3rem;
      font-weight: 700;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
    }

    .careers-header p {
      font-size: 1.2rem;
      font-weight: 300;
      margin-top: 10px;
    }

    .careers-container {
      max-width: 1200px;
      margin: -60px auto 50px;
      padding: 0 15px;
      position: relative;
    }

    .section-title {
      text-align: center;
      margin-top: 60px;
      margin-bottom: 20px;
      font-size: 2.2rem;
      font-weight: 600;
      color: var(--primary);
    }

    .section-subtitle {
      text-align: center;
      color: var(--muted);
      font-size: 1.1rem;
      margin-bottom: 40px;
    }

    .culture-card {
      background-color: var(--card-bg);
      border-radius: 12px;
      box-shadow: 0 4px 15px var(--shadow);
      padding: 25px;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .culture-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .culture-card i {
      font-size: 2.5rem;
      color: var(--primary);
      margin-bottom: 15px;
    }

    .culture-card h4 {
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--ink);
    }

    .job-listing {
      background-color: var(--card-bg);
      border-radius: 12px;
      box-shadow: 0 4px 15px var(--shadow);
      padding: 25px;
      margin-bottom: 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      align-items: flex-start;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .job-listing:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .job-listing h4 {
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--primary);
      margin-bottom: 5px;
    }

    .job-listing .details {
      color: var(--muted);
      font-size: 0.9rem;
      margin-bottom: 15px;
    }

    .job-listing .btn {
      background-color: var(--primary);
      color: white;
      font-weight: 600;
      border-radius: 50px;
      padding: 10px 25px;
      margin-top: auto;
      transition: background-color 0.3s ease;
    }

    .job-listing .btn:hover {
      background-color: #148f9e;
    }
  </style>
</head>
<body>

  <div class="careers-header" data-aos="fade-down">
    <h1>Join Our Mission. Shape the Future of Work.</h1>
    <p>We’re a team of innovators, creators, and problem-solvers. We're hiring.</p>
  </div>
  
  <div class="careers-container">
    
    <!-- Our Culture Section -->
    <h2 class="section-title" data-aos="fade-up">Our Culture & Benefits</h2>
    <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">
      We believe in building a workplace where you can thrive.
    </p>

    <div class="row g-4 mb-5">
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="culture-card">
          <i class="fa-solid fa-seedling"></i>
          <h4>Growth Opportunities</h4>
          <p class="text-muted">We invest in your professional development with continuous learning.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="culture-card">
          <i class="fa-solid fa-lightbulb"></i>
          <h4>Innovation-Driven</h4>
          <p class="text-muted">Bring your ideas to life and help us build the next big thing.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
        <div class="culture-card">
          <i class="fa-solid fa-users"></i>
          <h4>Collaborative Team</h4>
          <p class="text-muted">Work with a supportive team that is dedicated to collective success.</p>
        </div>
      </div>
    </div>

    <!-- Current Openings Section -->
    <h2 class="section-title" data-aos="fade-up">Current Openings</h2>
    <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">
      We're looking for passionate individuals to join our team. Find your fit below.
    </p>

    <div class="row g-4">
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="job-listing">
          <div>
            <h4>Senior Full Stack Engineer</h4>
            <div class="details">
              <i class="fa-solid fa-location-dot"></i> Nagpur, India &nbsp;&nbsp;|&nbsp;&nbsp; <i class="fa-solid fa-clock"></i> Full-time
            </div>
            <p class="text-muted">Develop and maintain our core platform. Experience with PHP, Node.js, and React is a plus.</p>
          </div>
          <a href="<?php echo base_url('site_controller/apply_job/11'); ?>" class="btn mt-3">Apply Now</a>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="job-listing">
          <div>
            <h4>AI/ML Scientist</h4>
            <div class="details">
              <i class="fa-solid fa-location-dot"></i> Nagpur, India &nbsp;&nbsp;|&nbsp;&nbsp; <i class="fa-solid fa-clock"></i> Full-time
            </div>
            <p class="text-muted">Lead research and development of our AI-powered job matching algorithms.</p>
          </div>
          <a href="<?php echo base_url('site_controller/apply_job/3'); ?>" class="btn mt-3">Apply Now</a>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
        <div class="job-listing">
          <div>
            <h4>Product Manager</h4>
            <div class="details">
              <i class="fa-solid fa-location-dot"></i> Nagpur, India &nbsp;&nbsp;|&nbsp;&nbsp; <i class="fa-solid fa-clock"></i> Full-time
            </div>
            <p class="text-muted">Define the product roadmap and drive the development of new features.</p>
          </div>
          <a href="<?php echo base_url('site_controller/apply_job/41'); ?>" class="btn mt-3">Apply Now</a>
        </div>
      </div>
      
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
        <div class="job-listing">
          <div>
            <h4>Marketing Specialist</h4>
            <div class="details">
              <i class="fa-solid fa-location-dot"></i> Nagpur, India &nbsp;&nbsp;|&nbsp;&nbsp; <i class="fa-solid fa-clock"></i> Full-time
            </div>
            <p class="text-muted">Execute and optimize our digital marketing campaigns to attract new users.</p>
          </div>
          <a href="<?php echo base_url('site_controller/apply_job/44'); ?>" class="btn mt-3">Apply Now</a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 800,
      once: true
    });
  </script>

</body>
</html>
