@extends('layouts.app')

@section('content')
<div class="hospital-welcome">
    <!-- Header with Navigation -->
    <header class="hospital-header">
        <div class="container">
            <div class="header-content">
                <div class="hospital-logo">
                    <div class="logo-icon">
                        <i class="fas fa-hospital"></i>
                    </div>
                    <div class="logo-text">
                        <h1>Tibungco Doctors Hospital</h1>
                        <p>Excellence in Healthcare</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Hero Section -->
    <section class="medical-hero">
        <div class="container">
            <div class="hero-grid">
                <div class="hero-content">
                    <h2 class="hero-title">
                        Patient Flow
                        <span class="highlight">Management System</span>
                    </h2>
                    
                    <div class="hero-buttons">
                        <a href="/monitor" class="btn-medical-primary">
                            <i class="fas fa-tv"></i>
                            View Live Dashboard
                        </a>
                    </div>
                </div>

                <!-- Removed visual card with queue status -->
            </div>
        </div>
    </section>

    <!-- Departments Section -->
    <section class="medical-departments">
        <div class="container">
            <div class="section-header">
                <h2>Hospital Departments</h2>
                <p>Integrated queue management across all medical services</p>
            </div>

            <div class="departments-grid">
                @foreach([
                    ['icon' => 'fa-heart-pulse', 'name' => 'Emergency', 'color' => '#ef4444', 'wait' => '5-10 min', 'patients' => '25-30/day'],
                    ['icon' => 'fa-stethoscope', 'name' => 'Triage', 'color' => '#3b82f6', 'wait' => '2-5 min', 'patients' => '40-50/day'],
                    ['icon' => 'fa-prescription-bottle-medical', 'name' => 'Pharmacy', 'color' => '#10b981', 'wait' => '8-12 min', 'patients' => '60-70/day'],
                    ['icon' => 'fa-user-doctor', 'name' => 'Internal Medicine', 'color' => '#8b5cf6', 'wait' => '15-20 min', 'patients' => '20-25/day'],
                    ['icon' => 'fa-baby', 'name' => 'Pediatrics', 'color' => '#f59e0b', 'wait' => '10-15 min', 'patients' => '15-20/day'],
                    ['icon' => 'fa-paw', 'name' => 'Animal Bite', 'color' => '#ec4899', 'wait' => '10-15 min', 'patients' => '8-12/day'],
                    ['icon' => 'fa-flask', 'name' => 'Laboratory', 'color' => '#06b6d4', 'wait' => '20-30 min', 'patients' => '30-40/day'],
                    ['icon' => 'fa-x-ray', 'name' => 'X-ray', 'color' => '#84cc16', 'wait' => '15-25 min', 'patients' => '20-25/day'],
                    ['icon' => 'fa-file-invoice-dollar', 'name' => 'Billing', 'color' => '#f97316', 'wait' => '5-10 min', 'patients' => '50-60/day']
                ] as $dept)
                <div class="department-card">
                    <div class="dept-icon-container" style="--dept-color: {{ $dept['color'] }}">
                        <i class="fas {{ $dept['icon'] }}"></i>
                    </div>
                    <h3>{{ $dept['name'] }}</h3>
                    <div class="dept-metrics">
                        <div class="metric">
                            <i class="fas fa-clock"></i>
                            <span>{{ $dept['wait'] }}</span>
                        </div>
                        <div class="metric">
                            <i class="fas fa-users"></i>
                            <span>{{ $dept['patients'] }}</span>
                        </div>
                    </div>
                    <div class="dept-status">
                        <span class="status-dot active"></span>
                        <span>Queue Active</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Removed Features Section -->

    <!-- Removed Stats Section -->

    <!-- Gallery Section -->
    <section class="medical-gallery">
        <div class="container">
            <div class="section-header">
                <h2>Our Medical Facility</h2>
                <p>State-of-the-art healthcare environment</p>
            </div>

            <div class="gallery-grid">
                <div class="gallery-item large" style="background-image: url('/images/carousel/pic1.jpg');">
                    <div class="gallery-overlay">
                        <h3>Medical Records</h3>
                        <p>Comfortable waiting with digital displays</p>
                    </div>
                </div>
                <div class="gallery-item" style="background-image: url('/images/carousel/pic2.jpg');">
                    <div class="gallery-overlay">
                        <h3>Emergency Department</h3>
                        <p>24/7 emergency care</p>
                    </div>
                </div>
                <div class="gallery-item" style="background-image: url('/images/carousel/pic3.jpg');">
                    <div class="gallery-overlay">
                        <h3>Billing Department</h3>
                        <p>Comfortable patient care</p>
                    </div>
                </div>
                <div class="gallery-item" style="background-image: url('/images/carousel/pic4.jpg');">
                    <div class="gallery-overlay">
                        <h3>Laboratory Department</h3>
                        <p>Advanced technology</p>
                    </div>
                </div>
                <div class="gallery-item" style="background-image: url('/images/carousel/pic5.jpg');">
                    <div class="gallery-overlay">
                        <h3>Pharmacy Department</h3>
                        <p>Advanced technology</p>
                    </div>
                </div>
                <div class="gallery-item" style="background-image: url('/images/carousel/pic6.jpg');">
                    <div class="gallery-overlay">
                        <h3>Medical Equipment</h3>
                        <p>Advanced technology</p>
                    </div>
                </div>
                <div class="gallery-item" style="background-image: url('/images/carousel/pic7.jpg');">
                    <div class="gallery-overlay">
                        <h3>Medical Equipment</h3>
                        <p>Advanced technology</p>
                    </div>
                </div>
                <div class="gallery-item" style="background-image: url('/images/carousel/pic8.jpg');">
                    <div class="gallery-overlay">
                        <h3>Medical Equipment</h3>
                        <p>Advanced technology</p>
                    </div>
                </div>
