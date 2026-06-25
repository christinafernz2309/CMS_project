function validateBookingForm() {
    const form = document.querySelector('[data-booking-form]');

    const name = form.name.value.trim();
    const email = form.email.value.trim();
    const service = form.service.value;
    const time = form.appointment_time.value;

    if (!name || !email || !service || !time) {
        alert('Please fill in all fields.');
        return false;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Please enter a valid email address.');
        return false;
    }

    if (new Date(time) < new Date()) {
        alert('Please select a future date and time.');
        return false;
    }

    return true;
}

document.querySelectorAll('[data-auto-submit]').forEach((field) => {
    field.addEventListener('change', () => field.form.submit());
});
