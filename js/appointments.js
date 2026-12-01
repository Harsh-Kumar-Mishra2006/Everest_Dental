// DaanthSeva - appointment booking (Connected to PHP Backend)

const form = document.getElementById('appointmentForm');
const statusEl = document.getElementById('formStatus');
const dateInput = document.getElementById('date');
const listEl = document.getElementById('appointmentList'); // Added in case you render list later

// If the form doesn't exist on the page (e.g. guest is viewing), stop running this script
if (form) {

  // ---------- Helpers ----------
  function todayString() {
    const d = new Date();
    d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
    return d.toISOString().split('T')[0];
  }

  function formatDate(iso) {
    const [y, m, d] = iso.split('-').map(Number);
    return new Date(y, m - 1, d).toLocaleDateString('en-IN', {
      weekday: 'short', day: 'numeric', month: 'short', year: 'numeric'
    });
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

  // ---------- Form Submission (Connected to PHP) ----------
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    statusEl.textContent = 'Booking...';
    statusEl.style.color = 'var(--primary)';

    const data = {
  name: form.elements.name.value.trim(),
  email: form.elements.email.value.trim(), // Assuming you added an email input to the HTML
  phone: form.elements.phone.value.replace(/\s+/g, ''),
  service: form.elements.service.value,
  date: form.elements.date.value,
  time: form.elements.time.value,
  message: form.elements.message.value.trim()
};

    if (!validate(data)) {
      statusEl.textContent = '';
      return;
    }

    try {
      // Send data to the PHP backend
      const response = await fetch('https://harsh-kumar-mishra.infinityfreeapp.com/api/appointments.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      });

      const result = await response.json();

      if (result.status === 'success') {
        statusEl.textContent = '✅ ' + result.message;
        statusEl.style.color = 'green';
        form.reset();
        dateInput.min = todayString();
        
        // Optional: If you want to refresh the page to show updated data, uncomment below
        // setTimeout(() => window.location.reload(), 2000); 
      } else {
        statusEl.textContent = '❌ ' + result.message;
        statusEl.style.color = 'red';
      }
    } catch (error) {
      console.error(error);
      statusEl.textContent = '❌ Error connecting to server.';
      statusEl.style.color = 'red';
    }
  });

  // Clear the error state as the user fixes a field
  form.addEventListener('input', (e) => {
    if (e.target.name) setError(e.target.name, '');
  });
}