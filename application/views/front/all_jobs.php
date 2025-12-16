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
  
  .search-filter-section {
    background: white;
    padding: 24px;
    border-radius: 12px;
    margin-bottom: 24px;
  }
  
  .search-box-jobs {
    display: flex;
    gap: 12px;
    margin-bottom: 20px;
  }
  
  .search-input-jobs {
    flex: 1;
    padding: 12px 16px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
  }
  
  .search-input-jobs:focus {
    outline: none;
    border-color: #00bfa5;
  }
  
  .search-btn-jobs {
    padding: 12px 32px;
    background: #00bfa5;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
  }
  
  .search-btn-jobs:hover {
    background: #00a390;
  }
  
  .filters-row {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
  }
  
  .filter-select {
    padding: 10px 16px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 0.95rem;
    cursor: pointer;
    background: white;
  }
  
  .filter-select:focus {
    outline: none;
    border-color: #00bfa5;
  }
  
  .filter-btn {
    padding: 8px 20px;
    border: 2px solid #e0e0e0;
    background: white;
    color: #666;
    border-radius: 50px;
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
    <h1 class="page-title">All Jobs</h1>
    <p class="job-count" id="totalJobCount"><?php echo count($jobs); ?> jobs available</p>
  </div>
</div>

<div class="container">
  <div class="search-filter-section">
    <div class="search-box-jobs">
      <input type="text" id="searchInput" class="search-input-jobs" placeholder="Search by job title, company, skills...">
      <button class="search-btn-jobs" onclick="filterJobs()">
        <i class="bi bi-search"></i> Search
      </button>
    </div>
    
    <div class="filters-row">
      <select id="categoryFilter" class="filter-select" onchange="filterJobs()">
        <option value="">All Categories</option>
        <option value="Software Development">Software Development</option>
        <option value="Data & Analytics">Data & Analytics</option>
        <option value="Design">Design</option>
        <option value="Customer Support">Customer Support</option>
        <option value="Banking & Finance">Banking & Finance</option>
        <option value="Marketing">Marketing</option>
        <option value="Operations">Operations</option>
        <option value="HR & Recruitment">HR & Recruitment</option>
      </select>
      
      <select id="typeFilter" class="filter-select" onchange="filterJobs()">
        <option value="">All Job Types</option>
        <option value="Remote">Remote</option>
        <option value="Hybrid">Hybrid</option>
        <option value="On-site">On-site</option>
      </select>
      
      <button class="filter-btn active" onclick="resetFilters()">Clear Filters</button>
    </div>
  </div>
  
  <div class="jobs-list" id="jobsList">
    <?php if (!empty($jobs)): ?>
      <?php foreach ($jobs as $job): ?>
        <div class="job-card" 
             data-type="<?php echo strtolower($job['job_type']); ?>"
             data-category="<?php echo $job['category']; ?>"
             data-title="<?php echo strtolower($job['title']); ?>"
             data-company="<?php echo strtolower($job['company']); ?>"
             data-skills="<?php echo strtolower($job['skills']); ?>">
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
            <span><i class="bi bi-tag"></i> <?php echo $job['category']; ?></span>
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
        <p>No jobs found.</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
  function filterJobs() {
    const searchText = document.getElementById('searchInput').value.toLowerCase();
    const categoryFilter = document.getElementById('categoryFilter').value;
    const typeFilter = document.getElementById('typeFilter').value.toLowerCase();
    
    const jobCards = document.querySelectorAll('.job-card');
    let visibleCount = 0;
    
    jobCards.forEach(card => {
      const title = card.getAttribute('data-title') || '';
      const company = card.getAttribute('data-company') || '';
      const skills = card.getAttribute('data-skills') || '';
      const category = card.getAttribute('data-category') || '';
      const type = card.getAttribute('data-type') || '';
      
      const matchesSearch = !searchText || 
                           title.includes(searchText) || 
                           company.includes(searchText) || 
                           skills.includes(searchText);
      
      const matchesCategory = !categoryFilter || category === categoryFilter;
      const matchesType = !typeFilter || type === typeFilter;
      
      if (matchesSearch && matchesCategory && matchesType) {
        card.style.display = 'block';
        visibleCount++;
      } else {
        card.style.display = 'none';
      }
    });
    
    document.getElementById('totalJobCount').textContent = visibleCount + ' jobs available';
  }
  
  function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('typeFilter').value = '';
    filterJobs();
  }
  
  // Add enter key support for search
  document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
      filterJobs();
    }
  });
</script>
