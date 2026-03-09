    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Portfolio - Computer Engineering Graduate</title>
       <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
    </head>
    <body>
        <!-- Navigation -->
        <nav class="navbar">
            <div class="container">
                <div class="nav-wrapper">
                    <div class="logo">
                        <h1>CE Portfolio</h1>
                    </div>
                    <ul class="nav-menu">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#skills">Skills</a></li>
                        <li><a href="#projects">Projects</a></li>
                        <li><a href="#experience">Experience</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                    <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">
                        <span class="sun">☀️</span>
                        <span class="moon">🌙</span>
                    </button>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section id="home" class="hero">
            <div class="container">
                <div class="hero-content">
                    <h1 class="fade-in">Welcome to My Portfolio</h1>
                    <p class="fade-in" style="animation-delay: 0.2s;">Computer Engineering Graduate | Full Stack Developer | Tech Enthusiast</p>
                    <p class="fade-in" style="animation-delay: 0.4s;">Building innovative solutions through code and creativity</p>
                    <a href="#projects" class="btn btn-primary fade-in" style="animation-delay: 0.6s;">Explore My Work</a>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="about">
            <div class="container">
                <h2>About Me</h2>
                <div class="about-content">
                    <div class="about-text slide-in-left">
                        <p>I'm a passionate Computer Engineering graduate with a strong foundation in software development, embedded systems, and digital design. My journey in tech has equipped me with problem-solving skills and a drive to create efficient, scalable solutions.</p>
                        <p>I specialize in full-stack web development and enjoy working on challenging projects that push the boundaries of what's possible with code.</p>
                        <dl class="about-list">
                            <dt>Education:</dt>
                            <dd>B.S. in Computer Engineering</dd>
                            <dt>Focus Areas:</dt>
                            <dd>Web Development, System Design, Embedded Systems, Networking</dd>
                            <dt>Location:</dt>
                            <dd>Philippines</dd>
                        </dl>
                    </div>
                    <div class="about-image slide-in-right">
                        <div class="image-placeholder">
                            <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="100" cy="50" r="35" class="svg-elem"></circle>
                                <path d="M 60 100 Q 100 140 140 100" class="svg-elem" fill="none" stroke-width="8"></path>
                                <rect x="65" y="110" width="15" height="40" class="svg-elem"></rect>
                                <rect x="120" y="110" width="15" height="40" class="svg-elem"></rect>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Skills Section -->
        <section id="skills" class="skills">
            <div class="container">
                <h2>Technical Skills</h2>
                <div class="skills-grid">
                    <div class="skill-category slide-in">
                        <h3>Frontend</h3>
                        <div class="skill-tags">
                            <span class="skill-tag">HTML5</span>
                            <span class="skill-tag">CSS3</span>
                            <span class="skill-tag">JavaScript</span>
                            <span class="skill-tag">React</span>
                            <span class="skill-tag">Vue.js</span>
                        </div>
                    </div>
                    <div class="skill-category slide-in" style="animation-delay: 0.1s;">
                        <h3>Backend</h3>
                        <div class="skill-tags">
                            <span class="skill-tag">PHP</span>
                            <span class="skill-tag">Laravel</span>
                            <span class="skill-tag">Node.js</span>
                            <span class="skill-tag">Python</span>
                            <span class="skill-tag">SQL</span>
                        </div>
                    </div>
                    <div class="skill-category slide-in" style="animation-delay: 0.2s;">
                        <h3>Tools & Platforms</h3>
                        <div class="skill-tags">
                            <span class="skill-tag">Git</span>
                            <span class="skill-tag">Docker</span>
                            <span class="skill-tag">AWS</span>
                            <span class="skill-tag">Linux</span>
                            <span class="skill-tag">VS Code</span>
                        </div>
                    </div>
                    <div class="skill-category slide-in" style="animation-delay: 0.3s;">
                        <h3>Hardware</h3>
                        <div class="skill-tags">
                            <span class="skill-tag">Embedded C</span>
                            <span class="skill-tag">Arduino</span>
                            <span class="skill-tag">FPGA</span>
                            <span class="skill-tag">Circuit Design</span>
                            <span class="skill-tag">Microcontrollers</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section id="projects" class="projects">
            <div class="container">
                <h2>Featured Projects</h2>
                <div class="projects-grid">
                    <article class="project-card scale-up">
                        <div class="project-image">
                            <div class="image-placeholder-small"></div>
                        </div>
                        <div class="project-content">
                            <h3>Smart IoT Home System</h3>
                            <p>An embedded systems project integrating Arduino, sensors, and a web dashboard for home automation.</p>
                            <div class="project-tags">
                                <span>Embedded C</span>
                                <span>IoT</span>
                                <span>Web</span>
                            </div>
                            <a href="#" class="project-link">View Project →</a>
                        </div>
                    </article>

                    <article class="project-card scale-up" style="animation-delay: 0.1s;">
                        <div class="project-image">
                            <div class="image-placeholder-small"></div>
                        </div>
                        <div class="project-content">
                            <h3>E-Commerce Platform</h3>
                            <p>Full-stack web application built with Laravel and React, featuring secure payments and real-time inventory.</p>
                            <div class="project-tags">
                                <span>Laravel</span>
                                <span>React</span>
                                <span>Database</span>
                            </div>
                            <a href="#" class="project-link">View Project →</a>
                        </div>
                    </article>

                    <article class="project-card scale-up" style="animation-delay: 0.2s;">
                        <div class="project-image">
                            <div class="image-placeholder-small"></div>
                        </div>
                        <div class="project-content">
                            <h3>Network Monitoring Tool</h3>
                            <p>A system administration tool for monitoring network traffic and system resources with Python and visualization.</p>
                            <div class="project-tags">
                                <span>Python</span>
                                <span>Networking</span>
                                <span>Systems</span>
                            </div>
                            <a href="#" class="project-link">View Project →</a>
                        </div>
                    </article>

                    <article class="project-card scale-up" style="animation-delay: 0.3s;">
                        <div class="project-image">
                            <div class="image-placeholder-small"></div>
                        </div>
                        <div class="project-content">
                            <h3>Digital Signal Processor</h3>
                            <p>FPGA implementation of audio signal processing with real-time audio visualization and effects.</p>
                            <div class="project-tags">
                                <span>FPGA</span>
                                <span>Signal Processing</span>
                                <span>Hardware</span>
                            </div>
                            <a href="#" class="project-link">View Project →</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Experience Section -->
        <section id="experience" class="experience">
            <div class="container">
                <h2>Experience</h2>
                <div class="timeline">
                    <div class="timeline-item fade-in">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <h3>Junior Full Stack Developer</h3>
                            <p class="company">Tech Startup Inc. | 2024 - Present</p>
                            <p>Developing and maintaining web applications, working with modern frameworks, and collaborating with cross-functional teams.</p>
                        </div>
                    </div>

                    <div class="timeline-item fade-in" style="animation-delay: 0.1s;">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <h3>Internship - Software Engineering</h3>
                            <p class="company">Software Solutions Ltd. | 2023 - 2024</p>
                            <p>Contributed to backend development, database optimization, and participated in code reviews.</p>
                        </div>
                    </div>

                    <div class="timeline-item fade-in" style="animation-delay: 0.2s;">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <h3>Capstone Project</h3>
                            <p class="company">University | 2023</p>
                            <p>Led a team of 4 students in developing an innovative IoT monitoring system. Won first place in university tech expo.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="contact">
            <div class="container">
                <h2>Get In Touch</h2>
                <p class="contact-intro">I'm always interested in hearing about new projects and opportunities.</p>
                
                <div class="contact-content">
                    <div class="contact-info slide-in-left">
                        <h3>Contact Information</h3>
                        <div class="contact-item">
                            <span class="label">Email:</span>
                            <a href="mailto:your.email@example.com">jamesmartindelmundo88@gmail.com</a>
                        </div>
                        <div class="contact-item">
                            <span class="label">Phone:</span>
                            <a href="tel:+1234567890">09384007456</a>
                        </div>
                        <div class="contact-item">
                            <span class="label">Location:</span>
                            <span>Your City, Country</span>
                        </div>
                        <div class="social-links">
                            <a href="#" class="social-btn" title="GitHub">GitHub</a>
                            <a href="#" class="social-btn" title="LinkedIn">LinkedIn</a>
                            <a href="#" class="social-btn" title="Twitter">Twitter</a>
                        </div>
                    </div>

                    <form class="contact-form slide-in-right">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <div class="container">
                <p>&copy; James Martin P. del Mundo</p>
            </div>
        </footer>

        <script src="{{ asset('js/portfolio.js') }}"></script>
    </body>
    </html>
