<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'config.php';

$uid = $_SESSION['user_id'];
$page_title = "Dashboard";

// Stats
$stmt = $pdo->prepare("SELECT SUM(amount) as total FROM expenses WHERE user_id = ?");
$stmt->execute([$uid]);
$total_exp = $stmt->fetch()['total'] ?? 0;

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM appointments WHERE user_id = ?");
$stmt->execute([$uid]);
$total_appts = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM appointments WHERE user_id = ? AND status = 'Pending'");
$stmt->execute([$uid]);
$pending_appts = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM medicine_schedule WHERE user_id = ? AND end_date >= CURDATE()");
$stmt->execute([$uid]);
$active_meds = $stmt->fetch()['count'];

// Recent appointments
$stmt = $pdo->prepare("SELECT a.*, h.name as hosp_name, h.specialty FROM appointments a JOIN hospitals h ON a.hospital_id = h.id WHERE a.user_id = ? ORDER BY a.appt_date DESC LIMIT 6");
$stmt->execute([$uid]);
$recent_appts = $stmt->fetchAll();

// Today's meds
$stmt = $pdo->prepare("SELECT * FROM medicine_schedule WHERE user_id = ? AND ? BETWEEN start_date AND end_date ORDER BY morning_time LIMIT 3");
$stmt->execute([$uid, date('Y-m-d')]);
$today_meds = $stmt->fetchAll();
?>
<?php include 'header.php'; ?>

<!-- Welcome Banner -->
<div class="info-box">
  <h3><i class="fas fa-hand-wave"></i> Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h3>
  <p>Here's your health summary for today, <?php echo date('l, d F Y'); ?>.</p>
</div>

<!-- Stats -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="icon-box teal"><i class="fas fa-wallet"></i></div>
    <div class="stat-info">
      <h4>Total Spent</h4>
      <h2>₹<?php echo number_format($total_exp, 0); ?></h2>
      <p>Medical expenses</p>
    </div>
  </div>
  <div class="stat-card">
    <div class="icon-box blue"><i class="fas fa-calendar-check"></i></div>
    <div class="stat-info">
      <h4>Appointments</h4>
      <h2><?php echo $total_appts; ?></h2>
      <p><?php echo $pending_appts; ?> pending</p>
    </div>
  </div>
  <div class="stat-card">
    <div class="icon-box purple"><i class="fas fa-pills"></i></div>
    <div class="stat-info">
      <h4>Active Meds</h4>
      <h2><?php echo $active_meds; ?></h2>
      <p>Current prescriptions</p>
    </div>
  </div>
  <div class="stat-card">
    <div class="icon-box green"><i class="fas fa-heartbeat"></i></div>
    <div class="stat-info">
      <h4>Health Score</h4>
      <h2>85</h2>
      <p>Good — keep it up!</p>
    </div>
  </div>
</div>

