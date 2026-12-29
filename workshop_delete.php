<?php
session_start();
include('config.php');

if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'administrator' && $_SESSION['role'] != 'organizer')) {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];
if (isset($_POST['workshop_id'])) {
    $id = (int)$_POST['workshop_id'];
    $sql = "DELETE FROM workshops WHERE workshop_id=$id";
    if ($_SESSION['role'] == 'organizer') {
        $sql .= " AND owner_id=$user_id";
    }
    mysqli_query($conn, $sql);
}
header('Location: admin_home.php');
exit;
