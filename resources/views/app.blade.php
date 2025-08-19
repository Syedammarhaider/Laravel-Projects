@extends('layouts.main')

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const menuToggle = document.getElementById('menuToggle');
    const navBar = document.querySelector('.nav-bar ul');
    const hamburger = document.querySelector('.hamburger');
    
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            navBar.classList.toggle('active');
            hamburger.classList.toggle('active');
            document.body.classList.toggle('menu-open');
        });
    }
    
    // Close menu when clicking on a nav link
    document.querySelectorAll('.nav-bar ul li a').forEach(link => {
        link.addEventListener('click', () => {
            navBar.classList.remove('active');
            hamburger.classList.remove('active');
            document.body.classList.remove('menu-open');
        });
    });
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 80, // Adjust for fixed header
                    behavior: 's'
                });
            }
        });
    });
    
    // Hide mobile menu on window resize (if resized to desktop)
    window.addEventListener('resize', function() {
        if (window.innerWidth > 992) {
            navBar.classList.remove('active');
            hamburger.classList.remove('active');
            document.body.classList.remove('menu-open');
        }
    });
});
</script>
@endpush

<style>
    /* Force show menu toggle button and ensure proper layering */
    .menu-toggle {
        position: fixed !important;
        top: 20px !important;
        left: 20px !important;
        z-index: 9999 !important;
        background: linear-gradient(45deg, #ff6f61, #00f0ff) !important;
        border: none !important;
        color: white !important;
        width: 50px !important;
        height: 50px !important;
        border-radius: 20% !important;
        cursor : pointer  !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 1.5rem !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3) !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    .menu-toggle i {
        color: white !important;
    }

    /* Ensure header and nav-bar don't overlap toggle */
    #header, .nav-bar, .nav-list {
        z-index: 1 !important;
    }

    /* Ensure content is visible */
    .main-content {
        z-index: 1;
        position: relative;
    }
</style>

@section('content')
    <!-- Drawer Toggle Button -->
    <button class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Header Section -->
    <section id="header">
        <div class="header container">
            <div class="nav-bar">
                <div class="brand">
                    <a href="#hero">
                        <h1 style="margin-left:45px;"><span>S</span>yed <span>A</span>mmar <span>H</span>aider</h1>
                    </a>
                </div>
               
            
                <ul style="display:flex; flex-direction:row; justify-content:center; gap:min(2vw, 2rem); list-style:none; padding:min(2vw, 1rem); margin:0; border-radius:min(1.5vw, 0.75rem); flex-wrap:wrap; width:100%; box-sizing:border-box;">
  <li><a href="#hero" style="color:white !important; text-decoration:none; font-size:min(3.5vw, 1.2rem); font-weight:600; position:relative; padding:min(1vw, 0.5rem) 0; transition:color 0.3s, transform 0.3s; display:inline-block;">Home</a></li>
  <li><a href="#services" style="color:white !important; text-decoration:none; font-size:min(3.5vw, 1.2rem); font-weight:600; position:relative; padding:min(1vw, 0.5rem) 0; transition:color 0.3s, transform 0.3s; display:inline-block;">Services</a></li>
  <li><a href="#projects" style="color:white !important; text-decoration:none; font-size:min(3.5vw, 1.2rem); font-weight:600; position:relative; padding:min(1vw, 0.5rem) 0; transition:color 0.3s, transform 0.3s; display:inline-block;">Projects</a></li>
  <li><a href="#about" style="color:white !important; text-decoration:none; font-size:min(3.5vw, 1.2rem); font-weight:600; position:relative; padding:min(1vw, 0.5rem) 0; transition:color 0.3s, transform 0.3s; display:inline-block;">About</a></li>
  <li><a href="#contact" style="color:white !important; text-decoration:none; font-size:min(3.5vw, 1.2rem); font-weight:600; position:relative; padding:min(1vw, 0.5rem) 0; transition:color 0.3s, transform 0.3s; display:inline-block;">Contact</a></li>
