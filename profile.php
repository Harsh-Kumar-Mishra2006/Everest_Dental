<?php
// Include helpers to access session variables
require_once 'api/helpers.php'; 

// Protect the page: if not logged in, send back to login
if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - DaantSeva</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f7f6; margin: 0; padding: 0; }
        .dashboard { max-width: 800px; margin: 4rem auto; background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 1rem; margin-bottom: 2rem; }
        .header h1 { color: #0b4d5c; margin: 0; }
        .logout-btn { background: #e74c3c; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 6px; font-size: 0.9rem; }
        .panel { padding: 1.5rem; background: #f9fcfd; border-radius: 8px; border-left: 4px solid #0b4d5c; }
    </style>
</head>
<body>

<div class="dashboard">
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($name); ?>!</h1>
        <a href="api/auth.php?action=logout" class="logout-btn">Logout</a>
    </div>

    <?php if($role === 'doctor'): ?>
        <!-- DOCTOR VIEW -->
        <div class="panel">
            <h2>Doctor Dashboard</h2>
            <p>Here you will be able to view all patient appointments.</p>
            <!-- We will build the appointments table here later -->
        </div>

    <?php else: ?>
        <!-- PATIENT VIEW -->
        <div class="panel">
            <h2>Patient Dashboard</h2>
            <p>You can book an appointment from the home page.</p>
            <p>Your booked appointments will appear here.</p>
            <!-- We will link appointments here later -->
        </div>
    <?php endif; ?>
</div>

</body>
</html>