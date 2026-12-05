<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="CV of Siniša Glavaš, Backend Developer.">
    <title>Siniša Glavaš — Backend Developer</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}?v=7">
    <script src="{{ asset('js/cv.js') }}?v=1" defer></script>
</head>
<body class="cv-body">
<svg class="cv-icon-sprite" aria-hidden="true">
    <symbol id="cv-icon-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></symbol>
    <symbol id="cv-icon-phone" viewBox="0 0 24 24"><path d="M7 3h3l1.5 4-2 1.5c1.1 2.2 2.8 3.9 5 5l1.5-2 4 1.5v3c0 1.1-.9 2-2 2C10.8 18 5 12.2 5 5c0-1.1.9-2 2-2Z"/></symbol>
    <symbol id="cv-icon-pin" viewBox="0 0 24 24"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></symbol>
    <symbol id="cv-icon-github" viewBox="0 0 24 24"><path d="M12 2.7a9.3 9.3 0 0 0-2.9 18c.5.1.6-.2.6-.4v-1.8c-2.6.5-3.1-1.1-3.1-1.1-.4-1.1-1-1.4-1-1.4-.8-.5.1-.5.1-.5.9.1 1.4.9 1.4.9.8 1.4 2.2 1 2.7.8.1-.6.3-1 .6-1.3-2-.2-4.2-1-4.2-4.5 0-1 .4-1.8 1-2.5-.1-.2-.4-1.2.1-2.4 0 0 .8-.3 2.5.9a8 8 0 0 1 4.5 0c1.8-1.2 2.6-.9 2.6-.9.5 1.2.2 2.2.1 2.4.6.7.9 1.5.9 2.5 0 3.5-2.1 4.3-4.2 4.5.3.3.6.8.6 1.7v2.5c0 .2.2.5.6.4A9.3 9.3 0 0 0 12 2.7Z"/></symbol>
    <symbol id="cv-icon-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.4 2.5 3.6 5.5 3.6 9S14.4 18.5 12 21c-2.4-2.5-3.6-5.5-3.6-9S9.6 5.5 12 3Z"/></symbol>
    <symbol id="cv-icon-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"/><path d="M5 21c.7-4.1 3-6.2 7-6.2s6.3 2.1 7 6.2"/></symbol>
    <symbol id="cv-icon-briefcase" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="12" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m-13 5h18M10 12v2h4v-2"/></symbol>
    <symbol id="cv-icon-graduation" viewBox="0 0 24 24"><path d="m3 9 9-5 9 5-9 5-9-5Zm4 3v5l5 3 5-3v-5"/></symbol>
</svg>

<main class="cv-page">
    <div class="cv-actions container">
        <a class="text-link" href="{{ route('portfolio', ['locale' => $locale]) }}#projects">← {{ __('portfolio.back') }}</a>
        <button class="button button-primary" type="button" data-print-cv>Print / Save as PDF <span aria-hidden="true">↓</span></button>
    </div>

    <article class="cv-sheet cv-sheet--a4" aria-labelledby="cv-name">
        <header class="cv-header">
            <div class="cv-header-copy">
                <p class="cv-kicker">CURRICULUM VITAE</p>
                <h1 id="cv-name">Siniša Glavaš</h1>
                <p class="cv-role">Backend Developer</p>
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
                        <a href="{{ route('portfolio', ['locale' => $locale]) }}"><svg><use href="#cv-icon-globe"/></svg><span>Portfolio website</span></a>
                    </address>
                </section>

                <section class="cv-side-section" aria-labelledby="technologies-heading">
                    <h2 id="technologies-heading">Technologies</h2>
                    <ul class="cv-tags" aria-label="Technologies">
                        @foreach(['PHP', 'Laravel', 'MySQL', 'MongoDB', 'Redis', 'REST APIs', 'JavaScript', 'HTML', 'CSS', 'Bootstrap', 'Git', 'Docker', 'CI/CD'] as $technology)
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
                    <p class="cv-profile-text">Laravel Backend Developer focused on reliable, scalable backend systems. I work with API integrations, database optimization and efficient server-side solutions using SQL and MongoDB, with attention to clean architecture, performance and maintainable code.</p>
                </section>

                <section class="cv-main-section" aria-labelledby="experience-heading">
                    <div class="cv-section-title"><span><svg><use href="#cv-icon-briefcase"/></svg></span><h2 id="experience-heading">Work Experience</h2></div>
                    <div class="cv-timeline">
                        <article class="cv-timeline-entry">
                            <div class="cv-entry-heading"><div><h3>Backend Developer <span>· Unnamed client (startup)</span></h3><p>PHP 8, Laravel, MySQL, Redis, Git</p></div><time datetime="2025-11">Nov 2025 — Present</time></div>
                            <p>Working part-time on a prompt marketplace platform, building Laravel and MySQL backend features that help users browse and manage prompts efficiently.</p>
                        </article>
                        <article class="cv-timeline-entry">
                            <div class="cv-entry-heading"><div><h3>Backend Developer <span>· IspodHaube.com</span></h3><p>PHP 8, Laravel, MySQL, Redis, Git</p></div><time datetime="2025-05">May 2025 — Oct 2025</time></div>
                            <p>Contributed to backend development for a platform where vehicle enthusiasts publish reviews, start discussions and ask questions, supporting user-generated content and community interactions.</p>
                        </article>
                        <article class="cv-timeline-entry">
                            <div class="cv-entry-heading"><div><h3>Optometrist <span>· Optika Kontaktologija Optometrija</span></h3><p>Optical retail and clinical operations</p></div><time datetime="2020-04">Apr 2020 — Present</time></div>
                            <p>Manage optical retail and clinical operations while developing and maintaining internal systems for data and inventory management.</p>
                        </article>
                    </div>
                </section>

                <section class="cv-main-section" aria-labelledby="education-heading">
                    <div class="cv-section-title"><span><svg><use href="#cv-icon-graduation"/></svg></span><h2 id="education-heading">Education</h2></div>
                    <div class="cv-timeline cv-education-timeline">
                        <article class="cv-timeline-entry"><h3>Bachelor of Applied Studies in Optometry</h3><p>Faculty of Sciences, University of Novi Sad</p></article>
                        <article class="cv-timeline-entry"><h3>Backend Developer</h3><p>ITMentorstvo — course and mentorship</p></article>
                    </div>
                </section>
            </div>
        </div>
    </article>
</main>
</body>
</html>