</ul>

            </div>
        </div>
    </section>

    <!-- Hero Section -->
    <section id="hero">
        <div class="hero container">
            <div>
                <h1>Hello, <span></span></h1>
                <h1>My Name is <span></span></h1>
                <h1>Syed Ammar Haider <span></span></h1>
                <a href="#projects" type="button" class="cta">Portfolio</a>
            </div>
        </div>
    </section>

    <!-- Service Section -->
    <section id="services">
        <div class="services container">
            <div class="service-top">
                <h1 class="section-title">Serv<span>i</span>ces</h1>
                <p>I provide various web development services including front-end and back-end development, responsive design, and web application development. My goal is to create beautiful, functional, and user-friendly websites that help businesses grow online.</p>
            </div>
            <div class="service-bottom">
                <div class="service-item">
                    <div class="icon"><img src="{{ asset('images/web.jpg') }}" alt="Web Design"></div>
                    <h2>React Native</h2>
           <p>I am an experienced React Native developer with a strong background in building and deploying high-performance cross-platform mobile applications for both Android and iOS. </p>    </div>
                <div class="service-item">
                    <div class="icon"><img src="{{ asset('images/html.jpg') }}" alt="HTML/CSS"></div>
                    <h2>HTML/CSS</h2>
                    <p>Clean, semantic HTML5 and CSS3 coding that follows best practices. I ensure cross-browser compatibility and mobile responsiveness in all my projects.</p>
                </div>
                <div class="service-item">
                    <div class="icon"><img src="{{ asset('images/js.png') }}" alt="JavaScript"></div>
                    <h2>JavaScript</h2>
                    <p>Interactive and dynamic web applications using modern JavaScript (ES6+). I create smooth animations, form validations, and AJAX requests for seamless user experiences.</p>
                </div>
                <div class="service-item">
                    <div class="icon"><img src="{{ asset('images/laravel.png') }}" alt="Laravel"></div>
                    <h2>Laravel</h2>
                    <p>Robust back-end development using Laravel framework. I build secure, scalable, and maintainable web applications with clean architecture and modern PHP practices.</p>
                </div>
            </div>
        </div>
    </section>

   <!-- Projects Section -->
