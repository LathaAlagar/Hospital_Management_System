<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

$user_role = $_SESSION['role'] ?? 'guest';
$user_name = $_SESSION['name'] ?? 'Guest';

// Simulated chatbot responses
$faq_data = [
    [
        'q' => 'How do I book an appointment?',
        'a' => 'You can book appointments from your Patient Dashboard under "Appointments" section. Select your preferred doctor and time slot.',
        'role' => ['user', 'patient']
    ],
    [
        'q' => 'How can I download my prescriptions?',
        'a' => 'Visit the Prescriptions section in your portal, click on any prescription, and use the Download button to save as text file.',
        'role' => ['user', 'patient']
    ],
    [
        'q' => 'How do I issue a prescription?',
        'a' => 'Go to Issue Prescription in the Doctor Dashboard, select the patient, add medicine details, diagnosis, and submit.',
        'role' => ['doctor']
    ],
    [
        'q' => 'What are the office hours?',
        'a' => 'We are open Monday to Saturday, 9 AM to 6 PM. Sunday is closed. Emergency care available 24/7.',
        'role' => ['*']
    ],
    [
        'q' => 'Can I reschedule my appointment?',
        'a' => 'Yes, you can cancel and rebook appointments from your Appointments section. Please reschedule at least 24 hours in advance.',
        'role' => ['user', 'patient']
    ],
    [
        'q' => 'How do I dispense a prescription?',
        'a' => 'In Pharmacist Dashboard, go to Prescriptions section and click "Dispense" button for pending prescriptions.',
        'role' => ['pharmacist']
    ]
];

