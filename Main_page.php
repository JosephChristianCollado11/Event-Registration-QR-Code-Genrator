<?php include 'DataBase.php'; ?>

<?php
$registration_success = false;
$error_message = '';

// Handle registration form submission
if (isset($_POST['register'])) {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $event = trim($_POST['event'] ?? '');

  // Validation
  if ($name === '' || $email === '' || $phone === '' || $event === '') {
    $error_message = 'All fields are required.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error_message = 'Please enter a valid email address.';
  } elseif (strlen($phone) < 7) {
    $error_message = 'Phone number must be at least 7 characters.';
  } else {
    // Check if email already registered
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);
    if ($check->fetch()) {
      $error_message = 'This email is already registered.';
    } else {
      try {
        // Generate unique QR code
        $qr_code = md5($email . time() . rand());
        $status = "pending";

        // Insert into database
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, event, qr_code, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $event, $qr_code, $status]);

        // If AJAX request, return JSON
        if (isset($_POST['ajax'])) {
          header('Content-Type: application/json');
          echo json_encode([
            'success' => true,
            'qr_code' => $qr_code,
            'name' => $name,
            'email' => $email,
            'event' => $event,
            'message' => 'Registration successful! Your QR code is displayed below.'
          ]);
          exit;
        }
        $registration_success = true;
      } catch (PDOException $e) {
        $error_message = 'Database error: ' . $e->getMessage();
      }
    }
  }

  // If AJAX request with error, return JSON
  if (isset($_POST['ajax'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => $error_message]);
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Event Registration - Register Now</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&display=swap" rel="stylesheet">


<!-- 🟡 Page styling -->
<style>
* {
  font-family: 'Lexend', sans-serif;
}
body {
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
  min-height: 100vh;
}
.navbar {
  background: linear-gradient(90deg, #2c3e50 0%, #34495e 100%);
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.navbar-brand {
  font-weight: 700;
  font-size: 1.3rem;
}
.nav-link:hover {
  color: #ffc107 !important;
}
.card {
  border-radius: 20px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.15);
  border: none;
}
.btn-register {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  padding: 12px 30px;
  font-weight: 600;
  border-radius: 10px;
  transition: transform 0.2s;
}
.btn-register:hover {
  transform: translateY(-2px);
  background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
  color: white;
}
.modal-content {
  border-radius: 15px;
  border: none;
  box-shadow: 0 10px 40px rgba(0,0,0,0.2);
}
.form-control, .form-select {
  border-radius: 10px;
  border: 2px solid #e9ecef;
  padding: 12px;
}
.form-control:focus, .form-select:focus {
  border-color: #667eea;
  box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}
.alert-success, .alert-danger {
  border-radius: 10px;
  border: none;
}
#qrcode {
  display: flex;
  justify-content: center;
  padding: 20px;
  background: #f8f9fa;
  border-radius: 10px;
  margin-top: 15px;
}
#qrcode canvas {
  border-radius: 10px;
}
.success-message {
  background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
  color: white;
  padding: 20px;
  border-radius: 10px;
  text-align: center;
}
.success-message h5 {
  font-weight: 700;
}
</style>
</head>

