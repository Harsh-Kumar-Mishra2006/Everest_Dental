// DaanthSeva - appointment booking (Connected to PHP Backend)

const form = document.getElementById('appointmentForm');
const statusEl = document.getElementById('formStatus');
const dateInput = document.getElementById('date');

// 1. Check URL for success/error messages after redirect from PHP
document.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.has('success') && urlParams.get('success') === 'AppointmentBooked') {
        if (statusEl) {
            statusEl.textContent = '✅ Appointment booked successfully!';
            statusEl.style.color = 'green';
            // Scroll down to the form automatically
            document.getElementById('appointment').scrollIntoView();
        }
    } else if (urlParams.has('error')) {
        if (statusEl) {
            statusEl.textContent = '❌ Error booking appointment. Please try again.';
            statusEl.style.color = 'red';
            document.getElementById('appointment').scrollIntoView();
        }
    }
});

// 2. Setup Form Logic (Only if the form exists on the page)
if (form) {

  // ---------- Helpers ----------
  function todayString() {
    const d = new Date();
    d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
    return d.toISOString().split('T')[0];
  }

  // ---------- Validation ----------
  function setError(field, message) {
    const input = form.elements[field];
    const errorEl = form.querySelector('[data-for="' + field + '"]');
    if (errorEl) errorEl.textContent = message;
    if (input) input.classList.toggle('invalid', Boolean(message));
  }

  function validate(data) {
    let ok = true;
    const check = (field, bad, message) => {
      setError(field, bad ? message : '');
      if (bad) ok = false;
    };

    check('name', data.name.length < 2, 'Enter your full name.');
    check('phone', !/^[1-9]\d{9}$/.test(data.phone), 'Enter a valid 10-digit mobile number.');
    check('service', !data.service, 'Choose a service.');
    check('date', !data.date || data.date < todayString(), 'Choose today or a future date.');
    check('time', !data.time, 'Choose a time.');
    return ok;
  }

  // ---------- Setup ----------
  dateInput.min = todayString();

  // ---------- Form Submission (Just validation, form submits natively) ----------
  form.addEventListener('submit', (e) => {
    statusEl.textContent = 'Booking...';
    statusEl.style.color = 'var(--primary)';

    const validateData = {
        name: form.elements.name.value.trim(),
        phone: form.elements.phone.value.replace(/\s+/g, ''),
        service: form.elements.service.value,
        date: form.elements.date.value,
        time: form.elements.time.value
    };

    // If validation fails, STOP the form from submitting
    if (!validate(validateData)) {
      e.preventDefault(); 
      statusEl.textContent = '';
      return;
    }
    // If validation passes, the form will naturally submit to the URL in the <form action="...">
  });

  // Clear the error state as the user fixes a field
  form.addEventListener('input', (e) => {
    if (e.target.name) setError(e.target.name, '');
  });
}