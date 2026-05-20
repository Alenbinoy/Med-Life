<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

$uid = $_SESSION['user_id'];
$page_title = "Expense Tracker";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $desc = $_POST['description'];
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $date = $_POST['expense_date'];
    
    $stmt = $pdo->prepare("INSERT INTO expenses (user_id, description, amount, category, expense_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$uid, $desc, $amount, $category, $date]);
    
    header("Location: expenses.php?success=1");
    exit();
}

// Fetch expenses
$stmt = $pdo->prepare("SELECT * FROM expenses WHERE user_id = ? ORDER BY expense_date DESC");
$stmt->execute([$uid]);
$expenses = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT SUM(amount) as total FROM expenses WHERE user_id = ?");
$stmt->execute([$uid]);
$total = $stmt->fetch()['total'] ?? 0;

$stmt = $pdo->prepare("SELECT category, SUM(amount) as total FROM expenses WHERE user_id = ? GROUP BY category ORDER BY total DESC");
$stmt->execute([$uid]);
$category_totals = $stmt->fetchAll();
?>
<?php include 'header.php'; ?>

<div class="info-box">
    <h3><i class="fas fa-wallet"></i> Smart Expense Tracker</h3>
    <p>Track your medical expenses easily. Select from common options below or add custom expenses.</p>
</div>