<div class="gallery-item" style="background-image: url('/images/carousel/pic9.jpg');">
                    <div class="gallery-overlay">
                        <h3>Medical Equipment</h3>
                        <p>Advanced technology</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="medical-cta">
        <div class="container">
            <div class="cta-card">
                <div class="cta-content">
                    <h2>Ready to Transform Your Patient Experience?</h2>
                    <p>Join leading healthcare providers using our smart queue management system</p>
                    
                    <div class="cta-buttons">
                        <a href="/monitor" class="btn-cta-primary">
                            <i class="fas fa-play-circle"></i>
                            Start Live Demo
                        </a>
                        <a href="#" class="btn-cta-secondary">
                            <i class="fas fa-calendar-check"></i>
                            Schedule Consultation
                        </a>
                    </div>
                </div>
                
                <div class="cta-contact">
                    <div class="contact-info">
                        <i class="fas fa-phone-alt"></i>
                        <div>
                            <h4>Emergency Contact</h4>
                            <p>+238-0774</p>
                        </div>
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email Support</h4>
                            <p>tibungcodoctorshospital@yahoo.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="medical-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <i class="fas fa-hospital"></i>
                        <h3>Tibungco Doctors Hospital</h3>
                    </div>
                    <p>Delivering exceptional healthcare through innovation and compassion.</p>
                </div>
                
                <div class="footer-links">
                    <div class="link-group">
                        <h4>Quick Links</h4>
                        <a href="/monitor">Live Dashboard</a>
                        <a href="#">Department Status</a>
                        <a href="#">Patient Portal</a>
                    </div>

                </div>
            </div>
            
            <div class="footer-bottom">
                <p>© 2026 Tibungco Doctors Hospital. All rights reserved.</p>
                <div class="footer-social">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>
</div>

