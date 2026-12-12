<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="CV of Siniša Glavaš, Full Stack Developer.">
    <title>Siniša Glavaš — Full Stack Developer</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}?v=12">
    <link rel="stylesheet" href="{{ asset('css/cv-print.css') }}?v=3" media="print">
    <script src="{{ asset('js/cv.js') }}?v=1" defer></script>
</head>
<body class="cv-body">
<svg class="cv-icon-sprite" aria-hidden="true">
    <symbol id="cv-icon-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></symbol>
    <symbol id="cv-icon-phone" viewBox="0 0 24 24"><path d="M7 3h3l1.5 4-2 1.5c1.1 2.2 2.8 3.9 5 5l1.5-2 4 1.5v3c0 1.1-.9 2-2 2C10.8 18 5 12.2 5 5c0-1.1.9-2 2-2Z"/></symbol>
    <symbol id="cv-icon-pin" viewBox="0 0 24 24"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></symbol>
    <symbol id="cv-icon-github" viewBox="0 0 24 24"><path d="M12 2.7a9.3 9.3 0 0 0-2.9 18c.5.1.6-.2.6-.4v-1.8c-2.6.5-3.1-1.1-3.1-1.1-.4-1.1-1-1.4-1-1.4-.8-.5.1-.5.1-.5.9.1 1.4.9 1.4.9.8 1.4 2.2 1 2.7.8.1-.6.3-1 .6-1.3-2-.2-4.2-1-4.2-4.5 0-1 .4-1.8 1-2.5-.1-.2-.4-1.2.1-2.4 0 0 .8-.3 2.5.9a8 8 0 0 1 4.5 0c1.8-1.2 2.6-.9 2.6-.9.5 1.2.2 2.2.1 2.4.6.7.9 1.5.9 2.5 0 3.5-2.1 4.3-4.2 4.5.3.3.6.8.6 1.7v2.5c0 .2.2.5.6.4A9.3 9.3 0 0 0 12 2.7Z"/></symbol>
    <symbol id="cv-icon-youtube" viewBox="0 0 24 24"><path d="M21 12c0 3.1-.4 5-1 6-.6.6-1.5 1-3 1.1-1.5.1-3.2.2-5 .2s-3.5-.1-5-.2c-1.5-.1-2.4-.5-3-1.1-.6-1-1-2.9-1-6s.4-5 1-6c.6-.6 1.5-1 3-1.1 1.5-.1 3.2-.2 5-.2s3.5.1 5 .2c1.5.1 2.4.5 3 1.1.6 1 1 2.9 1 6Z"/><path d="m10 9 5 3-5 3V9Z"/></symbol>
    <symbol id="cv-icon-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.4 2.5 3.6 5.5 3.6 9S14.4 18.5 12 21c-2.4-2.5-3.6-5.5-3.6-9S9.6 5.5 12 3Z"/></symbol>
    <symbol id="cv-icon-layers" viewBox="0 0 24 24"><path d="m12 3 8 4-8 4-8-4 8-4Zm-8 9 8 4 8-4m-16 5 8 4 8-4"/></symbol>
    <symbol id="cv-icon-git" viewBox="0 0 24 24"><path d="M6 3v5h5M18 21v-5h-5M18 8a7 7 0 0 0-12-3L6 8m0 8a7 7 0 0 0 12 3v-3"/></symbol>
    <symbol id="cv-icon-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"/><path d="M5 21c.7-4.1 3-6.2 7-6.2s6.3 2.1 7 6.2"/></symbol>
    <symbol id="cv-icon-briefcase" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="12" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m-13 5h18M10 12v2h4v-2"/></symbol>
    <symbol id="cv-icon-graduation" viewBox="0 0 24 24"><path d="m3 9 9-5 9 5-9 5-9-5Zm4 3v5l5 3 5-3v-5"/></symbol>
</svg>

