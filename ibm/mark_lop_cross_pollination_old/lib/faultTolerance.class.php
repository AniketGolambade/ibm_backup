<?php

/**
 * StepIn Solutions venture
 * 
 *
 * @package Stepone 
 */
class faultTolerance extends siCommon
{
        /**
         * Constructor
         * @param array $aCredentials
         */
        public function __construct($aCredentials)
        {
                parent::__construct($aCredentials['dbHost'], $aCredentials['dbUser'], $aCredentials['dbPassword'], $aCredentials['dbName']);
        }
        public function notifyDevelopersOnFailure($nFailJobId, $sLastStatus, $sJobType)
        {
                try {
                        // Recipient email addresses (add all developer emails)
                        $developerEmail = 'yash.doshi@stepinsolutions.in,anilkumar.meena@stepinsolutions.in,shailesh.patel@stepinsolutions.in';

                        // Email subject and body
                        $subject = 'Job Id ' . $nFailJobId . ' stucks at status ' . $sLastStatus . ' For openfi integration';
                        $message = 'Job Id ' . $nFailJobId . ' stucks for type "' . $sJobType . '", Please investigate and take action.';

                        // Send an email to each developer
                        mail($developerEmail, $subject, $message);
                } catch (Exception $e) {
                        $path = getConfig('rootDir');
                        file_put_contents($path . '/mail_error.txt', 'There is issue for sending email ' . $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }
        public function notifyDevelopersOnAddLists($nListId, $nListName)
        {
                try {
                        // Recipient email addresses (add all developer emails)
                        $developerEmail = 'jaldip@stepinsolutions.in,gomarkb@gmail.com,yash.doshi@stepinsolutions.in,anilkumar.meena@stepinsolutions.in,shailesh.patel@stepinsolutions.in';

                        // Email subject
                        $subject = 'Urgent: Configuration Required for New List Integration in Ongage SiteMana';

                        // Email body HTML template
                        $message = '<html><body>';
                        $message .= '<p>Dear Developers/Client,</p>';
                        $message .= '<p>A new list has been added to the Ongage SiteMana integration. Below are the details:</p>';
                        $message .= '<p>List ID: ' . $nListId . '</p>';
                        $message .= '<p>List Name: ' . $nListName . '</p>';
                        $message .= '<p>To make this new list live on SiteMana, please add the following configuration fields:</p>';
                        $message .= '<ul>';
                        $message .= '<li>ongage_active_segment_id</li>';
                        $message .= '<li>gmail_connection_id</li>';
                        $message .= '<li>other_connection_id</li>';
                        $message .= '<li>message_id</li>';
                        $message .= '<li>transactional_id</li>';
                        $message .= '<li>daily_limit_reached</li>';
                        $message .= '<li>daily_cap</li>';
                        $message .= '</ul>';
                        $message .= '<p>Thank you for your prompt attention to this matter.</p>';
                        $message .= '<p>Best regards,</p>';
                        $message .= '</body></html>';

                        // Additional headers for HTML email
                        $headers = "MIME-Version: 1.0" . "\r\n";
                        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                        $headers .= "From: noreply@sitemana.lopsolutions.com" . "\r\n";

                        // Send an email to each developer
                        mail($developerEmail, $subject, $message, $headers);
                } catch (Exception $e) {
                        $path = getConfig('rootDir');
                        file_put_contents($path . '/mail_error.txt', 'There is issue for sending email ' . $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }
        public function notifyDevelopersOnDeleteLists($nListId, $nListName)
        {
                try {
                        // Recipient email addresses (add all developer emails)
                        $developerEmail = 'jaldip@stepinsolutions.in,gomarkb@gmail.com,yash.doshi@stepinsolutions.in,anilkumar.meena@stepinsolutions.in,shailesh.patel@stepinsolutions.in';

                        // Email subject
                        $subject = 'Notification: List Deleted from Ongage SiteMana Integration';

                        // Email body HTML template
                        $message = '<html><body>';
                        $message .= '<p>Dear Developers/Client,</p>';
                        $message .= '<p>A list has been deleted from the Ongage SiteMana integration:</p>';
                        $message .= '<p>List ID: ' . $nListId . '</p>';
                        $message .= '<p>List Name: ' . $nListName . '</p>';
                        $message .= '<p>No further action is required.</p>';
                        $message .= '<p>Best regards,</p>';
                        $message .= '</body></html>';

                        // Additional headers for HTML email
                        $headers = "MIME-Version: 1.0" . "\r\n";
                        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                        $headers .= "From: noreply@sitemana.lopsolutions.com" . "\r\n";

                        // Send an email to each developer
                        mail($developerEmail, $subject, $message, $headers);
                } catch (Exception $e) {
                        $path = getConfig('rootDir');
                        file_put_contents($path . '/mail_error.txt', 'There is issue for sending email ' . $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }
        public function notifyLeadsCount()
        {
                try {
                        // Recipient email addresses (add all developer emails)
                        $developerEmail = 'anilkumar.meena@stepinsolutions.in,shailesh.patel@stepinsolutions.in,gomarkb@gmail.com,princekumar.abhangi@stepinsolutions.in';

                        // Email subject
                        $subject = 'Notification: Leads not received till today from Ongage SiteMana Integration';

                        // Email body HTML template
                        $message = '<html><body>';
                        $message .= '<p>Dear Developers/Client,</p>';
                        $message .= '<p>Notification: No leads have been received from the Ongage SiteMana Integration up to today.</p>';
                        $message .= '<p>No further action is required.</p>';
                        $message .= '<p>Best regards,</p>';
                        $message .= '</body></html>';

                        // Additional headers for HTML email
                        $headers = "MIME-Version: 1.0" . "\r\n";
                        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                        $headers .= "From: noreply@sitemana.lopsolutions.com" . "\r\n";

                        // Send an email to each developer
                        mail($developerEmail, $subject, $message, $headers);
                } catch (Exception $e) {
                        $path = getConfig('rootDir');
                        file_put_contents($path . '/mail_error.txt', 'There is issue for sending notification leads sent email ' . $e . date("Y-m-d H:i:s") . PHP_EOL, FILE_APPEND);
                }
        }

}