<section id="projects">
    <div class="projects container">
        <div class="projects-header">
            <h1 class="section-title">Recent <span>Projects</span></h1>
        </div>
        <div class="all-projects">
            <div class="project-item">
                <div class="project-info">
                    <h1 style="font-size: min(5vw, 2.5rem); margin-bottom: min(2vw, 1.5rem); font-weight: 700; letter-spacing: min(0.2vw, 0.1rem); text-transform: capitalize;">Hover board</h1>
                    <h2 style="font-size: min(3.5vw, 1.8rem); margin-bottom: min(2vw, 1.5rem); font-weight: 600; color: #00f0ff;">Engaging Learning Experience</h2>
                    <p style="font-size: min(3vw, 1.5rem); line-height: 1.8; opacity: 0.9;">A hover board is a grid of color-changing squares built with HTML, CSS, and JavaScript. When the user hovers over a square, its color changes randomly or to a preset color. CSS handles the styling and transition effects for smooth animations. JavaScript detects the hover event and updates each square’s background color. It’s a fun project to practice DOM manipulation, event handling, and dynamic styling.</p>
                </div>
                <div class="project-img">
                    <img src="{{ asset('images/hover.png') }}" alt="hover board" style="width: 100%; height: min(60vw, 600px); object-fit: cover; object-position: center; transition: transform 0.7s ease, filter 0.7s ease; display: block; border: 4px solid #00f0ff; border-radius: min(2vw, 1rem);">
                </div>
            </div>
            <div class="project-item">
                <div class="project-info">
                    <h1 style="font-size: min(5vw, 2.5rem); margin-bottom: min(2vw, 1.5rem); font-weight: 700; letter-spacing: min(0.2vw, 0.1rem); text-transform: capitalize;">Alarm</h1>
                    <h2 style="font-size: min(3.5vw, 1.8rem); margin-bottom: min(2vw, 1.5rem); font-weight: 600; color: #00f0ff;">Clock Alarm</h2>
                    <p style="font-size: min(3vw, 1.5rem); line-height: 1.8; opacity: 0.9;">Allow users to input a time (in seconds) via a form. Trigger an alert when the time elapses using setTimeout. Be implemented in 5 lines of JavaScript for core functionality. Use Bootstrap for styling, consistent with your e-commerce project.</p>
                </div>
                <div class="project-img">
                    <img src="{{ asset('images/alarm.png') }}" alt="Alarm" style="width: 100%; height: min(60vw, 600px); object-fit: cover; object-position: center; transition: transform 0.7s ease, filter 0.7s ease; display: block; border: 4px solid #00f0ff; border-radius: min(2vw, 1rem);">
                </div>
            </div>
            <div class="project-item">
                <div class="project-info">
                    <h1 style="font-size: min(5vw, 2.5rem); margin-bottom: min(2vw, 1.5rem); font-weight: 700; letter-spacing: min(0.2vw, 0.1rem); text-transform: capitalize;">Input Waves</h1>
                    <h2 style="font-size: min(3.5vw, 1.8rem); margin-bottom: min(2vw, 1.5rem); font-weight: 600; color: #00f0ff;">Show Waves</h2>
                    <p style="font-size: min(3vw, 1.5rem); line-height: 1.8; opacity: 0.9;">When we click, showing waves means displaying a ripple or wave-like animation at the click point. This effect is often used in buttons to give visual feedback to the user. CSS animations or JavaScript can be used to create and control the wave effect. The wave expands from the click location, usually fading out as it grows. Such effects enhance interactivity and make the interface feel more responsive and polished.</p>
                </div>
                <div class="project-img">
                    <img src="{{ asset('images/inputwave.png') }}" alt="Input Waves" style="width: 100%; height: min(60vw, 600px); object-fit: cover; object-position: center; transition: transform 0.7s ease, filter 0.7s ease; display: block; border: 4px solid #00f0ff; border-radius: min(2vw, 1rem);">
                </div>
            </div>
            <div class="project-item">
                <div class="project-info">
                    <h1 style="font-size: min(5vw, 2.5rem); margin-bottom: min(2vw, 1.5rem); font-weight: 700; letter-spacing: min(0.2vw, 0.1rem); text-transform: capitalize;">Navigation</h1>
                    <h2 style="font-size: min(3.5vw, 1.8rem); margin-bottom: min(2vw, 1.5rem); font-weight: 600; color: #00f0ff;">Navigate with one Click</h2>
                    <p style="font-size: min(3vw, 1.5rem); line-height: 1.8; opacity: 0.9;">ChatGPT said: When you click a link on a website, something happens behind the scenes. The link contains an address called a URL. This URL tells the browser where to go next. Once you click, the browser reads the URL and sends a request to that address. If the page exists, the browser loads it for you. The content on the screen changes to the new page. This process is called navigation. It helps you move from one page to another on a website.</p>
                </div>
                <div class="project-img">
                    <img src="{{ asset('images/navi3.png') }}" alt="Navigation" style="width: 100%; height: min(60vw, 600px); object-fit: cover; object-position: center; transition: transform 0.7s ease, filter 0.7s ease; display: block; border: 4px solid #00f0ff; border-radius: min(2vw, 1rem);">
                </div>
            </div>
            <div class="project-item">
                <div class="project-info">
                    <h1 style="font-size: min(5vw, 2.5rem); margin-bottom: min(2vw, 1.5rem); font-weight: 700; letter-spacing: min(0.2vw, 0.1rem); text-transform: capitalize;">Scroll Animation</h1>
                    <h2 style="font-size: min(3.5vw, 1.8rem); margin-bottom: min(2vw, 1.5rem); font-weight: 600; color: #00f0ff;">Scroll</h2>
                    <p style="font-size: min(3vw, 1.5rem); line-height: 1.8; opacity: 0.9;">When you scroll down a webpage, animations can start automatically. This happens when certain elements come into view. Web developers use JavaScript or CSS to trigger these effects. Animations can include fade-ins, slide-ins, or zoom effects. It makes the website look more dynamic and engaging. Looking so awesome and wonderful.</p>
                </div>
                <div class="project-img">
                    <img src="{{ asset('images/scroll.png') }}" alt="Scroll Animation" style="width: 100%; height: min(60vw, 600px); object-fit: cover; object-position: center; transition: transform 0.7s ease, filter 0.7s ease; display: block; border: 4px solid #00f0ff; border-radius: min(2vw, 1rem);">
                </div>
            </div>
        </div>
    </div>
