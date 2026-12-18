<?php require_once 'config.php'; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=isset($pageTitle)?e($pageTitle):'Student Management'?></title><link rel="stylesheet" href="style.css"></head><body>
<header><a class="brand" href="index.php">CampusDesk</a><nav><a href="index.php">Students</a><?php if(!empty($_SESSION['admin_id'])): ?><a href="add_student.php">Add Student</a><a href="attendance.php">Attendance</a><a href="logout.php">Logout</a><?php else: ?><a href="login.php">Admin Login</a><?php endif; ?></nav></header><main class="container">
