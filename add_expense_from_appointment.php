<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

$uid = $_SESSION['user_id'];
$page_title = "Add Expense from Appointment";

// Get appointment details
$stmt = $pdo->prepare("
    SELECT a.*, h.name as hosp_name, h.specialty, h.city 
    FROM appointments a 
    JOIN hospitals h ON a.hospital_id = h.id 
    WHERE a.id = ? AND a.user_id = ?
");
$stmt->execute([$_GET['id'], $uid]);
$appointment = $stmt->fetch();

if (!$appointment) {
    header("Location: appointments.php");
    exit();
}

// Check if already added as expense
$stmt = $pdo->prepare("SELECT * FROM expenses WHERE appointment_id = ?");
$stmt->execute([$_GET['id']]);
$existing = $stmt->fetch();
?>
<?php include 'header.php'; ?>

<div class="info-box">
    <h3>💰 Add Expense from Appointment</h3>
    <p>The consultation fee will be auto-filled based on your appointment.</p>
</div>

<div class="two-col">
    <div class="card">
        <div class="card-header">
            <h3>Appointment Details</h3>
        </div>
        <div style="background: var(--bg); padding: 20px; border-radius: 12px;">
            <p><strong>Hospital:</strong> <?php echo htmlspecialchars($appointment['hosp_name']); ?></p>
            <p><strong>Specialty:</strong> <?php echo htmlspecialchars($appointment['specialty']); ?></p>
            <p><strong>City:</strong> <?php echo htmlspecialchars($appointment['city']); ?></p>
            <p><strong>Date:</strong> <?php echo htmlspecialchars($appointment['appt_date']); ?></p>
            <p><strong>Reason:</strong> <?php echo htmlspecialchars($appointment['reason']); ?></p>
            <p><strong>Status:</strong> <span class="status-badge <?php echo strtolower($appointment['status']); ?>"><?php echo htmlspecialchars($appointment['status']); ?></span></p>
            <p><strong>Consultation Fee:</strong> <span style="color: #2e7d32; font-weight: 600; font-size: 1.2rem;">₹<?php echo number_format($appointment['consultation_fee']); ?></span></p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Add to Expenses</h3>
        </div>
        
        <?php if ($existing): ?>
            <div class="alert alert-info">
                <i class="fas fa-check-circle"></i> This appointment is already added to expenses.
            </div>
            <p><strong>Amount:</strong> ₹<?php echo number_format($existing['amount']); ?></p>
            <p><strong>Category:</strong> <?php echo htmlspecialchars($existing['category']); ?></p>
            <a href="expenses.php" class="btn btn-primary">View Expenses</a>
        <?php else: ?>
            <form action="save_expense_from_appointment.php" method="POST">
                <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                <input type="hidden" name="hospital_name" value="<?php echo htmlspecialchars($appointment['hosp_name']); ?>">
                <input type="hidden" name="specialty" value="<?php echo htmlspecialchars($appointment['specialty']); ?>">
                
                <div class="form-group">
                    <label>Description</label>
                    <input type="text" name="description" value="Consultation at <?php echo htmlspecialchars($appointment['hosp_name']); ?>" required>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Amount (₹)</label>
                        <input type="number" step="0.01" name="amount" value="<?php echo $appointment['consultation_fee']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" required>
                            <option value="Consultation" selected>Consultation</option>
                            <option value="Diagnostic">Diagnostic</option>
                            <option value="Surgery">Surgery</option>
                            <option value="Medicine">Medicine</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="expense_date" value="<?php echo $appointment['appt_date']; ?>" required>
                </div>
                
                <div class="fee-display">
                    <div class="label">Consultation Fee</div>
                    <div class="amount">₹<?php echo number_format($appointment['consultation_fee']); ?></div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-plus"></i> Add to Expenses
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div style="text-align: center; margin-top: 20px;">
    <a href="appointments.php" class="btn" style="background: var(--bg-dark); color: #666;">
        <i class="fas fa-arrow-left"></i> Back to Appointments
    </a>
</div>

<?php include 'footer.php'; ?>
