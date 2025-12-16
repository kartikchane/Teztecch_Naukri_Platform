<style>
  body {
    background: #f5f5f5;
  }
  
  .application-container {
    max-width: 800px;
    margin: 40px auto;
    padding: 0 20px;
  }
  
  .application-header {
    background: white;
    border-radius: 12px;
    padding: 32px;
    margin-bottom: 24px;
    border: 1px solid #e0e0e0;
    text-align: center;
  }
  
  .app-title {
    font-size: 2rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 12px;
  }
  
  .job-info {
    color: #666;
    font-size: 1.1rem;
    margin-bottom: 8px;
  }
  
  .job-info strong {
    color: #00bfa5;
  }
  
  .application-form {
    background: white;
    border-radius: 12px;
    padding: 40px;
    border: 1px solid #e0e0e0;
  }
  
  .form-section {
    margin-bottom: 32px;
  }
  
  .section-title {
    font-size: 1.3rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid #00bfa5;
  }
  
  .form-group {
    margin-bottom: 24px;
  }
  
  .form-label {
    display: block;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    font-size: 1rem;
  }
  
  .required {
    color: #ff4444;
  }
  
  .form-control {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.2s;
  }
  
  .form-control:focus {
    outline: none;
    border-color: #00bfa5;
    box-shadow: 0 0 0 3px rgba(0, 191, 165, 0.1);
  }
  
  textarea.form-control {
    min-height: 120px;
    resize: vertical;
  }
  
  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
  }
  
  .file-upload {
    border: 2px dashed #e0e0e0;
    border-radius: 8px;
    padding: 24px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;
  }
  
  .file-upload:hover {
    border-color: #00bfa5;
    background: #f9f9f9;
  }
  
  .file-upload-icon {
    font-size: 3rem;
    color: #00bfa5;
    margin-bottom: 12px;
  }
  
  .file-upload-text {
    color: #666;
    font-size: 0.9rem;
  }
  
  .btn-submit {
    width: 100%;
    padding: 16px;
    background: #00bfa5;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }
  
  .btn-submit:hover {
    background: #00a390;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 191, 165, 0.3);
  }
  
  .btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #00bfa5;
    text-decoration: none;
    font-weight: 600;
    margin-bottom: 20px;
  }
  
  .btn-back:hover {
    color: #00a390;
  }
  
  .alert {
    padding: 16px;
    border-radius: 8px;
    margin-bottom: 24px;
  }
  
  .alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
  }
  
  .alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
  }
  
  @media (max-width: 768px) {
    .form-row {
      grid-template-columns: 1fr;
    }
  }
</style>

