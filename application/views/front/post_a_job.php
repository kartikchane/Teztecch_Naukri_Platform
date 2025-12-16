<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Indeed Hiring Page Replica</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Helvetica Neue", Arial, sans-serif;
    }
    body {
      background: #fff;
      color: #333;
      line-height: 1.6;
    }

    /* Hero Section */
    .hero {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: #002f6c;
      color: white;
      padding: 3rem;
      flex-wrap: wrap;
    }
    .hero-text {
      max-width: 500px;
    }
    .hero-text h1 {
      font-size: 2.5rem;
      margin-bottom: 1rem;
    }
    .hero-text p {
      margin-bottom: 1.5rem;
    }
    .btn {
      background: #f9a825;
      color: #002f6c;
      border: none;
      padding: 0.75rem 1.5rem;
      font-size: 1rem;
      font-weight: bold;
      cursor: pointer;
      border-radius: 5px;
    }
    .hero img {
      max-width: 300px;
      border-radius: 10px;
    }

    /* Features */
    .features {
      text-align: center;
      padding: 3rem 1rem;
    }
    .features h2 {
      font-size: 2rem;
      margin-bottom: 2rem;
    }
    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit,minmax(200px,1fr));
      gap: 2rem;
    }
    .feature {
      padding: 1rem;
    }
    .feature h3 {
      margin-bottom: 0.5rem;
      color: #002f6c;
    }

    /* Dashboard Features */
    .dashboard {
      padding: 3rem 1rem;
    }
    .dashboard h2 {
      font-size: 2rem;
      margin-bottom: 2rem;
    }
    .dashboard-content {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      align-items: flex-start;
    }
    .accordion {
      flex: 1;
      min-width: 250px;
    }
    .accordion div {
      margin-bottom: 1rem;
    }
    .accordion h3 {
      font-size: 1.1rem;
      cursor: pointer;
      background: #f4f4f4;
      padding: 0.75rem;
      border-radius: 5px;
    }
    .accordion p {
      padding: 0.75rem;
      display: none;
    }
    .accordion.active p {
      display: block;
    }
    .card {
      flex: 1;
      min-width: 250px;
      background: #8b4513;
      padding: 2rem;
      border-radius: 10px;
      color: #fff;
    }
    .card .inner {
      background: #fff;
      color: #333;
      padding: 1rem;
      border-radius: 5px;
    }

    /* Testimonial */
    .testimonial {
      text-align: center;
      padding: 3rem 1rem;
    }
    .testimonial blockquote {
      font-style: italic;
      margin: 1rem auto;
      max-width: 600px;
    }
    .testimonial cite {
      display: block;
      margin-top: 1rem;
      font-weight: bold;
    }

    /* CTA */
    .cta {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 3rem 1rem;
      flex-wrap: wrap;
      gap: 2rem;
    }
    .cta img {
      max-width: 300px;
      border-radius: 10px;
    }
    .cta-box {
      background: #002f6c;
      color: white;
      padding: 2rem;
      border-radius: 10px;
    }
    .cta-box h2 {
      margin-bottom: 1rem;
    }
  </style>
</head>
<body>
  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-text">
      <h1>Let’s hire your next great candidate. <em>Fast.</em></h1>
      <p>No matter the skills, experience or qualifications you’re looking for, you’ll find the right people here.</p>
      <button class="btn">Post a job</button>
    </div>
    <img src="uploads\post_a_job\Hero.png" alt="Smiling Man"/>
  </section>

  <!-- Features -->
  <section class="features">
    <h2>Manage your hiring from start to finish</h2>
    <div class="feature-grid">
      <div class="feature">
        <h3>Post a job</h3>
        <p>Get started with a job post. Indeed has millions of users monthly.</p>
      </div>
      <div class="feature">
        <h3>Find quality applicants</h3>
        <p>Customise your post with screening tools to help narrow down potential candidates.</p>
      </div>
      <div class="feature">
        <h3>Make connections</h3>
        <p>Track, message, invite, and interview directly on Indeed.</p>
      </div>
      <div class="feature">
        <h3>Hire confidently</h3>
        <p>You’re not alone in your hiring journey. We have helpful resources for every step.</p>
      </div>
    </div>
  </section>

  <!-- Dashboard -->
  <section class="dashboard">
    <h2>Your dashboard features</h2>
    <div class="dashboard-content">
      <div class="accordion">
        <div>
          <h3 onclick="toggleAccordion(this)">Manage your jobs</h3>
          <p>Your dashboard helps you keep up with your hiring priorities.</p>
        </div>
        <div>
          <h3 onclick="toggleAccordion(this)">Choose who moves forward</h3>
          <p>Update job statuses and filter applications easily.</p>
        </div>
        <div>
          <h3 onclick="toggleAccordion(this)">Interview anywhere</h3>
          <p>Track, message, and interview directly in the app.</p>
        </div>
      </div>
      <div class="card">
        <div class="inner">
          <strong>Requirements</strong>
          <p>Skill: Word, Excel, PowerPoint</p>
          <p>Location: 20 kms</p>
          <p>Background check</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonial -->
  <section class="testimonial">
    <blockquote>
      “Indeed has helped us discover good talent. With Indeed’s CV product, we have successfully hired candidates at a 40% success rate.”
    </blockquote>
    <cite>- Talent Acquisition Head</cite>
  </section>

  <!-- CTA -->
  <section class="cta">
    <div class="cta-box">
      <h2>Ready to find your next hired candidate?</h2>
      <button class="btn">Post a job</button>
    </div>
  </section>

  <script>
    function toggleAccordion(el) {
      const parent = el.parentElement;
      parent.classList.toggle("active");
    }
  </script>
</body>
</html>
