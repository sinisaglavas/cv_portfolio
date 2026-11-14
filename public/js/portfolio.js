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
