<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

$pdo = clinicDb();
$action = $_GET['action'] ?? '';

try {
    if ($action === 'dashboard') {
        echo json_encode(fetchDashboard($pdo));
        exit;
    }

    if ($action === 'add_doctor' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $specialty = trim($_POST['specialty'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if ($name === '' || $specialty === '' || $phone === '') {
            http_response_code(422);
            echo json_encode(['error' => 'All doctor fields are required.']);
            exit;
        }

        $stmt = $pdo->prepare('INSERT INTO doctors (name, specialty, phone, created_at) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $specialty, $phone, date('c')]);

        echo json_encode(['ok' => true]);
        exit;
    }

    if ($action === 'add_patient' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $dob = trim($_POST['dob'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($name === '' || $dob === '' || $phone === '' || $email === '') {
            http_response_code(422);
            echo json_encode(['error' => 'All patient fields are required.']);
            exit;
        }

        $stmt = $pdo->prepare('INSERT INTO patients (name, dob, phone, email, created_at) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$name, $dob, $phone, $email, date('c')]);

        echo json_encode(['ok' => true]);
        exit;
    }

    if ($action === 'add_appointment' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $patientId = (int)($_POST['patient_id'] ?? 0);
        $doctorId = (int)($_POST['doctor_id'] ?? 0);
        $visitDate = trim($_POST['visit_date'] ?? '');
        $status = trim($_POST['status'] ?? 'Scheduled');
        $notes = trim($_POST['notes'] ?? '');

        if ($patientId <= 0 || $doctorId <= 0 || $visitDate === '') {
            http_response_code(422);
            echo json_encode(['error' => 'Patient, doctor and visit date are required.']);
            exit;
        }

        $patientCheck = $pdo->prepare('SELECT id FROM patients WHERE id = ?');
        $doctorCheck = $pdo->prepare('SELECT id FROM doctors WHERE id = ?');
        $patientCheck->execute([$patientId]);
        $doctorCheck->execute([$doctorId]);

        if (!$patientCheck->fetch() || !$doctorCheck->fetch()) {
            http_response_code(422);
            echo json_encode(['error' => 'Selected patient or doctor does not exist.']);
            exit;
        }

        $stmt = $pdo->prepare('INSERT INTO appointments (patient_id, doctor_id, visit_date, status, notes, created_at) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$patientId, $doctorId, $visitDate, $status, $notes, date('c')]);

        echo json_encode(['ok' => true]);
        exit;
    }

    if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $entity = $_POST['entity'] ?? '';
        $id = (int)($_POST['id'] ?? 0);

        $map = [
            'doctor' => 'doctors',
            'patient' => 'patients',
            'appointment' => 'appointments',
        ];

        if (!isset($map[$entity]) || $id <= 0) {
            http_response_code(422);
            echo json_encode(['error' => 'Invalid delete request.']);
            exit;
        }

        $stmt = $pdo->prepare('DELETE FROM ' . $map[$entity] . ' WHERE id = ?');
        $stmt->execute([$id]);

        echo json_encode(['ok' => true]);
        exit;
    }

    http_response_code(404);
    echo json_encode(['error' => 'Unknown action']);
} catch (Throwable $exception) {
    http_response_code(500);
    echo json_encode(['error' => $exception->getMessage()]);
}

function fetchDashboard(PDO $pdo): array
{
    $doctors = $pdo->query('SELECT * FROM doctors ORDER BY id DESC')->fetchAll();
    $patients = $pdo->query('SELECT * FROM patients ORDER BY id DESC')->fetchAll();

    $appointments = $pdo->query(
        'SELECT a.id, a.visit_date, a.status, a.notes, p.name AS patient_name, d.name AS doctor_name
         FROM appointments a
         JOIN patients p ON p.id = a.patient_id
         JOIN doctors d ON d.id = a.doctor_id
         ORDER BY a.visit_date ASC, a.id DESC'
    )->fetchAll();

    return [
        'stats' => [
            'doctors' => count($doctors),
            'patients' => count($patients),
            'appointments' => count($appointments),
        ],
        'doctors' => $doctors,
        'patients' => $patients,
        'appointments' => $appointments,
    ];
}