<!-- VITALS TRACKER — NEW FEATURE -->
<div class="card">
  <div class="card-header">
    <h3><i class="fas fa-chart-line"></i> Health Vitals Tracker</h3>
    <button class="btn btn-sm btn-outline" onclick="openVitalsModal()" style="font-size:0.78rem;">
      <i class="fas fa-edit"></i> Update
    </button>
  </div>
  <div class="vitals-grid" id="vitals-display">
    <div class="vital-card" style="--vital-color:#3b82f6;">
      <div class="vital-icon">🩸</div>
      <div class="vital-label">Blood Pressure</div>
      <div class="vital-value" id="v-bp"><?php echo $_SESSION['v_bp'] ?? '—'; ?></div>
      <div class="vital-unit">mmHg</div>
      <span class="vital-status normal" id="v-bp-status"><?php echo $_SESSION['v_bp'] ? 'Normal' : 'Not set'; ?></span>
    </div>
    <div class="vital-card" style="--vital-color:#ef4444;">
      <div class="vital-icon">❤️</div>
      <div class="vital-label">Heart Rate</div>
      <div class="vital-value" id="v-hr"><?php echo $_SESSION['v_hr'] ?? '—'; ?></div>
      <div class="vital-unit">bpm</div>
      <span class="vital-status normal" id="v-hr-status"><?php echo $_SESSION['v_hr'] ? 'Normal' : 'Not set'; ?></span>
    </div>
    <div class="vital-card" style="--vital-color:#f59e0b;">
      <div class="vital-icon">🌡️</div>
      <div class="vital-label">Temperature</div>
      <div class="vital-value" id="v-temp"><?php echo $_SESSION['v_temp'] ?? '—'; ?></div>
      <div class="vital-unit">°F</div>
      <span class="vital-status normal" id="v-temp-status"><?php echo $_SESSION['v_temp'] ? 'Normal' : 'Not set'; ?></span>
    </div>
    <div class="vital-card" style="--vital-color:#14b8a6;">
      <div class="vital-icon">🫁</div>
      <div class="vital-label">Oxygen Sat.</div>
      <div class="vital-value" id="v-spo2"><?php echo $_SESSION['v_spo2'] ?? '—'; ?></div>
      <div class="vital-unit">SpO₂ %</div>
      <span class="vital-status normal" id="v-spo2-status"><?php echo $_SESSION['v_spo2'] ? 'Normal' : 'Not set'; ?></span>
    </div>
    <div class="vital-card" style="--vital-color:#8b5cf6;">
      <div class="vital-icon">⚖️</div>
      <div class="vital-label">Weight</div>
      <div class="vital-value" id="v-weight"><?php echo $_SESSION['v_weight'] ?? '—'; ?></div>
      <div class="vital-unit">kg</div>
      <span class="vital-status normal" id="v-weight-status"><?php echo $_SESSION['v_weight'] ? 'Tracked' : 'Not set'; ?></span>
    </div>
    <div class="vital-card" style="--vital-color:#22c55e;">
      <div class="vital-icon">🩺</div>
      <div class="vital-label">Blood Sugar</div>
      <div class="vital-value" id="v-sugar"><?php echo $_SESSION['v_sugar'] ?? '—'; ?></div>
      <div class="vital-unit">mg/dL</div>
      <span class="vital-status normal" id="v-sugar-status"><?php echo $_SESSION['v_sugar'] ? 'Fasting' : 'Not set'; ?></span>
    </div>
  </div>
  <p style="font-size:0.75rem; color:var(--text-muted); margin-top:10px;">
    <i class="fas fa-info-circle"></i> Vitals are stored locally in your session. Log them regularly for trend tracking.
  </p>
</div>

<!-- Vitals Modal -->
<div id="vitals-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:600; align-items:center; justify-content:center;">
  <div style="background:white; border-radius:20px; padding:28px; width:100%; max-width:500px; box-shadow:0 24px 64px rgba(0,0,0,0.2); margin:16px;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
      <h3 style="font-size:1.05rem; font-weight:600;">Update Vitals</h3>
      <button onclick="closeVitalsModal()" style="background:none; border:none; cursor:pointer; color:var(--text-muted); font-size:1.2rem;"><i class="fas fa-times"></i></button>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label>Blood Pressure (e.g. 120/80)</label>
        <input type="text" id="input-bp" placeholder="120/80">
      </div>
      <div class="form-group">
        <label>Heart Rate (bpm)</label>
        <input type="number" id="input-hr" placeholder="72" min="40" max="200">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label>Temperature (°F)</label>
        <input type="number" id="input-temp" placeholder="98.6" step="0.1" min="95" max="110">
      </div>
      <div class="form-group">
        <label>SpO₂ (%)</label>
        <input type="number" id="input-spo2" placeholder="98" min="70" max="100">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label>Weight (kg)</label>
        <input type="number" id="input-weight" placeholder="65" min="20" max="300">
      </div>
      <div class="form-group">
        <label>Blood Sugar (mg/dL fasting)</label>
        <input type="number" id="input-sugar" placeholder="90" min="50" max="600">
      </div>
    </div>
    <button onclick="saveVitals()" class="btn btn-primary btn-block" style="margin-top:8px;">
      <i class="fas fa-save"></i> Save Vitals
    </button>
  </div>
</div>

