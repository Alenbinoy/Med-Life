<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

$uid = $_SESSION['user_id'];
$user_city = $_SESSION['user_city'] ?? '';
$page_title = "Symptom Checker";

// Handle direct booking from symptom checker
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_direct'])) {
    $stmt = $pdo->prepare("INSERT INTO appointments (user_id, hospital_id, appt_date, reason, status, consultation_fee) VALUES (?, ?, ?, ?, 'Pending', ?)");
    $stmt->execute([
        $_SESSION['user_id'],
        $_POST['hospital_id'],
        $_POST['date'],
        $_POST['reason'],
        $_POST['consultation_fee']
    ]);
    header("Location: appointments.php?success=1");
    exit();
}
?>
<?php include 'header.php'; ?>

<div class="info-box">
    <h3><i class="fas fa-microscope"></i> AI-Powered Symptom Analysis</h3>
    <p>Select your symptoms below and get instant specialist recommendations with direct booking.</p>
</div>

<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['book_direct'])): ?>
    <?php
    $symptoms = $_POST['symptoms'] ?? [];
    
    $recommendation = "General Medicine";
    $selected_symptoms = [];
    
    foreach ($symptoms as $s) {
        switch($s) {
            case 'heart': $recommendation = "Cardiology"; $selected_symptoms[] = "Chest Pain, Breathlessness"; break;
            case 'neuro': $recommendation = "Neurology"; $selected_symptoms[] = "Headache, Dizziness"; break;
            case 'ortho': $recommendation = "Orthopedics"; $selected_symptoms[] = "Joint Pain, Back Pain"; break;
            case 'respiratory': $recommendation = "Pulmonology"; $selected_symptoms[] = "Fever, Cough"; break;
            case 'gastro': $recommendation = "Gastroenterology"; $selected_symptoms[] = "Stomach Issues"; break;
            case 'skin': $recommendation = "Dermatology"; $selected_symptoms[] = "Skin Rash"; break;
            case 'dental': $recommendation = "Dentistry"; $selected_symptoms[] = "Tooth Pain"; break;
            case 'eye': $recommendation = "Ophthalmology"; $selected_symptoms[] = "Eye Problems"; break;
            case 'mental': $recommendation = "Psychiatry"; $selected_symptoms[] = "Anxiety, Stress"; break;
            case 'womens': $recommendation = "Gynecology"; $selected_symptoms[] = "Women's Health"; break;
            case 'child': $recommendation = "Pediatrics"; $selected_symptoms[] = "Child Symptoms"; break;
            case 'cancer': $recommendation = "Oncology"; $selected_symptoms[] = "Weight Loss, Fatigue"; break;
            case 'ent': $recommendation = "ENT"; $selected_symptoms[] = "Ear/Throat Pain"; break;
            case 'diabetes': $recommendation = "General Medicine"; $selected_symptoms[] = "Thirst, Fatigue"; break;
        }
    }

    // Get matching hospitals
    $sql = "SELECT * FROM hospitals WHERE specialty = ?";
    $params = [$recommendation];
    if ($user_city) {
        $sql .= " AND city = ?";
        $params[] = $user_city;
    }
    $sql .= " ORDER BY rating DESC LIMIT 3";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $hospitals = $stmt->fetchAll();
    ?>

    <div class="card" style="margin-bottom: 30px; background: linear-gradient(135deg, #f0fdfa, #ccfbf1); border: 2px solid var(--primary-light);">
        <h3 style="color: var(--primary-dark); margin-bottom: 10px;"><i class="fas fa-user-md"></i> Recommended Specialist</h3>
        <div style="font-size: 2rem; font-weight: 700; color: var(--primary-dark); margin-bottom: 5px;"><?php echo $recommendation; ?></div>
        <p style="color: var(--text-light); margin-bottom: 15px;">Based on: <?php echo implode(", ", $selected_symptoms); ?></p>
        <a href="symptom_checker.php" class="btn btn-sm" style="background: white; color: var(--primary);"><i class="fas fa-redo"></i> Check Again</a>
    </div>

    <?php if ($hospitals): ?>
        <h3 style="margin-bottom: 20px; color: var(--text-dark);"><i class="fas fa-hospital"></i> Available Hospitals <?php echo $user_city ? "in $user_city" : ""; ?></h3>
        <div class="hospitals-grid">
            <?php foreach ($hospitals as $h): ?>
                <div class="card" style="border: 2px solid transparent; transition: all 0.3s;">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary-light), var(--primary)); border-radius: 15px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                            <i class="fas fa-hospital"></i>
                        </div>
                        <div>
                            <h3 style="margin: 0; font-size: 1.2rem;"><?php echo htmlspecialchars($h['name']); ?></h3>
                            <span class="specialty-tag" style="margin-top: 5px; display: inline-block;"><?php echo htmlspecialchars($h['specialty']); ?></span>
                        </div>
                    </div>
                    
                    <div style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 15px;">
                        <div style="margin-bottom: 8px;"><i class="fas fa-map-marker-alt" style="color: var(--primary); width: 20px;"></i> <?php echo htmlspecialchars($h['address']); ?></div>
                        <div style="margin-bottom: 8px;"><i class="fas fa-star" style="color: #fbbf24; width: 20px;"></i> <?php echo htmlspecialchars($h['rating']); ?>/5.0</div>
                        <div style="font-size: 1.2rem; font-weight: 700; color: var(--primary-dark); margin-top: 10px;">
                            <i class="fas fa-rupee-sign"></i> <?php echo number_format($h['consultation_fee']); ?> consultation fee
                        </div>
                    </div>

                    <form method="POST" style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--bg-dark);">
                        <input type="hidden" name="book_direct" value="1">
                        <input type="hidden" name="hospital_id" value="<?php echo $h['id']; ?>">
                        <input type="hidden" name="consultation_fee" value="<?php echo $h['consultation_fee']; ?>">
                        
                        <div class="form-group" style="margin-bottom: 12px;">
                            <label style="font-size: 0.85rem; font-weight: 600;">Select Date</label>
                            <input type="date" name="date" required min="<?php echo date('Y-m-d'); ?>" style="padding: 10px;">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 15px;">
                            <label style="font-size: 0.85rem; font-weight: 600;">Reason for Visit</label>
                            <input type="text" name="reason" required placeholder="e.g., Consultation for <?php echo $recommendation; ?>" style="padding: 10px;">
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-calendar-check"></i> Confirm Booking
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card" style="text-align: center; padding: 40px;">
            <p>No <?php echo $recommendation; ?> hospitals found in your city.</p>
            <a href="hospitals.php?specialty=<?php echo $recommendation; ?>" class="btn btn-primary" style="margin-top: 15px;">View All Cities</a>
        </div>
    <?php endif; ?>

