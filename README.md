# MedLife — Smart Healthcare System v2.0
## Complete Setup & AI Model Guide

---

## 🚀 Quick Setup

1. Place this folder inside `htdocs/` (XAMPP) or `www/` (WAMP)
2. Import the database (use your existing `healthcare_db`)
3. Update `config.php` with your DB credentials
4. Visit `http://localhost/medlife_v2/login.php`

---

## 🤖 AI Model Integration Guide

The AI Health Assistant supports multiple models. Here's how to connect each:

### ✅ Option 1: Claude (Anthropic) — RECOMMENDED
Best for medical context, safe responses, nuanced understanding.

**Models available:**
| Model | Best for | Speed |
|-------|----------|-------|
| `claude-sonnet-4-20250514` | Balanced — best overall | Fast |
| `claude-haiku-4-5-20251001` | Quick replies, high volume | Fastest |
| `claude-opus-4-5` | Complex medical queries | Slower |

**Setup:** The API call in `header.php` already uses the Anthropic endpoint.
Add your API key to a `.env` file or pass via a backend proxy:
```php
// In a backend proxy file (ai_proxy.php):
$api_key = 'sk-ant-your-key-here';
```

---

### ✅ Option 2: OpenAI (GPT-4o)
Good for general health Q&A.

**Models:** `gpt-4o`, `gpt-4o-mini`

Replace the fetch URL in `header.php`:
```javascript
fetch('https://api.openai.com/v1/chat/completions', {
  headers: { 'Authorization': 'Bearer YOUR_KEY' },
  body: JSON.stringify({
    model: 'gpt-4o',
    messages: [{ role:'system', content: SYSTEM_PROMPT }, { role:'user', content: msg }]
  })
})
```

---

### ✅ Option 3: Free/Open Source via Ollama (Local)
Run models on your own machine — completely free, no API key needed.

**Install Ollama:** https://ollama.ai

**Recommended medical models:**
```bash
ollama pull llama3          # General purpose
ollama pull mistral         # Fast, good reasoning  
ollama pull medllama2       # Fine-tuned on medical data ← BEST for healthcare
ollama pull meditron        # Medical literature trained
```

**API endpoint (local):**
```javascript
fetch('http://localhost:11434/api/generate', {
  body: JSON.stringify({ model: 'medllama2', prompt: msg, stream: false })
})
```

---

### ✅ Option 4: Google Gemini
```javascript
fetch(`https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=YOUR_KEY`, {
  body: JSON.stringify({ contents: [{ parts: [{ text: msg }] }] })
})
```

---

## 🌟 New Features in v2.0

### 1. Health Vitals Tracker
- Track BP, Heart Rate, Temperature, SpO₂, Weight, Blood Sugar
- Automatic status classification (Normal / Warning / Critical)
- Stored in localStorage — works without database changes

### 2. AI Health Assistant
- Floating button on all pages
- Model switcher — swap between Claude, GPT, or local models
- Smart rule-based fallback when API is unavailable
- Context-aware quick prompts

### 3. Health Timeline
- Appointments displayed as visual timeline on dashboard
- Color-coded by status

### 4. Redesigned UI
- Hospital-grade clean white design (no more noisy gradients)
- Proper information hierarchy
- Mobile responsive with sidebar drawer

---

## 📁 File Structure
```
medlife_v2/
├── config.php          ← DB connection (edit this)
├── login.php           ← Split-screen login
├── register.php        ← Registration
├── dashboard.php       ← Main dashboard + vitals
├── symptom_checker.php ← AI symptom → specialist mapping
├── hospitals.php       ← Hospital search + booking
├── appointments.php    ← Appointment management
├── medicine_reminder.php ← Medication schedule
├── expenses.php        ← Medical expense tracking
├── doctor_dashboard.php  ← Doctor portal
├── header.php          ← Sidebar + AI panel (global)
├── footer.php          ← Footer (global)
├── style.css           ← Complete design system
└── vendor/             ← TCPDF for PDF generation
```

---

## 🔐 Security Recommendations
- Move API keys to a `.env` file or server environment variable
- Add CSRF protection to all forms
- Use HTTPS in production
- Hash passwords with `password_hash()` (already done in auth_action.php)

---

Built by Alen Binoy | MedLife v2.0