<style>
    :root {
        /* Medical Color Palette */
        --medical-primary: #2563eb;
        --medical-primary-light: #dbeafe;
        --medical-secondary: #0ea5e9;
        --medical-accent: #10b981;
        --medical-emergency: #ef4444;
        --medical-warning: #f59e0b;
        --medical-dark: #1e293b;
        --medical-light: #f8fafc;
        --medical-gray: #64748b;
        --medical-border: #e2e8f0;
        
        /* Status Colors */
        --status-waiting: #f59e0b;
        --status-in-progress: #3b82f6;
        --status-completed: #10b981;
        --status-emergency: #ef4444;
        
        /* Gradients */
        --gradient-medical: linear-gradient(135deg, #2563eb 0%, #0ea5e9 100%);
        --gradient-light: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        --gradient-emergency: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
        
        /* Shadows */
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        
        /* Border Radius */
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --radius-xl: 24px;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background-color: var(--medical-light);
        color: var(--medical-dark);
        line-height: 1.6;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    /* Header Styles */
    .hospital-header {
        background: white;
        border-bottom: 1px solid var(--medical-border);
        padding: 1rem 0;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: var(--shadow-sm);
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .hospital-logo {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .logo-icon {
        width: 50px;
        height: 50px;
        background: var(--gradient-medical);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }

    .logo-text h1 {
        font-size: 1.5rem;
        color: var(--medical-primary);
        margin-bottom: 0.25rem;
    }

    .logo-text p {
        font-size: 0.875rem;
        color: var(--medical-gray);
    }

    /* Main Hero Section */
    .medical-hero {
        padding: 4rem 0;
        background: white;
    }

    .hero-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 4rem;
        align-items: center;
        justify-content: center;
    }

    .hero-content {
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
    }

    .hero-title {
        font-size: 3rem;
        line-height: 1.2;
        margin-bottom: 1.5rem;
        color: var(--medical-dark);
    }

    .hero-title .highlight {
        color: var(--medical-primary);
        background: linear-gradient(120deg, var(--medical-primary-light) 0%, transparent 100%);
        padding: 0 0.5rem;
        border-radius: var(--radius-sm);
    }

    .hero-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
    }

    .btn-medical-primary {
        background: var(--gradient-medical);
        color: white;
        padding: 1rem 2rem;
        border-radius: var(--radius-md);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-medical-primary:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    /* Departments Section */
    .medical-departments {
        padding: 5rem 0;
        background: var(--medical-light);
    }

    .section-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .section-header h2 {
        font-size: 2.5rem;
        color: var(--medical-dark);
        margin-bottom: 1rem;
    }

    .section-header p {
        color: var(--medical-gray);
        font-size: 1.125rem;
    }

    .departments-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .department-card {
        background: white;
        border-radius: var(--radius-lg);
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
        border: 1px solid var(--medical-border);
        position: relative;
        overflow: hidden;
    }

    .department-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
        border-color: var(--medical-primary);
    }

    .dept-icon-container {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--dept-color), color-mix(in srgb, var(--dept-color), white 40%));
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 1.75rem;
        color: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .department-card h3 {
        color: var(--medical-dark);
        margin-bottom: 1.5rem;
        font-size: 1.25rem;
    }

    .dept-metrics {
        display: flex;
        justify-content: center;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .metric {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--medical-gray);
        font-size: 0.875rem;
    }

    .metric i {
        color: var(--medical-primary);
    }

    .dept-status {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        color: var(--medical-gray);
        font-size: 0.875rem;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--medical-accent);
        position: relative;
    }

    .status-dot.active::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: var(--medical-accent);
        opacity: 0.3;
        top: -4px;
        left: -4px;
        animation: pulse 2s infinite;
    }

    /* Gallery Section */
    .medical-gallery {
        padding: 5rem 0;
        background: white;
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        grid-template-rows: repeat(2, 250px);
        gap: 1.5rem;
    }

    .gallery-item {
        position: relative;
        border-radius: var(--radius-lg);
        overflow: hidden;
        background-size: cover;
        background-position: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .gallery-item.large {
        grid-column: span 2;
        grid-row: span 2;
    }

    .gallery-item:hover {
        transform: scale(1.02);
        box-shadow: var(--shadow-xl);
    }

    .gallery-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
        color: white;
        padding: 2rem;
        transform: translateY(100%);
        transition: transform 0.3s ease;
    }

    .gallery-item:hover .gallery-overlay {
        transform: translateY(0);
    }

    .gallery-overlay h3 {
        font-size: 1.25rem;
        margin-bottom: 0.5rem;
    }

    .gallery-overlay p {
        opacity: 0.9;
        font-size: 0.875rem;
    }

    /* CTA Section */
    .medical-cta {
        padding: 5rem 0;
        background: var(--gradient-medical);
    }

    .cta-card {
        background: white;
        border-radius: var(--radius-xl);
        padding: 4rem;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 4rem;
        box-shadow: var(--shadow-xl);
    }

    .cta-content h2 {
        font-size: 2.5rem;
        color: var(--medical-dark);
        margin-bottom: 1rem;
        line-height: 1.2;
    }

    .cta-content p {
        color: var(--medical-gray);
        font-size: 1.125rem;
        margin-bottom: 2rem;
    }

    .cta-buttons {
        display: flex;
        gap: 1rem;
    }

    .btn-cta-primary {
        background: var(--gradient-medical);
        color: white;
        padding: 1rem 2rem;
        border-radius: var(--radius-md);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-cta-primary:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .btn-cta-secondary {
        background: white;
        color: var(--medical-primary);
        padding: 1rem 2rem;
        border-radius: var(--radius-md);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid var(--medical-primary);
    }

    .btn-cta-secondary:hover {
        background: var(--medical-primary-light);
        transform: translateY(-2px);
    }

    .cta-contact {
        display: flex;
        flex-direction: column;
        gap: 2rem;
        padding-left: 3rem;
        border-left: 2px solid var(--medical-border);
    }

    .contact-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .contact-info i {
        font-size: 1.5rem;
        color: var(--medical-primary);
        background: var(--medical-primary-light);
        padding: 1rem;
        border-radius: var(--radius-md);
    }

    .contact-info h4 {
        color: var(--medical-dark);
        margin-bottom: 0.25rem;
    }

    .contact-info p {
        color: var(--medical-gray);
        font-size: 0.875rem;
    }

    /* Footer */
    .medical-footer {
        background: var(--medical-dark);
        color: white;
        padding: 4rem 0 2rem;
    }

    .footer-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 4rem;
        margin-bottom: 3rem;
    }

    .footer-logo {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .footer-logo i {
        font-size: 2rem;
        color: var(--medical-primary-light);
    }

    .footer-logo h3 {
        color: white;
        font-size: 1.5rem;
    }

    .footer-brand p {
        color: #94a3b8;
        max-width: 400px;
        line-height: 1.8;
    }

    .footer-links {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 3rem;
    }

    .link-group h4 {
        color: white;
        margin-bottom: 1.5rem;
        font-size: 1.125rem;
    }

    .link-group a {
        display: block;
        color: #94a3b8;
        text-decoration: none;
        margin-bottom: 0.75rem;
        transition: color 0.3s ease;
    }

    .link-group a:hover {
        color: white;
    }

    .footer-bottom {
        border-top: 1px solid #334155;
        padding-top: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .footer-bottom p {
        color: #94a3b8;
    }

    .footer-social {
        display: flex;
        gap: 1rem;
    }

    .footer-social a {
        color: #94a3b8;
        font-size: 1.25rem;
        transition: color 0.3s ease;
    }

    .footer-social a:hover {
        color: white;
    }

    /* Animations */
    @keyframes pulse {
        0%, 100% { opacity: 0.3; }
        50% { opacity: 0.5; }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .cta-card {
            grid-template-columns: 1fr;
            gap: 3rem;
        }
        
        .cta-contact {
            padding-left: 0;
            padding-top: 3rem;
            border-left: none;
            border-top: 2px solid var(--medical-border);
        }
        
        .gallery-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
        
        .hero-title {
            font-size: 2.25rem;
        }
        
        .hero-buttons {
            flex-direction: column;
        }
        
        .btn-medical-primary,
        .btn-cta-primary,
        .btn-cta-secondary {
            width: 100%;
            justify-content: center;
        }
        
        .departments-grid {
            grid-template-columns: 1fr;
        }
        
        .footer-content {
            grid-template-columns: 1fr;
            gap: 3rem;
        }
        
        .footer-links {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        
        .footer-bottom {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
        
        .gallery-grid {
            grid-template-columns: 1fr;
            grid-template-rows: auto;
        }
        
        .gallery-item.large {
            grid-column: span 1;
            grid-row: span 1;
            height: 300px;
        }
        
        .gallery-item {
            height: 200px;
        }
    }

    @media (max-width: 480px) {
        .container {
            padding: 0 1rem;
        }
        
        .hero-title {
            font-size: 1.875rem;
        }
        
        .cta-card {
            padding: 2rem;
        }
        
        .department-card {
            padding: 1.5rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Department card hover effect
        const departmentCards = document.querySelectorAll('.department-card');
        departmentCards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                const icon = card.querySelector('.dept-icon-container');
                icon.style.transform = 'scale(1.1) rotate(5deg)';
            });
            
            card.addEventListener('mouseleave', () => {
                const icon = card.querySelector('.dept-icon-container');
                icon.style.transform = 'scale(1) rotate(0deg)';
            });
        });

        // Gallery item click handler
        const galleryItems = document.querySelectorAll('.gallery-item');
        galleryItems.forEach(item => {
            item.addEventListener('click', () => {
                const overlay = item.querySelector('.gallery-overlay');
                overlay.style.transform = overlay.style.transform === 'translateY(0px)' ? 
                    'translateY(100%)' : 'translateY(0)';
            });
        });

        // Add scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe all cards and sections
        const animatedElements = document.querySelectorAll('.department-card');
        animatedElements.forEach(el => {
            el.style.opacity = '0';
            observer.observe(el);
        });

        // Emergency button pulse effect
        const emergencyDept = document.querySelector('.department-card:first-child');
        if (emergencyDept) {
            setInterval(() => {
                emergencyDept.style.boxShadow = '0 0 0 0 rgba(239, 68, 68, 0.7)';
                setTimeout(() => {
                    emergencyDept.style.boxShadow = '0 0 0 10px rgba(239, 68, 68, 0)';
                }, 300);
            }, 2000);
        }
    });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
@endsection