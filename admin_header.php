<?php
require_once __DIR__.'/config.php';
require_login();
$displayName = $_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin • Sanskardham</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="/sanskardham/assets/css/styles.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid">
  <div class="row">
    <aside class="col-md-2 p-3 dashboard-sidebar">
      <div class="d-flex align-items-center mb-3">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" width="28" class="me-2" alt="">
        <strong>Sanskardham</strong>
      </div>
      <div class="small mb-3">Hello, <?= htmlspecialchars($displayName) ?></div>
      <nav class="nav flex-column gap-1">
        <a class="nav-link" href="/sanskardham/dashboard.php">Dashboard</a>
        <a class="nav-link" href="/sanskardham/admissions_manage.php">Admissions</a>
        <a class="nav-link" href="/sanskardham/fees.php">Fees</a>
        <a class="nav-link" href="/sanskardham/student_images.php">Student Images</a>
        <a class="nav-link" href="/sanskardham/medium.php">Medium</a>
        <a class="nav-link" href="/sanskardham/department.php">Department</a>
        <a class="nav-link" href="/sanskardham/class.php">Class</a>
        <a class="nav-link" href="/sanskardham/teacher.php">Teacher</a>
        <a class="nav-link" href="/sanskardham/timetable.php">Timetable</a>
        <a class="nav-link" href="/sanskardham/people.php">People</a>
        <a class="nav-link" href="/sanskardham/settings.php">Settings</a>
        <a class="nav-link" href="/sanskardham/index.php">Back to Site</a>
        <a class="nav-link" href="/sanskardham/logout.php">Logout</a>
      </nav>
    </aside>
    <main class="col-md-10 p-4">
