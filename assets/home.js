const tabList = document.querySelector('.nsh-tabs');
const tabs = Array.from(tabList.querySelectorAll('[role="tab"]'));

function selectTool(tab, focus = false) {
    for (const candidate of tabs) {
        const selected = candidate === tab;
        const panel = document.getElementById(candidate.getAttribute('aria-controls'));
        candidate.setAttribute('aria-selected', String(selected));
        candidate.tabIndex = selected ? 0 : -1;
        panel.hidden = !selected;
        panel.setAttribute('role', 'tabpanel');
        panel.setAttribute('aria-labelledby', candidate.id);
    }
    if (focus) tab.focus();
}

tabList.addEventListener('click', (event) => {
    const tab = event.target.closest('[role="tab"]');
    if (tab) selectTool(tab);
});

tabList.addEventListener('keydown', (event) => {
    const index = tabs.indexOf(event.target);
    if (index < 0) return;
    const next = {
        ArrowLeft: (index + tabs.length - 1) % tabs.length,
        ArrowRight: (index + 1) % tabs.length,
        Home: 0,
        End: tabs.length - 1,
    }[event.key];

    if (next === undefined) return;
    event.preventDefault();
    selectTool(tabs[next], true);
});

tabList.hidden = false;
selectTool(tabs[0]);
