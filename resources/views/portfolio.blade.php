<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ __('portfolio.description') }}">
    <meta name="theme-color" content="#f7f8f2">
    <title>{{ __('portfolio.title') }}</title>
    <link rel="alternate" hreflang="sr" href="{{ route('portfolio', ['locale' => 'sr']) }}">
    <link rel="alternate" hreflang="en" href="{{ route('portfolio', ['locale' => 'en']) }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}?v=1">
    <script src="{{ asset('js/portfolio.js') }}?v=1" defer></script>
</head>
<body>
<a class="skip-link" href="#main">{{ __('portfolio.skip') }}</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="#home" aria-label="Siniša Glavaš"><span class="brand-mark">sg<span>.</span></span>
            <span class="brand-name">Siniša Glavaš<span>PHP & Laravel developer</span></span>
        </a>
        <nav id="navigation" class="navigation" aria-label="{{ __('portfolio.menu') }}">
            @foreach(__('portfolio.nav') as $id => $label)<a href="#{{ $id }}">{{ $label }}</a>@endforeach
        </nav>
        <div class="header-actions">
            <div class="languages" aria-label="SR / EN">
                @foreach(['sr', 'en'] as $language)
                    <a href="{{ route('portfolio', ['locale' => $language]) }}" lang="{{ $language }}" hreflang="{{ $language }}"
                       @if($locale === $language) aria-current="page" @endif>{{ strtoupper($language) }}
                    </a>
                @endforeach
            </div>
            <button class="menu-toggle" aria-expanded="false" aria-controls="navigation" aria-label="{{ __('portfolio.menu') }}"><span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>
