<?php
header('Content-Type: application/json');
require_once 'config.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $service = filter_input(INPUT_POST, 'service', FILTER_SANITIZE_SPECIAL_CHARS);
    $date = filter_input(INPUT_POST, 'date', FILTER_SANITIZE_SPECIAL_CHARS);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS);

    if (!$name || !$phone || !$email || !$service || !$date) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Please fill all required fields correctly."]);
        exit;
    }

    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("INSERT INTO appointments (patient_name, phone, email, service, appointment_date, message) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $phone, $email, $service, $date, $message]);

        // Send Email Notification (stub)
        $to = CLINIC_OWNER_EMAIL;
        $subject = "New Appointment Request: $name";
        $body = "New appointment details:\n\n" .
                "Patient: $name\n" .
                "Phone: $phone\n" .
                "Email: $email\n" .
                "Service: $service\n" .
                "Date: $date\n" .
                "Message: $message";
        
        // mail($to, $subject, $body); // Uncomment on live server with setup mail

        echo json_encode(["status" => "success", "message" => "Appointment booked successfully!"]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Error saving appointment: " . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
}
