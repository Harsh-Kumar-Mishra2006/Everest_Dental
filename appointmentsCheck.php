<?php
// 1. Load helpers and protect the page
require_once 'api/helpers.php';
require_once 'api/config.php'; // Need DB connection to fetch data

// Ensure only doctors can access this page
requireDoctor();

$doctorName = $_SESSION['name'];

// 2. Fetch all appointments from the database
// We join the users table to get the patient's name and email
$query = "
    SELECT a.id, a.date, a.time, a.service, a.message, a.status, 
           u.name as patient_name, u.email as patient_email 
    FROM appointments a 
    JOIN users u ON a.patient_id = u.id 
    ORDER BY a.date DESC, a.time DESC
";
$stmt = $pdo->query($query);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - Appointments</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary: #0b4d5c;
            --primary-light: #1d6e7e;
            --bg-light: #f4f7f6;
            --text-dark: #1e2b32;
            --text-soft: #3c4b54;
        }
        body { font-family: 'Inter', sans-serif; background: var(--bg-light); margin: 0; padding: 0; color: var(--text-dark); }
        
        /* Navbar */
        .navbar { background: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .brand { font-size: 1.2rem; font-weight: 700; color: var(--primary); text-decoration: none; }
        .nav-links a { text-decoration: none; color: var(--text-soft); font-weight: 500; margin-left: 1.5rem; transition: 0.2s; }
        .nav-links a:hover { color: var(--primary); }
        .logout-btn { color: #c0392b !important; }

        /* Dashboard Layout */
        .dashboard-container { max-width: 1200px; margin: 3rem auto; padding: 0 1.5rem; }
        .header-area { margin-bottom: 2rem; }
        .header-area h1 { color: var(--primary); margin-bottom: 0.5rem; }
        .header-area p { color: var(--text-soft); }

        /* Table Styling */
        .table-container { background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 1.2rem 1.5rem; border-bottom: 1px solid #eee; }
        th { background: #f9fbfc; color: var(--primary); font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px; }
        td { font-size: 0.95rem; vertical-align: middle; }
        
        .patient-info strong { display: block; color: var(--text-dark); }
        .patient-info span { font-size: 0.85rem; color: var(--text-soft); }

        .badge { display: inline-block; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-confirmed { background: #d4edda; color: #155724; }
        .badge-cancelled { background: #f8d7da; color: #721c24; }

        .action-btn { background: var(--primary); color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-size: 0.85rem; transition: 0.2s; }
        .action-btn:hover { background: var(--primary-light); }
        
        .empty-state { text-align: center; padding: 4rem; color: var(--text-soft); }
        .empty-state i { font-size: 3rem; color: #ccc; margin-bottom: 1rem; }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="index.php" class="brand">DaantSeva</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="appointmentsCheck.php" style="color: var(--primary); font-weight: 700;">Appointments</a>
            <span style="margin-left: 1.5rem; color: var(--text-soft);">Dr. <?php echo htmlspecialchars($doctorName); ?></span>
            <a href="api/auth.php?action=logout" class="logout-btn">Logout</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="dashboard-container">
        <div class="header-area">
            <h1>Patient Appointments</h1>
            <p>Here is the list of all appointments booked by patients.</p>
        </div>

        <div class="table-container">
            <?php if (count($appointments) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Date & Time</th>
                            <th>Service</th>
                            <th>Message</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $appt): ?>
                            <tr>
                                <td>
                                    <div class="patient-info">
                                        <strong><?php echo htmlspecialchars($appt['patient_name']); ?></strong>
                                        <span><?php echo htmlspecialchars($appt['patient_email']); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <strong><?php echo date('M d, Y', strtotime($appt['date'])); ?></strong><br>
                                    <span style="color: var(--text-soft); font-size: 0.9rem;"><?php echo htmlspecialchars($appt['time']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($appt['service']); ?></td>
                                <td style="max-width: 200px; font-size: 0.9rem; color: var(--text-soft);">
                                    <?php echo $appt['message'] ? htmlspecialchars($appt['message']) : '<em>No message</em>'; ?>
                                </td>
                                <td>
                                    <span class="badge badge-<?php echo $appt['status']; ?>">
                                        <?php echo ucfirst($appt['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <h3>No appointments yet</h3>
                    <p>When patients book visits, they will appear here.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>