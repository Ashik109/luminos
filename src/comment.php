<?php
// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    $name = $data['name'];
    $email = $data['email'];
    $topic = $data['topic'];
    $message = $data['message'];

    // Email details
    $to = "info@gmail.com";
    $subject = "New Comment: $topic";
    $body = "Name: $name\nEmail: $email\nTopic: $topic\nMessage: $message";
    $headers = "From: $email";

    // Send email
    if (mail($to, $subject, $body, $headers)) {
        http_response_code(200);
        echo json_encode(["message" => "Email sent successfully"]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to send email"]);
    }
}
?>
