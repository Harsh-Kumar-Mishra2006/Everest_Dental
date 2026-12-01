<?php
require_once 'api/config.php';

// Fetch all appointments directly (no auth)
$stmt = $pdo->query("SELECT * FROM appointments ORDER BY date DESC, time DESC");
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Dashboard - Appointments</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 2rem; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        th, td { padding: 1rem; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #0b4d5c; color: white; }
    </style>
</head>
<body>
    <h2>Patient Appointments (Doctor Access Only)</h2>
    <?php if (count($appointments) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Service</th>
                    <th>Message</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $appt): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($appt['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($appt['email']); ?></td>
                        <td><?php echo htmlspecialchars($appt['phone']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($appt['date'])); ?></td>
                        <td><?php echo htmlspecialchars($appt['time']); ?></td>
                        <td><?php echo htmlspecialchars($appt['service']); ?></td>
                        <td><?php echo htmlspecialchars($appt['message']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No appointments found.</p>
    <?php endif; ?>
</body>
</html>