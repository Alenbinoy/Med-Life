<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

$uid = $_SESSION['user_id'];
$page_title = "My Appointments";

$stmt = $pdo->prepare("SELECT a.*, h.name as hosp_name, h.specialty, h.address FROM appointments a JOIN hospitals h ON a.hospital_id = h.id WHERE a.user_id = ? ORDER BY a.appt_date DESC");
$stmt->execute([$uid]);
$appointments = $stmt->fetchAll();

$pending = $confirmed = $completed = $cancelled = 0;
foreach ($appointments as $a) {
    if ($a['status'] == 'Pending') $pending++;
    elseif ($a['status'] == 'Confirmed') $confirmed++;
    elseif ($a['status'] == 'Completed') $completed++;
    elseif ($a['status'] == 'Cancelled') $cancelled++;
}
?>
<?php include 'header.php'; ?>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
        ✅ Appointment booked successfully! Status: <strong>Pending</strong> - Waiting for hospital confirmation.
    </div>
<?php endif; ?>

<div class="info-box">
    <h3>📅 Appointment Status Guide</h3>
    <p>
        <strong>🔴 Pending:</strong> Your booking is received, waiting for hospital to confirm.<br>
        <strong>🟢 Confirmed:</strong> Hospital confirmed your appointment.<br>
        <strong>🔵 Completed:</strong> You have visited the hospital.<br>
        <strong>⚫ Cancelled:</strong> Appointment was cancelled.
    </p>
</div>

<div class="stats-grid" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 30px;">
    <div class="stat-card">
        <div class="icon-box orange">⏳</div>
        <div class="stat-info">
            <h4>Pending</h4>
            <h2><?php echo $pending; ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon-box green">✅</div>
        <div class="stat-info">
            <h4>Confirmed</h4>
            <h2><?php echo $confirmed; ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon-box blue">✔️</div>
        <div class="stat-info">
            <h4>Completed</h4>
            <h2><?php echo $completed; ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon-box purple">❌</div>
        <div class="stat-info">
            <h4>Cancelled</h4>
            <h2><?php echo $cancelled; ?></h2>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>All Appointments</h3>
        <a href="hospitals.php" class="btn btn-primary btn-sm">+ New Booking</a>
    </div>
    
    <?php if (empty($appointments)): ?>
        <p style="color: var(--text-light); text-align: center; padding: 50px;">
            No appointments booked yet.<br><br>
            <a href="hospitals.php" class="btn btn-primary">Book Your First Appointment</a>
        </p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Hospital</th>
                    <th>Date</th>
                    <th>Reason</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $a): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($a['hosp_name']); ?></strong><br>
                            <small style="color: var(--text-light);"><?php echo htmlspecialchars($a['specialty']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($a['appt_date']); ?></td>
                        <td><?php echo htmlspecialchars($a['reason']); ?></td>
                        <td><span class="status-badge <?php echo strtolower($a['status']); ?>"><?php echo htmlspecialchars($a['status']); ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
