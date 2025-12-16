<footer class="footer">
    <div class="footer-container">
        <!-- Logo & Tagline -->
        <div class="footer-section footer-brand">
            <img src="<?php echo 'https://teztecch.com/assets/img/tez-logo.png'; ?>" alt="Teztecch Logo" class="footer-logo" />
            <h2 class="footer-tagline">One Complete Solution For Your Growth</h2>
            <p class="footer-text">Your Complete Platform for networking and building Future.</p>
        </div>

        <!-- Contact Info -->
        <div class="footer-section footer-contact">
            <h3 class="footer-heading">Contact Us</h3>
            <div class="contact-item">
                <i class="fas fa-map-marker-alt contact-icon"></i>
                <span>Plot 1/A/K, Beside Gajanan Primary School, Ayodhya Nagar, Nagpur – 440 024</span>
            </div>
            <div class="contact-item">
                <i class="fas fa-phone-alt contact-icon"></i>
                <span>+91 89566 10799 | +91 98222 7...</span>
            </div>
        </div>

        <!-- Quick Links & Social Media -->
        <div class="footer-section footer-links">
            <h3 class="footer-heading">Quick Links</h3>
            <div class="links-list">
                <a href="careers" class="footer-link">Careers</a>
                <a href="blog" class="footer-link">Blog</a>
                <a href="pricing" class="footer-link">Pricing</a>
                <a href="privacy" class="footer-link" style="color: <?php if($menu['name'] == 'privacy'){ echo '#ffc107';} else { echo '#ccc';} ?>;">Privacy</a>
            </div>
            <div class="social-links">
                <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                <a href="#" class="social-icon"><i class="fas fa-times"></i></a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <span>© 2025 Teztecch. All rights reserved.</span>
    </div>
</footer>

<style>
    :root {
        --primary-color: #121212;
        --accent-color: #ffc107;
        --text-light: #ccc;
        --text-white: #fff;
    }
    
    .footer {
        background-color: var(--primary-color);
        color: var(--text-white);
        font-family: 'Inter', sans-serif;
        padding: 40px 20px;
    }
    
    .footer-container {
        display: flex;
        flex-direction: column;
        max-width: 1200px;
        margin: 0 auto;
        gap: 30px;
        text-align: center;
    }
    
    @media (min-width: 768px) {
        .footer-container {
            flex-direction: row;
            text-align: left;
            justify-content: space-between;
        }
    }
    
    .footer-section {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    
    @media (min-width: 768px) {
        .footer-section {
            align-items: flex-start;
        }
    }
    
    .footer-logo {
        height: 120px;
        margin-bottom: 20px;
    }
    
    .footer-tagline {
        color: var(--accent-color);
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .footer-text {
        color: var(--text-light);
        max-width: 700px;
        line-height: 1.5;
    }

    .footer-contact {
        line-height: 1.8;
    }

    .footer-heading {
        font-size: 1.125rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .contact-item {
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .contact-icon {
        font-size: 1.2rem;
        color: var(--text-white);
        margin-right: 10px;
    }

    .links-list {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    @media (min-width: 768px) {
        .links-list {
            align-items: flex-start;
        }
    }
    
    .footer-link {
        color: var(--text-light);
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .footer-link:hover {
        color: var(--accent-color);
    }
    
    .social-links {
        display: flex;
        gap: 20px;
        margin-top: 10px;
    }
    
    .social-icon {
        color: var(--accent-color);
        font-size: 1.5rem;
        transition: transform 0.3s;
    }
    
    .social-icon:hover {
        transform: scale(1.2);
    }

    .footer-bottom {
        text-align: center;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        margin-top: 30px;
        font-size: 0.875rem;
        color: var(--text-light);
    }
</style>
