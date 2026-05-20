<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

$uid = $_SESSION['user_id'];
$user_city = $_SESSION['user_city'] ?? '';
$page_title = "Hospitals & Booking";

// Get filters
$filter_city = isset($_GET['city']) ? $_GET['city'] : $user_city;
$filter_specialty = isset($_GET['specialty']) ? $_GET['specialty'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Build query
$sql = "SELECT * FROM hospitals WHERE 1=1";
$params = [];

if ($filter_city && $filter_city != 'All') {
    $sql .= " AND city = ?";
    $params[] = $filter_city;
}

if ($filter_specialty && $filter_specialty != 'All') {
    $sql .= " AND specialty = ?";
    $params[] = $filter_specialty;
}

if ($search) {
    $sql .= " AND (name LIKE ? OR specialty LIKE ? OR address LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY rating DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$hospitals = $stmt->fetchAll();

$cities = $pdo->query("SELECT DISTINCT city FROM hospitals ORDER BY city")->fetchAll(PDO::FETCH_COLUMN);
$specialties = $pdo->query("SELECT DISTINCT specialty FROM hospitals ORDER BY specialty")->fetchAll(PDO::FETCH_COLUMN);

// Font Awesome icons by specialty (fallback)
function getSpecialtyIcon($specialty) {
    $icons = [
        'Cardiology' => 'fa-heart-pulse',
        'General Medicine' => 'fa-stethoscope',
        'Neurology' => 'fa-brain',
        'Orthopedics' => 'fa-bone',
        'Ophthalmology' => 'fa-eye',
        'Dentistry' => 'fa-tooth',
        'Dermatology' => 'fa-hand-dots',
        'Gastroenterology' => 'fa-stomach',
        'Gynecology' => 'fa-person-pregnant',
        'Pediatrics' => 'fa-baby',
        'Pulmonology' => 'fa-lungs',
        'Psychiatry' => 'fa-brain',
        'Oncology' => 'fa-ribbon',
        'ENT' => 'fa-ear-listen'
    ];
    return $icons[$specialty] ?? 'fa-hospital';
}

// Reliable images - using gradient backgrounds instead of external URLs
function getHospitalImage($specialty) {
    // Return empty - we'll use CSS gradient + icon fallback
    return '';
}
?>
<?php include 'header.php'; ?>

<div class="info-box">
    <h3><i class="fas fa-hospital"></i> Find the Right Hospital</h3>
    <p>Browse India's top multi-specialty hospitals. Filter by city, specialty, or search by name.</p>
</div>

<!-- Filter Section -->
<div class="card" style="margin-bottom: 25px;">
    <form method="GET" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
        
        <div class="form-group" style="margin: 0; min-width: 180px;">
            <label><i class="fas fa-map-marker-alt" style="color: var(--primary);"></i> Filter by City</label>
            <select name="city" onchange="this.form.submit()">
                <option value="">All Cities</option>
                <option value="All" <?php echo ($filter_city == 'All') ? 'selected' : ''; ?>>All Cities</option>
                <?php foreach ($cities as $c): ?>
                    <option value="<?php echo $c; ?>" <?php echo ($filter_city == $c) ? 'selected' : ''; ?>><?php echo $c; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group" style="margin: 0; min-width: 200px;">
            <label><i class="fas fa-stethoscope" style="color: var(--primary);"></i> Filter by Specialty</label>
            <select name="specialty" onchange="this.form.submit()">
                <option value="">All Specialties</option>
                <option value="All" <?php echo ($filter_specialty == 'All') ? 'selected' : ''; ?>>All Specialties</option>
                <?php foreach ($specialties as $s): ?>
                    <option value="<?php echo $s; ?>" <?php echo ($filter_specialty == $s) ? 'selected' : ''; ?>><?php echo $s; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group" style="margin: 0; flex: 1;">
            <label><i class="fas fa-search" style="color: var(--primary);"></i> Search Hospital</label>
            <input type="text" name="search" placeholder="Search by name, specialty..." value="<?php echo htmlspecialchars($search); ?>">
        </div>
        
        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
        <a href="hospitals.php" class="btn" style="background: var(--bg-dark); color: #666;"><i class="fas fa-redo"></i> Reset</a>
    </form>
</div>

<div style="margin-bottom: 15px;">
    <p style="color: var(--text-light); margin: 0;">
        Showing <strong><?php echo count($hospitals); ?></strong> hospitals
        <?php if($filter_city && $filter_city != 'All'): ?>
            in <span class="specialty-tag">📍 <?php echo $filter_city; ?></span>
        <?php endif; ?>
        <?php if($filter_specialty && $filter_specialty != 'All'): ?>
            for <span class="specialty-tag"><?php echo $filter_specialty; ?></span>
        <?php endif; ?>
    </p>
</div>

<div class="hospitals-grid">
    <?php foreach ($hospitals as $h): ?>
        <div class="hospital-card">
            <div class="card-banner">
                <!-- Using CSS gradient + Font Awesome icon instead of external images -->
                <i class="fas <?php echo getSpecialtyIcon($h['specialty']); ?> fallback-icon"></i>
                <div class="banner-overlay"></div>
                <span class="specialty-badge"><?php echo htmlspecialchars($h['specialty']); ?></span>
            </div>
            <div class="card-body">
                <h3><?php echo htmlspecialchars($h['name']); ?></h3>
                
                <div class="info-row">
                    <i class="fas fa-map-marker-alt" style="color: var(--primary);"></i>
                    <span><?php echo htmlspecialchars($h['address']); ?></span>
                </div>
                <div class="info-row">
                    <i class="fas fa-city" style="color: var(--primary);"></i>
                    <span><?php echo htmlspecialchars($h['city']); ?></span>
                </div>
                <div class="info-row">
                    <i class="fas fa-phone-alt" style="color: var(--primary);"></i>
                    <span><?php echo htmlspecialchars($h['phone']); ?></span>
                </div>
                
                <div class="fee-tag">
                    <i class="fas fa-rupee-sign"></i>
                    <span>Consultation: ₹<?php echo number_format($h['consultation_fee']); ?></span>
                </div>
                
                <div class="rating">
                    <span class="stars"><?php echo str_repeat('★', floor($h['rating'])); ?></span>
                    <span><?php echo htmlspecialchars($h['rating']); ?>/5.0</span>
                </div>
                
                <form action="book_action.php" method="POST" style="margin-top: 15px;">
                    <input type="hidden" name="hospital_id" value="<?php echo $h['id']; ?>">
                    <div class="form-group">
                        <label>Select Date</label>
                        <input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Reason for Visit</label>
                        <input type="text" name="reason" required placeholder="e.g., Annual checkup">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-calendar-check"></i> Book Appointment
                    </button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if (empty($hospitals)): ?>
    <div class="card" style="text-align: center; padding: 50px;">
        <i class="fas fa-hospital" style="font-size: 4rem; color: var(--text-muted); margin-bottom: 20px;"></i>
        <h3 style="color: var(--text-light);">No hospitals found</h3>
        <p style="color: var(--text-muted);">Try selecting different filters.</p>
        <a href="hospitals.php" class="btn btn-primary" style="margin-top: 20px;">View All Hospitals</a>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>
