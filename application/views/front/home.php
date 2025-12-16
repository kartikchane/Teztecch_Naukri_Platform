<style>
  body {
    background: #f5f5f5;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', sans-serif;
  }
  
  .hero-section {
    background: white;
    padding: 60px 0;
    border-bottom: 1px solid #e0e0e0;
  }
  
  .hero-title {
    font-size: 2.5rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 16px;
  }
  
  .hero-subtitle {
    font-size: 1.2rem;
    color: #666;
    margin-bottom: 32px;
  }
  
  .search-box {
    background: white;
    border: 2px solid #e0e0e0;
    border-radius: 50px;
    padding: 8px;
    display: flex;
    max-width: 700px;
    margin: 0 auto;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }
  
  .search-input {
    flex: 1;
    border: none;
    padding: 12px 20px;
    font-size: 16px;
    outline: none;
  }
  
  .search-btn {
    background: #00bfa5;
    color: white;
    border: none;
    padding: 12px 32px;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
  }
  
  .search-btn:hover {
    background: #00a390;
  }
  
  .features-section {
    padding: 60px 0;
    background: white;
    margin-top: 40px;
  }
  
  .section-title {
    font-size: 1.8rem;
    font-weight: 600;
    color: #333;
    text-align: center;
    margin-bottom: 48px;
  }
  
  .feature-card {
    text-align: center;
    padding: 32px 20px;
    background: #f9f9f9;
    border-radius: 12px;
    transition: all 0.2s;
    height: 100%;
  }
  
  .feature-card:hover {
    background: white;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-4px);
  }
  
  .feature-icon {
    width: 80px;
    height: 80px;
    background: #e8f5ff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 2rem;
    color: #00bfa5;
  }
  
  .feature-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 12px;
  }
  
  .feature-text {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
  }
  
  .categories-section {
    padding: 60px 0;
  }
  
  .categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
    margin-top: 32px;
  }
  
  .category-card {
    background: white;
    border-radius: 12px;
    padding: 32px;
    text-align: center;
    transition: all 0.2s;
    border: 1px solid #e0e0e0;
    cursor: pointer;
    text-decoration: none;
    display: block;
  }
  
  .category-card:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    transform: translateY(-4px);
    border-color: #00bfa5;
  }
  
  .category-icon {
    width: 60px;
    height: 60px;
    background: #e8f5ff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
    font-size: 1.8rem;
    color: #00bfa5;
  }
  
  .category-name {
    font-size: 1.1rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
  }
  
  .category-count {
    color: #999;
    font-size: 14px;
  }
  
  .featured-jobs-section {
    padding: 60px 0;
    background: white;
    margin-top: 40px;
  }
  
  .job-card-home {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 20px;
    transition: all 0.2s;
  }
  
  .job-card-home:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    transform: translateY(-2px);
  }
  
  .job-title-home {
    font-size: 1.2rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
  }
  
  .company-name-home {
    color: #666;
    font-size: 15px;
    margin-bottom: 12px;
  }
  
  .job-badge-home {
    display: inline-block;
    padding: 6px 14px;
    background: #e8f5ff;
    color: #0288d1;
    border-radius: 4px;
    font-size: 13px;
    font-weight: 500;
    margin-right: 8px;
  }
  
  .view-all-link {
    text-align: center;
    margin-top: 32px;
  }
  
  .btn-view-all {
    display: inline-block;
    padding: 14px 32px;
    background: #00bfa5;
    color: white;
    border-radius: 6px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
  }
  
  .btn-view-all:hover {
    background: #00a390;
    color: white;
    transform: translateY(-2px);
  }
  
  .job-meta-home {
    color: #666;
    font-size: 0.9rem;
    margin: 12px 0;
    display: flex;
    align-items: center;
    gap: 16px;
  }
  
  .job-meta-home i {
    color: #00bfa5;
    font-size: 1rem;
  }
  
  .job-skills-home {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin: 16px 0;
  }
  
  .skill-tag-home {
    background: #e8f5ff;
    color: #0066cc;
    padding: 4px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 500;
  }
  
  .job-actions-home {
    display: flex;
    gap: 12px;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid #e0e0e0;
  }
  
  .btn-view-details-home {
    flex: 1;
    padding: 10px 16px;
    border: 2px solid #00bfa5;
    background: white;
    color: #00bfa5;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    text-align: center;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }
  
  .btn-view-details-home:hover {
    background: #00bfa5;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 191, 165, 0.2);
  }
  
  .btn-apply-home {
    flex: 1;
    padding: 10px 16px;
    background: #00bfa5;
    color: white;
    border: 2px solid #00bfa5;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    text-align: center;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }
  
  .btn-apply-home:hover {
    background: #00a390;
    border-color: #00a390;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 191, 165, 0.3);
  }
  
  @media (max-width: 768px) {
    .hero-title {
      font-size: 2rem;
    }
    
    .search-box {
      flex-direction: column;
      gap: 12px;
    }
    
    .search-btn {
      width: 100%;
    }
  }
</style>

<!-- Hero Section -->
<div class="hero-section">
  <div class="container text-center">
    <h1 class="hero-title">Find the job that fits your skills</h1>
    <p class="hero-subtitle">Search 250k+ openings from top companies. Get personalized recommendations and connect with recruiters.</p>
    
    <div class="search-box">
      <input type="text" class="search-input" placeholder="Search jobs, companies, or keywords...">
      <button class="search-btn"><i class="bi bi-search"></i> Search Jobs</button>
    </div>
    <div style="margin-top: 16px; color: #666; font-size: 14px;">
      <span style="font-weight: 600;">Popular:</span> 
      <a href="#" style="color: #00bfa5; text-decoration: none; margin: 0 8px;">Full‑stack Developer</a>
      <a href="#" style="color: #00bfa5; text-decoration: none; margin: 0 8px;">Data Analyst</a>
      <a href="#" style="color: #00bfa5; text-decoration: none; margin: 0 8px;">React</a>
      <a href="#" style="color: #00bfa5; text-decoration: none; margin: 0 8px;">Python</a>
      <a href="#" style="color: #00bfa5; text-decoration: none; margin: 0 8px;">Work From Home</a>
    </div>
  </div>
</div>

<!-- Top Companies Section -->
<div style="background: white; padding: 60px 0;">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="section-title mb-0" style="text-align: left;">Top companies hiring</h2>
      <a href="#" class="text-decoration-none" style="color: #00bfa5; font-weight: 500;">See all</a>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 24px; margin-top: 32px;">
      <div style="background: white; border: 1px solid #e0e0e0; border-radius: 12px; padding: 24px; text-align: center; transition: all 0.2s; cursor: pointer;">
        <img src="https://logo.clearbit.com/google.com" alt="Google" style="width: 60px; height: 60px; object-fit: contain; margin-bottom: 12px;">
        <p style="font-weight: 600; color: #333; margin: 0;">Google</p>
      </div>
      <div style="background: white; border: 1px solid #e0e0e0; border-radius: 12px; padding: 24px; text-align: center; transition: all 0.2s; cursor: pointer;">
        <img src="https://logo.clearbit.com/microsoft.com" alt="Microsoft" style="width: 60px; height: 60px; object-fit: contain; margin-bottom: 12px;">
        <p style="font-weight: 600; color: #333; margin: 0;">Microsoft</p>
      </div>
      <div style="background: white; border: 1px solid #e0e0e0; border-radius: 12px; padding: 24px; text-align: center; transition: all 0.2s; cursor: pointer;">
        <img src="https://logo.clearbit.com/amazon.com" alt="Amazon" style="width: 60px; height: 60px; object-fit: contain; margin-bottom: 12px;">
        <p style="font-weight: 600; color: #333; margin: 0;">Amazon</p>
      </div>
      <div style="background: white; border: 1px solid #e0e0e0; border-radius: 12px; padding: 24px; text-align: center; transition: all 0.2s; cursor: pointer;">
        <img src="https://logo.clearbit.com/infosys.com" alt="Infosys" style="width: 60px; height: 60px; object-fit: contain; margin-bottom: 12px;">
        <p style="font-weight: 600; color: #333; margin: 0;">Infosys</p>
      </div>
      <div style="background: white; border: 1px solid #e0e0e0; border-radius: 12px; padding: 24px; text-align: center; transition: all 0.2s; cursor: pointer;">
        <img src="https://logo.clearbit.com/tcs.com" alt="TCS" style="width: 60px; height: 60px; object-fit: contain; margin-bottom: 12px;">
        <p style="font-weight: 600; color: #333; margin: 0;">TCS</p>
      </div>
      <div style="background: white; border: 1px solid #e0e0e0; border-radius: 12px; padding: 24px; text-align: center; transition: all 0.2s; cursor: pointer;">
        <img src="https://logo.clearbit.com/accenture.com" alt="Accenture" style="width: 60px; height: 60px; object-fit: contain; margin-bottom: 12px;">
        <p style="font-weight: 600; color: #333; margin: 0;">Accenture</p>
      </div>
      <div style="background: white; border: 1px solid #e0e0e0; border-radius: 12px; padding: 24px; text-align: center; transition: all 0.2s; cursor: pointer;">
        <img src="https://logo.clearbit.com/adobe.com" alt="Adobe" style="width: 60px; height: 60px; object-fit: contain; margin-bottom: 12px;">
        <p style="font-weight: 600; color: #333; margin: 0;">Adobe</p>
      </div>
      <div style="background: white; border: 1px solid #e0e0e0; border-radius: 12px; padding: 24px; text-align: center; transition: all 0.2s; cursor: pointer;">
        <img src="https://logo.clearbit.com/flipkart.com" alt="Flipkart" style="width: 60px; height: 60px; object-fit: contain; margin-bottom: 12px;">
        <p style="font-weight: 600; color: #333; margin: 0;">Flipkart</p>
      </div>
    </div>
  </div>
</div>

<!-- Features Section -->
<div class="features-section">
  <div class="container">
    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="feature-card">
          <div class="feature-icon">
            <i class="bi bi-chat-dots"></i>
          </div>
          <h3 class="feature-title">Connect with recruiters</h3>
          <p class="feature-text">Message recruiters directly and showcase your portfolio.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="feature-card">
          <div class="feature-icon">
            <i class="bi bi-funnel"></i>
          </div>
          <h3 class="feature-title">Smart recommendations</h3>
          <p class="feature-text">Get jobs that match your skills and preferences.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="feature-card">
          <div class="feature-icon">
            <i class="bi bi-shield-check"></i>
          </div>
          <h3 class="feature-title">Verified companies</h3>
          <p class="feature-text">Apply confidently to trusted employers.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Categories Section -->
<div class="categories-section">
  <div class="container">
    <h2 class="section-title">Explore by Category</h2>
    <div class="categories-grid">
      <a href="<?php echo base_url('site_controller/category/Software Development'); ?>" class="category-card">
        <div class="category-icon">
          <i class="bi bi-code-slash"></i>
        </div>
        <h3 class="category-name">Software Development</h3>
        <p class="category-count">56,320 jobs</p>
      </a>
      
      <a href="<?php echo base_url('site_controller/category/Data & Analytics'); ?>" class="category-card">
        <div class="category-icon">
          <i class="bi bi-bar-chart"></i>
        </div>
        <h3 class="category-name">Data & Analytics</h3>
        <p class="category-count">18,402 jobs</p>
      </a>
      
      <a href="<?php echo base_url('site_controller/category/Design'); ?>" class="category-card">
        <div class="category-icon">
          <i class="bi bi-palette"></i>
        </div>
        <h3 class="category-name">Design</h3>
        <p class="category-count">8,910 jobs</p>
      </a>
      
      <a href="<?php echo base_url('site_controller/category/Customer Support'); ?>" class="category-card">
        <div class="category-icon">
          <i class="bi bi-headset"></i>
        </div>
        <h3 class="category-name">Customer Support</h3>
        <p class="category-count">12,765 jobs</p>
      </a>
      
      <a href="<?php echo base_url('site_controller/category/Banking & Finance'); ?>" class="category-card">
        <div class="category-icon">
          <i class="bi bi-bank"></i>
        </div>
        <h3 class="category-name">Banking & Finance</h3>
        <p class="category-count">9,321 jobs</p>
      </a>
      
      <a href="<?php echo base_url('site_controller/category/Marketing'); ?>" class="category-card">
        <div class="category-icon">
          <i class="bi bi-megaphone"></i>
        </div>
        <h3 class="category-name">Marketing</h3>
        <p class="category-count">7,540 jobs</p>
      </a>
      
      <a href="<?php echo base_url('site_controller/category/Operations'); ?>" class="category-card">
        <div class="category-icon">
          <i class="bi bi-gear"></i>
        </div>
        <h3 class="category-name">Operations</h3>
        <p class="category-count">6,101 jobs</p>
      </a>
      
      <a href="<?php echo base_url('site_controller/category/HR & Recruitment'); ?>" class="category-card">
        <div class="category-icon">
          <i class="bi bi-people"></i>
        </div>
        <h3 class="category-name">HR & Recruitment</h3>
        <p class="category-count">5,410 jobs</p>
      </a>
    </div>
  </div>
</div>

<!-- Featured Jobs Section -->
<div class="featured-jobs-section">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="section-title mb-0">Featured Jobs</h2>
      <a href="<?php echo base_url('site_controller/all_jobs'); ?>" class="text-decoration-none" style="color: #00bfa5; font-weight: 500;">View all</a>
    </div>
    
    <div class="row">
      <?php if (!empty($featured_jobs)): ?>
        <?php foreach ($featured_jobs as $job): ?>
          <div class="col-md-6 mb-4">
            <div class="job-card-home">
              <span class="job-badge-home" style="
                <?php 
                  if (strtolower($job['job_type']) == 'remote') {
                    echo 'background: #e0f7fa; color: #00897b;';
                  } elseif (strtolower($job['job_type']) == 'hybrid') {
                    echo 'background: #fff3e0; color: #f57c00;';
                  } else {
                    echo 'background: #e3f9f3; color: #00a67e;';
                  }
                ?>
              "><?php echo $job['job_type']; ?></span>
              <h3 class="job-title-home"><?php echo $job['title']; ?></h3>
              <p class="company-name-home"><?php echo $job['company']; ?> • <?php echo $job['location']; ?></p>
              <p class="job-meta-home">
                <i class="bi bi-currency-rupee"></i> ₹<?php echo $job['salary_min']; ?>-<?php echo $job['salary_max']; ?>L • 
                <i class="bi bi-briefcase"></i> <?php echo $job['experience_min']; ?>-<?php echo $job['experience_max']; ?> yrs
              </p>
              <div class="job-skills-home">
                <?php 
                $skills = explode(',', $job['skills']);
                foreach (array_slice($skills, 0, 3) as $skill): 
                ?>
                  <span class="skill-tag-home"><?php echo trim($skill); ?></span>
                <?php endforeach; ?>
              </div>
              <div class="job-actions-home">
                <a href="<?php echo base_url('site_controller/job_details/' . $job['id']); ?>" class="btn-view-details-home">
                  <i class="bi bi-eye"></i> View details
                </a>
                <a href="<?php echo base_url('site_controller/apply_job/' . $job['id']); ?>" class="btn-apply-home">
                  <i class="bi bi-send"></i> Apply
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center">
          <p>No featured jobs available at the moment.</p>
        </div>
      <?php endif; ?>
    </div>
    
    <div class="view-all-link">
      <a href="<?php echo base_url('site_controller/all_jobs'); ?>" class="btn-view-all">
        View All Jobs <i class="bi bi-arrow-right"></i>
      </a>
    </div>
  </div>
</div>

<!-- Employer Section -->
<div style="background: #e8f5ff; padding: 80px 0;">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h2 style="font-size: 2rem; font-weight: 600; color: #333; margin-bottom: 20px;">Looking to hire? Post a job for free</h2>
        <p style="font-size: 1.1rem; color: #666; margin-bottom: 32px;">Reach millions of jobseekers and start receiving quality applications in minutes.</p>
        <a href="<?php echo base_url('site_controller/post_a_job'); ?>" class="btn" style="background: #00bfa5; color: white; padding: 14px 32px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-block;">For Employers</a>
      </div>
      <div class="col-md-6">
        <img src="https://images.unsplash.com/photo-1551836022-4c4c79ecde51?q=80&w=900&auto=format&fit=crop" alt="Hiring" style="width: 100%; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.15);">
      </div>
    </div>
  </div>
</div>

<!-- Mobile App Section -->
<div style="background: white; padding: 80px 0;">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6 order-md-2">
        <h2 style="font-size: 2rem; font-weight: 600; color: #333; margin-bottom: 20px;">Find and apply on the go</h2>
        <p style="font-size: 1.1rem; color: #666; margin-bottom: 32px;">Get instant notifications, chat with recruiters, and apply in one tap.</p>
        <div style="display: flex; gap: 16px;">
          <a href="#" style="display: inline-block;">
            <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="App Store" style="height: 50px;">
          </a>
          <a href="#" style="display: inline-block;">
            <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play" style="height: 50px;">
          </a>
        </div>
      </div>
      <div class="col-md-6 order-md-1">
        <img src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?q=80&w=1200&auto=format&fit=crop" alt="App preview" style="width: 100%; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.15);">
      </div>
    </div>
  </div>
</div>
