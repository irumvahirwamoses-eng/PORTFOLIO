<?php
$pageTitle = "Irumva Hirwa Moses | Full Stack Developer";
$metaDescription = "Professional Full Stack Developer based in Kigali, Rwanda. Specializing in web development, mobile apps, and scalable solutions.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $metaDescription; ?>">
    <meta name="keywords" content="Full Stack Developer, Web Developer, PHP, JavaScript, React, Node.js, Rwanda, Kigali">
    <meta name="author" content="Irumva Hirwa Moses">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body data-bs-spy="scroll" data-bs-target="#navbar" data-bs-offset="100">

    <nav id="navbar" class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#hero">
                <span class="brand-text">H<span class="brand-dot">.</span>M</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="toggler-icon"></span>
                <span class="toggler-icon"></span>
                <span class="toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#hero">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="#experience">Experience</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="hero" class="hero-section">
        <div class="hero-bg-animation">
            <div class="floating-shape shape-1"></div>
            <div class="floating-shape shape-2"></div>
            <div class="floating-shape shape-3"></div>
            <div class="floating-shape shape-4"></div>
            <div class="floating-shape shape-5"></div>
        </div>
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-7">
                    <p class="hero-greeting" data-aos="fade-up" data-aos-delay="200">Hello, I'm</p>
                    <h1 class="hero-name" data-aos="fade-up" data-aos-delay="400">Irumva Hirwa <span class="text-gradient">Moses</span></h1>
                    <div class="hero-title-wrapper" data-aos="fade-up" data-aos-delay="600">
                        <span class="hero-prefix">I build </span>
                        <span class="typing-text" id="typingText"></span>
                        <span class="typing-cursor">|</span>
                    </div>
                    <p class="hero-description" data-aos="fade-up" data-aos-delay="800">
                        A passionate Full Stack Developer crafting innovative digital solutions with clean code and creative design. 
                        Based in <span class="text-gradient">Kigali, Rwanda</span>, delivering excellence globally.
                    </p>
                    <div class="hero-buttons" data-aos="fade-up" data-aos-delay="1000">
                        <a href="#projects" class="btn btn-primary-custom me-3">
                            <i class="fas fa-rocket me-2"></i>View My Work
                        </a>
                        <a href="#contact" class="btn btn-outline-custom">
                            <i class="fas fa-paper-plane me-2"></i>Let's Talk
                        </a>
                    </div>
                    <div class="hero-social" data-aos="fade-up" data-aos-delay="1200">
                        <a href="https://github.com/" target="_blank" class="social-link" aria-label="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="https://linkedin.com/" target="_blank" class="social-link" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://twitter.com/" target="_blank" class="social-link" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="mailto:irumvahirwamoses001@gmail.com" class="social-link" aria-label="Email">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block" data-aos="fade-left" data-aos-delay="600">
                    <div class="hero-image-wrapper">
                        <div class="hero-image-border"></div>
                        <div class="hero-image">
                            <div class="placeholder-avatar">
                                <i class="fas fa-user-tie"></i>
                            </div>
                        </div>
                        <div class="floating-badge badge-code">
                            <i class="fas fa-code"></i>
                            <span>Developer</span>
                        </div>
                        <div class="floating-badge badge-design">
                            <i class="fas fa-palette"></i>
                            <span>Designer</span>
                        </div>
                        <div class="floating-badge badge-problem">
                            <i class="fas fa-lightbulb"></i>
                            <span>Problem Solver</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a href="#about" class="scroll-indicator">
            <div class="mouse">
                <div class="wheel"></div>
            </div>
            <span>Scroll Down</span>
        </a>
    </section>

    <section id="about" class="about-section section-padding">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-subtitle">Get To Know</span>
                <h2 class="section-title">About Me</h2>
                <div class="title-line"></div>
            </div>
            <div class="row align-items-center g-5">
                <div class="col-lg-5" data-aos="fade-right" data-aos-delay="200">
                    <div class="about-image-container">
                        <div class="about-image-frame">
                            <div class="about-placeholder">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                            <div class="experience-badge">
                                <span class="exp-number">3+</span>
                                <span class="exp-text">Years<br>Experience</span>
                            </div>
                        </div>
                        <div class="about-pattern"></div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left" data-aos-delay="300">
                    <h3 class="about-heading">
                        A Dedicated <span class="text-gradient">Full Stack Developer</span> Based in Kigali
                    </h3>
                    <p class="about-text">
                        I'm a passionate Full Stack Developer with a strong foundation in both frontend and backend technologies. 
                        I specialize in building scalable web applications, responsive websites, and innovative digital solutions 
                        that drive business growth and enhance user experiences.
                    </p>
                    <p class="about-text">
                        With expertise spanning <strong>PHP, JavaScript, Python, React, Node.js</strong>, and modern frameworks, 
                        I transform complex problems into elegant, user-friendly applications. My approach combines technical 
                        excellence with creative thinking to deliver solutions that exceed expectations.
                    </p>
                    <div class="about-info-grid">
                        <div class="info-item">
                            <span class="info-label">Name:</span>
                            <span class="info-value">Irumva Hirwa Moses</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email:</span>
                            <span class="info-value">irumvahirwamoses001@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Phone:</span>
                            <span class="info-value">0794986925</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Location:</span>
                            <span class="info-value">Kigali, Rwanda</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Availability:</span>
                            <span class="info-value available">Open to Opportunities</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Languages:</span>
                            <span class="info-value">English, French, Kinyarwanda</span>
                        </div>
                    </div>
                    <div class="about-buttons mt-4">
                        <a href="#contact" class="btn btn-primary-custom">
                            <i class="fas fa-download me-2"></i>Download CV
                        </a>
                        <a href="#contact" class="btn btn-outline-custom ms-3">
                            <i class="fas fa-comments me-2"></i>Hire Me
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="skills" class="skills-section section-padding">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-subtitle">What I Know</span>
                <h2 class="section-title">Technical Skills</h2>
                <div class="title-line"></div>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="skill-card">
                        <div class="skill-icon"><i class="fab fa-html5"></i></div>
                        <h4>HTML5 & CSS3</h4>
                        <div class="skill-bar"><div class="skill-progress" data-width="95"></div></div>
                        <span class="skill-percent">95%</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="skill-card">
                        <div class="skill-icon"><i class="fab fa-js-square"></i></div>
                        <h4>JavaScript</h4>
                        <div class="skill-bar"><div class="skill-progress" data-width="90"></div></div>
                        <span class="skill-percent">90%</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="skill-card">
                        <div class="skill-icon"><i class="fab fa-php"></i></div>
                        <h4>PHP</h4>
                        <div class="skill-bar"><div class="skill-progress" data-width="88"></div></div>
                        <span class="skill-percent">88%</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="skill-card">
                        <div class="skill-icon"><i class="fab fa-react"></i></div>
                        <h4>React.js</h4>
                        <div class="skill-bar"><div class="skill-progress" data-width="85"></div></div>
                        <span class="skill-percent">85%</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="500">
                    <div class="skill-card">
                        <div class="skill-icon"><i class="fab fa-node-js"></i></div>
                        <h4>Node.js</h4>
                        <div class="skill-bar"><div class="skill-progress" data-width="82"></div></div>
                        <span class="skill-percent">82%</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="600">
                    <div class="skill-card">
                        <div class="skill-icon"><i class="fab fa-bootstrap"></i></div>
                        <h4>Bootstrap</h4>
                        <div class="skill-bar"><div class="skill-progress" data-width="92"></div></div>
                        <span class="skill-percent">92%</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="700">
                    <div class="skill-card">
                        <div class="skill-icon"><i class="fas fa-database"></i></div>
                        <h4>MySQL / MongoDB</h4>
                        <div class="skill-bar"><div class="skill-progress" data-width="80"></div></div>
                        <span class="skill-percent">80%</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="800">
                    <div class="skill-card">
                        <div class="skill-icon"><i class="fab fa-git-alt"></i></div>
                        <h4>Git / GitHub</h4>
                        <div class="skill-bar"><div class="skill-progress" data-width="87"></div></div>
                        <span class="skill-percent">87%</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="150">
                    <div class="skill-card">
                        <div class="skill-icon"><i class="fab fa-python"></i></div>
                        <h4>Python</h4>
                        <div class="skill-bar"><div class="skill-progress" data-width="78"></div></div>
                        <span class="skill-percent">78%</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="250">
                    <div class="skill-card">
                        <div class="skill-icon"><i class="fab fa-laravel"></i></div>
                        <h4>Laravel</h4>
                        <div class="skill-bar"><div class="skill-progress" data-width="75"></div></div>
                        <span class="skill-percent">75%</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="350">
                    <div class="skill-card">
                        <div class="skill-icon"><i class="fab fa-figma"></i></div>
                        <h4>UI/UX Design</h4>
                        <div class="skill-bar"><div class="skill-progress" data-width="72"></div></div>
                        <span class="skill-percent">72%</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="450">
                    <div class="skill-card">
                        <div class="skill-icon"><i class="fas fa-mobile-alt"></i></div>
                        <h4>Responsive Design</h4>
                        <div class="skill-bar"><div class="skill-progress" data-width="93"></div></div>
                        <span class="skill-percent">93%</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="projects" class="projects-section section-padding">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-subtitle">My Recent Work</span>
                <h2 class="section-title">Featured Projects</h2>
                <div class="title-line"></div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="project-card">
                        <div class="project-image">
                            <div class="project-placeholder"><i class="fas fa-shopping-cart"></i></div>
                            <div class="project-overlay">
                                <a href="#" class="project-link"><i class="fas fa-external-link-alt"></i></a>
                                <a href="#" class="project-code"><i class="fab fa-github"></i></a>
                            </div>
                        </div>
                        <div class="project-content">
                            <h3>E-Commerce Platform</h3>
                            <p>Full-stack e-commerce solution with payment integration, admin dashboard, and inventory management system.</p>
                            <div class="project-tech">
                                <span class="tech-tag">PHP</span>
                                <span class="tech-tag">MySQL</span>
                                <span class="tech-tag">Bootstrap</span>
                                <span class="tech-tag">Stripe</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="project-card">
                        <div class="project-image">
                            <div class="project-placeholder"><i class="fas fa-tasks"></i></div>
                            <div class="project-overlay">
                                <a href="#" class="project-link"><i class="fas fa-external-link-alt"></i></a>
                                <a href="#" class="project-code"><i class="fab fa-github"></i></a>
                            </div>
                        </div>
                        <div class="project-content">
                            <h3>Task Management App</h3>
                            <p>Collaborative task management tool with real-time updates, team assignments, and progress tracking.</p>
                            <div class="project-tech">
                                <span class="tech-tag">React</span>
                                <span class="tech-tag">Node.js</span>
                                <span class="tech-tag">Socket.io</span>
                                <span class="tech-tag">MongoDB</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="project-card">
                        <div class="project-image">
                            <div class="project-placeholder"><i class="fas fa-blog"></i></div>
                            <div class="project-overlay">
                                <a href="#" class="project-link"><i class="fas fa-external-link-alt"></i></a>
                                <a href="#" class="project-code"><i class="fab fa-github"></i></a>
                            </div>
                        </div>
                        <div class="project-content">
                            <h3>Content Management System</h3>
                            <p>Custom CMS with drag-and-drop editor, role-based access, SEO optimization, and analytics dashboard.</p>
                            <div class="project-tech">
                                <span class="tech-tag">Laravel</span>
                                <span class="tech-tag">Vue.js</span>
                                <span class="tech-tag">MySQL</span>
                                <span class="tech-tag">Redis</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="project-card">
                        <div class="project-image">
                            <div class="project-placeholder"><i class="fas fa-utensils"></i></div>
                            <div class="project-overlay">
                                <a href="#" class="project-link"><i class="fas fa-external-link-alt"></i></a>
                                <a href="#" class="project-code"><i class="fab fa-github"></i></a>
                            </div>
                        </div>
                        <div class="project-content">
                            <h3>Restaurant Ordering System</h3>
                            <p>Online food ordering platform with real-time order tracking, payment processing, and restaurant dashboard.</p>
                            <div class="project-tech">
                                <span class="tech-tag">PHP</span>
                                <span class="tech-tag">JavaScript</span>
                                <span class="tech-tag">MySQL</span>
                                <span class="tech-tag">API</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                    <div class="project-card">
                        <div class="project-image">
                            <div class="project-placeholder"><i class="fas fa-chart-line"></i></div>
                            <div class="project-overlay">
                                <a href="#" class="project-link"><i class="fas fa-external-link-alt"></i></a>
                                <a href="#" class="project-code"><i class="fab fa-github"></i></a>
                            </div>
                        </div>
                        <div class="project-content">
                            <h3>Analytics Dashboard</h3>
                            <p>Interactive data visualization dashboard with real-time metrics, custom reports, and export functionality.</p>
                            <div class="project-tech">
                                <span class="tech-tag">React</span>
                                <span class="tech-tag">D3.js</span>
                                <span class="tech-tag">Node.js</span>
                                <span class="tech-tag">PostgreSQL</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                    <div class="project-card">
                        <div class="project-image">
                            <div class="project-placeholder"><i class="fas fa-hospital"></i></div>
                            <div class="project-overlay">
                                <a href="#" class="project-link"><i class="fas fa-external-link-alt"></i></a>
                                <a href="#" class="project-code"><i class="fab fa-github"></i></a>
                            </div>
                        </div>
                        <div class="project-content">
                            <h3>Hospital Management System</h3>
                            <p>Comprehensive healthcare management system with patient records, appointment scheduling, and billing.</p>
                            <div class="project-tech">
                                <span class="tech-tag">Laravel</span>
                                <span class="tech-tag">MySQL</span>
                                <span class="tech-tag">Bootstrap</span>
                                <span class="tech-tag">Chart.js</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="700">
                <a href="https://github.com/" target="_blank" class="btn btn-outline-custom">
                    <i class="fab fa-github me-2"></i>View More on GitHub
                </a>
            </div>
        </div>
    </section>

    <section id="experience" class="experience-section section-padding">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-subtitle">My Journey</span>
                <h2 class="section-title">Experience & Education</h2>
                <div class="title-line"></div>
            </div>
            <div class="row g-5">
                <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                    <h3 class="timeline-heading"><i class="fas fa-briefcase me-2"></i>Work Experience</h3>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <span class="timeline-date">2023 - Present</span>
                                <h4>Full Stack Developer</h4>
                                <p class="timeline-company">Freelance / Remote</p>
                                <p class="timeline-description">
                                    Developing full-stack web applications for international clients. 
                                    Specializing in PHP, React, and Node.js solutions with focus on performance and scalability.
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <span class="timeline-date">2022 - 2023</span>
                                <h4>Web Developer</h4>
                                <p class="timeline-company">Tech Startup, Kigali</p>
                                <p class="timeline-description">
                                    Built and maintained web applications using modern frameworks. 
                                    Collaborated with cross-functional teams to deliver high-quality digital products.
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <span class="timeline-date">2021 - 2022</span>
                                <h4>Junior Developer</h4>
                                <p class="timeline-company">Software Company, Rwanda</p>
                                <p class="timeline-description">
                                    Started professional journey building websites and web applications. 
                                    Gained hands-on experience with PHP, JavaScript, and database management.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                    <h3 class="timeline-heading"><i class="fas fa-graduation-cap me-2"></i>Education & Certifications</h3>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <span class="timeline-date">2020 - 2024</span>
                                <h4>Bachelor's in Computer Science</h4>
                                <p class="timeline-company">University of Rwanda</p>
                                <p class="timeline-description">
                                    Focused on software engineering, data structures, algorithms, and web development. 
                                    Graduated with honors and completed multiple capstone projects.
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <span class="timeline-date">2023</span>
                                <h4>Full Stack Web Development</h4>
                                <p class="timeline-company">Udemy / Coursera</p>
                                <p class="timeline-description">
                                    Completed advanced courses in MERN stack, PHP/Laravel, and modern JavaScript frameworks. 
                                    Built 20+ projects during the certification programs.
                                </p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <span class="timeline-date">2022</span>
                                <h4>AWS Cloud Practitioner</h4>
                                <p class="timeline-company">Amazon Web Services</p>
                                <p class="timeline-description">
                                    Certified in cloud fundamentals, AWS services, security, and architecture. 
                                    Equipped to build and deploy scalable cloud solutions.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="testimonials" class="testimonials-section section-padding">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-subtitle">What People Say</span>
                <h2 class="section-title">Testimonials</h2>
                <div class="title-line"></div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="testimonial-card">
                        <div class="testimonial-quote"><i class="fas fa-quote-left"></i></div>
                        <p class="testimonial-text">
                            "Moses delivered an exceptional e-commerce platform that exceeded our expectations. 
                            His attention to detail and problem-solving skills are truly remarkable. Highly recommended!"
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar"><i class="fas fa-user"></i></div>
                            <div class="author-info">
                                <h5>Jean Pierre M.</h5>
                                <span>CEO, TechVentures Rwanda</span>
                            </div>
                        </div>
                        <div class="testimonial-rating">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="testimonial-card">
                        <div class="testimonial-quote"><i class="fas fa-quote-left"></i></div>
                        <p class="testimonial-text">
                            "Working with Moses was a fantastic experience. He transformed our outdated website into a 
                            modern, responsive platform that significantly increased our user engagement."
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar"><i class="fas fa-user"></i></div>
                            <div class="author-info">
                                <h5>Sarah K.</h5>
                                <span>Marketing Director, GlobalTech</span>
                            </div>
                        </div>
                        <div class="testimonial-rating">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="testimonial-card">
                        <div class="testimonial-quote"><i class="fas fa-quote-left"></i></div>
                        <p class="testimonial-text">
                            "Moses is a talented developer who consistently delivers high-quality work on time. 
                            His full-stack expertise and communication skills make him an invaluable team member."
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar"><i class="fas fa-user"></i></div>
                            <div class="author-info">
                                <h5>David N.</h5>
                                <span>CTO, StartupHub Africa</span>
                            </div>
                        </div>
                        <div class="testimonial-rating">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="contact-section section-padding">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-subtitle">Get In Touch</span>
                <h2 class="section-title">Contact Me</h2>
                <div class="title-line"></div>
            </div>
            <div class="row g-5">
                <div class="col-lg-5" data-aos="fade-right" data-aos-delay="200">
                    <div class="contact-info">
                        <h3 class="contact-info-title">Let's Work Together</h3>
                        <p class="contact-info-text">
                            Have a project in mind or looking for a dedicated developer? 
                            I'm always open to discussing new opportunities and creative ideas.
                        </p>
                        <div class="contact-details">
                            <div class="contact-item">
                                <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div class="contact-text">
                                    <h5>Location</h5>
                                    <p>Kigali, Rwanda</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                                <div class="contact-text">
                                    <h5>Email</h5>
                                    <p>irumvahirwamoses001@gmail.com</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon"><i class="fas fa-phone-alt"></i></div>
                                <div class="contact-text">
                                    <h5>Phone</h5>
                                    <p>0794986925</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon"><i class="fas fa-clock"></i></div>
                                <div class="contact-text">
                                    <h5>Working Hours</h5>
                                    <p>Mon - Fri: 8:00 AM - 6:00 PM (CAT)</p>
                                </div>
                            </div>
                        </div>
                        <div class="contact-social">
                            <a href="https://github.com/" target="_blank" class="social-icon"><i class="fab fa-github"></i></a>
                            <a href="https://linkedin.com/" target="_blank" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                            <a href="https://twitter.com/" target="_blank" class="social-icon"><i class="fab fa-twitter"></i></a>
                            <a href="https://wa.me/250794986925" target="_blank" class="social-icon"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left" data-aos-delay="300">
                    <div class="contact-form-wrapper">
                        <form id="contactForm" action="php/sendmail.php" method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="name" id="name" class="form-control" placeholder="Your Name" required>
                                        <i class="fas fa-user form-icon"></i>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="email" name="email" id="email" class="form-control" placeholder="Your Email" required>
                                        <i class="fas fa-envelope form-icon"></i>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="tel" name="phone" id="phone" class="form-control" placeholder="Your Phone">
                                        <i class="fas fa-phone form-icon"></i>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="subject" id="subject" class="form-control" placeholder="Subject" required>
                                        <i class="fas fa-tag form-icon"></i>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <textarea name="message" id="message" class="form-control" rows="6" placeholder="Your Message" required></textarea>
                                        <i class="fas fa-comment-dots form-icon textarea-icon"></i>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div id="formStatus"></div>
                                    <button type="submit" class="btn btn-primary-custom w-100">
                                        <span class="btn-text"><i class="fas fa-paper-plane me-2"></i>Send Message</span>
                                        <span class="btn-loader d-none">
                                            <span class="spinner-border spinner-border-sm me-2"></span>Sending...
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-section">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <a href="#hero" class="footer-logo">H<span class="brand-dot">.</span>M</a>
                    <p class="footer-tagline">Building digital experiences that matter.</p>
                </div>
                <div class="footer-links">
                    <a href="#about">About</a>
                    <a href="#skills">Skills</a>
                    <a href="#projects">Projects</a>
                    <a href="#contact">Contact</a>
                </div>
                <div class="footer-social">
                    <a href="https://github.com/" target="_blank"><i class="fab fa-github"></i></a>
                    <a href="https://linkedin.com/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://twitter.com/" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="mailto:irumvahirwamoses001@gmail.com"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Irumva Hirwa Moses. All Rights Reserved.</p>
                <p>Designed & Built with <i class="fas fa-heart text-gradient"></i> in Kigali, Rwanda</p>
            </div>
        </div>
        <div class="back-to-top" id="backToTop">
            <i class="fas fa-arrow-up"></i>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