<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-dark navbar-expand-lg mb-4">
  <div class="container-lg">
    <span class="navbar-brand">
      <i class="bi bi-qr-code"></i> Event Registration
    </span>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="Admin_Control.php">
            <i class="bi bi-speedometer2"></i> Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="Main_page.php">
            <i class="bi bi-pencil-square"></i> Register
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="Admin_Control.php">
            <i class="bi bi-gear"></i> Admin
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="Scanner.php">
            <i class="bi bi-scanner"></i> Scanner
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="container-lg py-5">
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <!-- Welcome Card with Steps -->
      <div class="card p-4 text-center mb-4" id="welcomeCard">
        <h2 class="mb-3">
          <i class="bi bi-calendar-check"></i> Event Registration
        </h2>
        <p id="introText" class="text-muted mb-4">Welcome to our event registration system. Each attendee gets a unique QR code for secure entry.</p>
        <button id="nextBtn" class="btn btn-register w-100">Get Started</button>
        <button id="openReg" class="btn btn-register w-100 mt-2" data-bs-toggle="modal" data-bs-target="#regModal" style="display:none;">
          <i class="bi bi-pencil-square"></i> Start Registration
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Registration Modal -->
<div class="modal fade" id="regModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;">
        <h5 class="modal-title">
          <i class="bi bi-pencil-square"></i> Event Registration Form
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <!-- Error Alert -->
        <div id="errorAlert" class="alert alert-danger alert-dismissible fade show" role="alert" style="display:none;">
          <i class="bi bi-exclamation-circle"></i>
          <span id="errorMessage"></span>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

        <!-- Success Alert -->
        <div id="successAlert" class="success-message" style="display:none;">
          <h5 id="successName"></h5>
          <p class="mb-0">Your registration has been submitted successfully!</p>
          <p class="mb-0 small mt-2">Your QR code is displayed below. Please keep it safe.</p>
        </div>

        <!-- Registration Form -->
        <form method="POST" id="regForm" style="display:block;">
          <div class="mb-3">
            <label for="name" class="form-label fw-600">Full Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="name" id="name" placeholder="Enter your full name" required>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label fw-600">Email Address <span class="text-danger">*</span></label>
            <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" required>
          </div>

          <div class="mb-3">
            <label for="phone" class="form-label fw-600">Phone Number <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="phone" id="phone" placeholder="Enter your phone number" required>
          </div>

          <div class="mb-3">
            <label for="event" class="form-label fw-600">Select Event <span class="text-danger">*</span></label>
            <select class="form-select" name="event" id="event" required>
              <option value="">-- Choose an Event --</option>
              <option value="Foundation Day">Foundation Day</option>
              <option value="Intramurals">Intramurals</option>
              <option value="Graduation">Graduation</option>
              <option value="Alumni">Alumni Gathering</option>
            </select>
          </div>

          <button type="submit" name="register" class="btn btn-register w-100">
            <i class="bi bi-qr-code"></i> Generate QR Code
          </button>
        </form>

        <!-- QR Code Display Area -->
        <div id="qrcodeContainer" style="display:none; margin-top: 25px; text-align: center;">
          <div id="qrcode" style="background: white; padding: 20px; border-radius: 10px; border: 2px dashed #667eea; display: inline-block;"></div>
          <div id="qrInfo" class="mt-3">
            <p class="mb-1"><strong id="qrName"></strong></p>
            <p class="text-muted small" id="qrEvent"></p>
          </div>
          <button type="button" class="btn btn-secondary mt-3" data-bs-dismiss="modal">
            <i class="bi bi-download"></i> Close & View Dashboard
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Registration Script -->
<style>
.form-label.fw-600 {
  font-weight: 600;
}
</style>        <input type="text" class="form-control mb-2" name="phone" id="phone" placeholder="Phone" required>
<script>
// Welcome intro flow
const intro = [
  "Welcome to our event registration system!",
  "Get a unique QR code for secure entry.",
  "Register below to get started."
];

let step = 0;
const introText = document.getElementById("introText");
const nextBtn = document.getElementById("nextBtn");
const openReg = document.getElementById("openReg");

// Next button shows intro steps
nextBtn.onclick = () => {
  step++;
  if(step < intro.length) introText.textContent = intro[step];
  else { 
    nextBtn.style.display="none"; 
    openReg.style.display="block"; 
  }
};

// Form submission via AJAX
document.getElementById("regForm").addEventListener("submit", async function(e){
  e.preventDefault();

  const form = e.target;
  const name = document.getElementById("name").value.trim();
  const email = document.getElementById("email").value.trim();
  const phone = document.getElementById("phone").value.trim();
  const event = document.getElementById("event").value;

  // Client-side validation
  if (!name || !email || !phone || !event) {
    showError('Please fill all required fields.');
    return;
  }

  if (!email.includes('@')) {
    showError('Please enter a valid email.');
    return;
  }

  // Send to server
  const formData = new FormData(form);
  formData.append('ajax', '1');

  try {
    const res = await fetch(window.location.pathname, { method: 'POST', body: formData });
    const data = await res.json();
    
    if (!data || !data.success) {
      showError(data?.message || 'Registration failed. Try again.');
      return;
    }

    // Success: show QR code
    showSuccess(data);
    
  } catch (err) {
    console.error(err);
    showError('Network error. Please try again.');
  }
});

function showError(message) {
  const alert = document.getElementById('errorAlert');
  const msg = document.getElementById('errorMessage');
  msg.textContent = message;
  alert.style.display = 'block';
  
  // Auto-hide after 5 seconds
  setTimeout(() => {
    alert.style.display = 'none';
  }, 5000);
}

function showSuccess(data) {
  // Hide form
  document.getElementById('regForm').style.display = 'none';
  
  // Show success message
  const successAlert = document.getElementById('successAlert');
  document.getElementById('successName').textContent = escapeHtml(data.name) + ' - ' + escapeHtml(data.event);
  successAlert.style.display = 'block';
  
  // Generate QR code
  const qrDiv = document.getElementById("qrcode");
  qrDiv.innerHTML = "";
  new QRCode(qrDiv, {
    text: data.qr_code,
    width: 200,
    height: 200,
    colorDark: "#2c3e50",
    colorLight: "#ffffff"
  });
  
  // Update info
  document.getElementById('qrName').textContent = escapeHtml(data.name);
  document.getElementById('qrEvent').textContent = 'Event: ' + escapeHtml(data.event);
  
  // Show QR container
  document.getElementById('qrcodeContainer').style.display = 'block';
}

function escapeHtml(s) {
  return String(s).replace(/[&<>"']/g, function(c){
    return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
  });
}
</script>

</body>
</html>