<div class="application-container">
  <a href="<?php echo base_url('site_controller/job_details/' . $job['id']); ?>" class="btn-back">
    <i class="bi bi-arrow-left"></i> Back to Job Details
  </a>
  
  <div class="application-header">
    <h1 class="app-title">Apply for Position</h1>
    <p class="job-info"><strong><?php echo $job['title']; ?></strong></p>
    <p class="job-info"><?php echo $job['company']; ?> • <?php echo $job['location']; ?></p>
  </div>
  
  <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
      <i class="bi bi-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
    </div>
  <?php endif; ?>
  
  <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-error">
      <i class="bi bi-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?>
    </div>
  <?php endif; ?>
  
  <?php if (validation_errors()): ?>
    <div class="alert alert-error">
      <?php echo validation_errors(); ?>
    </div>
  <?php endif; ?>
  
  <form action="<?php echo base_url('site_controller/apply_job/' . $job['id']); ?>" method="POST" class="application-form">
    <!-- Personal Information -->
    <div class="form-section">
      <h2 class="section-title">Personal Information</h2>
      
      <div class="form-group">
        <label class="form-label">Full Name <span class="required">*</span></label>
        <input type="text" name="full_name" class="form-control" placeholder="Enter your full name" required value="<?php echo set_value('full_name'); ?>">
      </div>
      
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Email Address <span class="required">*</span></label>
          <input type="email" name="email" class="form-control" placeholder="your.email@example.com" required value="<?php echo set_value('email'); ?>">
        </div>
        
        <div class="form-group">
          <label class="form-label">Phone Number <span class="required">*</span></label>
          <input type="tel" name="phone" class="form-control" placeholder="+91 XXXXX XXXXX" required value="<?php echo set_value('phone'); ?>">
        </div>
      </div>
    </div>
    
    <!-- Professional Details -->
    <div class="form-section">
      <h2 class="section-title">Professional Details</h2>
      
      <div class="form-group">
        <label class="form-label">Total Experience <span class="required">*</span></label>
        <select name="experience" class="form-control" required>
          <option value="">Select experience</option>
          <option value="Fresher" <?php echo set_select('experience', 'Fresher'); ?>>Fresher</option>
          <option value="0-1 years" <?php echo set_select('experience', '0-1 years'); ?>>0-1 years</option>
          <option value="1-2 years" <?php echo set_select('experience', '1-2 years'); ?>>1-2 years</option>
          <option value="2-5 years" <?php echo set_select('experience', '2-5 years'); ?>>2-5 years</option>
          <option value="5-10 years" <?php echo set_select('experience', '5-10 years'); ?>>5-10 years</option>
          <option value="10+ years" <?php echo set_select('experience', '10+ years'); ?>>10+ years</option>
        </select>
      </div>
      
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Current CTC (LPA)</label>
          <input type="text" name="current_ctc" class="form-control" placeholder="e.g., 5.0" value="<?php echo set_value('current_ctc'); ?>">
        </div>
        
        <div class="form-group">
          <label class="form-label">Expected CTC (LPA)</label>
          <input type="text" name="expected_ctc" class="form-control" placeholder="e.g., 7.0" value="<?php echo set_value('expected_ctc'); ?>">
        </div>
      </div>
      
      <div class="form-group">
        <label class="form-label">Notice Period <span class="required">*</span></label>
        <select name="notice_period" class="form-control" required>
          <option value="">Select notice period</option>
          <option value="Immediate" <?php echo set_select('notice_period', 'Immediate'); ?>>Immediate / Serving Notice</option>
          <option value="15 days" <?php echo set_select('notice_period', '15 days'); ?>>15 days</option>
          <option value="30 days" <?php echo set_select('notice_period', '30 days'); ?>>30 days</option>
          <option value="60 days" <?php echo set_select('notice_period', '60 days'); ?>>60 days</option>
          <option value="90 days" <?php echo set_select('notice_period', '90 days'); ?>>90 days</option>
        </select>
      </div>
    </div>
    
    <!-- Additional Information -->
    <div class="form-section">
      <h2 class="section-title">Cover Letter</h2>
      
      <div class="form-group">
        <label class="form-label">Why are you a good fit for this role?</label>
        <textarea name="cover_letter" class="form-control" placeholder="Tell us why you're interested in this position and what makes you a great candidate..."><?php echo set_value('cover_letter'); ?></textarea>
      </div>
    </div>
    
    <!-- Resume Upload (Optional for now) -->
    <div class="form-section">
      <h2 class="section-title">Resume / CV</h2>
      <div class="file-upload">
        <div class="file-upload-icon">
          <i class="bi bi-cloud-upload"></i>
        </div>
        <p class="file-upload-text">
          <strong>Click to upload</strong> or drag and drop<br>
          PDF, DOC, DOCX (Max 5MB)
        </p>
        <input type="file" name="resume" accept=".pdf,.doc,.docx" style="display: none;">
      </div>
    </div>
    
    <button type="submit" class="btn-submit">
      <i class="bi bi-send"></i> Submit Application
    </button>
  </form>
</div>

<script>
  // File upload handling
  const fileUpload = document.querySelector('.file-upload');
  const fileInput = document.querySelector('input[type="file"]');
  
  fileUpload.addEventListener('click', () => {
    fileInput.click();
  });
  
  fileInput.addEventListener('change', (e) => {
    if (e.target.files.length > 0) {
      const fileName = e.target.files[0].name;
      document.querySelector('.file-upload-text').innerHTML = `<strong>${fileName}</strong><br>Click to change file`;
    }
  });
</script>
