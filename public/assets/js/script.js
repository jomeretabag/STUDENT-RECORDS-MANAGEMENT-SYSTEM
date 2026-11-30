'use strict';

document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        const studentName = form.dataset.studentName || 'this student';
        if (!window.confirm(`Delete the record for ${studentName}? This action cannot be undone.`)) {
            event.preventDefault();
            return;
        }

        const submitButton = form.querySelector('button[type="submit"]');
        if (submitButton) {
            submitButton.disabled = true;
        }
    });
});
