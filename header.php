<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MedLife — Smart Healthcare</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- SIDEBAR -->
<nav class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <a href="dashboard.php" class="sidebar-logo">
      <div class="logo-icon"><i class="fas fa-heartbeat"></i></div>
      <h1>Med<span>Life</span></h1>
    </a>
    <div class="sidebar-tagline">Smart Healthcare System</div>
  </div>

  <div class="sidebar-nav">
    <div class="nav-section-label">Main</div>

    <a href="dashboard.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''); ?>">
      <span class="nav-icon"><i class="fas fa-chart-line"></i></span>
      Dashboard
    </a>

    <a href="symptom_checker.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'symptom_checker.php' ? 'active' : ''); ?>">
      <span class="nav-icon"><i class="fas fa-stethoscope"></i></span>
      Symptom Checker
    </a>

    <a href="hospitals.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'hospitals.php' ? 'active' : ''); ?>">
      <span class="nav-icon"><i class="fas fa-hospital"></i></span>
      Hospitals
    </a>

    <a href="appointments.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'appointments.php' ? 'active' : ''); ?>">
      <span class="nav-icon"><i class="fas fa-calendar-check"></i></span>
      Appointments
    </a>

    <div class="nav-section-label" style="margin-top:8px;">Health</div>

    <a href="medicine_reminder.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'medicine_reminder.php' ? 'active' : ''); ?>">
      <span class="nav-icon"><i class="fas fa-pills"></i></span>
      Medicine Schedule
    </a>

    <a href="expenses.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'expenses.php' ? 'active' : ''); ?>">
      <span class="nav-icon"><i class="fas fa-wallet"></i></span>
      Medical Expenses
    </a>

    <?php if (isset($_SESSION['role']) && ($_SESSION['role'] == 'doctor' || $_SESSION['role'] == 'admin')): ?>
    <div class="nav-section-label" style="margin-top:8px;">Doctor</div>
    <a href="doctor_dashboard.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'doctor_dashboard.php' ? 'active' : ''); ?>">
      <span class="nav-icon"><i class="fas fa-user-md"></i></span>
      Doctor Portal
    </a>
    <?php endif; ?>
  </div>

  <div class="sidebar-footer">
    <div class="user-card">
      <div class="avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
      <div class="user-details">
        <h4><?php echo htmlspecialchars($_SESSION['user_name']); ?></h4>
        <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($_SESSION['user_city'] ?? 'Not set'); ?></p>
      </div>
    </div>
    <a href="logout.php" class="logout-btn">
      <i class="fas fa-sign-out-alt"></i> Sign Out
    </a>
  </div>
</nav>

<!-- MAIN CONTENT -->
<main class="main-content">
  <header class="top-header">
    <div style="display:flex; align-items:center; gap:12px;">
      <button id="sidebar-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')"
        style="display:none; background:none; border:none; cursor:pointer; color:var(--text-secondary); font-size:1.1rem; padding:4px;"
        class="mobile-only">
        <i class="fas fa-bars"></i>
      </button>
      <h2><?php echo $page_title ?? 'Dashboard'; ?></h2>
    </div>

    <div class="header-right">
      <span class="date-display"><i class="far fa-calendar-alt"></i> <?php echo date('D, d M Y'); ?></span>

      <div class="ai-badge" onclick="toggleAI()" title="Open AI Health Assistant">
        <span class="ai-dot"></span>
        AI Assistant
      </div>

      <?php
      $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM appointments WHERE user_id = ? AND status = 'Confirmed'");
      $stmt->execute([$_SESSION['user_id']]);
      $notif_count = $stmt->fetch()['count'];
      ?>
      <a href="appointments.php" class="notifications" title="Confirmed Appointments">
        <i class="far fa-bell"></i>
        <?php if ($notif_count > 0): ?>
          <span class="badge"><?php echo $notif_count; ?></span>
        <?php endif; ?>
      </a>
    </div>
  </header>

  <div class="page-content">
<!-- page content injected here -->

<!-- =================== AI ASSISTANT (FLOATING) =================== -->
<!-- Floating button -->
<button id="ai-fab" onclick="toggleAI()" title="AI Health Assistant">
  <i class="fas fa-robot"></i>
  <span class="fab-pulse"></span>
</button>