$symptoms_data = [
    ['symptom' => 'Fever', 'possible_conditions' => 'Flu, Cold, Infection', 'recommendation' => 'Rest, hydration, paracetamol. See doctor if persists >3 days.'],
    ['symptom' => 'Cough', 'possible_conditions' => 'Cold, Asthma, Bronchitis', 'recommendation' => 'Stay hydrated, use cough drops. Consult doctor if dry cough persists.'],
    ['symptom' => 'Headache', 'possible_conditions' => 'Tension, Migraine, Dehydration', 'recommendation' => 'Rest in quiet area, drink water, light exercise. Seek medical help if severe.'],
    ['symptom' => 'Body Ache', 'possible_conditions' => 'Viral Infection, Flu, Muscle Strain', 'recommendation' => 'Rest, warm compress, pain reliever. Consult doctor if no improvement.'],
    ['symptom' => 'Sore Throat', 'possible_conditions' => 'Pharyngitis, Tonsillitis, Strep Throat', 'recommendation' => 'Gargle salt water, throat lozenges. See doctor if accompanied by fever.'],
];

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>HMS AI Chatbot</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
  .chat-container { max-width: 900px; margin: 0 auto; background: white; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); overflow: hidden; }
  .chat-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; }
  .chat-body { height: 500px; overflow-y: auto; padding: 20px; background: #f8f9fa; }
  .message { margin-bottom: 15px; display: flex; gap: 10px; }
  .message.bot .avatar { background: #667eea; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
  .message.user { justify-content: flex-end; }
  .message.user .content { background: #667eea; color: white; }
  .message.bot .content { background: #e9ecef; }
  .content { padding: 12px 15px; border-radius: 10px; max-width: 70%; word-wrap: break-word; }
  .tab-nav { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
  .tab-btn { cursor: pointer; padding: 8px 16px; border: 2px solid #ddd; background: white; border-radius: 20px; transition: all 0.3s; }
  .tab-btn.active { background: #667eea; color: white; border-color: #667eea; }
  .tab-btn:hover { border-color: #667eea; }
  .faq-item, .symptom-item { background: white; padding: 15px; border-radius: 8px; margin-bottom: 10px; border-left: 4px solid #667eea; cursor: pointer; transition: all 0.3s; }
  .faq-item:hover, .symptom-item:hover { box-shadow: 0 3px 10px rgba(102, 126, 234, 0.2); }
  .faq-q { font-weight: bold; color: #667eea; margin-bottom: 5px; }
  .faq-a { color: #555; font-size: 0.95em; }
</style>
</head>
<body>
<div class="chat-container">
  <div class="chat-header">
    <h2 class="mb-0"><i class="bi bi-robot"></i> HMS Medical Assistant</h2>
    <small>AI-powered health & hospital guidance</small>
  </div>

  <div class="chat-body" id="chatBody">
    <div class="message bot">
      <div class="avatar"><i class="bi bi-robot"></i></div>
      <div class="content">
        <strong>Welcome, <?=htmlspecialchars($user_name)?>!</strong><br>
        I'm your hospital assistant. I can help with:<br>
        • <strong>Symptom Checker</strong> - Get health guidance<br>
        • <strong>Medicine Info</strong> - Learn about medicines<br>
        • <strong>FAQs</strong> - Common hospital questions<br>
        • <strong>Appointment Help</strong> - Booking guidance<br>
        • <strong>Emergency Info</strong> - Urgent care guidance<br>
        <small style="color: #999;">Click the tabs below to explore.</small>
      </div>
    </div>
  </div>

  <div class="container-fluid p-3" style="border-top: 1px solid #ddd; background: white;">
    <div class="tab-nav" id="tabNav">
      <button class="tab-btn active" onclick="showTab('symptoms')"><i class="bi bi-heart-pulse"></i> Symptoms</button>
      <button class="tab-btn" onclick="showTab('faq')"><i class="bi bi-question-circle"></i> FAQs</button>
      <button class="tab-btn" onclick="showTab('medicines')"><i class="bi bi-capsule"></i> Medicines</button>
      <button class="tab-btn" onclick="showTab('emergency')"><i class="bi bi-exclamation-triangle"></i> Emergency</button>
    </div>

    <!-- Symptoms Tab -->
    <div id="symptoms" class="tab-content">
      <?php foreach($symptoms_data as $s): ?>
      <div class="symptom-item" onclick="handleSymptom('<?=htmlspecialchars($s['symptom'])?>', '<?=htmlspecialchars($s['possible_conditions'])?>', '<?=htmlspecialchars($s['recommendation'])?>')">
        <div style="color: #667eea; font-weight: bold;"><i class="bi bi-thermometer"></i> <?=$s['symptom']?></div>
        <small style="color: #999;">Click for recommendations</small>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- FAQs Tab -->
    <div id="faq" class="tab-content" style="display:none;">
      <?php foreach($faq_data as $f): 
        if(in_array('*', $f['role']) || in_array($user_role, $f['role'])): ?>
      <div class="faq-item" onclick="handleFAQ('<?=htmlspecialchars($f['q'])?>', '<?=htmlspecialchars($f['a'])?>')">
        <div class="faq-q">❓ <?=$f['q']?></div>
        <button class="btn btn-sm btn-outline-primary">View Answer</button>
      </div>
      <?php endif; endforeach; ?>
    </div>

    <!-- Medicines Tab -->
    <div id="medicines" class="tab-content" style="display:none;">
      <div class="alert alert-info"><i class="bi bi-info-circle"></i> <strong>Note:</strong> This is educational information. Always consult your doctor before taking any medicine.</div>
      <div class="symptom-item" onclick="handleMedicine('Paracetamol', 'Fever, pain relief. 500mg tablet, take every 4-6 hours as needed.', 'Safe for most people. Avoid if allergic.')">
        <strong>💊 Paracetamol (Acetaminophen)</strong><br><small>Pain relief & fever reducer</small>
      </div>
      <div class="symptom-item" onclick="handleMedicine('Ibuprofen', 'Anti-inflammatory, fever, pain. 200mg tablet, take with food.', 'Avoid if ulcers or kidney problems.')">
        <strong>💊 Ibuprofen</strong><br><small>Anti-inflammatory & pain relief</small>
      </div>
      <div class="symptom-item" onclick="handleMedicine('Amoxicillin', 'Antibiotic for bacterial infections. As prescribed by doctor.', 'Do not take if penicillin allergic.')">
        <strong>💊 Amoxicillin</strong><br><small>Bacterial infection treatment</small>
      </div>
      <div class="symptom-item" onclick="handleMedicine('Cetirizine', 'Allergy relief. 10mg once daily, typically in evening.', 'May cause drowsiness.')">
        <strong>💊 Cetirizine</strong><br><small>Allergy & antihistamine</small>
      </div>
    </div>

    <!-- Emergency Tab -->
    <div id="emergency" class="tab-content" style="display:none;">
      <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <strong>Emergency?</strong> Call 911 or visit nearest emergency room immediately.</div>
      <div class="symptom-item" onclick="handleEmergency('Chest Pain', 'Can indicate heart attack. CALL 911 IMMEDIATELY. Do not drive yourself. Sit and wait for ambulance.')">
        <strong>🚨 Chest Pain / Pressure</strong><br><small>Potentially life-threatening</small>
      </div>
      <div class="symptom-item" onclick="handleEmergency('Severe Bleeding', 'Apply direct pressure with clean cloth. Elevate limb if possible. Call 911.')">
        <strong>🚨 Severe Bleeding</strong><br><small>Requires immediate attention</small>
      </div>
      <div class="symptom-item" onclick="handleEmergency('Difficulty Breathing', 'Sit upright, stay calm. Call 911 immediately. Do not wait.')">
        <strong>🚨 Difficulty Breathing</strong><br><small>Call emergency services</small>
      </div>
      <div class="symptom-item" onclick="handleEmergency('Poisoning', 'Call Poison Control: 1-800-222-1222. Have product name ready.')">
        <strong>🚨 Poisoning / Overdose</strong><br><small>Call Poison Control</small>
      </div>
    </div>
  </div>

  <div class="p-3" style="border-top: 1px solid #ddd; background: #f8f9fa; text-align: center;">
    <small class="text-muted">
      <i class="bi bi-info-circle"></i> This chatbot provides educational guidance. For medical diagnosis, please consult a doctor.
      <a href="javascript:history.back()" style="float:right;" class="btn btn-sm btn-outline-secondary">← Back to Dashboard</a>
    </small>
  </div>
</div>

<script>
function showTab(tabName) {
  document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
  document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
  document.getElementById(tabName).style.display = 'block';
  event.target.closest('.tab-btn').classList.add('active');
}

function addMessage(text, isBotMessage = true) {
  const chatBody = document.getElementById('chatBody');
  const msgDiv = document.createElement('div');
  msgDiv.className = `message ${isBotMessage ? 'bot' : 'user'}`;
  
  if(isBotMessage) {
    msgDiv.innerHTML = `<div class="avatar"><i class="bi bi-robot"></i></div><div class="content">${text}</div>`;
  } else {
    msgDiv.innerHTML = `<div class="content">${text}</div>`;
  }
  
  chatBody.appendChild(msgDiv);
  chatBody.scrollTop = chatBody.scrollHeight;
}

function handleSymptom(symptom, conditions, recommendation) {
  addMessage(`You mentioned: <strong>${symptom}</strong>`, false);
  addMessage(`<strong>Possible Conditions:</strong> ${conditions}<br><br><strong>Recommendation:</strong> ${recommendation}<br><br><em>⚠️ If symptoms persist, please consult a doctor and book an appointment.</em>`);
}

function handleFAQ(question, answer) {
  addMessage(`You asked: <strong>${question}</strong>`, false);
  addMessage(`<strong>Answer:</strong><br>${answer}`);
}

function handleMedicine(name, dosage, caution) {
  addMessage(`You asked about: <strong>${name}</strong>`, false);
  addMessage(`<strong>Dosage:</strong> ${dosage}<br><strong>Caution:</strong> ${caution}<br><br><em>⚠️ Always consult your doctor before taking any medication.</em>`);
}

function handleEmergency(issue, guidance) {
  addMessage(`Emergency: <strong>${issue}</strong>`, false);
  addMessage(`<strong style="color: red;">🚨 EMERGENCY GUIDANCE:</strong><br>${guidance}<br><br><strong>CALL EMERGENCY SERVICES IMMEDIATELY IF LIFE-THREATENING</strong>`);
}
</script>

</body>
</html>