<div class="two-col">
    <!-- Quick Add Section -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-bolt"></i> Quick Add Expense</h3>
        </div>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success" style="margin-bottom: 20px;">
                <i class="fas fa-check-circle"></i> Expense added successfully!
            </div>
        <?php endif; ?>
        
        <form method="POST" id="expenseForm">
            <div class="form-group">
                <label><i class="fas fa-list"></i> Select Expense Type</label>
                <select id="expenseType" onchange="autoFillExpense()" style="cursor: pointer;">
                    <option value="">-- Select Common Expense --</option>
                    <optgroup label="Consultation & Visits">
                        <option value="consultation" data-category="Consultation" data-min="500" data-max="1000">Doctor Consultation (OPD)</option>
                        <option value="followup" data-category="Consultation" data-min="300" data-max="500">Follow-up Visit</option>
                        <option value="emergency" data-category="Consultation" data-min="1000" data-max="2000">Emergency Visit</option>
                    </optgroup>
                    <optgroup label="Tests & Diagnostics">
                        <option value="blood" data-category="Diagnostic" data-min="300" data-max="800">Blood Test (CBC)</option>
                        <option value="sugar" data-category="Diagnostic" data-min="200" data-max="500">Blood Sugar Test</option>
                        <option value="thyroid" data-category="Diagnostic" data-min="500" data-max="1200">Thyroid Test</option>
                        <option value="xray" data-category="Diagnostic" data-min="400" data-max="1000">X-Ray</option>
                        <option value="ultrasound" data-category="Diagnostic" data-min="800" data-max="2000">Ultrasound (USG)</option>
                        <option value="ecg" data-category="Diagnostic" data-min="300" data-max="600">ECG</option>
                        <option value="echo" data-category="Diagnostic" data-min="1500" data-max="3000">2D Echo</option>
                        <option value="ct" data-category="Diagnostic" data-min="3000" data-max="8000">CT Scan</option>
                        <option value="mri" data-category="Diagnostic" data-min="5000" data-max="15000">MRI Scan</option>
                    </optgroup>
                    <optgroup label="Procedures & Surgery">
                        <option value="dental" data-category="Dental" data-min="500" data-max="3000">Dental Treatment</option>
                        <option value="eye" data-category="Eye Care" data-min="500" data-max="2000">Eye Checkup/Treatment</option>
                        <option value="physio" data-category="Physiotherapy" data-min="500" data-max="1000">Physiotherapy Session</option>
                        <option value="surgery" data-category="Surgery" data-min="15000" data-max="50000">Minor Surgery</option>
                    </optgroup>
                    <optgroup label="Medicines & Others">
                        <option value="medicine" data-category="Medicine" data-min="200" data-max="2000">Medicines/Pharmacy</option>
                        <option value="vaccine" data-category="Medicine" data-min="200" data-max="2500">Vaccination</option>
                        <option value="room" data-category="Hospitalization" data-min="2000" data-max="10000">Hospital Room (per day)</option>
                        <option value="other" data-category="Other" data-min="100" data-max="5000">Other Expenses</option>
                    </optgroup>
                </select>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-edit"></i> Description</label>
                <input type="text" name="description" id="description" required placeholder="e.g., Blood Test at Apollo">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label><i class="fas fa-rupee-sign"></i> Amount (₹)</label>
                    <input type="number" step="1" name="amount" id="amount" required min="0" placeholder="0">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-tags"></i> Category</label>
                    <select name="category" id="category" required>
                        <option value="Consultation">Consultation</option>
                        <option value="Diagnostic">Diagnostic</option>
                        <option value="Medicine">Medicine</option>
                        <option value="Surgery">Surgery</option>
                        <option value="Dental">Dental</option>
                        <option value="Eye Care">Eye Care</option>
                        <option value="Physiotherapy">Physiotherapy</option>
                        <option value="Hospitalization">Hospitalization</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label><i class="far fa-calendar"></i> Date</label>
                <input type="date" name="expense_date" required value="<?php echo date('Y-m-d'); ?>">
            </div>
            
            <div style="background: #e8f5e9; padding: 15px; border-radius: 10px; margin: 15px 0; border-left: 4px solid #4caf50;">
                <small style="color: #2e7d32;">
                    <i class="fas fa-info-circle"></i> <strong>Smart Tip:</strong> Select an expense type above to auto-fill amount and category.
                </small>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-plus-circle"></i> Add Expense
            </button>
        </form>
    </div>

    <!-- Summary Cards -->
    <div>
        <div class="card" style="margin-bottom: 20px;">
            <div class="card-header">
                <h3><i class="fas fa-chart-pie"></i> Spending Summary</h3>
            </div>
            
            <div style="text-align: center; padding: 20px; background: linear-gradient(135deg, #e0f2f1, #b2dfdb); border-radius: 12px; margin-bottom: 20px;">
                <div style="font-size: 2.5rem; font-weight: 700; color: var(--primary);">₹<?php echo number_format($total); ?></div>
                <div style="color: var(--text-light); font-size: 0.9rem;">Total Medical Expenses</div>
            </div>
            
            <?php if (!empty($category_totals)): ?>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <?php foreach ($category_totals as $cat): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: var(--bg); border-radius: 10px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span class="specialty-tag" style="background: linear-gradient(135deg, #e3f2fd, #bbdefb); color: #1565c0;">
                                    <?php echo htmlspecialchars($cat['category']); ?>
                                </span>
                            </div>
                            <div style="font-weight: 600; color: var(--text-dark);">
                                ₹<?php echo number_format($cat['total']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="color: var(--text-light); text-align: center; padding: 20px;">No expenses yet</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Expense History -->
<div class="card" style="margin-top: 30px;">
    <div class="card-header">
        <h3><i class="fas fa-history"></i> Recent Expenses</h3>
    </div>
    
    <?php if (empty($expenses)): ?>
        <p style="color: var(--text-light); text-align: center; padding: 40px;">
            <i class="fas fa-receipt" style="font-size: 3rem; display: block; margin-bottom: 15px; opacity: 0.3;"></i>
            No expenses recorded yet.<br>
            <small>Use the Quick Add form above</small>
        </p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th style="text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($expenses as $e): ?>
                    <tr>
                        <td><?php echo date('d M Y', strtotime($e['expense_date'])); ?></td>
                        <td><?php echo htmlspecialchars($e['description']); ?></td>
                        <td><span class="specialty-tag"><?php echo htmlspecialchars($e['category']); ?></span></td>
                        <td style="text-align: right; font-weight: 600; color: var(--primary);">
                            ₹<?php echo number_format($e['amount']); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script>
function autoFillExpense() {
    const select = document.getElementById('expenseType');
    const option = select.options[select.selectedIndex];
    
    if (option.value === '') return;
    
    const category = option.getAttribute('data-category');
    const min = parseInt(option.getAttribute('data-min'));
    const max = parseInt(option.getAttribute('data-max'));
    
    // Generate random amount between min and max (rounded to nearest 50)
    const randomAmount = Math.round((Math.random() * (max - min) + min) / 50) * 50;
    
    // Set values
    document.getElementById('description').value = option.text.split('(')[0].trim();
    document.getElementById('amount').value = randomAmount;
    document.getElementById('category').value = category;
    
    // Visual feedback
    document.getElementById('amount').style.background = '#e8f5e9';
    setTimeout(() => {
        document.getElementById('amount').style.background = '';
    }, 500);
}
</script>

<?php include 'footer.php'; ?>