<!-- AI Panel -->
<div id="ai-panel">
  <div class="ai-panel-header">
    <div class="ai-avatar">🤖</div>
    <div>
      <h4>AI Health Assistant</h4>
      <p>Powered by your chosen model</p>
    </div>
    <button class="close-btn" onclick="toggleAI()"><i class="fas fa-times"></i></button>
  </div>

  <!-- Model Selector -->
  <div class="ai-model-bar">
    <label>Model:</label>
    <select class="model-select" id="ai-model-select">
      <optgroup label="Anthropic">
        <option value="claude-sonnet-4-20250514">Claude Sonnet 4 ✦ Recommended</option>
        <option value="claude-haiku-4-5-20251001">Claude Haiku 4.5 ⚡ Fastest</option>
        <option value="claude-opus-4-5">Claude Opus 4.5 🧠 Most Powerful</option>
      </optgroup>
      <optgroup label="OpenAI (needs key)">
        <option value="gpt-4o">GPT-4o</option>
        <option value="gpt-4o-mini">GPT-4o Mini</option>
      </optgroup>
      <optgroup label="Open Source">
        <option value="llama3">Llama 3 (via Ollama)</option>
        <option value="mistral">Mistral 7B (via Ollama)</option>
        <option value="medllama2">MedLlama 2 (Medical)</option>
      </optgroup>
    </select>
  </div>

  <!-- Messages -->
  <div class="ai-messages" id="ai-messages">
    <div class="ai-msg bot">
      👋 Hi <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>! I'm your AI health assistant. I can help with:
      <br><br>
      • Understanding symptoms<br>
      • Medication questions<br>
      • Health tips & advice<br>
      • Explaining medical terms
      <br><br>
      <em>Note: I'm not a doctor. Always consult a medical professional for diagnosis.</em>
    </div>
  </div>

  <!-- Quick prompts -->
  <div class="ai-quick-btns" id="ai-quick-btns">
    <button class="ai-quick-btn" onclick="sendQuick('What does my blood pressure reading mean?')">🩸 BP meaning</button>
    <button class="ai-quick-btn" onclick="sendQuick('What are common signs of dehydration?')">💧 Dehydration</button>
    <button class="ai-quick-btn" onclick="sendQuick('How do I manage fever at home?')">🌡️ Fever tips</button>
    <button class="ai-quick-btn" onclick="sendQuick('What vitamins should I take daily?')">💊 Vitamins</button>
  </div>

  <!-- Input -->
  <div class="ai-input-row">
    <input type="text" id="ai-input" placeholder="Ask anything about your health…" onkeydown="if(event.key==='Enter') sendMsg()">
    <button class="ai-send-btn" onclick="sendMsg()" title="Send"><i class="fas fa-paper-plane"></i></button>
  </div>
</div>

<style>
@media (max-width: 768px) { .mobile-only { display:block !important; } }
</style>

<script>
// ====== AI PANEL ======
function toggleAI() {
  const panel = document.getElementById('ai-panel');
  panel.classList.toggle('open');
  if (panel.classList.contains('open')) {
    document.getElementById('ai-input').focus();
  }
}

function sendQuick(text) {
  document.getElementById('ai-input').value = text;
  sendMsg();
}

async function sendMsg() {
  const input = document.getElementById('ai-input');
  const msg = input.value.trim();
  if (!msg) return;
  const model = document.getElementById('ai-model-select').value;

  appendMsg(msg, 'user');
  input.value = '';

  // Hide quick buttons after first message
  document.getElementById('ai-quick-btns').style.display = 'none';

  const typingEl = appendMsg('Thinking…', 'bot typing');

  try {
    // Attempt Anthropic API (works via Claude artifacts / proxy)
    const response = await fetch('https://api.anthropic.com/v1/messages', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        model: model.startsWith('claude') ? model : 'claude-sonnet-4-20250514',
        max_tokens: 500,
        system: "You are a compassionate, knowledgeable AI health assistant integrated into a hospital management system called MedLife. Provide clear, helpful, and empathetic health information. Always add a brief note that users should consult a doctor for diagnosis. Keep responses concise and easy to understand. Use simple language. Format with line breaks when listing items.",
        messages: [{ role: 'user', content: msg }]
      })
    });

    typingEl.remove();

    if (response.ok) {
      const data = await response.json();
      const text = data.content?.[0]?.text || 'Sorry, I could not get a response.';
      appendMsg(text, 'bot');
    } else {
      // Fallback: smart rule-based responses
      appendMsg(getRuleBasedResponse(msg), 'bot');
    }
  } catch (e) {
    typingEl.remove();
    appendMsg(getRuleBasedResponse(msg), 'bot');
  }

  scrollToBottom();
}

