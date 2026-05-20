<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'doctor' && $_SESSION['role'] != 'admin')) {
    header("Location: login.php");
    exit();
}
include 'config.php';
$page_title = "Doctor Portal";

// Get today's patients
$stmt = $pdo->prepare("
    SELECT a.*, u.name as patient_name, u.age, u.phone, u.email, h.name as hospital_name 
    FROM appointments a
    JOIN users u ON a.user_id = u.id
    JOIN hospitals h ON a.hospital_id = h.id
    WHERE a.appt_date = CURDATE()
    ORDER BY a.appt_date ASC
");
$stmt->execute();
$today_patients = $stmt->fetchAll();

// Get total counts
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM appointments WHERE status = 'Pending'");
$stmt->execute();
$pending_count = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM appointments WHERE status = 'Confirmed'");
$stmt->execute();
$confirmed_count = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM appointments WHERE status = 'Completed'");
$stmt->execute();
$completed_count = $stmt->fetch()['count'];
?>
<?php include 'header.php'; ?>

<div class="info-box" style="background: linear-gradient(135deg, #10b981, #059669);">
    <h3><i class="fas fa-user-md"></i> Doctor Portal</h3>
    <p>Welcome, Dr. <?php echo htmlspecialchars($_SESSION['user_name']); ?>. Manage your appointments and generate OPD slips.</p>
</div>

<div class="stats-grid" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 30px;">
    <div class="stat-card">
        <div class="icon-box teal"><i class="fas fa-clock"></i></div>
        <div class="stat-info">
            <h4>Pending</h4>
            <h2><?php echo $pending_count; ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon-box green"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <h4>Confirmed</h4>
            <h2><?php echo $confirmed_count; ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon-box blue"><i class="fas fa-user-check"></i></div>
        <div class="stat-info">
            <h4>Completed</h4>
            <h2><?php echo $completed_count; ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon-box orange"><i class="fas fa-calendar-day"></i></div>
        <div class="stat-info">
            <h4>Today</h4>
            <h2><?php echo count($today_patients); ?></h2>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-users"></i> Today's Patient Queue</h3>
    </div>
    <?php if (empty($today_patients)): ?>
        <p style="color: var(--text-light); text-align: center; padding: 30px;">No patients scheduled today.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Age</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($today_patients as $p): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($p['patient_name']); ?></strong></td>
                        <td><?php echo $p['age']; ?></td>
                        <td>
                            <div><?php echo htmlspecialchars($p['phone']); ?></div>
                            <small style="color: #666;"><?php echo htmlspecialchars($p['email']); ?></small>
                        </td>
                        <td>
                            <span class="status-badge <?php echo strtolower($p['status']); ?>">
                                <?php echo $p['status']; ?>
                            </span>
                        </td>
                        <td>
                            <form action="update_status.php" method="POST" style="display:inline;">
                                <input type="hidden" name="appt_id" value="<?php echo $p['id']; ?>">
                                <select name="status" style="padding:8px; border-radius:6px;">
                                    <option value="Pending" <?php echo $p['status']=='Pending'?'selected':''; ?>>Pending</option>
                                    <option value="Confirmed" <?php echo $p['status']=='Confirmed'?'selected':''; ?>>Confirmed</option>
                                    <option value="In Progress" <?php echo $p['status']=='In Progress'?'selected':''; ?>>In Progress</option>
                                    <option value="Completed" <?php echo $p['status']=='Completed'?'selected':''; ?>>Completed</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                            </form>
                            <a href="write_prescription.php?id=<?php echo $p['id']; ?>" class="btn btn-sm" style="background:#f0f0f0;color:#333;margin-left:5px;">
                                <i class="fas fa-file-medical"></i> Prescription
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
