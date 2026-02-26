<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';
clinicDb();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Management CMS</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <main class="container">
        <header class="topbar">
            <h1>Clinic Management CMS</h1>
            <p>Manage doctors, patients, and appointments in one dashboard.</p>
        </header>

        <section class="stats" id="statsCards">
            <article class="card">
                <h2>Doctors</h2>
                <p id="doctorCount">0</p>
            </article>
            <article class="card">
                <h2>Patients</h2>
                <p id="patientCount">0</p>
            </article>
            <article class="card">
                <h2>Appointments</h2>
                <p id="appointmentCount">0</p>
            </article>
        </section>

        <section class="grid">
            <article class="panel">
                <h3>Add Doctor</h3>
                <form id="doctorForm" class="stack">
                    <input type="text" name="name" placeholder="Doctor name" required>
                    <input type="text" name="specialty" placeholder="Specialty" required>
                    <input type="text" name="phone" placeholder="Phone" required>
                    <button type="submit">Save Doctor</button>
                </form>
            </article>

            <article class="panel">
                <h3>Add Patient</h3>
                <form id="patientForm" class="stack">
                    <input type="text" name="name" placeholder="Patient name" required>
                    <input type="date" name="dob" required>
                    <input type="text" name="phone" placeholder="Phone" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <button type="submit">Save Patient</button>
                </form>
            </article>

            <article class="panel wide">
                <h3>Schedule Appointment</h3>
                <form id="appointmentForm" class="stack">
                    <select name="patient_id" id="patientSelect" required>
                        <option value="">Select patient</option>
                    </select>
                    <select name="doctor_id" id="doctorSelect" required>
                        <option value="">Select doctor</option>
                    </select>
                    <input type="datetime-local" name="visit_date" required>
                    <select name="status">
                        <option>Scheduled</option>
                        <option>Completed</option>
                        <option>Cancelled</option>
                    </select>
                    <textarea name="notes" placeholder="Visit notes"></textarea>
                    <button type="submit">Save Appointment</button>
                </form>
            </article>
        </section>

        <section class="tables">
            <article class="panel">
                <h3>Doctors</h3>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Name</th><th>Specialty</th><th>Phone</th><th></th></tr></thead>
                        <tbody id="doctorRows"></tbody>
                    </table>
                </div>
            </article>

            <article class="panel">
                <h3>Patients</h3>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Name</th><th>DOB</th><th>Phone</th><th></th></tr></thead>
                        <tbody id="patientRows"></tbody>
                    </table>
                </div>
            </article>

            <article class="panel wide">
                <h3>Appointments</h3>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Date</th><th>Patient</th><th>Doctor</th><th>Status</th><th></th></tr></thead>
                        <tbody id="appointmentRows"></tbody>
                    </table>
                </div>
            </article>
        </section>

        <p id="message" class="message"></p>
    </main>

    <script src="assets/app.js"></script>
</body>
</html>
