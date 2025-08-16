function getLocalDateTimeString(date = new Date()) {
    const offset = date.getTimezoneOffset();
    const localDate = new Date(date.getTime() - offset * 60 * 1000);
    return localDate.toISOString().slice(0, 16);
}
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const form = startDateInput.closest('form');

    function updateEndDateMin() {
        const startVal = startDateInput.value;
        if (startVal) {
            endDateInput.min = startVal;
            // If end date is less than start date, reset it
            if (endDateInput.value && endDateInput.value < startVal) {
                endDateInput.value = startVal;
            }
        }
    }

    // Update min on page load and when start date changes
    updateEndDateMin();
    startDateInput.addEventListener('change', updateEndDateMin);

    // Prevent submission if end < start
    form.addEventListener('submit', function(e) {
        const startVal = startDateInput.value;
        const endVal = endDateInput.value;
        if (startVal && endVal && endVal < startVal) {
            alert('End Date & Time must be after Start Date & Time.');
            endDateInput.focus();
            e.preventDefault();
        }
    });
});