</section>
    <!-- About Section -->
    <section id="about">
        <div class="about container">
            <div class="col-left">
                <div class="about-img">
                    <img src="{{ asset('images/syed.jpg') }}" alt="img">
                </div>
            </div>
            <div class="col-right">
                <h1 class="section-title">About <span>me</span></h1>
                <h2>Front End Developer</h2>
                <p>A Front End Developer builds the part of a website users see and interact with. They use HTML to structure content on the page. CSS is used to style and design the layout, colors, and fonts. JavaScript adds interactivity like buttons, sliders, and animations. They ensure websites work well on phones, tablets, and computers. Front End Developers often use frameworks like React, Vue, or Angular. They work closely with designers to turn mockups into real websites. They also test sites on different browsers to make sure everything looks right. Good front end developers write clean, organized, and reusable code.</p>
                <a href="./assets/my-cv.pdf" download class="cta">Download Resume</a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <div class="contact container">
            <div>
                <h1 class="section-title">Contact <span>info</span></h1>
            </div>
            <div class="contact-items">
                <div class="contact-item">
                    <div class="icon"><img src="data:image/jpeg;base64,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" /></div>
                    <div class="contact-info">
                        <h1>Phone</h1>
                        <h2>+92 321 4499478</h2>
                        <h2>+92 345 1213830</h2>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="icon"><img src="data:image/png;base64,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" /></div>
                    <div class="contact-info">
                        <h1>Email</h1>
                        <h2>syedammar496539@gmail.com</h2>
                        <h2>saeedammar496539@gmail.com</h2>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="icon"><img src="https://img.icons8.com/bubbles/100/000000/map-marker.png" /></div>
                    <div class="contact-info">
                        <h1>Address</h1>
                        <h2>Insaf City, Pattoki, District Kasur, Province Punjab, Country Pakistan</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <section id="footer">
        <div class="footer container">
            <div class="brand">
                <h1><span>S</span>yed <span>A</span>mmar <span>H</span>aider</h1>
            </div>
            <h2>Your Complete Web Solution</h2>
            <div class="social-icon">
                <div class="social-item">
                    <a href="https://www.facebook.com/share/1LzG7xangW/?mibextid=wwXIfr" target="_blank" aria-label="Facebook">
                        <ion-icon name="logo-facebook"></ion-icon>
                    </a>
                </div>
                <div class="social-item">
                    <a href="https://x.com/syed_ammar_45?s=21" target="_blank" aria-label="Twitter">
                        <ion-icon name="logo-twitter"></ion-icon>
                    </a>
                </div>
                <div class="social-item">
                    <a href="https://www.instagram.com/ammar_sigma1?igsh=cmppdmhoN2pybzR1&utm_source=qr" target="_blank" aria-label="Instagram">
                        <ion-icon name="logo-instagram"></ion-icon>
                    </a>
                </div>
                <div class="social-item">
                    <a href="https://youtube.com/@ourlifeandrules?si=TvMy-p2NnbzZj1Hp" target="_blank" aria-label="YouTube">
                        <ion-icon name="logo-youtube"></ion-icon>
                    </a>
                </div>
            </div>
            <p>Copyright © 2025 AMMAR. All rights reserved</p>
        </div>
    </section>

    <script src="{{ asset('js/app.js') }}"></script>
@endsection