<?php else: ?>

    <form method="POST" id="symptomForm">
        <h3 style="margin-bottom: 20px; color: var(--text-dark);"><i class="fas fa-hand-pointer"></i> Select Your Symptoms</h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 15px; margin-bottom: 30px;">
            
            <label class="symptom-card">
                <input type="checkbox" name="symptoms[]" value="heart" class="symptom-check">
                <div class="symptom-content">
                    <div class="symptom-icon">❤️</div>
                    <div class="symptom-title">Chest Pain & Heart</div>
                    <div class="symptom-desc">Chest pain, breathlessness, palpitations</div>
                </div>
            </label>

            <label class="symptom-card">
                <input type="checkbox" name="symptoms[]" value="neuro" class="symptom-check">
                <div class="symptom-content">
                    <div class="symptom-icon">🧠</div>
                    <div class="symptom-title">Neurological</div>
                    <div class="symptom-desc">Headache, dizziness, blurred vision</div>
                </div>
            </label>

            <label class="symptom-card">
                <input type="checkbox" name="symptoms[]" value="ortho" class="symptom-check">
                <div class="symptom-content">
                    <div class="symptom-icon">🦴</div>
                    <div class="symptom-title">Bone & Joint</div>
                    <div class="symptom-desc">Joint pain, back pain, stiffness</div>
                </div>
            </label>

            <label class="symptom-card">
                <input type="checkbox" name="symptoms[]" value="respiratory" class="symptom-check">
                <div class="symptom-content">
                    <div class="symptom-icon">🫁</div>
                    <div class="symptom-title">Respiratory</div>
                    <div class="symptom-desc">Fever, persistent cough, breathing difficulty</div>
                </div>
            </label>

            <label class="symptom-card">
                <input type="checkbox" name="symptoms[]" value="gastro" class="symptom-check">
                <div class="symptom-content">
                    <div class="symptom-icon">🫀</div>
                    <div class="symptom-title">Stomach & Digestion</div>
                    <div class="symptom-desc">Stomach ache, acidity, nausea</div>
                </div>
            </label>

            <label class="symptom-card">
                <input type="checkbox" name="symptoms[]" value="skin" class="symptom-check">
                <div class="symptom-content">
                    <div class="symptom-icon">🧬</div>
                    <div class="symptom-title">Skin Issues</div>
                    <div class="symptom-desc">Rash, itching, redness, blisters</div>
                </div>
            </label>

            <label class="symptom-card">
                <input type="checkbox" name="symptoms[]" value="dental" class="symptom-check">
                <div class="symptom-content">
                    <div class="symptom-icon">🦷</div>
                    <div class="symptom-title">Dental</div>
                    <div class="symptom-desc">Tooth pain, gum swelling, sensitivity</div>
                </div>
            </label>

            <label class="symptom-card">
                <input type="checkbox" name="symptoms[]" value="eye" class="symptom-check">
                <div class="symptom-content">
                    <div class="symptom-icon">👁️</div>
                    <div class="symptom-title">Eye Problems</div>
                    <div class="symptom-desc">Eye pain, redness, blurred vision</div>
                </div>
            </label>

            <label class="symptom-card">
                <input type="checkbox" name="symptoms[]" value="mental" class="symptom-check">
                <div class="symptom-content">
                    <div class="symptom-icon">🧘</div>
                    <div class="symptom-title">Mental Health</div>
                    <div class="symptom-desc">Anxiety, stress, insomnia</div>
                </div>
            </label>

            <label class="symptom-card">
                <input type="checkbox" name="symptoms[]" value="womens" class="symptom-check">
                <div class="symptom-content">
                    <div class="symptom-icon">👩</div>
                    <div class="symptom-title">Women's Health</div>
                    <div class="symptom-desc">Irregular periods, pain, mood changes</div>
                </div>
            </label>

            <label class="symptom-card">
                <input type="checkbox" name="symptoms[]" value="child" class="symptom-check">
                <div class="symptom-content">
                    <div class="symptom-icon">👶</div>
                    <div class="symptom-title">Child Health</div>
                    <div class="symptom-desc">Fever, cough, weakness (children)</div>
                </div>
            </label>

            <label class="symptom-card">
                <input type="checkbox" name="symptoms[]" value="ent" class="symptom-check">
                <div class="symptom-content">
                    <div class="symptom-icon">👂</div>
                    <div class="symptom-title">ENT</div>
                    <div class="symptom-desc">Ear pain, throat pain, tonsils</div>
                </div>
            </label>

        </div>

        <div style="text-align: center; margin-top: 20px;">
            <button type="submit" class="btn btn-primary" style="padding: 15px 50px; font-size: 1.1rem;">
                <i class="fas fa-stethoscope"></i> Analyze Symptoms
            </button>
        </div>
    </form>

    <style>
        .symptom-card {
            position: relative;
            cursor: pointer;
            display: block;
        }
        
        .symptom-card input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
        }
        
        .symptom-content {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 16px;
            padding: 20px;
            transition: all 0.3s ease;
            text-align: center;
            height: 100%;
        }
        
        .symptom-card:hover .symptom-content {
            border-color: var(--primary-light);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(20, 184, 166, 0.15);
        }
        
        .symptom-card input:checked + .symptom-content {
            border-color: var(--primary);
            background: linear-gradient(135deg, #f0fdfa, #ccfbf1);
            box-shadow: 0 8px 25px rgba(20, 184, 166, 0.2);
        }
        
        .symptom-icon {
            font-size: 2.5rem;
            margin-bottom: 12px;
        }
        
        .symptom-title {
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 6px;
            font-size: 1.1rem;
        }
        
        .symptom-desc {
            font-size: 0.85rem;
            color: var(--text-light);
            line-height: 1.4;
        }
    </style>

<?php endif; ?>

<?php include 'footer.php'; ?>
