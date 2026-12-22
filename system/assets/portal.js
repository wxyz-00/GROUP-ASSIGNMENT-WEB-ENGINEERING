'use strict';

// Prevent a form from being submitted twice.
for (const form of document.querySelectorAll('form[method="post"]')) {
    form.addEventListener('submit', event => {
        if (form.dataset.sending) event.preventDefault();
        else form.dataset.sending = 'yes';
    });
    window.addEventListener('pageshow', () => { delete form.dataset.sending; });
}

// Show the selected file name.
for (const input of document.querySelectorAll('.picker input')) {
    const caption = input.parentElement.querySelector('[data-filename]');
    const original = caption.textContent;
    input.addEventListener('change', () => {
        caption.textContent = input.files[0]?.name || original;
    });
}

const checklist = document.querySelector('#checklist');
if (checklist) {
    const checks = [...checklist.querySelectorAll('[data-credits]')];
    const meter = checklist.querySelector('progress');
    const status = document.querySelector('#readiness');
    const refresh = () => {
        const selected = checks.filter(box => box.checked);
        const total = selected.reduce((sum, box) => sum + Number(box.dataset.credits), 0);
        document.querySelector('#checked').textContent = selected.length + ' of ' + checks.length;
        document.querySelector('#credits').textContent = total;
        meter.value = total;
        status.textContent = 'Unsaved';
        status.classList.remove('green');
        const missing = meter.max - total;
        document.querySelector('#preview').textContent = missing
            ? missing + ' credit hours left. Save to keep changes.'
            : 'Save with a transcript to finish the check.';
    };
    checklist.addEventListener('change', refresh);
    if (document.querySelector('[role="alert"]')) refresh();
}

const offer = document.querySelector('#offer');
if (offer) {
    const company = offer.elements.company_id;
    const warning = offer.querySelector('[data-employer]');
    const checkEmployer = () => {
        if (!warning) return;
        const changed = company.value !== warning.dataset.employer;
        warning.classList.toggle('attention', changed);
        offer.querySelector('.saved-file').hidden = changed;
    };
    company.addEventListener('change', checkEmployer);
    checkEmployer();
}

const directory = document.querySelector('#directory');
if (directory) {
    const results = document.querySelector('#results');
    const count = document.querySelector('#count');
    let timer;
    let active;

    async function update() {
        const query = new URLSearchParams(new FormData(directory));
        query.set('page', 'search');
        const request = new AbortController();
        active = request;
        try {
            const response = await fetch('index.php?' + query, {signal: request.signal});
            if (response.status === 401) {
                location.assign('?page=login');
                return;
            }
            if (!response.ok) throw new Error('Search failed');
            const data = await response.json();
            if (request.signal.aborted) return;
            // Add the server-rendered search results.
            results.innerHTML = data.html;
            count.textContent = data.count + (data.count === 1 ? ' opportunity' : ' opportunities');
            query.set('page', 'companies');
            history.replaceState(null, '', '?' + query);
        } catch (error) {
            if (error.name !== 'AbortError') {
                count.textContent = 'Showing previous results. Press Search to retry.';
            }
        } finally {
            if (active === request) results.removeAttribute('aria-busy');
        }
    }

    directory.addEventListener('input', () => {
        clearTimeout(timer);
        active?.abort();
        active = null;
        count.textContent = 'Searching…';
        results.setAttribute('aria-busy', 'true');
        timer = setTimeout(update, 220);
    });
}