<!-- Bottom 2-col -->
<div class="two-col">

  <!-- Recent Appointments as Timeline -->
  <div class="card">
    <div class="card-header">
      <h3><i class="fas fa-clock"></i> Recent Appointments</h3>
      <a href="appointments.php" class="card-action">View All →</a>
    </div>
    <?php if (empty($recent_appts)): ?>
      <div class="empty-state">
        <div class="empty-icon">📅</div>
        <h3>No appointments yet</h3>
        <p>Find a hospital and book your first appointment.</p>
        <a href="hospitals.php" class="btn btn-primary btn-sm">Book Now</a>
      </div>
    <?php else: ?>
      <div class="timeline">
        <?php foreach ($recent_appts as $a): ?>
          <div class="timeline-item">
            <div class="timeline-dot <?php echo strtolower($a['status']); ?>"></div>
            <div class="timeline-content">
              <div class="timeline-date"><?php echo date('d M Y', strtotime($a['appt_date'])); ?></div>
              <div class="timeline-title"><?php echo htmlspecialchars($a['hosp_name']); ?></div>
              <div style="display:flex; align-items:center; justify-content:space-between; margin-top:4px;">
                <div class="timeline-sub"><?php echo htmlspecialchars($a['specialty']); ?></div>
                <span class="status-badge <?php echo strtolower($a['status']); ?>"><?php echo $a['status']; ?></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Quick Actions + Today's Meds -->
  <div>
    <div class="card" style="margin-bottom:16px;">
      <div class="card-header">
        <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
      </div>
      <div class="quick-actions">
        <a href="symptom_checker.php" class="quick-action-btn">
          <div class="qa-icon">🩺</div>
          Symptoms
        </a>
        <a href="hospitals.php" class="quick-action-btn">
          <div class="qa-icon">🏥</div>
          Book Appt
        </a>
        <a href="expenses.php" class="quick-action-btn">
          <div class="qa-icon">💳</div>
          Expenses
        </a>
        <a href="medicine_reminder.php" class="quick-action-btn">
          <div class="qa-icon">💊</div>
          Medicines
        </a>
        <a href="appointments.php" class="quick-action-btn">
          <div class="qa-icon">📋</div>
          My Visits
        </a>
        <a href="#" class="quick-action-btn" onclick="toggleAI()">
          <div class="qa-icon">🤖</div>
          AI Help
        </a>
      </div>
    </div>

    <?php if (!empty($today_meds)): ?>
    <div class="card">
      <div class="card-header">
        <h3><i class="fas fa-pills"></i> Today's Medicines</h3>
        <a href="medicine_reminder.php" class="card-action">All →</a>
      </div>
      <div style="display:flex; flex-direction:column; gap:10px;">
        <?php foreach ($today_meds as $m):
          $next = $m['morning_time'] ?: ($m['afternoon_time'] ?: $m['evening_time']);
        ?>
          <div style="display:flex; align-items:center; gap:12px; padding:10px 12px; background:var(--surface-subtle); border-radius:var(--r-md);">
            <span style="font-size:1.4rem;">💊</span>
            <div style="flex:1;">
              <div style="font-weight:600; font-size:0.875rem;"><?php echo htmlspecialchars($m['medicine_name']); ?></div>
              <div style="font-size:0.78rem; color:var(--text-muted);"><?php echo htmlspecialchars($m['dosage']); ?></div>
            </div>
            <?php if ($next): ?>
              <span style="font-size:0.75rem; color:var(--blue-600); font-weight:600; white-space:nowrap;">
                <?php echo date('h:i A', strtotime($next)); ?>
              </span>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>

</div>

<!-- Vitals JS -->
<script>
function openVitalsModal() {
  const m = document.getElementById('vitals-modal');
  m.style.display = 'flex';
  // Pre-fill from localStorage
  ['bp','hr','temp','spo2','weight','sugar'].forEach(k => {
    const val = localStorage.getItem('vital_'+k);
    if (val) document.getElementById('input-'+k).value = val;
  });
}

function closeVitalsModal() {
  document.getElementById('vitals-modal').style.display = 'none';
}

