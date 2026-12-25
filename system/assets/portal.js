'use strict';

const moreButton = document.querySelector('.student-more-trigger');
const moreMenu = document.querySelector('#student-more-menu');
if (moreButton && moreMenu instanceof HTMLDialogElement) {
    const closeButton = moreMenu.querySelector('.student-more-close');
    const syncExpanded = () => moreButton.setAttribute('aria-expanded', String(moreMenu.open));

    moreButton.addEventListener('click', () => {
        if (moreMenu.open) {
            moreMenu.close();
        } else {
            moreMenu.showModal();
            syncExpanded();
        }
    });
    closeButton.addEventListener('click', () => moreMenu.close());
    moreMenu.addEventListener('click', event => {
        if (event.target === moreMenu) moreMenu.close();
    });
    moreMenu.addEventListener('close', () => {
        syncExpanded();
        moreButton.focus();
    });
}

for (const form of document.querySelectorAll('form[method="post"]')) {
    let disabledButtons = [];
    form.addEventListener('submit', event => {
        if (form.dataset.sending) {
            event.preventDefault();
            return;
        }
        if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
            event.preventDefault();
            return;
        }
        form.dataset.sending = 'yes';
        form.setAttribute('aria-busy', 'true');
        const status = document.createElement('p');
        status.className = 'submission-status';
        status.setAttribute('role', 'status');
        status.textContent = 'Submitting, please wait...';
        form.append(status);
        // Keep the clicked button enabled until its name and value are submitted.
        setTimeout(() => {
            disabledButtons = [...form.querySelectorAll('button[type="submit"], button:not([type])')]
                .filter(button => !button.disabled);
            disabledButtons.forEach(button => { button.disabled = true; });
        }, 0);
    });
    window.addEventListener('pageshow', () => {
        delete form.dataset.sending;
        form.removeAttribute('aria-busy');
        form.querySelector('.submission-status')?.remove();
        disabledButtons.forEach(button => { button.disabled = false; });
        disabledButtons = [];
    });
}

for (const input of document.querySelectorAll('.picker input')) {
    const caption = input.parentElement.querySelector('[data-filename]');
    const container = input.closest('.upload, .doc');
    const feedback = container?.querySelector('.file-feedback');
    const original = caption.textContent;
    input.addEventListener('change', () => {
        const file = input.files[0];
        let error = '';
        if (file && !file.name.toLowerCase().endsWith('.pdf')) {
            error = 'Choose a PDF file.';
        } else if (file && (file.size === 0 || file.size > 5 * 1024 * 1024)) {
            error = 'Choose a non-empty PDF no larger than 5 MB.';
        }
        input.setCustomValidity(error);
        caption.textContent = file?.name || original;
        if (feedback) {
            feedback.textContent = error || (file ? 'File selected. Submit the form to upload it.' : '');
            feedback.classList.toggle('file-error', Boolean(error));
        }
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
        document.querySelector('#checked').textContent = selected.length + ' of ' + checks.length + ' selected';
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
    const start = offer.elements.start_date;
    const end = offer.elements.end_date;
    const checkDates = () => {
        end.setCustomValidity(start.value && end.value && end.value <= start.value
            ? 'The end date must be after the start date.' : '');
    };
    start.addEventListener('input', checkDates);
    end.addEventListener('input', checkDates);
    checkDates();
    const checkEmployer = () => {
        if (!warning) return;
        const changed = company.value !== warning.dataset.employer;
        warning.classList.toggle('attention', changed);
        offer.querySelector('.saved-file').hidden = changed;
    };
    company.addEventListener('change', checkEmployer);
    checkEmployer();
}

const registration = document.querySelector('form[action="?page=register"]');
if (registration) {
    const password = registration.elements.password;
    const repeat = registration.elements.repeat_password;
    const checkPasswords = () => {
        repeat.setCustomValidity(repeat.value && password.value !== repeat.value
            ? 'The passwords do not match.' : '');
    };
    password.addEventListener('input', checkPasswords);
    repeat.addEventListener('input', checkPasswords);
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
