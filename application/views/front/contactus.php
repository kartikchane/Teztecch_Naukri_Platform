<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background: #f7fbfc;
      color: #0b2239;
    }

    .container {
      display: flex;
      justify-content: center;
      padding: 60px 20px;
    }

    .main-box {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      max-width: 1000px;
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
      overflow: hidden;
    }

    .left {
      flex: 1 1 100%;
      padding: 40px;
      text-align: center;
      background-color: #19c6b7;
      color: #fff;
      position: relative;
      background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1587560592965-9856a908a8a4?q=80&w=1200&auto=format&fit=crop');
      background-size: cover;
      background-position: center;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .left h1 {
      font-size: 2.5rem;
      margin-bottom: 10px;
    }

    .left p {
      font-size: 1.1rem;
      max-width: 450px;
      margin: 0 auto;
    }

    .right {
      flex: 1 1 100%;
      padding: 40px;
    }
    
    .right h2 {
      font-size: 1.8rem;
      margin-top: 0;
      margin-bottom: 20px;
      color: #0b2239;
    }

    form .row {
      display: flex;
      gap: 20px;
      /* Adjusted to align input boxes on mobile too */
      flex-direction: row; 
    }
    
    /* Ensure inputs in the same row are responsive */
    form .row input {
      flex: 1;
      width: 50%; /* Distribute width equally */
    }

    form input,
    form textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 1rem;
      transition: all 0.3s ease;
      background-color: #f0f4f7;
    }

    form input:focus,
    form textarea:focus {
      outline: none;
      border-color: #19c6b7;
      box-shadow: 0 0 0 3px rgba(25, 198, 183, 0.2);
    }
    
    form button {
      background-color: #ffcc00;
      color: #0b2239;
      border: none;
      padding: 15px 30px;
      font-size: 1rem;
      font-weight: 600;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
      width: 100%;
    }

    form button:hover {
      background-color: #e6b800;
      box-shadow: 0 4px 15px rgba(255, 204, 0, 0.3);
    }
    
    .message-box {
      margin-top: 20px;
      padding: 15px;
      border-radius: 8px;
      display: none;
      text-align: center;
      font-weight: 600;
    }

    .message-box.success {
      background-color: #d4edda;
      color: #155724;
    }

    .message-box.error {
      background-color: #f8d7da;
      color: #721c24;
    }

    @media (min-width: 768px) {
      .main-box {
        flex-wrap: nowrap;
      }
      .left {
        flex: 1;
        max-width: 40%;
        text-align: left;
        padding: 60px;
      }
      .right {
        flex: 1;
        max-width: 60%;
        padding: 60px;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="main-box">
      <div class="left">
        <h1>Let's Connect</h1>
        <p>Whether you're a job seeker or an employer, we're here to help you. Fill out the form and we'll get back to you as soon as possible.</p>
      </div>

      <div class="right">
        <h2>Get in Touch</h2>
        <form id="contactForm">
          <div class="row">
            <input type="text" id="firstName" placeholder="First Name*" required />
            <input type="text" id="lastName" placeholder="Last Name*" />
          </div>
          <input type="email" id="email" placeholder="Email*" required />
          <textarea id="message" placeholder="What can we help you with?" required></textarea>
          <button type="submit">Send Message</button> 
          <div id="statusMessage" class="message-box"></div>
        </form>
      </div>
    </div>   
  </div>

  <script>
    const form = document.getElementById("contactForm");
    const statusMessage = document.getElementById("statusMessage");

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      
      const formData = new FormData(form);
      const data = Object.fromEntries(formData.entries());

      // Simulate a form submission
      console.log('Form submitted:', data);

      // Display a success message
      statusMessage.style.display = 'block';
      statusMessage.classList.remove('error');
      statusMessage.classList.add('success');
      statusMessage.textContent = 'Thank you for your message! We will get back to you shortly.';
      
      form.reset();
    });
  </script>
</body>
</html>
