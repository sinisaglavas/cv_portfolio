<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ __('portfolio.description') }}">
    <meta name="theme-color" content="#f7f8f2">
    <title>{{ __('portfolio.title') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}?v=3">
    <script src="{{ asset('js/portfolio.js') }}?v=1" defer></script>
</head>
<body id="home" class="portfolio-page">
<div class="code-river" aria-hidden="true">
    @foreach([
        'const build = (idea) => create(idea);   git commit -m "keep learning"   ∑ ideas → solutions   docker compose up -d',
        'interface Solution { build(): Application; }   x² + y² = r²   composer install   cache.remember(key, resolve)',
        'SELECT ideas FROM possibilities;   function solve(problem) { return solution; }   O(n log n)   tests → build → deploy',
        'const ready = await Promise.all(tasks);   ∇ f(x)   git checkout -b feature   assertEquals(expected, actual)',
        'Route::get("/", PortfolioController::class);   ∫ creativity dt   npm run build   if (curious) { keepLearning(); }',
        'HTTP 200 OK   export default application;   lim n → ∞   redis.get("next-idea")   pipeline: test → build',
        'class Developer { learn(); build(); improve(); }   ∀ problem ∃ solution   php artisan test   while (true) { create(); }',
        'const stack = ["PHP", "Laravel", "Docker"];   a² + b² = c²   DB::transaction($callback)   review → refine',
        'services: app, mysql, redis   f(x) = idea + effort   await nextChallenge();   git push origin main',
        'Collection::make($ideas)->map($build);   log₂(n)   npm run dev   describe("application", testSuite)',
        'return response()->json($result);   01001000 01101001   clean code • practical solutions   λ x → build(x)',
    ] as $codeLine)
        <div class="code-river-row">
            <div class="code-river-track"><span>{{ $codeLine }} &nbsp; // &nbsp; </span><span>{{ $codeLine }} &nbsp; // &nbsp; </span></div>
        </div>
    @endforeach
</div>
<a class="skip-link" href="#main">{{ __('portfolio.skip') }}</a>
<main id="main">
    <div class="portfolio-intro container">
        <div class="intro-name">
            <p class="intro-label">My name is</p>
            <h1>Sinisa Glavas</h1>
        </div>
        <p class="intro-role">Software and Web Developer</p>
        <p class="intro-description">Building web applications with clean architecture and practical solutions</p>
    </div>
    <section class="cv-summary container" aria-labelledby="cv-summary-title">
        <div class="cv-summary-card">
            <p class="eyebrow">BACKGROUND & SKILLS</p>
            <h2 id="cv-summary-title">A quick look at my CV</h2>
            <ul>
                <li><strong>Backend development</strong> — PHP and Laravel, with MySQL, Redis and MongoDB.</li>
                <li><strong>Practical experience</strong> — around four years developing and maintaining applications for optical care and retail.</li>
                <li><strong>Development workflow</strong> — Git, Docker and automated testing through CI/CD pipelines.</li>
                <li><strong>Frontend</strong> — HTML, CSS and JavaScript for complete web applications.</li>
            </ul>
            <a class="button button-dark" href="{{ route('cv') }}" target="_blank" rel="noopener noreferrer">View CV <span aria-hidden="true">↗</span></a>
        </div>
    </section>
    <section id="projects" class="projects-section section" aria-labelledby="portfolio-title">
        <div class="container">
            <div class="portfolio-panel">
                <h2 id="portfolio-title">Portfolio</h2>
                <div class="project-grid">
                    @foreach(__('portfolio.projects') as $project)
                        <article class="project-card">
                            <div class="project-art {{ $project['type'] }}" aria-hidden="true">
                                <span class="project-number">0{{ $loop->iteration }}</span>
                                <div class="mini-app"><div class="mini-header">
                                        <span class="mini-logo">{{ $project['type'] === 'optics' ? '◎' : ($project['type'] === 'retail' ? '▥' : '▢') }}
                                        </span><strong>{{ $project['name'] }}</strong>
                                        <span class="mini-dots">•••</span></div><div class="mini-body">
                                        <div class="mini-side"><i></i><i></i><i></i><i></i></div>
                                        <div class="mini-content">@foreach($project['preview'] as $item)
                                                <div class="mini-row"><span class="mini-check">✓</span>
                                                    <span>{{ $item }}</span>
                                                    <span class="mini-arrow">↗</span>
                                                </div>@endforeach</div>
                                    </div>
                                </div>
                                <span class="preview-caption">{{ __('portfolio.demo') }}</span>
                            </div>
                            <div class="project-content"><div class="project-meta"><span>{{ $project['category'] }}</span><span
                                        class="project-status"><i></i>{{ $project['status'] }}</span></div><h3>{{ $project['name'] }}</h3>
                                <p>{{ $project['description'] }}</p>
                                <div class="project-videos">
                                <div class="project-video project-video-embedded">
                                    <iframe src="https://www.youtube-nocookie.com/embed/cPpthwlqtc4"
                                            title="Voltio — Project Walkthrough"
                                            loading="lazy"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin"
                                            allowfullscreen></iframe>
                                </div>
                                <div class="project-video project-video-embedded">
                                    <iframe src="https://www.youtube-nocookie.com/embed/BNDkT6ah3_w"
                                            title="Voltio — CI/CD Pipeline"
                                            loading="lazy"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin"
                                            allowfullscreen></iframe>
                                </div>
                                </div>
                                <div class="tags">@foreach($project['tags'] as $tag)<span>{{ $tag }}</span>
                                    @endforeach
                                </div>
                                <details><summary>{{ __('portfolio.details') }} <span class="details-arrow" aria-hidden="true"></span></summary>
                                    <ul>@foreach($project['features'] as $feature)<li>{{ $feature }}</li>@endforeach</ul>
                                    @if($project['private'])<p class="private-note">{{ __('portfolio.private') }}</p>@endif
                                </details>
                                <a class="project-link" href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer">{{ __($project['private'] ? 'portfolio.repo' : 'portfolio.source') }}
                                    <span aria-hidden="true">↗</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</main>
<footer class="footer">
    <div class="container footer-inner">
        <p>© {{ date('Y') }} Siniša Glavaš. <span>{{ __('portfolio.footer') }}</span></p>
        <a href="#home">{{ __('portfolio.top') }} ↑</a>
    </div>
</footer>
</body>
</html>
