<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Help & Support | [YourPlatformName]</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

  <style>
    :root {
      --primary: #19c6b7;
      --accent: #ffcc00;
      --ink: #0b2239;
      --muted: #5b6b7a;
      --bg: #f7fbfc;
      --card: #ffffff;
    }

    body {
      background-color: var(--bg);
      font-family: 'Segoe UI', sans-serif;
      color: var(--ink);
    }

    .header {
      background: linear-gradient(to right, #0b2239, #1a3655);
      padding: 80px 20px;
      text-align: center;
      color: var(--card);
    }

    .header h1 {
      font-size: 3.5rem;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .header p {
      font-size: 1.2rem;
      opacity: 0.9;
      max-width: 700px;
      margin: 0 auto;
    }

    .help-container {
      max-width: 900px;
      margin: 40px auto;
      padding: 0 20px;
    }

    .faq-section {
      background-color: var(--card);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
      margin-bottom: 30px;
    }
    
    .faq-title {
      color: var(--primary);
      font-size: 2rem;
      font-weight: 600;
      text-align: center;
      margin-bottom: 30px;
    }

    .accordion-button:not(.collapsed) {
      color: var(--ink);
      background-color: var(--bg);
      box-shadow: none;
    }

    .accordion-button:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 .25rem rgba(25, 198, 183, .25);
    }

    .accordion-item {
      border: 1px solid #e0e0e0;
      margin-bottom: 10px;
      border-radius: 8px;
      overflow: hidden;
    }

    .contact-card {
        background-color: #f0f8ff;
        border: 1px solid #d0e0ff;
        padding: 30px;
        border-radius: 12px;
        text-align: center;
        margin-top: 40px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
    }
    
    .contact-card h3 {
        color: var(--ink);
        font-weight: 600;
    }
    
    .contact-card p {
        color: var(--muted);
        max-width: 600px;
        margin: 0 auto 20px;
    }

    .contact-card .btn-primary {
      background-color: var(--primary);
      border-color: var(--primary);
      padding: 10px 30px;
      font-weight: 600;
      border-radius: 50px;
      transition: all 0.3s ease;
    }
    
    .contact-card .btn-primary:hover {
        background-color: #16ad9e;
        border-color: #16ad9e;
        transform: translateY(-2px);
    }

    .footer-note {
      text-align: center;
      margin-top: 40px;
      padding: 20px 0;
      font-size: 0.9rem;
      color: var(--muted);
    }
  </style>
</head>
<body>

  <div class="header" data-aos="fade-in">
    <h1>Help & Support</h1>
    <p>We're here to help you every step of the way. Find answers to common questions or get in touch with our team.</p>
  </div>

  <div class="help-container">
    <div class="faq-section" data-aos="fade-up" data-aos-delay="100">
      <h2 class="faq-title">Frequently Asked Questions</h2>
      <div class="accordion" id="faqAccordion">

        <!-- FAQ Item 1 -->
        <div class="accordion-item" data-aos="fade-up" data-aos-delay="200">
          <h2 class="accordion-header" id="headingOne">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
              How do I create a profile?
            </button>
          </h2>
          <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Creating a profile is easy! Just click on the "Sign Up" button and follow the on-screen instructions. You can fill in your personal details, upload your resume, and specify your job preferences. A complete profile increases your chances of being seen by recruiters.
            </div>
          </div>
        </div>

        <!-- FAQ Item 2 -->
        <div class="accordion-item" data-aos="fade-up" data-aos-delay="300">
          <h2 class="accordion-header" id="headingTwo">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
              How do I apply for a job?
            </button>
          </h2>
          <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              To apply for a job, navigate to the job listing you're interested in and click on the "Apply Now" button. Your profile and resume will be sent to the employer. You can track the status of your application from your dashboard.
            </div>
          </div>
        </div>

        <!-- FAQ Item 3 -->
        <div class="accordion-item" data-aos="fade-up" data-aos-delay="400">
          <h2 class="accordion-header" id="headingThree">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
              Is my personal information secure?
            </button>
          </h2>
          <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Yes, we take data security very seriously. We use industry-standard security measures, including encryption, to protect your personal information from unauthorized access. For more details, please read our full <a href="privacy.php">Privacy Policy</a>.
            </div>
          </div>
        </div>

        <!-- FAQ Item 4 -->
        <div class="accordion-item" data-aos="fade-up" data-aos-delay="500">
          <h2 class="accordion-header" id="headingFour">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
              How can I contact customer support?
            </button>
          </h2>
          <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              If you can't find the answer you're looking for, you can contact our support team directly. Please visit our <a href="contactus.php">Contact Us</a> page and fill out the form, or send an email to support@yourplatformname.com.
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="contact-card" data-aos="fade-up" data-aos-delay="600">
      <h3>Still need help?</h3>
      <p>Our dedicated support team is ready to assist you. Reach out to us directly with your questions or concerns.</p>
      <a href="contactus.php" class="btn btn-primary">Contact Support</a>
    </div>
  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 800,
      once: true
    });
  </script>

</body>
</html>