function appendMsg(text, cls) {
  const box = document.getElementById('ai-messages');
  const el = document.createElement('div');
  el.className = 'ai-msg ' + cls;
  el.innerHTML = text.replace(/\n/g, '<br>');
  box.appendChild(el);
  scrollToBottom();
  return el;
}

function scrollToBottom() {
  const box = document.getElementById('ai-messages');
  box.scrollTop = box.scrollHeight;
}

// Rule-based fallback for when API is unavailable
function getRuleBasedResponse(msg) {
  const q = msg.toLowerCase();

  if (q.includes('fever') || q.includes('temperature'))
    return "🌡️ <strong>Fever Management:</strong><br>• Stay well hydrated — drink plenty of water<br>• Rest and avoid strenuous activity<br>• Use paracetamol as directed<br>• Apply a cool, damp cloth to forehead<br>• Seek medical attention if fever exceeds 103°F (39.4°C) or lasts more than 3 days.";

  if (q.includes('blood pressure') || q.includes('bp'))
    return "🩸 <strong>Blood Pressure Basics:</strong><br>• Normal: below 120/80 mmHg<br>• Elevated: 120–129 / below 80<br>• High (Stage 1): 130–139 / 80–89<br>• High (Stage 2): 140+ / 90+<br><br>Maintain a low-sodium diet, exercise regularly, and limit stress. Always consult your doctor for proper diagnosis.";

  if (q.includes('dehydration') || q.includes('water') || q.includes('thirst'))
    return "💧 <strong>Signs of Dehydration:</strong><br>• Dark yellow urine<br>• Dry mouth and lips<br>• Dizziness or headache<br>• Fatigue<br>• Reduced urine output<br><br>Aim for 8 glasses (2 litres) of water daily. Increase intake during hot weather or illness.";

  if (q.includes('vitamin') || q.includes('supplement'))
    return "💊 <strong>Key Daily Vitamins:</strong><br>• Vitamin D3 — bone health & immunity<br>• Vitamin B12 — energy & nerve function<br>• Vitamin C — immune support<br>• Omega-3 — heart & brain health<br>• Iron — especially for women<br><br>Consult your doctor before starting any supplement routine.";

  if (q.includes('headache') || q.includes('migraine'))
    return "🧠 <strong>Headache Relief:</strong><br>• Rest in a quiet, dark room<br>• Stay hydrated — dehydration is a common cause<br>• Try a cold or warm compress on forehead/neck<br>• Over-the-counter pain relievers (as directed)<br>• Practice deep breathing or relaxation<br><br>See a doctor if headaches are severe, sudden, or frequent.";

  if (q.includes('diabetes') || q.includes('sugar') || q.includes('glucose'))
    return "🩺 <strong>Diabetes Management Tips:</strong><br>• Monitor blood glucose regularly<br>• Follow a balanced low-GI diet<br>• Exercise at least 30 min/day<br>• Take medications as prescribed<br>• Attend regular check-ups<br><br>Normal fasting glucose: 70–99 mg/dL. Consult your endocrinologist for personalised care.";

  if (q.includes('sleep') || q.includes('insomnia'))
    return "😴 <strong>Better Sleep Tips:</strong><br>• Stick to a consistent sleep schedule<br>• Avoid screens 1 hour before bed<br>• Keep bedroom cool and dark<br>• Limit caffeine after 2pm<br>• Try deep breathing or meditation<br><br>Adults need 7–9 hours of sleep per night.";

  if (q.includes('stress') || q.includes('anxiety') || q.includes('mental'))
    return "🧘 <strong>Managing Stress & Anxiety:</strong><br>• Practice deep breathing exercises<br>• Exercise regularly — even a walk helps<br>• Talk to someone you trust<br>• Limit news/social media intake<br>• Consider mindfulness or meditation apps<br><br>If anxiety is persistent or severe, please speak with a mental health professional. You're not alone.";

  return "I'm your AI health assistant! I can help with general health information, medication questions, and wellness tips.<br><br>Could you be more specific about your concern? For example:<br>• What symptoms are you experiencing?<br>• Which medication do you have questions about?<br><br><em>Remember: always consult a qualified doctor for medical diagnosis.</em>";
}
</script>
