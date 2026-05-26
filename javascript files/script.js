document.addEventListener('DOMContentLoaded', function() {
    const profileForm = document.querySelector('#profile-form');
    const leaveForm = document.querySelector('#leave-form');

    if (profileForm) {
        profileForm.addEventListener('submit', function(event) {
            const password = profileForm.querySelector('input[name="password"]').value;
            const confirmPassword = profileForm.querySelector('input[name="confirm_password"]').value;

            if (password !== '' && password !== confirmPassword) {
                event.preventDefault();
                alert('Passwords do not match.');
            }
        });
    }

    if (leaveForm) {
        const startDate = leaveForm.querySelector('input[name="start_date"]');
        const endDate = leaveForm.querySelector('input[name="end_date"]');
        const totalDays = leaveForm.querySelector('input[name="total_days"]');

        function updateDays() {
            if (!startDate.value || !endDate.value) {
                totalDays.value = '';
                return;
            }

            const start = new Date(startDate.value);
            const end = new Date(endDate.value);

            if (isNaN(start.getTime()) || isNaN(end.getTime())) {
                totalDays.value = '';
                return;
            }

            const diff = Math.ceil((end - start) / (1000 * 60 * 60 * 24)) + 1;
            totalDays.value = diff > 0 ? diff : '';
        }

        startDate.addEventListener('change', updateDays);
        endDate.addEventListener('change', updateDays);
    }
});

function confirmLeaveAction(action, id) {
    const message = action === 'approve'
        ? 'Approve this leave request?'
        : 'Reject this leave request?';

    if (confirm(message)) {
        window.location.href = `?action=${action}&id=${id}`;
    }
}

function toggleMenu() {
    const container = document.querySelector('.container');
    if (container) {
        container.classList.toggle('collapsed');
    }
}

function enableDemoMode() {
    const demoNotice = document.createElement('div');
    demoNotice.style = 'position:fixed;bottom:20px;right:20px;background:#667eea;color:white;padding:12px 18px;border-radius:8px;box-shadow:0 5px 15px rgba(0,0,0,0.2);z-index:1000;';
    demoNotice.textContent = 'Demo mode active';
    document.body.appendChild(demoNotice);
}

if (window.location.search.includes('demo=1')) {
    document.addEventListener('DOMContentLoaded', enableDemoMode);
}
