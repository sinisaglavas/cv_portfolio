document.querySelectorAll('.project-details').forEach((details) => {
    details.querySelector('.show-less')?.addEventListener('click', () => {
        details.open = false;
        details.querySelector('summary')?.focus();
    });
});

const technologyRows = document.querySelectorAll('.technology-row');
const frontendTechnologyRow = technologyRows.item(0);

if (frontendTechnologyRow) {
    const reactSkill = document.createElement('span');
    reactSkill.innerHTML = '<img src="/images/tech/react.svg" alt="" width="24" height="24">React.js';
    frontendTechnologyRow.append(reactSkill);
}
