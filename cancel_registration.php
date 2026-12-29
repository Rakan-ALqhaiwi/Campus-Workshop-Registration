<?php
session_start();
include('config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
  header('Location: login.php');
  exit;
}
if (!isset($_POST['registration_id'])) {
  header('Location: user_home.php');
  exit;
}
$registration_id = (int)$_POST['registration_id'];
$student_id = $_SESSION['user_id'];
$sql = "SELECT w.workshop_date FROM registrations r
        JOIN workshops w ON r.workshop_id=w.workshop_id
        WHERE r.registration_id=$registration_id AND r.student_id=$student_id
        AND r.status='Registered'";
$result = mysqli_query($conn, $sql);
$registration = mysqli_fetch_assoc($result);
if (!$registration) {
  $_SESSION['error'] = 'Registration not found or already cancelled.';
  header('Location: user_home.php');
  exit;
}
if ($registration['workshop_date'] < date('Y-m-d')) {
  $_SESSION['error'] = 'Past workshop registrations cannot be cancelled.';
  header('Location: user_home.php');
  exit;
}
$sql = "DELETE FROM registrations WHERE registration_id=$registration_id AND student_id=$student_id AND status='Registered'";
$res = mysqli_query($conn, $sql);
if ($res) {
  $_SESSION['message'] = 'The workshop was removed from your registrations.';
} else {
  $_SESSION['error'] = 'Could not cancel the registration.';
}
header('Location: user_home.php');
exit;