<main class="cv-page">
    <div class="cv-actions container">
        <a class="text-link" href="{{ route('portfolio', ['locale' => 'en']) }}#home">← Back</a>
        <button class="button button-primary" type="button" data-print-cv>Print / Save as PDF <span aria-hidden="true">↓</span></button>
    </div>

    <article class="cv-sheet cv-sheet--a4" aria-labelledby="cv-name">
        <header class="cv-header">
            <div class="cv-header-copy">
                <h1 id="cv-name">Siniša Glavaš</h1>
                <p class="cv-role">Full Stack Developer</p>
            </div>
            <div class="cv-header-art" aria-hidden="true"><i></i><i></i><i></i></div>
        </header>

        <div class="cv-content">
            <aside class="cv-sidebar">
                <section class="cv-side-section" aria-labelledby="contact-heading">
                    <h2 id="contact-heading">Contact</h2>
                    <address class="cv-contact-list">
                        <a href="mailto:sinisa.glavas.dev@gmail.com"><svg><use href="#cv-icon-mail"/></svg><span>sinisa.glavas.dev@gmail.com</span></a>
                        <a href="tel:+381605590990"><svg><use href="#cv-icon-phone"/></svg><span>+381 60 55 90 990</span></a>
                        <span><svg><use href="#cv-icon-pin"/></svg><span>Bačka Palanka, Serbia</span></span>
                        <a href="https://github.com/sinisaglavas" target="_blank" rel="noopener noreferrer"><svg><use href="#cv-icon-github"/></svg><span>github.com/sinisaglavas</span></a>
                        <a href="https://www.youtube.com/@sinisha_g" target="_blank" rel="noopener noreferrer"><svg><use href="#cv-icon-youtube"/></svg><span>youtube.com/@sinisha_g</span></a>
                        <a href="{{ route('portfolio', ['locale' => $locale]) }}"><svg><use href="#cv-icon-globe"/></svg><span>Portfolio website</span></a>
                    </address>
                </section>

                <section class="cv-side-section" aria-labelledby="technologies-heading">
                    <h2 id="technologies-heading">Technologies</h2>
                    <ul class="cv-tags" aria-label="Technologies">
                        @foreach(['PHP', 'Laravel', 'MySQL', 'MongoDB', 'Redis', 'REST APIs', 'JavaScript', 'React.js', 'HTML', 'CSS', 'Bootstrap', 'Git', 'Docker', 'CI/CD'] as $technology)
                            <li>{{ $technology }}</li>
                        @endforeach
                    </ul>
                </section>

                <section class="cv-side-section" aria-labelledby="languages-heading">
                    <h2 id="languages-heading">Languages</h2>
                    <dl class="cv-languages"><div><dt>English</dt><dd>Professional working proficiency</dd></div><div><dt>Serbian</dt><dd>Native</dd></div></dl>
                </section>

            </aside>

            <div class="cv-main-content">
                <section class="cv-main-section" aria-labelledby="about-heading">
                    <div class="cv-section-title"><span><svg><use href="#cv-icon-user"/></svg></span><h2 id="about-heading">About</h2></div>
                    <p class="cv-profile-text">Full Stack developer focused on building practical web applications with attention to clean structure, maintainable code, and reliable development workflows. Beyond programming itself, I’m interested in understanding how applications are organized, improved, and supported through automation and efficient processes.</p>
                </section>

                <section class="cv-main-section" aria-labelledby="experience-heading">
                    <div class="cv-section-title"><span><svg><use href="#cv-icon-briefcase"/></svg></span><h2 id="experience-heading">Work Experience</h2></div>
                    <div class="cv-timeline">
                        <article class="cv-timeline-entry">
                            <div class="cv-entry-heading"><div><h3>Full-Stack Developer Intern <span>· Integracija</span></h3><p>Laravel, PHP, MySQL, Vanilla JavaScript, Docker, CI/CD, Git</p></div><time datetime="2026-05">May 2026 — Dec 2026</time></div>
                            <p>Completed a mentored internship contributing to the development of a social networking and services platform for Balkan residents in Germany.</p>
                            <ul class="cv-experience-list" aria-label="Key contributions">
                                <li>Implemented features for the Forum module.</li>
                                <li>Built an admin panel for platform management.</li>
                                <li>Configured Docker-based development and CI/CD workflows.</li>
                                <li>Implemented scheduled Laravel jobs for background tasks.</li>
                                <li>Developed the News module and its AI-assisted news processing system.</li>
                            </ul>
                        </article>
                        <article class="cv-timeline-entry">
                            <div class="cv-entry-heading"><div><h3>Backend Developer <span>· IspodHaube.com</span></h3><p>PHP 8, Laravel, MySQL, Redis, Git</p></div><time datetime="2025-05">May 2025 — Oct 2025</time></div>
                            <p>Contributed to backend development for a platform where vehicle enthusiasts publish reviews, start discussions and ask questions, supporting user-generated content and community interactions.</p>
                        </article>
                        <article class="cv-timeline-entry">
                            <div class="cv-entry-heading"><div><h3>Optometrist &amp; Business Systems Developer <span>· Optika Kontaktologija Optometrija</span></h3><p>Optometry, business operations, internal applications, data and inventory management</p></div><time datetime="2020-04">Apr 2020 — Present</time></div>
                            <p>Work in a family-owned optical practice, combining optical retail and clinical responsibilities with the development and maintenance of internal applications that support business operations, inventory management, and data workflows.</p>
                        </article>
                    </div>
                </section>

                <section class="cv-main-section" aria-labelledby="education-heading">
                    <div class="cv-section-title"><span><svg><use href="#cv-icon-graduation"/></svg></span><h2 id="education-heading">Education</h2></div>
                    <div class="cv-timeline cv-education-timeline">
                        <article class="cv-timeline-entry">
                            <div class="cv-entry-heading"><div><h3>Bachelor of Applied Studies in Optometry</h3><p>Faculty of Sciences, University of Novi Sad</p></div><time>2010 — 2018</time></div>
                        </article>
                        <article class="cv-timeline-entry">
                            <div class="cv-entry-heading"><div><h3>Full-Stack Web Development Program</h3><p>One-year education and mentorship program by ITMentorstvo, covering Laravel, TypeScript, React.js, MySQL, and Docker.</p></div><time>May 2025 — Present</time></div>
                        </article>
                    </div>
                </section>
            </div>
        </div>
    </article>

    <article class="cv-sheet cv-sheet--a4 cv-project-page" aria-labelledby="projects-title">
        <header class="cv-header">
            <div class="cv-header-copy">
                <h2 class="cv-project-name">Siniša Glavaš</h2>
                <p class="cv-role">Full Stack Developer</p>
            </div>
            <div class="cv-header-art" aria-hidden="true"><i></i><i></i><i></i></div>
        </header>

        <div class="cv-content">
            <div class="cv-main-content">
                <section class="cv-main-section" aria-labelledby="voltio-overview-heading">
                    <div class="cv-section-title"><span><svg><use href="#cv-icon-briefcase"/></svg></span><h2 id="projects-title">Projects</h2></div>
                    <article class="cv-project-overview">
                        <h3 id="voltio-overview-heading">Voltio</h3>
                        <p class="cv-project-category">E-commerce / Deployment</p>
                        <p class="cv-profile-text">An e-commerce web application designed for product reservations, purchasing and order tracking.</p>
                        <p class="cv-profile-text cv-project-description">Built with Laravel, MySQL and Redis, using a Docker-based development environment and a CI/CD pipeline for automated testing, application builds and deployment.</p>
                        <div class="cv-project-links">
                            <ul class="cv-tags" aria-label="Voltio technologies"><li>Laravel</li><li>Docker</li><li>CI/CD</li><li>MySQL</li><li>Redis</li></ul>
                            <a class="cv-project-link" href="https://github.com/sinisaglavas/eCommerce" target="_blank" rel="noopener noreferrer"><svg><use href="#cv-icon-github"/></svg>github.com/sinisaglavas/eCommerce</a>
                        </div>
                        <div class="cv-project-detail-grid">
                            <section aria-labelledby="features-heading">
                                <h4 id="features-heading">Application Features</h4>
                                <ul class="cv-project-list">
                                    <li><strong>Shopping experience</strong><span>The project covers browsing product categories, reviewing item details and managing a cart before making a reservation or purchase.</span></li>
                                    <li><strong>Customer accounts</strong><span>Registration, sign-in and purchase history bring the shopping journey together around an individual account.</span></li>
                                    <li><strong>Access management</strong><span>Customer account access is separated from the dedicated administration area used to manage store operations.</span></li>
                                    <li><strong>Order visibility</strong><span>Tracking covers status changes, payment progress, shipping information and delivery dates, giving customers a clearer picture of each purchase.</span></li>
                                    <li><strong>Administration</strong><span>A dedicated admin panel provides a separate interface for managing the store.</span></li>
                                </ul>
                            </section>
                            <section aria-labelledby="technology-heading">
                                <h4 id="technology-heading">Technical Implementation</h4>
                                <ul class="cv-project-list cv-technology-list">
                                    <li><strong>Scheduled order handling (v1.0)</strong><span>This version includes an hourly task that marks orders left unpaid for more than 48 hours as payment failed, reducing the need for manual follow-up.</span></li>
                                    <li><strong>Reproducible development</strong><span>Docker Compose brings together Nginx, PHP-FPM, MySQL and Redis, with separate workspace and migration services. Demo seeders provide a catalog of 84 products across six categories.</span></li>
                                    <li><strong>Application structure</strong><span>Laravel organizes the catalog, cart, account, order and administration workflows into a complete e-commerce application.</span></li>
                                    <li><strong>Automated quality checks</strong><span>Application tests run through a CI/CD pipeline as part of the development workflow.</span></li>
                                </ul>
                            </section>
                        </div>
                    </article>
                </section>
            </div>
        </div>
    </article>
</main>
</body>
</html>
