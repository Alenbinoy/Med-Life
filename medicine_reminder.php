<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'config.php';
$page_title = "Medicine Schedule";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO medicine_schedule 
        (user_id, medicine_name, dosage, morning_time, afternoon_time, evening_time, start_date, end_date, notes) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_SESSION['user_id'],
        $_POST['medicine_name'],
        $_POST['dosage'],
        $_POST['morning_time'] ?: null,
        $_POST['afternoon_time'] ?: null,
        $_POST['evening_time'] ?: null,
        $_POST['start_date'],
        $_POST['end_date'],
        $_POST['notes']
    ]);
    header("Location: medicine_reminder.php?success=1");
    exit();
}

// Fetch medicines
$stmt = $pdo->prepare("SELECT * FROM medicine_schedule WHERE user_id = ? ORDER BY start_date DESC");
$stmt->execute([$_SESSION['user_id']]);
$medicines = $stmt->fetchAll();

// Get today's schedule
$today = date('Y-m-d');
$current_hour = date('H:i');
?>
<?php include 'header.php'; ?>

<div class="info-box" style="background: linear-gradient(135deg, #8b5cf6, #a78bfa);">
    <h3><i class="fas fa-pills"></i> Medicine Schedule</h3>
    <p>Track your daily medications. Never miss a dose with smart reminders.</p>
</div>

<!-- Today's Schedule Card -->
<div class="card" style="margin-bottom: 30px; border: 2px solid #8b5cf6;">
    <div class="card-header">
        <h3><i class="fas fa-clock"></i> Today's Schedule</h3>
        <span class="specialty-tag" style="background: #ede9fe; color: #6d28d9;"><?php echo date('l, d M Y'); ?></span>
    </div>
    
    <?php
    // Filter medicines for today
    $today_meds = array_filter($medicines, function($m) use ($today) {
        return ($today >= $m['start_date'] && $today <= $m['end_date']);
    });
    
    if (empty($today_meds)): ?>
        <p style="color: var(--text-light); text-align: center; padding: 30px;">
            No medicines scheduled for today. Add your prescription details below.
        </p>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
            <?php foreach ($today_meds as $med): 
                $dose_times = [];
                if ($med['morning_time']) $dose_times[] = ['time' => $med['morning_time'], 'label' => 'Morning', 'icon' => '🌅'];
                if ($med['afternoon_time']) $dose_times[] = ['time' => $med['afternoon_time'], 'label' => 'Afternoon', 'icon' => '☀️'];
                if ($med['evening_time']) $dose_times[] = ['time' => $med['evening_time'], 'label' => 'Evening', 'icon' => '🌙'];
            ?>
                <div style="background: linear-gradient(135deg, #f5f3ff, #ede9fe); padding: 20px; border-radius: 16px; border: 1px solid #ddd6fe;">
                    <h4 style="margin: 0 0 10px 0; color: #5b21b6; font-size: 1.2rem;">
                        <?php echo htmlspecialchars($med['medicine_name']); ?>
                    </h4>
                    <p style="color: #6d28d9; font-size: 0.9rem; margin-bottom: 15px;">
                        <?php echo htmlspecialchars($med['dosage']); ?>
                    </p>
                    
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <?php foreach ($dose_times as $dose): 
                            $is_overdue = ($today == date('Y-m-d') && $current_hour > $dose['time']);
                        ?>
                            <div style="display: flex; align-items: center; gap: 10px; padding: 10px; background: white; border-radius: 10px; <?php echo $is_overdue ? 'border: 2px solid #ef4444;' : ''; ?>">
                                <span style="font-size: 1.5rem;"><?php echo $dose['icon']; ?></span>
                                <div style="flex: 1;">
                                    <div style="font-weight: 600; color: #374151;"><?php echo $dose['label']; ?></div>
                                    <div style="font-size: 0.85rem; color: #6b7280;"><?php echo date('h:i A', strtotime($dose['time'])); ?></div>
                                </div>
                                <?php if ($is_overdue): ?>
                                    <span style="color: #ef4444; font-size: 0.75rem; font-weight: 600;">OVERDUE</span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php if ($med['notes']): ?>
                        <div style="margin-top: 10px; padding-top: 10px; border-top: 1px dashed #c4b5fd; font-size: 0.85rem; color: #6b7280;">
                            <i class="fas fa-info-circle"></i> <?php echo htmlspecialchars($med['notes']); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="two-col">
    <!-- Add Medicine Form -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-plus-circle"></i> Add Medicine</h3>
        </div>
        <form method="POST">
            <div class="form-group">
                <label>Medicine Name</label>
                <input type="text" name="medicine_name" required placeholder="e.g., Crocin, Amoxicillin">
            </div>
            
            <div class="form-group">
                <label>Dosage</label>
                <input type="text" name="dosage" required placeholder="e.g., 500mg, 1 tablet">
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                <div class="form-group">
                    <label><i class="fas fa-sun"></i> Morning</label>
                    <input type="time" name="morning_time">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-sun" style="color: orange;"></i> Afternoon</label>
                    <input type="time" name="afternoon_time">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-moon"></i> Evening</label>
                    <input type="time" name="evening_time">
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>Start Date</label>
                    <input type="date" name="start_date" required value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label>End Date</label>
                    <input type="date" name="end_date" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Notes (Optional)</label>
                <textarea name="notes" rows="2" placeholder="Take after food, etc."></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-save"></i> Add to Schedule
            </button>
        </form>
    </div>

    <!-- All Medicines List -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-list"></i> Your Medicines</h3>
        </div>
        <?php if (empty($medicines)): ?>
            <p style="color: var(--text-light); text-align: center; padding: 20px;">No medicines added yet.</p>
        <?php else: ?>
            <div style="max-height: 400px; overflow-y: auto;">
                <?php foreach ($medicines as $med): ?>
                    <div style="padding: 15px; border-bottom: 1px solid #f3f4f6; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-weight: 600; color: var(--text-dark);">
                                <?php echo htmlspecialchars($med['medicine_name']); ?>
                            </div>
                            <div style="font-size: 0.85rem; color: var(--text-light);">
                                <?php echo htmlspecialchars($med['dosage']); ?> | 
                                <?php echo date('d M', strtotime($med['start_date'])); ?> - <?php echo date('d M', strtotime($med['end_date'])); ?>
                            </div>
                            <div style="font-size: 0.8rem; color: #8b5cf6; margin-top: 4px;">
                                <?php 
                                $times = [];
                                if ($med['morning_time']) $times[] = "Morning";
                                if ($med['afternoon_time']) $times[] = "Afternoon";
                                if ($med['evening_time']) $times[] = "Evening";
                                echo implode(" • ", $times);
                                ?>
                            </div>
                        </div>
                        <form action="delete_medicine.php" method="POST" style="margin: 0;" onsubmit="return confirm('Remove this medicine?');">
                            <input type="hidden" name="id" value="<?php echo $med['id']; ?>">
                            <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
