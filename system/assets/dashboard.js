'use strict';

const dashboard = document.querySelector('#dash-content');
const checkNow = document.querySelector('#dash-refresh');
const checkTime = document.querySelector('#dash-status');
const announce = document.querySelector('#dash-message');
let checking = false;
let previous = null;

async function refreshDashboard(manual = false) {
    if (checking || document.hidden) return;
    checking = true;
    checkNow.setAttribute('aria-busy', 'true');
    const request = new AbortController();
    const timeout = window.setTimeout(() => request.abort(), 12000);
    try {
        const response = await fetch('?page=dashboard-live', {
            cache: 'no-store', signal: request.signal, headers: {Accept: 'application/json'}
        });
        if (response.status === 401 || response.status === 403) {
            dashboard.replaceChildren();
            location.replace('?page=login');
            return;
        }
        if (!response.ok) throw new Error('Unavailable');
        const data = await response.json();
        if (String(data.studentId) !== dashboard.dataset.student) {
            location.reload();
            return;
        }
        if (typeof data.html !== 'string') throw new Error('Missing dashboard data');
        const changed = previous !== data.html;
        if (changed) {
            const open = [...dashboard.querySelectorAll('details[open]')].map(el => el.id);
            const focused = document.activeElement;
            const section = focused.closest('details')?.id;
            const scroll = [...dashboard.querySelectorAll('ul')].map(el => el.scrollTop);
            // Same-origin HTML, escaped by the same PHP view as the first page.
            dashboard.innerHTML = data.html;
            open.forEach(id => {
                const details = document.getElementById(id);
                if (details) details.open = true;
            });
            dashboard.querySelectorAll('ul').forEach((el, i) => { el.scrollTop = scroll[i] || 0; });
            if (focused.tagName === 'SUMMARY' && section) {
                document.getElementById(section)?.querySelector('summary').focus({preventScroll: true});
            } else if (focused.tagName === 'A' && !focused.isConnected) {
                const link = [...dashboard.querySelectorAll('a')].find(el =>
                    el.href === focused.href && el.textContent === focused.textContent);
                (link || checkNow).focus({preventScroll: true});
            }
            previous = data.html;
        }
        checkTime.textContent = 'Updated ' + data.updated;
        checkTime.classList.remove('stale');
        if (manual || changed) announce.textContent = 'Dashboard updated at ' + data.updated;
    } catch {
        checkTime.textContent = 'Refresh failed. Showing previous results.';
        checkTime.classList.add('stale');
        announce.textContent = checkTime.textContent;
    } finally {
        clearTimeout(timeout);
        checking = false;
        checkNow.removeAttribute('aria-busy');
    }
}

checkNow.addEventListener('click', event => {
    event.preventDefault();
    refreshDashboard(true);
});
setInterval(refreshDashboard, 30000);
document.addEventListener('visibilitychange', () => {
    if (!document.hidden) refreshDashboard();
});
window.addEventListener('pageshow', event => {
    if (event.persisted) refreshDashboard();
});
