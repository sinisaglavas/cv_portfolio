const menuButton = document.querySelector('.menu-toggle');
const navigation = document.querySelector('#navigation');

function closeMenu() {
    menuButton.setAttribute('aria-expanded', 'false');
    navigation.classList.remove('is-open');
}

menuButton.addEventListener('click', () => {
    const expanded = menuButton.getAttribute('aria-expanded') === 'true';
    menuButton.setAttribute('aria-expanded', String(!expanded));
    navigation.classList.toggle('is-open', !expanded);
});
navigation.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));
document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && menuButton.getAttribute('aria-expanded') === 'true') {
        closeMenu();
        menuButton.focus();
    }
});
document.addEventListener('click', event => {
    if (!event.target.closest('.site-header')) closeMenu();
});
window.matchMedia('(min-width: 901px)').addEventListener('change', closeMenu);

const projectGrid = document.querySelector('.project-grid');

if (projectGrid) {
    const projectCards = [...projectGrid.querySelectorAll('.project-card')];

    function equalizeProjectCards() {
        const heights = projectCards.map(card => {
            const measurement = card.cloneNode(true);
            measurement.querySelectorAll('details').forEach(details => details.removeAttribute('open'));
            Object.assign(measurement.style, {
                position: 'absolute',
                visibility: 'hidden',
                pointerEvents: 'none',
                width: `${card.offsetWidth}px`,
                minHeight: '0',
                transform: 'none',
            });
            document.body.append(measurement);
            const height = measurement.offsetHeight;
            measurement.remove();
            return height;
        });

        projectGrid.style.setProperty('--project-card-height', `${Math.max(...heights)}px`);
    }

    equalizeProjectCards();
    document.fonts.ready.then(equalizeProjectCards);
    window.addEventListener('resize', equalizeProjectCards);
}

// Keep the current section when switching languages.
document.querySelectorAll('.languages a').forEach(link => {
    link.addEventListener('click', () => { link.hash = window.location.hash; });
});

if ('IntersectionObserver' in window) {
    const sectionObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                navigation.querySelectorAll('a').forEach(link => {
                    const active = link.hash === `#${entry.target.id}`;
                    if (active) link.setAttribute('aria-current', 'location');
                    else link.removeAttribute('aria-current');
                });
            }
        });
    }, { rootMargin: '-15% 0px -55% 0px', threshold: 0 });
    document.querySelectorAll('main section[id]').forEach(section => sectionObserver.observe(section));
}
