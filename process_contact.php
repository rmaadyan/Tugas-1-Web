<?php
// Set header untuk JSON response
header('Content-Type: application/json');

// Hanya terima POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Invalid request method'
    ]);
    exit;
}

// Ambil dan sanitize input data
$name = htmlspecialchars(trim($_POST['name'] ?? ''));
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
$subject = htmlspecialchars(trim($_POST['subject'] ?? ''));
$message = htmlspecialchars(trim($_POST['message'] ?? ''));

// Validasi email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Invalid email address'
    ]);
    exit;
}

// Cek required fields
if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Please fill all required fields'
    ]);
    exit;
}

// ===== OPSI 1: KIRIM EMAIL =====
// Uncomment jika ingin mengirim email

/*
$to = "info@aromacafe.com";
$email_subject = "Contact Form: " . $subject;
$email_body = "You have received a new message from your website contact form.\n\n";
$email_body .= "Name: $name\n";
$email_body .= "Email: $email\n";
$email_body .= "Phone: $phone\n";
$email_body .= "Subject: $subject\n\n";
$email_body .= "Message:\n$message\n";

$headers = "From: $email\r\n";
$headers .= "Reply-To: $email\r\n";

if (!mail($to, $email_subject, $email_body, $headers)) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Failed to send email'
    ]);
    exit;
}
*/

// ===== OPSI 2: SIMPAN KE DATABASE =====
// Uncomment jika ingin menyimpan ke database

/*
// Konfigurasi database
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "aroma_cafe";

// Koneksi ke database
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if ($conn->connect_error) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Database connection failed'
    ]);
    exit;
}

// Prepared statement untuk keamanan
$stmt = $conn->prepare(
    "INSERT INTO contacts (name, email, phone, subject, message, created_at) 
     VALUES (?, ?, ?, ?, ?, NOW())"
);
$stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);

// Execute query
if (!$stmt->execute()) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Failed to save message'
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

$stmt->close();
$conn->close();
*/

// ===== OPSI 3: SIMPAN KE FILE TXT (Untuk testing) =====
// Ini berguna untuk testing tanpa email atau database

$log_file = 'contact_messages.txt';
$log_entry = "\n\n=== New Message ===\n";
$log_entry .= "Date: " . date('Y-m-d H:i:s') . "\n";
$log_entry .= "Name: $name\n";
$log_entry .= "Email: $email\n";
$log_entry .= "Phone: $phone\n";
$log_entry .= "Subject: $subject\n";
$log_entry .= "Message: $message\n";
$log_entry .= "==================\n";

file_put_contents($log_file, $log_entry, FILE_APPEND);

// Response sukses
echo json_encode([
    'status' => 'success', 
    'message' => 'Message sent successfully'
]);
?>