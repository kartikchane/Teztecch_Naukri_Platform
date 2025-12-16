<style>
  body {
    background: #f5f5f5;
  }
  
  .page-header {
    background: white;
    padding: 40px 0;
    border-bottom: 1px solid #e0e0e0;
    margin-bottom: 40px;
  }
  
  .page-title {
    font-size: 2rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
  }
  
  .job-count {
    color: #666;
    font-size: 1.1rem;
  }
  
  .filters-section {
    background: white;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 24px;
  }
  
  .filter-btn {
    padding: 8px 20px;
    border: 2px solid #e0e0e0;
    background: white;
    color: #666;
    border-radius: 50px;
    margin-right: 12px;
    margin-bottom: 12px;
    cursor: pointer;
    transition: all 0.2s;
    font-weight: 500;
  }
  
  .filter-btn:hover,
  .filter-btn.active {
    border-color: #00bfa5;
    background: #00bfa5;
    color: white;
  }
  
  .job-card {
    background: white;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 20px;
    border: 1px solid #e0e0e0;
    transition: all 0.2s;
    cursor: pointer;
  }
  
  .job-card:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    transform: translateY(-2px);
  }
  
  .job-badge {
    display: inline-block;
    padding: 4px 12px;
    background: #e0f7fa;
    color: #00897b;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 12px;
  }
  
  .job-title {
    font-size: 1.3rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
  }
  
  .company-name {
    color: #666;
    font-size: 1rem;
    margin-bottom: 12px;
  }
  
  .job-meta {
    display: flex;
    gap: 20px;
    margin: 12px 0;
    color: #666;
    font-size: 0.9rem;
  }
  
  .job-meta i {
    color: #00bfa5;
  }
  
  .job-skills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin: 16px 0;
  }
  
  .skill-tag {
    background: #e8f5ff;
    color: #0066cc;
    padding: 4px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 500;
  }
  
  .job-actions {
    display: flex;
    gap: 12px;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid #e0e0e0;
  }
  
  .btn-view-details {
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
  
  .btn-view-details:hover {
    background: #00bfa5;
    color: white;
  }
  
  .btn-apply {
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
  
  .btn-apply:hover {
    background: #00a390;
    border-color: #00a390;
    color: white;
  }
</style>

<div class="page-header">
  <div class="container">
    <h1 class="page-title"><?php echo $category; ?> Jobs</h1>
    <p class="job-count"><?php echo count($jobs); ?> jobs available</p>
  </div>
</div>

<div class="container">
  <div class="filters-section">
    <button class="filter-btn active">All</button>
    <button class="filter-btn">Remote</button>
    <button class="filter-btn">Hybrid</button>
    <button class="filter-btn">On-site</button>
    <button class="filter-btn">Full-time</button>
    <button class="filter-btn">Part-time</button>
  </div>
  
  <div class="jobs-list">
    <?php if (!empty($jobs)): ?>
      <?php foreach ($jobs as $job): ?>
        <div class="job-card" data-type="<?php echo strtolower($job['job_type']); ?>">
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
          
          <h3 class="job-title"><?php echo $job['title']; ?></h3>
          <p class="company-name"><?php echo $job['company']; ?> • <?php echo $job['location']; ?></p>
          
          <div class="job-meta">
            <span><i class="bi bi-currency-rupee"></i> ₹<?php echo $job['salary_min']; ?>-<?php echo $job['salary_max']; ?>L</span>
            <span><i class="bi bi-briefcase"></i> <?php echo $job['experience_min']; ?>-<?php echo $job['experience_max']; ?> yrs</span>
            <span><i class="bi bi-clock"></i> Posted Recently</span>
          </div>
          
          <div class="job-skills">
            <?php 
            $skills = explode(',', $job['skills']);
            foreach (array_slice($skills, 0, 5) as $skill): 
            ?>
              <span class="skill-tag"><?php echo trim($skill); ?></span>
            <?php endforeach; ?>
          </div>
          
          <div class="job-actions">
            <a href="<?php echo base_url('site_controller/job_details/' . $job['id']); ?>" class="btn-view-details">
              <i class="bi bi-eye"></i> View details
            </a>
            <a href="<?php echo base_url('site_controller/apply_job/' . $job['id']); ?>" class="btn-apply">
              <i class="bi bi-send"></i> Apply
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="job-card text-center">
        <p>No jobs found in this category.</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
  // Filter functionality
  const filterButtons = document.querySelectorAll('.filter-btn');
  const jobCards = document.querySelectorAll('.job-card');
  
  filterButtons.forEach(btn => {
    btn.addEventListener('click', function() {
      // Remove active class from all buttons
      filterButtons.forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      
      const filterText = this.textContent.trim().toLowerCase();
      let visibleCount = 0;
      
      jobCards.forEach(card => {
        const jobType = card.getAttribute('data-type');
        
        if (filterText === 'all') {
          card.style.display = 'block';
          visibleCount++;
        } else if (filterText === 'full-time' || filterText === 'part-time') {
          // For employment type filters, show all for now (can be enhanced with employment_type field)
          card.style.display = 'block';
          visibleCount++;
        } else if (jobType === filterText || jobType.includes(filterText)) {
          card.style.display = 'block';
          visibleCount++;
        } else {
          card.style.display = 'none';
        }
      });
      
      // Update job count
      const jobCount = document.querySelector('.job-count');
      if (jobCount) {
        jobCount.textContent = visibleCount + ' jobs available';
      }
    });
  });
</script>
