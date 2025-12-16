<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Our Blog | [YourPlatformName]</title>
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

    .blog-container {
      max-width: 1100px;
      margin: 40px auto;
      padding: 0 20px;
    }

    .blog-post {
      background-color: var(--card);
      padding: 0;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
      margin-bottom: 30px;
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
    }
    
    .blog-post:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .blog-post-img {
      width: 100%;
      height: 250px;
      object-fit: cover;
    }
    
    .blog-post-content {
        padding: 25px;
    }

    .blog-post h2 {
      font-size: 1.8rem;
      font-weight: 600;
      color: var(--primary);
      margin-top: 0;
      margin-bottom: 10px;
    }

    .blog-meta {
      font-size: 0.9rem;
      color: var(--muted);
      margin-bottom: 15px;
    }
    
    .blog-meta .bi {
        margin-right: 5px;
    }

    .blog-excerpt {
      font-size: 1rem;
      line-height: 1.6;
      color: #333;
    }

    .read-more {
      display: inline-block;
      margin-top: 15px;
      color: var(--accent);
      text-decoration: none;
      font-weight: 600;
    }

    .read-more:hover {
      text-decoration: underline;
    }
    
    .footer-note {
      text-align: center;
      margin-top: 40px;
      padding: 20px 0;
      font-size: 0.9rem;
      color: var(--muted);
    }
    
    /* Simple modal for full article */
    .modal {
      display: none;
      position: fixed;
      z-index: 1050;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.6);
      padding-top: 60px;
    }

    .modal-content {
      background-color: var(--card);
      margin: 5% auto;
      padding: 30px;
      border-radius: 12px;
      max-width: 800px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .close-btn {
      color: var(--muted);
      float: right;
      font-size: 28px;
      font-weight: bold;
    }

    .close-btn:hover,
    .close-btn:focus {
      color: var(--ink);
      text-decoration: none;
      cursor: pointer;
    }
  </style>
</head>
<body>

  <div class="header" data-aos="fade-in">
    <h1>Our Latest Insights</h1>
    <p>Explore articles on career growth, technology, and industry trends to stay ahead in your professional journey.</p>
  </div>

  <div class="blog-container">
    <div class="row">
      <!-- Blog Post 1 -->
      <div class="col-md-6 col-lg-4 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="100">
        <div class="blog-post" onclick="showArticle(1)">
          <img src="https://images.unsplash.com/photo-1542435503-956c469947f6?q=80&w=900&auto=format&fit=crop" class="blog-post-img" alt="Blog Image 1" />
          <div class="blog-post-content">
            <h2>The Future of Remote Work</h2>
            <div class="blog-meta">
              <span class="author"><i class="bi bi-person"></i> Jane Doe</span>
              <span class="date"><i class="bi bi-calendar"></i> June 25, 2024</span>
            </div>
            <p class="blog-excerpt">
              Discover how companies are adapting to a distributed workforce and the skills you need to succeed in this new era of work...
            </p>
            <a href="#" class="read-more">Read More</a>
          </div>
        </div>
      </div>
      
      <!-- Blog Post 2 -->
      <div class="col-md-6 col-lg-4 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="200">
        <div class="blog-post" onclick="showArticle(2)">
          <img src="uploads\post_a_job\blog\Mastering the AI Interview.jpeg" class="blog-post-img" alt="Blog Image 2" />
          <div class="blog-post-content">
            <h2>Mastering the AI Interview</h2>
            <div class="blog-meta">
              <span class="author"><i class="bi bi-person"></i> John Smith</span>
              <span class="date"><i class="bi bi-calendar"></i> June 20, 2024</span>
            </div>
            <p class="blog-excerpt">
              With AI becoming a key part of the hiring process, learn how to prepare for interviews conducted by automated systems...
            </p>
            <a href="#" class="read-more">Read More</a>
          </div>
        </div>
      </div>

      <!-- Blog Post 3 -->
      <div class="col-md-6 col-lg-4 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="300">
        <div class="blog-post" onclick="showArticle(3)">
          <img src="uploads\post_a_job\blog\The Importance of Soft Skills.jpeg" class="blog-post-img" alt="Blog Image 3" />
          <div class="blog-post-content">
            <h2>The Importance of Soft Skills</h2>
            <div class="blog-meta">
              <span class="author"><i class="bi bi-person"></i> Sarah Chen</span>
              <span class="date"><i class="bi bi-calendar"></i> June 15, 2024</span>
            </div>
            <p class="blog-excerpt">
              Technical expertise is crucial, but it's your soft skills that will set you apart. Here's why emotional intelligence matters...
            </p>
            <a href="#" class="read-more">Read More</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal for Article -->
  <div id="articleModal" class="modal">
    <div class="modal-content">
      <span class="close-btn" onclick="closeModal()">&times;</span>
      <h2 id="articleTitle"></h2>
      <div class="blog-meta">
        <span id="articleAuthor"><i class="bi bi-person"></i></span>
        <span id="articleDate"><i class="bi bi-calendar"></i></span>
      </div>
      <p id="articleBody"></p>
    </div>
  </div>



  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 800,
      once: true
    });

    const articles = {
      1: {
        title: "The Future of Remote Work",
        author: "Jane Doe",
        date: "June 25, 2024",
        body: "The landscape of professional life is undergoing a significant transformation. Remote work, once a niche option, is now a cornerstone of modern employment. This shift has been driven by technological advancements and a global re-evaluation of work-life balance. For job seekers, this means mastering digital collaboration tools and demonstrating self-discipline. For companies, it involves rethinking traditional management styles and focusing on output rather than hours spent at a desk. The future of work is not just about where you work, but how you work."
      },
      2: {
        title: "Mastering the AI Interview",
        author: "John Smith",
        date: "June 20, 2024",
        body: "Artificial intelligence is no longer just a buzzword; it's an active participant in the hiring process. Many companies are now using AI-powered tools to screen resumes, analyze video interviews, and even conduct initial conversations. To succeed, you need to understand how these systems operate. Be sure your resume contains relevant keywords and quantify your achievements. During video interviews, speak clearly, maintain good posture, and be prepared for competency-based questions. The key is to be human while also understanding the digital gatekeeper."
      },
      3: {
        title: "The Importance of Soft Skills",
        author: "Sarah Chen",
        date: "June 15, 2024",
        body: "While technical skills often get you in the door, it’s your soft skills that help you climb the ladder. In today’s collaborative work environment, traits like emotional intelligence, communication, adaptability, and problem-solving are more valuable than ever. These skills enable you to work effectively in a team, navigate workplace conflicts, and lead projects with empathy. Investing in your soft skills is one of the best ways to future-proof your career and become a more well-rounded professional."
      }
    };
    
    function showArticle(id) {
        const article = articles[id];
        if (article) {
            document.getElementById('articleTitle').textContent = article.title;
            document.getElementById('articleAuthor').textContent = "By " + article.author;
            document.getElementById('articleDate').textContent = article.date;
            document.getElementById('articleBody').textContent = article.body;
            document.getElementById('articleModal').style.display = 'block';
        }
    }
    
    function closeModal() {
        document.getElementById('articleModal').style.display = 'none';
    }
    
    // Close modal if user clicks outside of it
    window.onclick = function(event) {
      const modal = document.getElementById('articleModal');
      if (event.target == modal) {
        modal.style.display = "none";
      }
    }
  </script>

</body>
</html>
