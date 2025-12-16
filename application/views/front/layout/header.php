<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <title>Teztecch Naukri</title>
  <link rel="icon" type="image/png" href="https://teztecch.com/assets/img/tez-logo.png" />
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
    }
 
    header {
      position: sticky;
      top: 0;
      z-index: 1000;
      background-color: white;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .header-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      padding: 20px 40px;
      
    }

    .logo {
      display: flex;
      align-items: center;
      text-decoration: none;
    }

    .logo img {
      height: 60px;
      margin-right: 10px;
    }

    .nav {
      display: flex;
      gap: 30px;
      align-items: center;
      flex-wrap: wrap;
    }

    .nav a {
      text-decoration: none;
      color: #222;
      font-weight: 500;
      position: relative;
      padding-bottom: 5px;
    }

    .nav a::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0%;
      height: 2px;
      background-color: #16A79B;
      transition: width 0.3s ease;
    }

    .nav a:hover::after,
    .nav a.active::after {
      width: 100%;
    }

    .nav a.active {
      color: #0ba89c;
    }

    .hamburger {
      display: none;
      flex-direction: column;
      cursor: pointer;
      gap: 5px;
      margin-top: 10px;
      
    }

    .hamburger div {
      
      width: 25px;
      height: 3px;
      background-color: #333;
      transition: all 0.3s ease;
    }

    .nav-icons {
      display: flex;
      gap: 30px;
      align-items: center;
    }

    .nav-icons a {
      position: relative;
      text-decoration: none;
      color: inherit;
    }

    .nav-icons a .tooltip {
      visibility: hidden;
      opacity: 0;
      position: absolute;
      bottom: -50px;
      left: 50%;
      transform: translateX(-50%);
      background-color: #333;
      color: #fff;
      padding: 6px 12px;
      font-size: 13px;
      border-radius: 6px;
      white-space: nowrap;
      transition: all 0.3s ease;
      z-index: 10;
    }

    .nav-icons a .tooltip::after {
      content: '';
      position: absolute;
      top: -6px;
      left: 50%;
      transform: translateX(-50%);
      border: 6px solid transparent;
      border-bottom-color: #333;
    }

    .nav-icons a:hover .tooltip {
      visibility: visible;
      opacity: 1;
      bottom: -60px;
    }

    @media (max-width: 768px) {
      .header-container {
        flex-direction: column;
        align-items: flex-start;
      }

      .nav {
        flex-direction: column;
        display: none;
        width: 100%;
        margin-top: 15px;
      }

      .nav.active {
        display: flex;
      }

      .hamburger {
        display: flex;
      }
    }
  </style>
</head>
<body>

  <header>
    <div class="header-container">
      <a href="index" class="logo">
        <img src="https://teztecch.com/assets/img/tez-logo.png" alt="Logo">
      </a>

      <div class="hamburger" onclick="toggleMenu()">
        <div></div>
        <div></div>
        <div></div>
      </div>

      <nav class="nav" id="navMenu">
        <a href="home" style="color: <?php if($menu['name'] == 'index'){ echo '#0ba89cff'; } ?>" >Home</a>
        <a href="aboutus" style="color: <?php if($menu['name'] == 'aboutus'){ echo '#0ba89cff'; } ?>">About Us</a>
        <a href="contactus" style="color: <?php if($menu['name'] == 'contactus'){ echo '#0ba89cff'; } ?>">Contact Us</a>
        <a href="founder" style="color: <?php if($menu['name'] == 'founder'){ echo '#0ba89cff'; } ?>">Founder</a>
      </nav>

      <!-- Icon buttons -->
      <div class="nav-icons" style="padding-left: 35%;">
        <a href="#" class="icon-hover" data-regular="fa-regular fa-bookmark" data-solid="fa-solid fa-bookmark">
          <i class="fa-regular fa-bookmark fa-lg"></i>
          <span class="tooltip">Saved</span>
        </a>
        <a href="messages" class="icon-hover" data-regular="fa-regular fa-comment" data-solid="fa-solid fa-comment">
          <i class="fa-regular fa-comment fa-lg"></i>
          <span class="tooltip">Message</span>
        </a>
        <a href="alerts" class="icon-hover" data-regular="fa-regular fa-bell" data-solid="fa-solid fa-bell">
          <i class="fa-regular fa-bell fa-lg"></i>
          <span class="tooltip">Alerts</span>
        </a>
        <!-- Profile Dropdown Component -->
