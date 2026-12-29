<?php
session_start();
include('config.php');

if (!isset($_POST['email'])) {
  header('Location: login.php');
  exit;
}
$email = $_POST['email'];
$password = $_POST['password'];
$login_type = $_POST['role'] ?? '';
if ($login_type !== 'student' && $login_type !== 'admin') {
  $_SESSION['error'] = 'Please choose an account type.';
  header('Location: login.php');
  exit;
}
if ($login_type == 'admin') {
  $sql = "SELECT instructor_id, full_name, account_role FROM instructors WHERE email='$email' AND password='$password'";
} else {
  $sql = "SELECT student_id, full_name FROM students WHERE university_email='$email' AND password='$password'";
}
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) != 1) {
  $_SESSION['error'] = 'Incorrect email or password.';
  header('Location: login.php');
  exit;
}

$row = mysqli_fetch_assoc($result);
$_SESSION['name'] = $row['full_name'];

if ($login_type == 'admin') {
  $_SESSION['user_id'] = $row['instructor_id'];
  if ($row['account_role'] == 'admin') {
    $_SESSION['role'] = 'administrator';
  } else {
    $_SESSION['role'] = 'organizer';
  }
  header('Location: admin_home.php');
} else {
  $_SESSION['user_id'] = $row['student_id'];
  $_SESSION['role'] = 'student';
  header('Location: user_home.php');
}
exit;