<main id="main">
    <section id="home" class="hero container">
        <div class="hero-copy">
            <p class="eyebrow"><span class="status-dot"></span>{{ __('portfolio.eyebrow') }}</p>
            <p class="greeting">{{ __('portfolio.hello') }} <strong>{{ __('portfolio.name') }}.</strong></p>
            <h1>{{ __('portfolio.hero_title') }}<br><span>{{ __('portfolio.hero_accent') }}</span></h1>
            <p class="lead">{{ __('portfolio.intro') }}</p>
            <div class="hero-actions">
                <a class="button button-dark" href="#projects">{{ __('portfolio.view_projects') }}
                    <span aria-hidden="true">↗</span>
                </a>
                <a class="text-link" href="#contact">{{ __('portfolio.get_in_touch') }}
                    <span aria-hidden="true">↗</span>
                </a>
            </div>
            <div class="location"><span aria-hidden="true">◎</span> {{ __('portfolio.location') }} <span class="location-rule"></span>
                <a href="https://github.com/sinisaglavas">GitHub ↗</a>
            </div>
        </div>
        <div class="hero-art" aria-hidden="true">
            <div class="art-grid"></div><span class="orbit orbit-one"></span><span class="orbit orbit-two"></span>
            <span class="floating-label label-top"><span class="status-dot"></span> Laravel / PHP</span>
            <div class="identity-card">
                <div class="card-top"><span>SG / DEV</span><span>↗</span></div>
                <div class="monogram">sg<span>.</span></div>
                <div class="card-bottom"><p>{{ __('portfolio.card_caption') }}</p><h2>{{ __('portfolio.card_title') }}</h2>
                    <div class="code-line"><span>&lt;/&gt;</span> {{ __('portfolio.card_note') }}</div>
                </div>
            </div>
            <span class="floating-label label-bottom"><span class="tiny-icon">⌘</span> MySQL <span class="separator">/</span> JavaScript</span>
        </div>
        <a class="scroll-note" href="#about"><span>↓</span> {{ __('portfolio.scroll') }}</a>
    </section>
    <div class="container">
        <div class="highlights">
            <div><strong>~4<span> /</span></strong><p>{{ __('portfolio.years') }}</p>
            </div><div><strong>02<span> /</span></strong><p>{{ __('portfolio.apps') }}</p></div>
            <div><strong>&lt;/&gt;</strong><p>{{ __('portfolio.learning') }}</p></div>
        </div>
    </div>
    <section id="about" class="section container">
        <p class="eyebrow">{{ __('portfolio.about_label') }}</p>
        <div class="about-grid"><h2 class="section-title">{{ str_replace('\\n', "\n", __('portfolio.about_title')) }}</h2>
            <div class="about-text"><p>{{ __('portfolio.about_p1') }}</p><p>{{ __('portfolio.about_p2') }}</p>
                <a class="button button-dark" href="{{ route('cv', $locale === 'en' ? ['lang' => 'en'] : []) }}">{{ __('portfolio.view_cv') }}
                    <span aria-hidden="true">↓</span>
                </a>
            </div>
        </div>
        <div class="stack"><div><h3>{{ __('portfolio.stack') }}</h3><p>{{ __('portfolio.stack_note') }}</p></div>
            <div class="tech-list">@foreach(['PHP', 'Laravel', 'MySQL', 'Redis', 'MongoDB', 'Git', 'Docker', 'CI/CD', 'JavaScript', 'HTML / CSS',
            'Bootstrap'] as $tech)<span>{{ $tech }}</span>@endforeach
            </div>
        </div>
    </section>
    <section id="projects" class="projects-section section">
        <div class="container"><p class="eyebrow">{{ __('portfolio.projects_label') }}</p>
            <div class="section-heading">
                <h2 class="section-title">{{ __('portfolio.projects_title') }}</h2><p>{{ __('portfolio.projects_intro') }}</p>
            </div>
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
                            <div class="tags">@foreach($project['tags'] as $tag)<span>{{ $tag }}</span>
                                @endforeach
                            </div>
                            <details><summary>{{ __('portfolio.details') }} <span aria-hidden="true">+</span></summary>
                                <ul>@foreach($project['features'] as $feature)<li>{{ $feature }}</li>@endforeach</ul>
                                @if($project['private'])<p class="private-note">{{ __('portfolio.private') }}</p>@endif
                            </details>
                            <a class="project-link" href="{{ $project['url'] }}">{{ __($project['private'] ? 'portfolio.repo' : 'portfolio.source') }}
                                <span aria-hidden="true">↗</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    <section id="experience" class="section container experience-grid">
        <div><p class="eyebrow">{{ __('portfolio.experience_label') }}</p><h2 class="section-title">{{ __('portfolio.experience_title') }}</h2>
            <div class="education"><h3>{{ __('portfolio.education') }}</h3><h4>{{ __('portfolio.course') }}</h4>
                <p>{{ __('portfolio.school') }}</p>
                <h4>{{ __('portfolio.degree') }}</h4>
                <p>{{ __('portfolio.faculty') }}</p>
            </div>
        </div>
        <div class="timeline">@foreach(__('portfolio.experience') as $experience)
                <article class="experience-item">
                <span class="timeline-dot"></span>
                <p class="date">{{ $experience['date'] }}</p>
                <h3>{{ $experience['name'] }}</h3>
                <p class="role">{{ $experience['role'] }}</p>
                <p>{{ $experience['text'] }}</p>
                </article>@endforeach
        </div>
    </section>
    <section id="contact" class="container contact-section">
        <div class="contact-panel">
            <div>
                <p class="eyebrow">{{ __('portfolio.contact_label') }}</p>
                <h2>{{ str_replace('\\n', "\n", __('portfolio.contact_title')) }}</h2>
                <p>{{ __('portfolio.contact_text') }}</p>
            </div>
            <div class="contact-actions">
                <a class="button button-light" href="mailto:sinisa.glavas.dev@gmail.com">{{ __('portfolio.email') }}
                    <span aria-hidden="true">↗</span>
                </a>
                <a class="email-address" href="mailto:sinisa.glavas.dev@gmail.com">sinisa.glavas.dev@gmail.com
                </a>
                <a href="https://github.com/sinisaglavas">GitHub <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>
</main>
<footer class="container footer"><a class="brand-mark" href="#home" aria-label="Siniša Glavaš">sg<span>.</span></a>
    <p>© {{ date('Y') }} Siniša Glavaš. <span>{{ __('portfolio.footer') }}</span></p>
    <a href="#home">{{ __('portfolio.top') }} ↑</a>
</footer>
</body>
</html>
