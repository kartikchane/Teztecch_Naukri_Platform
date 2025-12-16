<style>
  body {
    background: #f5f5f5;
  }
  
  .job-details-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 0 20px;
  }
  
  .job-header {
    background: white;
    border-radius: 12px;
    padding: 32px;
    margin-bottom: 24px;
    border: 1px solid #e0e0e0;
  }
  
  .job-badge {
    display: inline-block;
    padding: 6px 16px;
    background: #e0f7fa;
    color: #00897b;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 16px;
  }
  
  .job-title {
    font-size: 2rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 12px;
  }
  
  .company-info {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 20px;
    color: #666;
    font-size: 1.1rem;
  }
  
  .company-info i {
    color: #00bfa5;
  }
  
  .job-meta-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid #e0e0e0;
  }
  
  .meta-item {
    display: flex;
    align-items: center;
    gap: 12px;
  }
  
  .meta-icon {
    width: 40px;
    height: 40px;
    background: #e8f5ff;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #00bfa5;
    font-size: 1.2rem;
  }
  
  .meta-content h4 {
    font-size: 0.85rem;
    color: #666;
    margin: 0;
    font-weight: 500;
  }
  
  .meta-content p {
    font-size: 1rem;
    color: #333;
    margin: 4px 0 0 0;
    font-weight: 600;
  }
  
  .job-section {
    background: white;
    border-radius: 12px;
    padding: 32px;
    margin-bottom: 24px;
    border: 1px solid #e0e0e0;
  }
  
  .section-title {
    font-size: 1.3rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 16px;
  }
  
  .job-description {
    color: #666;
    line-height: 1.8;
    font-size: 1rem;
  }
  
  .job-description ul {
    padding-left: 20px;
    margin: 12px 0;
  }
  
  .job-description li {
    margin-bottom: 8px;
  }
  
  .skills-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
  }
  
  .skill-tag {
    background: #e8f5ff;
    color: #0066cc;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 600;
  }
  
  .apply-section {
    background: white;
    border-radius: 12px;
    padding: 32px;
    text-align: center;
    border: 2px solid #00bfa5;
  }
  
  .apply-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 12px;
  }
  
  .apply-text {
    color: #666;
    margin-bottom: 24px;
  }
  
  .btn-apply-large {
    padding: 14px 48px;
    background: #00bfa5;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }
  
  .btn-apply-large:hover {
    background: #00a390;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 191, 165, 0.3);
  }
  
  .back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #00bfa5;
    text-decoration: none;
    font-weight: 600;
    margin-bottom: 20px;
  }
  
  .back-link:hover {
    color: #00a390;
  }
</style>

<div class="job-details-container">
  <a href="javascript:history.back()" class="back-link">
    <i class="bi bi-arrow-left"></i> Back to Jobs
  </a>
  
  <div class="job-header">
    <span class="job-badge" style="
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
    
    <h1 class="job-title"><?php echo $job['title']; ?></h1>
    
    <div class="company-info">
      <span><i class="bi bi-building"></i> <?php echo $job['company']; ?></span>
      <span><i class="bi bi-geo-alt"></i> <?php echo $job['location']; ?></span>
      <span><i class="bi bi-clock"></i> Posted Recently</span>
    </div>
    
    <div class="job-meta-grid">
      <div class="meta-item">
        <div class="meta-icon">
          <i class="bi bi-currency-rupee"></i>
        </div>
        <div class="meta-content">
          <h4>Salary</h4>
          <p>₹<?php echo $job['salary_min']; ?>-<?php echo $job['salary_max']; ?>L</p>
        </div>
      </div>
      
      <div class="meta-item">
        <div class="meta-icon">
          <i class="bi bi-briefcase"></i>
        </div>
        <div class="meta-content">
          <h4>Experience</h4>
          <p><?php echo $job['experience_min']; ?>-<?php echo $job['experience_max']; ?> years</p>
        </div>
      </div>
      
      <div class="meta-item">
        <div class="meta-icon">
          <i class="bi bi-tag"></i>
        </div>
        <div class="meta-content">
          <h4>Category</h4>
          <p><?php echo $job['category']; ?></p>
        </div>
      </div>
    </div>
  </div>
  
  <div class="job-section">
    <h2 class="section-title">Job Description</h2>
    <div class="job-description">
      <p><?php echo nl2br($job['description']); ?></p>
    </div>
  </div>
  
  <div class="job-section">
    <h2 class="section-title">Required Skills</h2>
    <div class="skills-grid">
      <?php 
      $skills = explode(',', $job['skills']);
      foreach ($skills as $skill): 
      ?>
        <span class="skill-tag"><?php echo trim($skill); ?></span>
      <?php endforeach; ?>
    </div>
  </div>
  
  <div class="job-section">
    <h2 class="section-title">Key Responsibilities</h2>
    <div class="job-description">
      <ul>
        <li>Work collaboratively with cross-functional teams</li>
        <li>Develop and maintain high-quality code</li>
        <li>Participate in code reviews and technical discussions</li>
        <li>Stay updated with latest industry trends and technologies</li>
        <li>Mentor junior team members when required</li>
      </ul>
    </div>
  </div>
  
  <div class="apply-section">
    <h3 class="apply-title">Interested in this position?</h3>
    <p class="apply-text">Apply now and our team will get back to you within 24-48 hours</p>
    <a href="<?php echo base_url('site_controller/apply_job/' . $job['id']); ?>" class="btn-apply-large">
      <i class="bi bi-send"></i> Apply for this Job
    </a>
  </div>
</div>
