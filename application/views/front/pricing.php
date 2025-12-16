<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pricing | Teztecch Naukri</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />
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

    .pricing-header {
      background: linear-gradient(135deg, #1abc9c, #17a2b8);
      color: white;
      padding: 80px 20px;
      text-align: center;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .pricing-header h1 {
      font-size: 3rem;
      font-weight: 700;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
    }

    .pricing-header p {
      font-size: 1.2rem;
      font-weight: 300;
      margin-top: 10px;
    }

    .pricing-container {
      max-width: 1200px;
      margin: -60px auto 50px;
      padding: 0 15px;
      position: relative;
    }

    .pricing-cards-wrapper {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      margin-top: 40px;
    }

    .pricing-card {
      background-color: var(--card-bg);
      border-radius: 12px;
      box-shadow: 0 8px 25px var(--shadow);
      padding: 30px;
      width: 100%;
      max-width: 350px;
      display: flex;
      flex-direction: column;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .pricing-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }

    .pricing-card.highlight {
      border: 3px solid var(--primary);
      transform: scale(1.05);
      z-index: 10;
    }

    .pricing-card h3 {
      font-size: 1.8rem;
      font-weight: 600;
      color: var(--primary);
      margin-bottom: 10px;
    }

    .pricing-card .price {
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 20px;
      color: var(--ink);
    }
    
    .pricing-card .price span {
      font-size: 1rem;
      font-weight: 400;
      color: var(--muted);
    }
    
    .pricing-card .price-tag {
        font-size: 1.2rem;
        font-weight: 500;
        margin-bottom: 20px;
        color: var(--ink);
    }

    .pricing-card ul {
      list-style: none;
      padding: 0;
      text-align: left;
      margin-bottom: 30px;
      flex-grow: 1;
    }

    .pricing-card li {
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      color: var(--muted);
    }
    
    .pricing-card li i {
        color: var(--primary);
        margin-right: 10px;
    }
    
    .pricing-card .btn {
      margin-top: auto;
      background-color: var(--primary);
      color: white;
      font-weight: 600;
      border-radius: 50px;
      padding: 12px 30px;
      transition: background-color 0.3s ease;
    }
    
    .pricing-card.highlight .btn {
      background-color: var(--accent);
      color: var(--ink);
    }
    
    .pricing-card.highlight .btn:hover {
      background-color: #fddb3a;
    }
    
    .pricing-card .btn:hover {
        background-color: #148f9e;
    }
    
    .section-title {
        text-align: center;
        margin-top: 60px;
        margin-bottom: 30px;
        font-size: 2.2rem;
        font-weight: 600;
        color: var(--primary);
    }
    
    .section-subtitle {
        text-align: center;
        color: var(--muted);
        font-size: 1.1rem;
        margin-bottom: 20px;
    }
    
    @media (max-width: 768px) {
        .pricing-cards-wrapper {
            flex-direction: column;
            align-items: center;
        }
        .pricing-card {
            max-width: 90%;
        }
    }
    
  </style>
</head>
<body>

  <div class="pricing-header" data-aos="fade-down">
    <h1>Transparent Pricing, Real Results</h1>
    <p>Find the perfect plan for your career or hiring needs.</p>
  </div>
  
  <div class="pricing-container">
    
    <!-- Job Seeker Section -->
    <h2 class="section-title" data-aos="fade-up">For Job Seekers</h2>
    <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">
      Your dream job is just a click away. Get started for free, forever.
    </p>

    <div class="pricing-cards-wrapper" data-aos="fade-up" data-aos-delay="200">
      <div class="pricing-card">
        <h3>Job Seeker</h3>
        <div class="price">₹0<span>/month</span></div>
        <p class="price-tag">Perfect for finding your next great opportunity.</p>
        <ul>
          <li><i class="fa-solid fa-check"></i>Create a professional profile</li>
          <li><i class="fa-solid fa-check"></i>Upload your resume</li>
          <li><i class="fa-solid fa-check"></i>AI-driven job matching</li>
          <li><i class="fa-solid fa-check"></i>Apply for unlimited jobs</li>
          <li><i class="fa-solid fa-check"></i>Access to verified listings</li>
          <li><i class="fa-solid fa-check"></i>Real-time application tracking</li>
        </ul>
        <a href="#" class="btn">Start Your Free Plan</a>
      </div>
    </div>

    <!-- Employer Section -->
    <h2 class="section-title" data-aos="fade-up">For Employers</h2>
    <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">
      Hire the best talent with our flexible and powerful plans.
    </p>

    <div class="pricing-cards-wrapper">
      <!-- Basic Plan -->
      <div class="pricing-card" data-aos="fade-up" data-aos-delay="200">
        <h3>Basic</h3>
        <div class="price">₹1,999<span>/month</span></div>
        <p class="price-tag">Ideal for single job postings and quick hires.</p>
        <ul>
          <li><i class="fa-solid fa-check"></i>1 Active Job Posting</li>
          <li><i class="fa-solid fa-check"></i>Basic Candidate Screening</li>
          <li><i class="fa-solid fa-check"></i>Access to AI-Matched Candidates</li>
          <li><i class="fa-solid fa-check"></i>Standard Email Support</li>
          <li><i class="fa-solid fa-xmark" style="color:var(--muted)"></i>Resume Database Access</li>
          <li><i class="fa-solid fa-xmark" style="color:var(--muted)"></i>Dedicated Account Manager</li>
        </ul>
        <a href="#" class="btn">Choose Basic</a>
      </div>
      
      <!-- Standard Plan (Highlighted) -->
      <div class="pricing-card highlight" data-aos="fade-up" data-aos-delay="300">
        <h3>Standard</h3>
        <div class="price">₹4,999<span>/month</span></div>
        <p class="price-tag">Our most popular plan for growing companies.</p>
        <ul>
          <li><i class="fa-solid fa-check"></i>5 Active Job Postings</li>
          <li><i class="fa-solid fa-check"></i>Advanced Candidate Filtering</li>
          <li><i class="fa-solid fa-check"></i>Full AI-Driven Insights</li>
          <li><i class="fa-solid fa-check"></i>Resume Database Access</li>
          <li><i class="fa-solid fa-check"></i>Priority Email Support</li>
          <li><i class="fa-solid fa-xmark" style="color:var(--muted)"></i>Dedicated Account Manager</li>
        </ul>
        <a href="#" class="btn">Choose Standard</a>
      </div>
      
      <!-- Premium Plan -->
      <div class="pricing-card" data-aos="fade-up" data-aos-delay="400">
        <h3>Premium</h3>
        <div class="price">₹9,999<span>/month</span></div>
        <p class="price-tag">For high-volume hiring and strategic recruitment.</p>
        <ul>
          <li><i class="fa-solid fa-check"></i>Unlimited Job Postings</li>
          <li><i class="fa-solid fa-check"></i>Full Candidate Management Suite</li>
          <li><i class="fa-solid fa-check"></i>Exclusive AI Features</li>
          <li><i class="fa-solid fa-check"></i>Unlimited Resume Database Access</li>
          <li><i class="fa-solid fa-check"></i>Premium Phone & Chat Support</li>
          <li><i class="fa-solid fa-check"></i>Dedicated Account Manager</li>
        </ul>
        <a href="#" class="btn">Choose Premium</a>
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
