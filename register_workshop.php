<?php
session_start();
include('config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
  header('Location: login.php');
  exit;
}
if (!isset($_POST['workshop_id'])) {
  header('Location: workshops.php');
  exit;
}
$workshop_id = (int)$_POST['workshop_id'];
$student_id = $_SESSION['user_id'];
$sql = "SELECT capacity, workshop_date, start_time, end_time FROM workshops WHERE workshop_id=$workshop_id";
$result = mysqli_query($conn, $sql);
$workshop = mysqli_fetch_assoc($result);
if (!$workshop || ($workshop['workshop_date'] < date('Y-m-d'))) {
  $_SESSION['error'] = 'This workshop is not available.';
  header('Location: workshops.php');
  exit;
}
$overlap_sql = "SELECT w.title
                FROM registrations r
                JOIN workshops w ON w.workshop_id = r.workshop_id
                WHERE r.student_id = ?
                  AND r.status = 'Registered'
                  AND w.workshop_id <> ?
                  AND w.workshop_date = ?
                  AND w.start_time < ?
                  AND w.end_time > ?
                LIMIT 1";
$overlap_check = mysqli_prepare($conn, $overlap_sql);
$workshop_date = $workshop['workshop_date'];
$requested_end_time = $workshop['end_time'];
$requested_start_time = $workshop['start_time'];
mysqli_stmt_bind_param(
  $overlap_check,
  'iisss',
  $student_id,
  $workshop_id,
  $workshop_date,
  $requested_end_time,
  $requested_start_time
);
mysqli_stmt_execute($overlap_check);
mysqli_stmt_store_result($overlap_check);
$has_overlap = mysqli_stmt_num_rows($overlap_check) > 0;
mysqli_stmt_close($overlap_check);

if ($has_overlap) {
  $_SESSION['error'] = 'You already have another workshop at this time.';
  header("Location: workshop.php?id=$workshop_id");
  exit;
}

$sql = "SELECT COUNT(*) AS booked FROM registrations WHERE workshop_id=$workshop_id AND status='Registered'";
$booking_result = mysqli_query($conn, $sql);
$booking = mysqli_fetch_assoc($booking_result);
if ($booking['booked'] >= $workshop['capacity']) {
  $_SESSION['error'] = 'This workshop has no available seats.';
  header("Location: workshop.php?id=$workshop_id");
  exit;
}

$sql = "SELECT registration_id, status FROM registrations
        WHERE student_id=$student_id AND workshop_id=$workshop_id";
$result = mysqli_query($conn, $sql);
$registration = mysqli_fetch_assoc($result);

if (!$registration) {
  $sql = "INSERT INTO registrations (student_id, workshop_id, status)
          VALUES ($student_id, $workshop_id, 'Registered')";
} elseif ($registration['status'] == 'Cancelled') {
  $registration_id = $registration['registration_id'];
  $sql = "UPDATE registrations SET status='Registered', registration_date=CURRENT_TIMESTAMP
          WHERE registration_id=$registration_id AND student_id=$student_id";
} else {
  $_SESSION['error'] = 'You are already registered for this workshop.';
  header("Location: workshop.php?id=$workshop_id");
  exit;
}

$res = mysqli_query($conn, $sql);
if ($res) {
  $_SESSION['message'] = 'Registration completed successfully.';
} else {
  $_SESSION['error'] = 'Registration failed. Please try again.';
}
header('Location: user_home.php');
exit;
