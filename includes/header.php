<?php
// includes/header.php
// $pageTitle  — set before including
// $activePage — 'home' | 'teachers' | 'departments' | 'facilities' | 'programs'
// $isAdmin    — true if inside admin area
// $depth      — '' for root, '../' for one level deep

$pageTitle  = $pageTitle  ?? 'FUUAST Faculty Management System';
$activePage = $activePage ?? 'home';
$depth      = $depth      ?? '';

// Session must be started by the calling page
$loggedIn   = isset($_SESSION['user_id']);
$userName   = $_SESSION['user_name'] ?? '';
$userRole   = $_SESSION['user_role'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tabler Icons (used in design) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.3.0/tabler-icons.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= $depth ?>assets/css/style.css">
</head>
<body>

<!-- ═══════════════════════════ NAVBAR ═══════════════════════════ -->
<nav class="nav">
    <a class="nav-brand" href="<?= $depth ?>index.php">
        🎓 <span>FUUAST</span> Faculty
    </a>

    <a href="<?= $depth ?>index.php"               class="nav-link <?= $activePage === 'home'        ? 'active' : '' ?>">Home</a>
    <a href="<?= $depth ?>pages/departments.php"   class="nav-link <?= $activePage === 'departments' ? 'active' : '' ?>">Departments</a>
    <a href="<?= $depth ?>pages/teachers.php"      class="nav-link <?= $activePage === 'teachers'    ? 'active' : '' ?>">Teachers</a>
    <a href="<?= $depth ?>pages/facilities.php"    class="nav-link <?= $activePage === 'facilities'  ? 'active' : '' ?>">Facilities</a>
    <a href="<?= $depth ?>pages/programs.php"      class="nav-link <?= $activePage === 'programs'    ? 'active' : '' ?>">Programs</a>

    <div class="nav-right">
        <?php if ($loggedIn): ?>
            <span style="font-size:12px;color:rgba(255,255,255,.65);">
                <?= e($userName) ?> &middot; <?= ucfirst(e($userRole)) ?>
            </span>
            <?php if ($userRole === 'admin' || $userRole === 'hod'): ?>
                <a href="<?= $depth ?>admin/dashboard.php" class="btn-nav btn-register">Dashboard</a>
            <?php endif; ?>
            <a href="<?= $depth ?>pages/logout.php" class="btn-nav btn-login">Logout</a>
        <?php else: ?>
            <a href="<?= $depth ?>pages/login.php"    class="btn-nav btn-login">Login</a>
            <a href="<?= $depth ?>pages/register.php" class="btn-nav btn-register">Register</a>
        <?php endif; ?>
    </div>
</nav>
