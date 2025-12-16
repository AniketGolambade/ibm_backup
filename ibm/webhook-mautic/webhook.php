<?php
// File: mautic_webhook_handler.php

function logMessage($message) {
    $logFile = __DIR__ . 'a/webhook.log';
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[$timestamp] $message\n";

    file_put_contents($logFile, $logEntry, FILE_APPEND);
}

function handleWebhook() {
    try {
        // Get the raw POST data
        $input = file_get_contents('php://input');
        logMessage("Webhook received: $input");

        // Decode the JSON data
        $data = json_decode($input, true);

        // Check if JSON decoding was successful
        if (json_last_error() !== JSON_ERROR_NONE) {
            logMessage("Invalid JSON data received: " . json_last_error_msg());
            http_response_code(400);
            echo 'Invalid JSON data';
            return;
        }

        // Log the event type and payload
        if (isset($data['event'])) {
            logMessage("Event received: " . $data['event'] . " with payload: " . json_encode($data['payload']));
        } else {
            logMessage("No event type found in payload: " . json_encode($data));
        }

        // Perform additional handling based on the event type if needed
        switch ($data['event']) {
            case 'mautic.lead_points_change':
                // Handle contact points changed event
                $contactId = $data['payload']['contact']['id'];
                $email = $data['payload']['contact']['email'];
                $points = $data['payload']['contact']['points'];
                $pointsChanged = $data['payload']['contact']['pointsChanged'];
                logMessage("Handling contact points changed event. Contact ID: $contactId, Email: $email, Points: $points, Points Changed: $pointsChanged");
                break;
            case 'mautic.email_on_send':
                // Handle email send event
                $emailId = $data['payload']['email']['id'];
                $contactId = $data['payload']['contact']['id'];
                $email = $data['payload']['contact']['email'];
                logMessage("Handling email send event. Email ID: $emailId, Contact ID: $contactId, Email: $email");
                break;
            case 'mautic.email_on_open':
                // Handle email open event
                $emailId = $data['payload']['email']['id'];
                $contactId = $data['payload']['contact']['id'];
                $email = $data['payload']['contact']['email'];
                logMessage("Handling email open event. Email ID: $emailId, Contact ID: $contactId, Email: $email");
                break;
            case 'mautic.page_on_hit':
                // Handle page hit event
                $pageId = $data['payload']['page']['id'];
                $pageTitle = $data['payload']['page']['title'];
                $contactId = $data['payload']['contact']['id'];
                $email = $data['payload']['contact']['email'];
                logMessage("Handling page hit event. Page ID: $pageId, Page Title: $pageTitle, Contact ID: $contactId, Email: $email");
                break;
            default:
                logMessage("Unhandled event type: " . $data['event']);
        }

        // Respond to Mautic to acknowledge receipt
        http_response_code(200);
        echo 'Webhook handled';
    } catch (Exception $e) {
        logMessage("Exception caught: " . $e->getMessage());
        http_response_code(500);
        echo 'Internal Server Error';
    }
}

// Call the handler function
handleWebhook();
?>
