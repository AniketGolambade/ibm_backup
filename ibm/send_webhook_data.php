<?php
// Webhook handler script

// Step 1: Capture the incoming webhook data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Log incoming data for debugging (optional)
file_put_contents('webhook_input.log', print_r($data, true));

// Step 2: Define the URL of the second webhook
$secondWebhookUrl = "https://www.americanpolling.org/webhook_contact_get.php";

$ch = curl_init($forwardUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data)); // Forward received JSON
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute the request
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

// Log the response for debugging
file_put_contents('forward_response.log', "HTTP Code: $httpCode\nResponse: $response\nError: $error\n");

// Output success or error message
if ($httpCode === 200) {
    echo "Data forwarded successfully!";
} else {
    echo "Failed to forward data. HTTP Code: $httpCode. Error: $error";
}