<?php
function logMessage($message, $filename)
{
    $logDir = __DIR__ . '/logs';
    $logFile = $logDir . '/' . $filename . '.log';
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[$timestamp] $message\n";
    file_put_contents($logFile, $logEntry, FILE_APPEND);
}

function handleWebhook()
{
    try {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        logMessage("Webhook received: $input", "leads");

        if (json_last_error() !== JSON_ERROR_NONE) {
            logMessage("Invalid JSON data received: " . json_last_error_msg(), "error");
            echo 'Invalid JSON data';
            return;
        }

        if (isset($data['mautic.lead_post_save_new'])) {
            $contact = $data['mautic.lead_post_save_new'][0]['contact'] ?? null;
            $email = $contact['fields']['core']['email']['value'] ?? '';
            $firstname = $contact['fields']['core']['firstname']['value'] ?? '';
            $lastname = $contact['fields']['core']['lastname']['value'] ?? '';

            if (isset($email) && !empty($email)) {

                $sInboxGenieUrl = 'https://api.inboxgenie.com/api';
                $sAuthorization = 'Basic c2lkZXZwcmF0aWs6VUJ5JGg0eXB5XjJzWFFCeUBOcmQ=';
                $sUserID = 1350;
                $sAccountID = 3148;
                $curl = curl_init();

                curl_setopt_array($curl, array(
                    CURLOPT_URL => $sInboxGenieUrl . '/subscriber/email/' . $email . '/',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_RETURNTRANSFER => 1,
                    CURLOPT_SSL_VERIFYHOST => 0,
                    CURLOPT_SSL_VERIFYPEER => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'GET',
                    CURLOPT_HTTPHEADER => array(
                        'x-context: ' . $sAccountID,
                        'Authorization: ' . $sAuthorization
                    ),
                ));
                $contactResponse = curl_exec($curl);
                curl_close($curl);
                $aGetContactDeatils = json_decode($contactResponse, true);

                if (!empty($aGetContactDeatils['Subscribers'])) {
                    if ($aGetContactDeatils['Subscribers'][0]['SubscriberStatusID'] != 1) {
                        $curl = curl_init();
                        curl_setopt_array($curl, array(
                            CURLOPT_URL => $sInboxGenieUrl . '/subscriber/subscriberID/' . $aGetContactDeatils['Subscribers'][0]['SubscriberID'] . '/statusID/1',
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => '',
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 0,
                            CURLOPT_FOLLOWLOCATION => true,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => 'PUT',
                            CURLOPT_HTTPHEADER => array(
                                'x-context: ' . $sAccountID,
                                'Authorization: ' . $sAuthorization,
                                'Content-Length: ' . strlen($data)
                            ),
                        ));

                        $response = curl_exec($curl);
                        curl_close($curl);
                    }
                    
                    $curl = curl_init();
                    curl_setopt_array($curl, array(
                        CURLOPT_URL => $sInboxGenieUrl . '/subscriberbulkimport2',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => '{
                                "AccountID": '.$sAccountID.',
                                "UserID": "' . $sUserID .'",
                                "Action": "UPDATE",
                                "TruncateColumns": false,
                                "NotificationRecipients": [
                                    ""
                                ],
                                "UpdateTriggers": [],
                                "ExistingEmailLists": [
                                    {
                                        "ListID": "",
                                        "SubscriberStatusID": 1
                                    }
                                ],
                                "ScheduledImportDate": "",
                                "Subscribers": [
                                    {
                                        "Fields": {
                                            "EmailAddress": "' . $email . '",
                                            "FirstName": "' . $firstname . '",
                                            "LastName": "' . $lastname . '"
                                        }
                                    }
                                ]
                            }',
                        CURLOPT_HTTPHEADER => array(
                            'x-context: ' . $sAccountID,
                            'Authorization: ' . $sAuthorization,
                            'Content-Type: application/json'
                        ),
                    ));

                    $resUpdatecontact = curl_exec($curl);
                    curl_close($curl);
                    logMessage("subscriber update E: '" . $email . "','F: " . $firstname . "',' L: " . $lastname . "': " . $resUpdatecontact, "update");
                    echo "Contact successfully updated";
                
                } else {
                    $curl = curl_init();
                    curl_setopt_array($curl, array(
                        CURLOPT_URL => $sInboxGenieUrl . '/subscriberbulkimport2',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => '{
                        "UserID": "' . $sUserID . '",
                        "Action": "APPEND",
                        "TruncateColumns": false,
                        "NotificationRecipients": [
                            ""
                        ],
                        "UpdateTriggers": [],
                        "ExistingEmailLists": [
                            {
                                "ListID": "",
                                "SubscriberStatusID": 1
                            }
                        ],
                        "ScheduledImportDate": "",
                        "Subscribers": [
                            {
                                "Fields": {
                                    "EmailAddress": "' . $email . '",
                                    "FirstName": "' . $firstname . '",
                                    "LastName": "' . $lastname . '"
                                }
                            }
                        ]
                    }',
                        CURLOPT_HTTPHEADER => array(
                            'x-context: ' . $sAccountID,
                            'Authorization: ' . $sAuthorization,
                            'Content-Type: application/json'
                        ),
                    ));

                    $resCreatecontact = curl_exec($curl);
                    curl_close($curl);
                    logMessage("subscriber create E: '" . $email . "','F: " . $firstname . "',' L: " . $lastname . "': " . $resCreatecontact, "create");
                    echo "Contact successfully created";
                }
            } else {
                // If parameters are missing, display an error message
                echo "Please provide 'email' parameters in the URL.";
                logMessage("Email not set: '" . $email . "','F: " . $firstname . "',' L: " . $lastname . "': " . $input, "mautic_error");
            }
        } else {
            logMessage("Event received but not a contact create event. Event: " . ($data['event'] ?? 'Unknown Event'), "error");
            echo "Event received but not a contact create event";
        }
    } catch (Exception $e) {
        logMessage("Exception caught: " . $e->getMessage(), "error");
    }
}
handleWebhook();