<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Privacy Centre | [YourPlatformName]</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />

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

    .privacy-container {
      max-width: 1000px;
      margin: 40px auto;
      padding: 0 20px;
    }

    .section-title {
      color: var(--primary);
      font-size: 2.2rem;
      font-weight: 600;
      text-align: center;
      margin-bottom: 30px;
    }

    .privacy-card {
      background-color: var(--card);
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
      padding: 30px;
      height: 100%;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      display: flex;
      flex-direction: column;
    }
    
    .privacy-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .privacy-card h4 {
      color: var(--ink);
      font-weight: 600;
      margin-bottom: 10px;
    }

    .privacy-card p {
      color: var(--muted);
      font-size: 1rem;
      line-height: 1.6;
      flex-grow: 1;
    }

    .privacy-card .btn-primary {
      background-color: var(--primary);
      border-color: var(--primary);
      padding: 8px 25px;
      font-weight: 600;
      border-radius: 50px;
      transition: all 0.3s ease;
      align-self: flex-start;
      margin-top: 15px;
    }
    
    .privacy-card .btn-primary:hover {
      background-color: #16ad9e;
      border-color: #16ad9e;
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
    <h1>Privacy Centre</h1>
    <p>We are committed to protecting your personal information. Use this centre to manage your privacy settings and learn more about our policies.</p>
  </div>

  <div class="privacy-container">
    <div class="row">
        <!-- Card 1: View Privacy Policy -->
        <div class="col-md-6 col-lg-4 mb-4 d-flex" data-aos="fade-up" data-aos-delay="100">
            <div class="privacy-card">
                <i class="fas fa-file-contract fa-2x text-muted mb-3"></i>
                <h4>Our Privacy Policy</h4>
                <p>Read our complete Privacy Policy to understand how we collect, use, and protect your data.</p>
                <a href="privacy.php" class="btn btn-primary">View Policy</a>
            </div>
        </div>

        <!-- Card 2: Manage Communication -->
        <div class="col-md-6 col-lg-4 mb-4 d-flex" data-aos="fade-up" data-aos-delay="200">
            <div class="privacy-card">
                <i class="fas fa-envelope-open-text fa-2x text-muted mb-3"></i>
                <h4>Manage Communications</h4>
                <p>Control the types of emails and notifications you receive from us, including marketing and updates.</p>
                <a href="#" class="btn btn-primary">Manage Settings</a>
            </div>
        </div>

        <!-- Card 3: Download Your Data -->
        <div class="col-md-6 col-lg-4 mb-4 d-flex" data-aos="fade-up" data-aos-delay="300">
            <div class="privacy-card">
                <i class="fas fa-download fa-2x text-muted mb-3"></i>
                <h4>Download Your Data</h4>
                <p>Request a copy of your personal data stored on our platform in a portable, easy-to-read format.</p>
                <a href="#" class="btn btn-primary">Request Data</a>
            </div>
        </div>

        <!-- Card 4: Delete Your Account -->
        <div class="col-md-6 col-lg-4 mb-4 d-flex" data-aos="fade-up" data-aos-delay="400">
            <div class="privacy-card">
                <i class="fas fa-user-minus fa-2x text-muted mb-3"></i>
                <h4>Delete Your Account</h4>
                <p>Permanently delete your account and all associated personal data from our systems.</p>
                <a href="#" class="btn btn-primary">Delete Account</a>
            </div>
        </div>
        
        <!-- Card 5: Terms & Conditions -->
        <div class="col-md-6 col-lg-4 mb-4 d-flex" data-aos="fade-up" data-aos-delay="500">
            <div class="privacy-card">
                <i class="fas fa-file-signature fa-2x text-muted mb-3"></i>
                <h4>Terms & Conditions</h4>
                <p>Review the terms that govern your use of our platform and services.</p>
                <a href="Termandcondition.php" class="btn btn-primary">View Terms</a>
            </div>
        </div>
        
        <!-- Card 6: Contact Support -->
        <div class="col-md-6 col-lg-4 mb-4 d-flex" data-aos="fade-up" data-aos-delay="600">
            <div class="privacy-card">
                <i class="fas fa-headset fa-2x text-muted mb-3"></i>
                <h4>Get Help</h4>
                <p>If you have any questions or concerns about your privacy, contact our support team.</p>
                <a href="help.php" class="btn btn-primary">Contact Support</a>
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
  </script>

</body>
</html>