<div style="position: relative; display: inline-block;" class="profile-menu">
  <!-- Profile Icon -->
  <a href="#" onclick="toggleDropdown(event)" style="position: relative; text-decoration: none; color: inherit;">
    <i class="fa-regular fa-user fa-lg"></i>
    <span style="
      visibility: hidden;
      opacity: 0;
      position: absolute;
      bottom: -35px;
      left: 50%;
      transform: translateX(-50%);
      background-color: #333;
      color: #fff;
      padding: 6px 12px;
      font-size: 12px;
      border-radius: 6px;
      white-space: nowrap;
      transition: all 0.3s ease;
      z-index: 10;
    " class="tooltip">Profile</span>
  </a>
	

  <!-- Dropdown Menu -->
  <div id="profileDropdown" style="
    display: none;
    position: absolute;
    right: 0;
    top: 45px;
    background-color: white;
    min-width: 220px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    border-radius: 8px;
    overflow: hidden;
    z-index: 999;
    animation: fadeIn 0.3s ease;
  ">
    <p style="
      font-weight: bold;
      padding: 12px 16px 10px;
      margin: 0;
      background-color: #f7f7f7;
      border-bottom: 1px solid #ddd;
      font-size: 14px;
      color: #222;
    ">mayankkamdi88@gmail.com</p>
    
    <a href="profile" style="display: flex; align-items: center; padding: 12px 16px; text-decoration: none; font-size: 15px; color: #333;">
      <i class="fa-regular fa-id-badge" style="margin-right: 10px;"></i> Profile
    </a>
    <a href="my_reviews" style="display: flex; align-items: center; padding: 12px 16px; text-decoration: none; font-size: 15px; color: #333;">
      <i class="fa-regular fa-star" style="margin-right: 10px;"></i> My Reviews
    </a>
    <a href="setting" style="display: flex; align-items: center; padding: 12px 16px; text-decoration: none; font-size: 15px; color: #333;">
      <i class="fa-solid fa-gear" style="margin-right: 10px;"></i> Settings
    </a>
    <a href="help" style="display: flex; align-items: center; padding: 12px 16px; text-decoration: none; font-size: 15px; color: #333;">
      <i class="fa-solid fa-circle-question" style="margin-right: 10px;"></i> Help
    </a>
    <a href="privacy_centre" style="display: flex; align-items: center; padding: 12px 16px; text-decoration: none; font-size: 15px; color: #333;">
      <i class="fa-solid fa-lock" style="margin-right: 10px;"></i> Privacy Centre
    </a>
    <hr style="margin: 5px 0;">
    <a href="#" style="display: flex; align-items: center; padding: 12px 16px; text-decoration: none; font-size: 15px; color: #007bff; font-weight: bold;">
      <i class="fa-solid fa-right-from-bracket" style="margin-right: 10px;"></i> Sign Out
    </a>
  </div>
</div>


<div style="width: 1.5px; height: 30px; background-color: #ccc;"></div>

     </div>
<nav class="nav" id="navMenu">

        
        <a href="post_a_job">Employers/Post Jobs</a>
      </nav>
    </div>
  </header>



































  <script>
    function toggleMenu() {
      document.getElementById('navMenu').classList.toggle('active');
    }

    // Hover effect: switch icon from regular to solid
    document.querySelectorAll('.icon-hover').forEach(link => {
      const icon = link.querySelector('i');
      const regular = link.getAttribute('data-regular');
      const solid = link.getAttribute('data-solid');

      link.addEventListener('mouseenter', () => {
        icon.className = solid + ' fa-lg';
      });
      link.addEventListener('mouseleave', () => {
        icon.className = regular + ' fa-lg';
      });
    });

    function toggleDropdown(event) {
    event.preventDefault();
    const dropdown = document.getElementById("profileDropdown");
    dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
  }

  // Close dropdown on outside click
  window.addEventListener("click", function (e) {
    if (!e.target.closest(".profile-menu")) {
      const dropdown = document.getElementById("profileDropdown");
      dropdown.style.display = "none";
    }
  });

  // Tooltip hover effect
  document.querySelectorAll(".profile-menu a").forEach(el => {
    const tooltip = el.querySelector(".tooltip");
    if (tooltip) {
      el.addEventListener("mouseenter", () => {
        tooltip.style.visibility = "visible";
        tooltip.style.opacity = "1";
        tooltip.style.bottom = "-50px";
      });
      el.addEventListener("mouseleave", () => {
        tooltip.style.visibility = "hidden";
        tooltip.style.opacity = "0";
        tooltip.style.bottom = "-35px";
      });
    }
  });S
  </script>

</body>
</html>


