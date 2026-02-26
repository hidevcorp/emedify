const messageNode = document.getElementById('message');
const doctorForm = document.getElementById('doctorForm');
const patientForm = document.getElementById('patientForm');
const appointmentForm = document.getElementById('appointmentForm');

async function request(action, method = 'GET', body = null) {
  const options = { method };
  if (body) {
    options.body = body;
  }

  const response = await fetch(`api.php?action=${action}`, options);
  const payload = await response.json();
  if (!response.ok) {
    throw new Error(payload.error || 'Request failed');
  }

  return payload;
}

function showMessage(text, type = 'success') {
  messageNode.textContent = text;
  messageNode.className = `message ${type}`;
  setTimeout(() => {
    messageNode.textContent = '';
    messageNode.className = 'message';
  }, 2200);
}

function actionButton(entity, id) {
  return `<button class="danger" data-delete="${entity}" data-id="${id}">Delete</button>`;
}

function renderDashboard(data) {
  document.getElementById('doctorCount').textContent = data.stats.doctors;
  document.getElementById('patientCount').textContent = data.stats.patients;
  document.getElementById('appointmentCount').textContent = data.stats.appointments;

  const doctorRows = document.getElementById('doctorRows');
  doctorRows.innerHTML = data.doctors
    .map((item) => `<tr><td>${item.name}</td><td>${item.specialty}</td><td>${item.phone}</td><td>${actionButton('doctor', item.id)}</td></tr>`)
    .join('');

  const patientRows = document.getElementById('patientRows');
  patientRows.innerHTML = data.patients
    .map((item) => `<tr><td>${item.name}</td><td>${item.dob}</td><td>${item.phone}</td><td>${actionButton('patient', item.id)}</td></tr>`)
    .join('');

  const appointmentRows = document.getElementById('appointmentRows');
  appointmentRows.innerHTML = data.appointments
    .map((item) => `<tr><td>${new Date(item.visit_date).toLocaleString()}</td><td>${item.patient_name}</td><td>${item.doctor_name}</td><td>${item.status}</td><td>${actionButton('appointment', item.id)}</td></tr>`)
    .join('');

  const doctorSelect = document.getElementById('doctorSelect');
  doctorSelect.innerHTML = '<option value="">Select doctor</option>' +
    data.doctors.map((item) => `<option value="${item.id}">${item.name} (${item.specialty})</option>`).join('');

  const patientSelect = document.getElementById('patientSelect');
  patientSelect.innerHTML = '<option value="">Select patient</option>' +
    data.patients.map((item) => `<option value="${item.id}">${item.name}</option>`).join('');
}

async function refresh() {
  const data = await request('dashboard');
  renderDashboard(data);
}

async function handleSubmit(form, action, reset = true) {
  const formData = new FormData(form);
  await request(action, 'POST', formData);
  if (reset) {
    form.reset();
  }
  await refresh();
}

doctorForm.addEventListener('submit', async (event) => {
  event.preventDefault();
  try {
    await handleSubmit(doctorForm, 'add_doctor');
    showMessage('Doctor saved');
  } catch (error) {
    showMessage(error.message, 'error');
  }
});

patientForm.addEventListener('submit', async (event) => {
  event.preventDefault();
  try {
    await handleSubmit(patientForm, 'add_patient');
    showMessage('Patient saved');
  } catch (error) {
    showMessage(error.message, 'error');
  }
});

appointmentForm.addEventListener('submit', async (event) => {
  event.preventDefault();
  try {
    await handleSubmit(appointmentForm, 'add_appointment');
    showMessage('Appointment saved');
  } catch (error) {
    showMessage(error.message, 'error');
  }
});

document.body.addEventListener('click', async (event) => {
  const target = event.target;
  if (!(target instanceof HTMLElement)) {
    return;
  }

  const entity = target.getAttribute('data-delete');
  const id = target.getAttribute('data-id');
  if (!entity || !id) {
    return;
  }

  try {
    const formData = new FormData();
    formData.append('entity', entity);
    formData.append('id', id);
    await request('delete', 'POST', formData);
    await refresh();
    showMessage('Record deleted');
  } catch (error) {
    showMessage(error.message, 'error');
  }
});

refresh().catch((error) => showMessage(error.message, 'error'));
