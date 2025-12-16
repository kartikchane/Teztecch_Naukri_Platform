<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Teztecch Naukri – Find Your Next Job</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <!-- AOS (optional subtle scroll-in effects) -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <style>
    :root{
      --primary:#19c6b7;  /* Teztecch teal */
      --accent:#ffcc00;   /* warm yellow */
      --ink:#0b2239;      /* deep navy for headings */
      --muted:#5b6b7a;    /* body text */
      --bg:#f7fbfc;       /* soft background */
      --card:#ffffff;
    }
    body{font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji","Segoe UI Emoji"; color:var(--ink); background:var(--bg);}    
    .navbar{box-shadow:0 6px 24px rgba(0,0,0,.06);}
    .navbar-brand{font-weight:800; letter-spacing:.2px;}
    .brand-dot{height:.7rem;width:.7rem;background:var(--accent);display:inline-block;border-radius:50%;margin-left:.25rem}

    /* HERO */
    .hero{
      background: linear-gradient(180deg, rgba(25,198,183,.12), rgba(25,198,183,.06)), url("https://images.unsplash.com/photo-1529336953121-a0ce66f7a24c?q=80&w=1400&auto=format&fit=crop") center/cover no-repeat;
      position:relative; padding: 80px 0 56px; overflow:hidden;
    }
    .hero:after{content:"";position:absolute;inset:0;background:linear-gradient(0deg, rgba(11,34,57,.72), rgba(11,34,57,.15));}
    .hero > .container{position:relative; z-index:2;}
    .hero h1{color:#fff; font-weight:800;}
    .hero p{color:#e9f7f5;}
    .search-card{background:var(--card); border-radius:18px; box-shadow:0 20px 60px rgba(0,0,0,.15); padding: 16px;}
    .input-group-text{background:#fff; border-right:0}
    .form-control:focus{box-shadow:0 0 0 .25rem rgba(25,198,183,.25); border-color:var(--primary);}    
    .btn-primary{background:var(--primary); border-color:var(--primary);}    
    .btn-primary:hover{background:#14b3a6; border-color:#14b3a6;}
    .pill{background:#fff; border:1px solid #e7eef3; color:var(--muted); padding:.5rem .75rem; border-radius:999px; display:inline-block; margin:.25rem; font-size:.9rem}
    .pill:hover{border-color:var(--primary); color:var(--primary);}  

    /* FEATURE STRIP */
    .feature{background:#fff; border-radius:16px; padding:18px; box-shadow:0 10px 30px rgba(0,0,0,.06);}
    .feature .bi{font-size:1.4rem; color:var(--primary)}

    /* CONTINUOUS LOGO STRIP */
    .logo-tape-wrap{position:relative; overflow:hidden;}
    .logo-tape{display:flex; gap:48px; padding:16px 0; animation:scrollX 25s linear infinite;}
    .logo-item{background:#fff; border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,.08); padding:10px 18px; display:flex; align-items:center; gap:10px}
    .logo-item img{height:28px; object-fit:contain}
    @keyframes scrollX{0%{transform:translateX(0)}100%{transform:translateX(-50%)} }

    /* JOB CARDS */
    .job-card{background:#fff; border:1px solid #eef3f6; border-radius:18px; padding:18px; transition:.2s ease; height:100%;}
    .job-card:hover{box-shadow:0 14px 40px rgba(0,0,0,.08); transform:translateY(-2px)}
    .badge-soft{background:rgba(25,198,183,.12); color:var(--primary);}

    /* CATEGORIES */
    .cat-card{background:#fff; border:1px solid #eef3f6; border-radius:16px; padding:18px; height:100%; transition:.2s}
    .cat-card:hover{border-color:var(--primary); box-shadow:0 14px 40px rgba(0,0,0,.08)}
    .cat-icon{width:44px;height:44px;border-radius:50%;display:grid;place-items:center;background:rgba(25,198,183,.12);color:var(--primary)}

    /* BANNERS */
    .banner{background:linear-gradient(90deg, #0b2239, #154063); color:#fff; border-radius:18px; overflow:hidden}
    .banner .accent{color:var(--accent)}

    /* APP SECTION */
    .store-btn{border:1px solid rgba(255,255,255,.25); border-radius:12px; padding:8px 14px; color:#fff; text-decoration:none; display:inline-flex; align-items:center; gap:10px}
    .store-btn:hover{background:rgba(255,255,255,.08)}

    /* FOOTER */
    footer{background:#0b2239; color:#c9d6e2}
    footer a{color:#c9d6e2; text-decoration:none}
    footer a:hover{color:#fff}
  </style>
</head>
<body>
  <!-- NAVBAR -->
  

  <!-- HERO -->
  <header class="hero">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-8" data-aos="zoom-in">
          <h1 class="display-5 mb-3">Find the job that fits your <span style="color:var(--accent)">skills</span></h1>
          <p class="lead mb-4">Search 250k+ openings from top companies. Get personalized recommendations and connect with recruiters.</p>

          <div class="search-card">
            <div class="row g-2 g-md-0">
              <div class="col-md-5">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-search"></i></span>
                  <input type="text" class="form-control" placeholder="Job title, skills or company" aria-label="Job or skills" />
                </div>
              </div>
              <div class="col-md-4">
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                  <input type="text" class="form-control" placeholder="Location" aria-label="Location" />
                </div>
              </div>
              <div class="col-md-3 d-grid">
                <button class="btn btn-primary btn-lg"><i class="bi bi-arrow-right-circle me-1"></i> Search Jobs</button>
              </div>
            </div>
            <div class="mt-3 d-flex flex-wrap align-items-center">
              <span class="me-2 text-white-50">Popular:</span>
              <a href="#" class="pill">Full‑stack Developer</a>
              <a href="#" class="pill">Data Analyst</a>
              <a href="#" class="pill">React</a>
              <a href="#" class="pill">Python</a>
              <a href="#" class="pill">Work From Home</a>
            </div>
          </div>
        </div>
        <div class="col-lg-4 d-none d-lg-block" data-aos="fade-left">
          <div class="feature h-100">
            <div class="d-flex align-items-start gap-3">
              <i class="bi bi-shield-check"></i>
              <div>
                <h5 class="mb-1">Boost your profile</h5>
                <p class="mb-2 text-muted">Get noticed with a complete profile and skill tags. See who viewed you and track applications.</p>
                <a href="#" class="btn btn-outline-primary btn-sm rounded-pill">Upload Resume</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- TRUST / COMPANIES TAPE -->
  <section id="companies" class="py-4 bg-white">
    <div class="container" data-aos="fade-up">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="m-0">Top companies hiring</h5>
        <a href="#" class="link-secondary">See all <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="logo-tape-wrap">
        <div class="logo-tape">
          <!-- Duplicate group to create seamless loop -->
          <div class="d-flex gap-4 flex-nowrap">
            <div class="logo-item"><img src="https://logo.clearbit.com/google.com" alt="Google"/> Google</div>
            <div class="logo-item"><img src="https://logo.clearbit.com/microsoft.com" alt="Microsoft"/> Microsoft</div>
            <div class="logo-item"><img src="https://logo.clearbit.com/amazon.com" alt="Amazon"/> Amazon</div>
            <div class="logo-item"><img src="https://logo.clearbit.com/infosys.com" alt="Infosys"/> Infosys</div>
            <div class="logo-item"><img src="https://logo.clearbit.com/tcs.com" alt="TCS"/> TCS</div>
            <div class="logo-item"><img src="https://logo.clearbit.com/accenture.com" alt="Accenture"/> Accenture</div>
            <div class="logo-item"><img src="https://logo.clearbit.com/adobe.com" alt="Adobe"/> Adobe</div>
            <div class="logo-item"><img src="https://logo.clearbit.com/flipkart.com" alt="Flipkart"/> Flipkart</div>
          </div>
          <div class="d-flex gap-4 flex-nowrap" aria-hidden="true">
            <div class="logo-item"><img src="https://logo.clearbit.com/google.com" alt="Google"/> Google</div>
            <div class="logo-item"><img src="https://logo.clearbit.com/microsoft.com" alt="Microsoft"/> Microsoft</div>
            <div class="logo-item"><img src="https://logo.clearbit.com/amazon.com" alt="Amazon"/> Amazon</div>
            <div class="logo-item"><img src="https://logo.clearbit.com/infosys.com" alt="Infosys"/> Infosys</div>
            <div class="logo-item"><img src="https://logo.clearbit.com/tcs.com" alt="TCS"/> TCS</div>
            <div class="logo-item"><img src="https://logo.clearbit.com/accenture.com" alt="Accenture"/> Accenture</div>
            <div class="logo-item"><img src="https://logo.clearbit.com/adobe.com" alt="Adobe"/> Adobe</div>
            <div class="logo-item"><img src="https://logo.clearbit.com/flipkart.com" alt="Flipkart"/> Flipkart</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- QUICK FEATURES STRIP -->
  <section class="py-4">
    <div class="container">
      <div class="row g-3" data-aos="fade-up">
        <div class="col-md-4">
          <div class="feature h-100 d-flex align-items-start gap-3">
            <div class="cat-icon"><i class="bi bi-people"></i></div>
            <div>
              <h6 class="mb-1">Connect with recruiters</h6>
              <p class="text-muted mb-0">Message recruiters directly and showcase your portfolio.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature h-100 d-flex align-items-start gap-3">
            <div class="cat-icon"><i class="bi bi-lightning"></i></div>
            <div>
              <h6 class="mb-1">Smart recommendations</h6>
              <p class="text-muted mb-0">Get jobs that match your skills and preferences.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature h-100 d-flex align-items-start gap-3">
            <div class="cat-icon"><i class="bi bi-award"></i></div>
            <div>
              <h6 class="mb-1">Verified companies</h6>
              <p class="text-muted mb-0">Apply confidently to trusted employers.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CATEGORIES GRID -->
  <section id="categories" class="py-5">
    <div class="container" data-aos="fade-up">
      <div class="d-flex justify-content-between align-items-end mb-3">
        <h4 class="m-0">Explore by category</h4>
        <a href="#" class="link-secondary">View all</a>
      </div>
      <div class="row g-3">
        <div class="col-6 col-md-3">
          <div class="cat-card text-center">
            <div class="cat-icon mx-auto mb-2"><i class="bi bi-code-slash"></i></div>
            <div class="fw-semibold">Software Development</div>
            <div class="text-muted small">56,320 jobs</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="cat-card text-center">
            <div class="cat-icon mx-auto mb-2"><i class="bi bi-bar-chart"></i></div>
            <div class="fw-semibold">Data & Analytics</div>
            <div class="text-muted small">18,402 jobs</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="cat-card text-center">
            <div class="cat-icon mx-auto mb-2"><i class="bi bi-brush"></i></div>
            <div class="fw-semibold">Design</div>
            <div class="text-muted small">8,910 jobs</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="cat-card text-center">
            <div class="cat-icon mx-auto mb-2"><i class="bi bi-headset"></i></div>
            <div class="fw-semibold">Customer Support</div>
            <div class="text-muted small">12,765 jobs</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="cat-card text-center">
            <div class="cat-icon mx-auto mb-2"><i class="bi bi-bank"></i></div>
            <div class="fw-semibold">Banking & Finance</div>
            <div class="text-muted small">9,321 jobs</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="cat-card text-center">
            <div class="cat-icon mx-auto mb-2"><i class="bi bi-globe2"></i></div>
            <div class="fw-semibold">Marketing</div>
            <div class="text-muted small">7,540 jobs</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="cat-card text-center">
            <div class="cat-icon mx-auto mb-2"><i class="bi bi-truck"></i></div>
            <div class="fw-semibold">Operations</div>
            <div class="text-muted small">6,101 jobs</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="cat-card text-center">
            <div class="cat-icon mx-auto mb-2"><i class="bi bi-diagram-3"></i></div>
            <div class="fw-semibold">HR & Recruitment</div>
            <div class="text-muted small">5,410 jobs</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FEATURED JOBS -->
  <section id="jobs" class="py-5 bg-white">
    <div class="container" data-aos="fade-up">
      <div class="d-flex justify-content-between align-items-end mb-3">
        <h4 class="m-0">Featured jobs</h4>
        <div>
          <button class="btn btn-sm btn-outline-secondary me-2"><i class="bi bi-funnel"></i> Filters</button>
          <a href="#" class="link-secondary">View all</a>
        </div>
      </div>
      <div class="row g-3">
        <!-- Job card template x 6 -->
        <div class="col-md-6 col-lg-4">
          <article class="job-card">
            <div class="d-flex justify-content-between align-items-start">
              <h6 class="mb-1">Senior React Developer</h6>
              <span class="badge rounded-pill badge-soft">Remote</span>
            </div>
            <div class="small text-muted mb-1">Acme Tech • Bangalore, KA</div>
            <div class="small mb-2"><i class="bi bi-currency-rupee"></i> 16–24 LPA • 4–8 yrs</div>
            <div class="d-flex gap-2 flex-wrap mb-3">
              <span class="pill">React</span><span class="pill">TypeScript</span><span class="pill">Redux</span>
            </div>
            <div class="d-flex justify-content-between">
              <a class="btn btn-outline-primary btn-sm rounded-pill" href="#">View details</a>
              <button class="btn btn-primary btn-sm rounded-pill">Apply</button>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-lg-4">
          <article class="job-card">
            <div class="d-flex justify-content-between align-items-start">
              <h6 class="mb-1">Data Analyst</h6>
              <span class="badge rounded-pill badge-soft">On-site</span>
            </div>
            <div class="small text-muted mb-1">InsightWorks • Pune, MH</div>
            <div class="small mb-2"><i class="bi bi-currency-rupee"></i> 8–12 LPA • 2–5 yrs</div>
            <div class="d-flex gap-2 flex-wrap mb-3">
              <span class="pill">SQL</span><span class="pill">Python</span><span class="pill">Power BI</span>
            </div>
            <div class="d-flex justify-content-between">
              <a class="btn btn-outline-primary btn-sm rounded-pill" href="#">View details</a>
              <button class="btn btn-primary btn-sm rounded-pill">Apply</button>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-lg-4">
          <article class="job-card">
            <div class="d-flex justify-content-between align-items-start">
              <h6 class="mb-1">UX Designer</h6>
              <span class="badge rounded-pill badge-soft">Hybrid</span>
            </div>
            <div class="small text-muted mb-1">Pixel & Co • Gurgaon, HR</div>
            <div class="small mb-2"><i class="bi bi-currency-rupee"></i> 10–15 LPA • 3–6 yrs</div>
            <div class="d-flex gap-2 flex-wrap mb-3">
              <span class="pill">Figma</span><span class="pill">Prototyping</span><span class="pill">UX Research</span>
            </div>
            <div class="d-flex justify-content-between">
              <a class="btn btn-outline-primary btn-sm rounded-pill" href="#">View details</a>
              <button class="btn btn-primary btn-sm rounded-pill">Apply</button>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-lg-4">
          <article class="job-card">
            <div class="d-flex justify-content-between align-items-start">
              <h6 class="mb-1">DevOps Engineer</h6>
              <span class="badge rounded-pill badge-soft">Remote</span>
            </div>
            <div class="small text-muted mb-1">Nimbus Cloud • Remote</div>
            <div class="small mb-2"><i class="bi bi-currency-rupee"></i> 18–26 LPA • 5–9 yrs</div>
            <div class="d-flex gap-2 flex-wrap mb-3">
              <span class="pill">AWS</span><span class="pill">Kubernetes</span><span class="pill">CI/CD</span>
            </div>
            <div class="d-flex justify-content-between">
              <a class="btn btn-outline-primary btn-sm rounded-pill" href="#">View details</a>
              <button class="btn btn-primary btn-sm rounded-pill">Apply</button>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-lg-4">
          <article class="job-card">
            <div class="d-flex justify-content-between align-items-start">
              <h6 class="mb-1">Android Developer</h6>
              <span class="badge rounded-pill badge-soft">On-site</span>
            </div>
            <div class="small text-muted mb-1">Mobiverse • Mumbai, MH</div>
            <div class="small mb-2"><i class="bi bi-currency-rupee"></i> 9–14 LPA • 2–5 yrs</div>
            <div class="d-flex gap-2 flex-wrap mb-3">
              <span class="pill">Kotlin</span><span class="pill">Jetpack</span><span class="pill">REST API</span>
            </div>
            <div class="d-flex justify-content-between">
              <a class="btn btn-outline-primary btn-sm rounded-pill" href="#">View details</a>
              <button class="btn btn-primary btn-sm rounded-pill">Apply</button>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-lg-4">
          <article class="job-card">
            <div class="d-flex justify-content-between align-items-start">
              <h6 class="mb-1">Finance Associate</h6>
              <span class="badge rounded-pill badge-soft">Hybrid</span>
            </div>
            <div class="small text-muted mb-1">Credwise • Chennai, TN</div>
            <div class="small mb-2"><i class="bi bi-currency-rupee"></i> 6–9 LPA • 1–3 yrs</div>
            <div class="d-flex gap-2 flex-wrap mb-3">
              <span class="pill">Excel</span><span class="pill">Tally</span><span class="pill">MIS</span>
            </div>
            <div class="d-flex justify-content-between">
              <a class="btn btn-outline-primary btn-sm rounded-pill" href="#">View details</a>
              <button class="btn btn-primary btn-sm rounded-pill">Apply</button>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>

  <!-- RECRUITER BANNER -->
  <section class="py-4">
    <div class="container" data-aos="zoom-in">
      <div class="banner p-4 p-md-5 d-flex align-items-center">
        <div class="row w-100 align-items-center g-3">
          <div class="col-md-8">
            <h3 class="mb-1">Looking to hire? <span class="accent">Post a job for free</span></h3>
            <p class="mb-3">Reach millions of jobseekers and start receiving quality applications in minutes.</p>
            <a class="btn btn-light rounded-pill" href="#">For Employers</a>
          </div>
          <div class="col-md-4 text-md-end">
            <img src="https://images.unsplash.com/photo-1551836022-4c4c79ecde51?q=80&w=900&auto=format&fit=crop" alt="Hiring" class="img-fluid rounded-4" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- APP DOWNLOAD -->
  <section id="app" class="py-5 bg-white">
    <div class="container" data-aos="fade-up">
      <div class="row align-items-center g-4">
        <div class="col-lg-6">
          <h4>Find and apply on the go</h4>
          <p class="text-muted">Get instant notifications, chat with recruiters, and apply in one tap.</p>
          <div class="d-flex gap-2 flex-wrap">
            <a href="#" class="store-btn"><i class="bi bi-apple"></i><span>App Store</span></a>
            <a href="#" class="store-btn"><i class="bi bi-google-play"></i><span>Google Play</span></a>
          </div>
        </div>
        <div class="col-lg-6">
          <img class="img-fluid rounded-4" alt="App preview" src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?q=80&w=1200&auto=format&fit=crop" />
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  

  

  

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({ once: true, duration: 600, easing: 'ease-out' });
    document.getElementById('yr').textContent = new Date().getFullYear();
  </script>
</body>
</html>
