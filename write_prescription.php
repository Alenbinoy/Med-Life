<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $appt_id = $_POST['appt_id'];
    $prescription = $_POST['prescription'];
    
    $stmt = $pdo->prepare("UPDATE appointments SET prescription = ?, status = 'Completed' WHERE id = ?");
    $stmt->execute([$prescription, $appt_id]);
    
    header("Location: doctor_dashboard.php?success=1");
    exit();
}

$appt_id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT a.*, u.name as patient_name, u.age, h.name as hospital_name FROM appointments a JOIN users u ON a.user_id = u.id JOIN hospitals h ON a.hospital_id = h.id WHERE a.id = ?");
$stmt->execute([$appt_id]);
$appt = $stmt->fetch();
?>
<?php include 'header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-file-medical"></i> Write Prescription</h3>
    </div>
    
    <div style="background:#f0fdfa;padding:20px;border-radius:10px;margin-bottom:20px;border:1px solid #10b981;">
        <h4 style="margin-top:0;color:#10b981;">Patient Details</h4>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($appt['patient_name']); ?></p>
        <p><strong>Age:</strong> <?php echo htmlspecialchars($appt['age']); ?> years</p>
        <p><strong>Hospital:</strong> <?php echo htmlspecialchars($appt['hospital_name']); ?></p>
        <p><strong>Date:</strong> <?php echo htmlspecialchars($appt['appt_date']); ?></p>
    </div>
    
    <form method="POST">
        <input type="hidden" name="appt_id" value="<?php echo $appt['id']; ?>">
        
        <div class="form-group">
            <label><i class="fas fa-pills"></i> Medicines Prescribed</label>
            <textarea name="prescription" rows="5" style="font-family:monospace;" placeholder="e.g.&#10;1. Paracetamol 500mg - 1-1-1 for 5 days&#10;2. Amoxicillin 250mg - 1-0-1 for 7 days"></textarea>
        </div>
        
        <div class="form-group">
            <label><i class="fas fa-notes-medical"></i> Advice</label>
            <textarea name="advice" rows="3" placeholder="Diet, rest, follow-up instructions..."></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary btn-block" style="margin-top:20px;">
            <i class="fas fa-save"></i> Save Prescription
        </button>
    </form>
</div>

<?php include 'footer.php'; ?>
