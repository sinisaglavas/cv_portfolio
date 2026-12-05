document.querySelectorAll('.project-details').forEach((details) => {
    details.querySelector('.show-less')?.addEventListener('click', () => {
        details.open = false;
        details.querySelector('summary')?.focus();
    });
});
