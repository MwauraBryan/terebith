(() => {
    const form = document.getElementById('booking-form');
    if (!form) return;
    document.getElementById('booking-next').disabled = false;
    const details = document.getElementById('booking-details');
    const review = document.getElementById('booking-review');
    const summary = document.getElementById('booking-summary');
    const steps = document.querySelectorAll('.booking-steps li');
    function showReview(show) {
        details.hidden = show;
        review.hidden = !show;
        steps.forEach(step => {
            if (step.dataset.step === (show ? 'review' : 'details')) step.setAttribute('aria-current', 'step');
            else step.removeAttribute('aria-current');
        });
        (show ? document.getElementById('booking-review-heading') : document.getElementById('booking-tour')).focus();
    }
    form.addEventListener('submit', event => {
        event.preventDefault();
        if (!form.reportValidity()) return;
        const data = new FormData(form);
        const tour = document.getElementById('booking-tour');
        const rows = [
            ['Safari package', tour.selectedOptions[0].textContent],
            ['Preferred start date', data.get('date')],
            ['Travelers', data.get('travelers')],
            ['Full name', data.get('name')],
            ['Email address', data.get('email')],
            ['Phone number', data.get('phone')],
            ['Additional requests', data.get('notes') || 'None']
        ];
        summary.replaceChildren();
        rows.forEach(([label, value]) => {
            const row = document.createElement('div');
            const term = document.createElement('dt');
            const description = document.createElement('dd');
            term.textContent = label;
            description.textContent = value;
            row.append(term, description);
            summary.append(row);
        });
        showReview(true);
    });
    document.getElementById('booking-edit').addEventListener('click', () => showReview(false));
})();
