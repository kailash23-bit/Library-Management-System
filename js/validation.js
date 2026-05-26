document.addEventListener('DOMContentLoaded', function() {
    const leaveForm = document.querySelector('#leave-form');
    if (!leaveForm) return;

    const startDate = leaveForm.querySelector('input[name="start_date"]');
    const endDate = leaveForm.querySelector('input[name="end_date"]');
    const totalDays = leaveForm.querySelector('input[name="total_days"]');

    if (startDate && endDate && totalDays) {
        function updateDays() {
            const start = new Date(startDate.value);
            const end = new Date(endDate.value);
            if (start && end && end >= start) {
                const diff = Math.ceil((end - start) / (1000 * 60 * 60 * 24)) + 1;
                totalDays.value = diff;
            }
        }

        startDate.addEventListener('change', updateDays);
        endDate.addEventListener('change', updateDays);
    }
});