function saveVitals() {
  const fields = {
    bp: { el: 'input-bp', disp: 'v-bp', status: 'v-bp-status', unit:'mmHg', statusFn: checkBP },
    hr: { el: 'input-hr', disp: 'v-hr', status: 'v-hr-status', unit:'bpm', statusFn: checkHR },
    temp: { el: 'input-temp', disp: 'v-temp', status: 'v-temp-status', unit:'°F', statusFn: checkTemp },
    spo2: { el: 'input-spo2', disp: 'v-spo2', status: 'v-spo2-status', unit:'%', statusFn: checkSpo2 },
    weight: { el: 'input-weight', disp: 'v-weight', status: 'v-weight-status', unit:'kg', statusFn: ()=>({label:'Tracked',cls:'normal'}) },
    sugar: { el: 'input-sugar', disp: 'v-sugar', status: 'v-sugar-status', unit:'mg/dL', statusFn: checkSugar }
  };

  Object.entries(fields).forEach(([k, f]) => {
    const val = document.getElementById(f.el).value.trim();
    if (!val) return;
    localStorage.setItem('vital_'+k, val);
    document.getElementById(f.disp).textContent = val;
    const s = f.statusFn(val);
    const statusEl = document.getElementById(f.status);
    statusEl.textContent = s.label;
    statusEl.className = 'vital-status ' + s.cls;
  });

  closeVitalsModal();
}

// Restore from localStorage on load
window.addEventListener('DOMContentLoaded', () => {
  const saved = {
    bp: localStorage.getItem('vital_bp'),
    hr: localStorage.getItem('vital_hr'),
    temp: localStorage.getItem('vital_temp'),
    spo2: localStorage.getItem('vital_spo2'),
    weight: localStorage.getItem('vital_weight'),
    sugar: localStorage.getItem('vital_sugar'),
  };
  if (saved.bp) { document.getElementById('v-bp').textContent = saved.bp; const s=checkBP(saved.bp); const el=document.getElementById('v-bp-status'); el.textContent=s.label; el.className='vital-status '+s.cls; }
  if (saved.hr) { document.getElementById('v-hr').textContent = saved.hr; const s=checkHR(saved.hr); const el=document.getElementById('v-hr-status'); el.textContent=s.label; el.className='vital-status '+s.cls; }
  if (saved.temp) { document.getElementById('v-temp').textContent = saved.temp; const s=checkTemp(saved.temp); const el=document.getElementById('v-temp-status'); el.textContent=s.label; el.className='vital-status '+s.cls; }
  if (saved.spo2) { document.getElementById('v-spo2').textContent = saved.spo2; const s=checkSpo2(saved.spo2); const el=document.getElementById('v-spo2-status'); el.textContent=s.label; el.className='vital-status '+s.cls; }
  if (saved.weight) { document.getElementById('v-weight').textContent = saved.weight; }
  if (saved.sugar) { document.getElementById('v-sugar').textContent = saved.sugar; const s=checkSugar(saved.sugar); const el=document.getElementById('v-sugar-status'); el.textContent=s.label; el.className='vital-status '+s.cls; }
});

function checkBP(v)  { const [s]=v.split('/').map(Number); return s>=140?{label:'High',cls:'critical'}:s>=120?{label:'Elevated',cls:'warning'}:{label:'Normal',cls:'normal'}; }
function checkHR(v)  { const n=Number(v); return n>100?{label:'High',cls:'warning'}:n<60?{label:'Low',cls:'warning'}:{label:'Normal',cls:'normal'}; }
function checkTemp(v){ const n=Number(v); return n>=100.4?{label:'Fever',cls:'critical'}:n<97?{label:'Low',cls:'warning'}:{label:'Normal',cls:'normal'}; }
function checkSpo2(v){ const n=Number(v); return n<95?{label:'Low',cls:'critical'}:n<97?{label:'Borderline',cls:'warning'}:{label:'Normal',cls:'normal'}; }
function checkSugar(v){const n=Number(v); return n>=126?{label:'High',cls:'critical'}:n>=100?{label:'Prediabetic',cls:'warning'}:{label:'Normal',cls:'normal'}; }

// Close modal on backdrop click
document.getElementById('vitals-modal').addEventListener('click', function(e) {
  if (e.target === this) closeVitalsModal();
});
</script>

<?php include 'footer.php'; ?>
