<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\data\Pagination;

class WhatsappController extends Controller
{
    public $current_user_id;

    public function init()
    {
        parent::init();
        $this->current_user_id = Yii::$app->session->get('user_array')['id'] ?? null;
    }

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                    'send' => ['post'],
                    'bulk-send' => ['post'],
                    'save-settings' => ['post'],
                    'test-connection' => ['post'],
                    'webhook' => ['post', 'get'],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        $actions = 'whatsapp/' . $action->id;
        if (Yii::$app->session->has('user_array') == NULL) {
            $this->redirect(['site/index']);
            return false;
        } else {
            $this->enableCsrfValidation = false;
            return parent::beforeAction($action);
        }
    }

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Main WhatsApp dashboard/index
     */
    public function actionIndex()
    {
        $settings = $this->getApiSettings();
        $whatsappEnabled = !empty($settings['whatsapp_enabled']);

        // Get statistics
        $stats = [
            'total_sent' => $this->getTotalSentMessages(),
            'total_success' => $this->getTotalSuccessMessages(),
            'total_failed' => $this->getTotalFailedMessages(),
            'sent_today' => $this->getSentTodayCount(),
        ];

        // Get recent messages
        $recentMessages = $this->getRecentMessages(10);

        return $this->render('index', [
            'settings' => $settings,
            'whatsappEnabled' => $whatsappEnabled,
            'stats' => $stats,
            'recentMessages' => $recentMessages,
        ]);
    }

    /**
     * WhatsApp API Settings page
     */
    public function actionSettings()
    {
        $settings = $this->getApiSettings();

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();

            $newSettings = [
                'whatsapp_enabled' => isset($data['whatsapp_enabled']) ? 1 : 0,
                'whatsapp_api_url' => $data['whatsapp_api_url'] ?? '',
                'whatsapp_api_key' => $data['whatsapp_api_key'] ?? '',
                'whatsapp_phone_id' => $data['whatsapp_phone_id'] ?? '',
                'whatsapp_webhook_url' => $data['whatsapp_webhook_url'] ?? '',
                'whatsapp_webhook_secret' => $data['whatsapp_webhook_secret'] ?? '',
            ];

            // Merge with existing settings
            $mergedSettings = array_merge($settings, $newSettings);

            try {
                $exists = Yii::$app->db->createCommand("SELECT id FROM api_settings WHERE id = 1")->queryScalar();

                if ($exists) {
                    Yii::$app->db->createCommand()->update('api_settings', [
                        'settings_data' => json_encode($mergedSettings),
                        'updated_at' => date('Y-m-d H:i:s')
                    ], ['id' => 1])->execute();
                } else {
                    Yii::$app->db->createCommand()->insert('api_settings', [
                        'id' => 1,
                        'settings_data' => json_encode($mergedSettings),
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    ])->execute();
                }

                Yii::$app->session->setFlash('success', 'WhatsApp settings saved successfully!');
                return $this->redirect(['whatsapp/settings']);
            } catch (\Exception $e) {
                Yii::$app->session->setFlash('error', 'Failed to save settings: ' . $e->getMessage());
            }
        }

        return $this->render('settings', [
            'settings' => $settings,
        ]);
    }

    /**
     * Send single WhatsApp message
     */
    public function actionSend()
    {
        if (Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            $data = Yii::$app->request->post();
            $phone = $data['phone'] ?? '';
            $message = $data['message'] ?? '';

            if (empty($phone) || empty($message)) {
                return ['success' => false, 'message' => 'Phone number and message are required'];
            }

            $settings = $this->getApiSettings();
            if (empty($settings['whatsapp_enabled'])) {
                return ['success' => false, 'message' => 'WhatsApp integration is not enabled'];
            }

            $result = $this->sendWhatsAppMessage($phone, $message, $settings);

            // Log the message
            if ($result['success']) {
                $this->logWhatsAppMessage($phone, $message, 'sent', $result['message_id'] ?? null);
            } else {
                $this->logWhatsAppMessage($phone, $message, 'failed', null, $result['message'] ?? 'Unknown error');
            }

            return $result;
        }

        // Get contacts for sending messages
        $contacts = $this->getContacts();

        return $this->render('send', [
            'contacts' => $contacts,
        ]);
    }

    /**
     * Bulk send WhatsApp messages
     */
    public function actionBulkSend()
    {
        if (Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            $data = Yii::$app->request->post();
            $recipients = $data['recipients'] ?? [];
            $message = $data['message'] ?? '';
            $recipientType = $data['recipient_type'] ?? 'contacts'; // contacts, students, parents, staff

            if (empty($message)) {
                return ['success' => false, 'message' => 'Message is required'];
            }

            $settings = $this->getApiSettings();
            if (empty($settings['whatsapp_enabled'])) {
                return ['success' => false, 'message' => 'WhatsApp integration is not enabled'];
            }

            // Get phone numbers based on recipient type
            $phoneNumbers = [];
            if ($recipientType === 'contacts' && !empty($recipients)) {
                $phoneNumbers = $this->getPhoneNumbersByIds($recipients);
            } else {
                $phoneNumbers = $this->getPhoneNumbersByType($recipientType);
            }

            if (empty($phoneNumbers)) {
                return ['success' => false, 'message' => 'No valid phone numbers found'];
            }

            $results = [
                'total' => count($phoneNumbers),
                'success' => 0,
                'failed' => 0,
                'details' => []
            ];

            foreach ($phoneNumbers as $phoneData) {
                $phone = $phoneData['phone'];
                $name = $phoneData['name'] ?? 'Unknown';

                $result = $this->sendWhatsAppMessage($phone, $message, $settings);

                if ($result['success']) {
                    $results['success']++;
                    $this->logWhatsAppMessage($phone, $message, 'sent', $result['message_id'] ?? null, null, $name);
                } else {
                    $results['failed']++;
                    $this->logWhatsAppMessage($phone, $message, 'failed', null, $result['message'] ?? 'Unknown error', $name);
                }

                $results['details'][] = [
                    'phone' => $phone,
                    'name' => $name,
                    'success' => $result['success'],
                    'message' => $result['message'] ?? ''
                ];

                // Small delay to avoid rate limiting
                usleep(500000); // 0.5 second delay
            }

            return [
                'success' => true,
                'results' => $results,
                'message' => "Sent {$results['success']} out of {$results['total']} messages successfully"
            ];
        }

        // Get available recipients
        $contacts = $this->getContacts();
        $students = $this->getStudents();
        $parents = $this->getParents();
        $staff = $this->getStaff();

        return $this->render('bulk-send', [
            'contacts' => $contacts,
            'students' => $students,
            'parents' => $parents,
            'staff' => $staff,
        ]);
    }

    /**
     * Message logs/history
     */
    public function actionLogs()
    {
        $query = Yii::$app->db->createCommand("
            SELECT * FROM whatsapp_messages 
            ORDER BY created_at DESC
        ");

        $countQuery = clone $query;
        $totalCount = (int)$countQuery->queryScalar("SELECT COUNT(*) FROM ({$query->rawSql}) as count_table");

        $pagination = new Pagination([
            'totalCount' => $totalCount,
            'defaultPageSize' => 20,
            'pageSizeParam' => false,
        ]);

        $messages = $query->offset($pagination->offset)
            ->limit($pagination->limit)
            ->queryAll();

        // Get statistics
        $stats = [
            'total' => $this->getTotalSentMessages(),
            'success' => $this->getTotalSuccessMessages(),
            'failed' => $this->getTotalFailedMessages(),
        ];

        return $this->render('logs', [
            'messages' => $messages,
            'pagination' => $pagination,
            'stats' => $stats,
        ]);
    }

    /**
     * Webhook endpoint for receiving WhatsApp messages
     */
    public function actionWebhook()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Handle GET request (webhook verification)
        if (Yii::$app->request->isGet) {
            $mode = Yii::$app->request->get('hub_mode');
            $token = Yii::$app->request->get('hub_verify_token');
            $challenge = Yii::$app->request->get('hub_challenge');

            $settings = $this->getApiSettings();
            $webhookSecret = $settings['whatsapp_webhook_secret'] ?? '';

            if ($mode === 'subscribe' && $token === $webhookSecret) {
                return $challenge;
            }

            return ['error' => 'Verification failed'];
        }

        // Handle POST request (incoming messages)
        if (Yii::$app->request->isPost) {
            $data = json_decode(Yii::$app->request->rawBody, true);

            // Log webhook data
            Yii::info('WhatsApp Webhook received: ' . json_encode($data), 'whatsapp');

            // Process webhook data based on your WhatsApp provider's format
            // This is a generic implementation - adjust based on your provider

            try {
                if (isset($data['entry'])) {
                    foreach ($data['entry'] as $entry) {
                        if (isset($entry['changes'])) {
                            foreach ($entry['changes'] as $change) {
                                if (isset($change['value']['messages'])) {
                                    foreach ($change['value']['messages'] as $message) {
                                        $this->processIncomingMessage($message);
                                    }
                                }
                            }
                        }
                    }
                }

                return ['success' => true];
            } catch (\Exception $e) {
                Yii::error('Webhook processing error: ' . $e->getMessage(), 'whatsapp');
                return ['success' => false, 'error' => $e->getMessage()];
            }
        }

        return ['error' => 'Invalid request'];
    }

    /**
     * Test WhatsApp API connection
     */
    public function actionTestConnection()
    {
        if (Yii::$app->request->isPost) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            $settings = $this->getApiSettings();
            if (empty($settings['whatsapp_enabled'])) {
                return ['success' => false, 'message' => 'WhatsApp integration is not enabled'];
            }

            // Test with a simple API call (adjust based on your provider)
            try {
                $url = ($settings['whatsapp_api_url'] ?? '') . '/api/test';
                $apiKey = $settings['whatsapp_api_key'] ?? '';

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_TIMEOUT, 10);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Authorization: Bearer ' . $apiKey,
                    'Content-Type: application/json'
                ]);

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $curlError = curl_error($ch);
                curl_close($ch);

                if ($curlError) {
                    return ['success' => false, 'message' => 'Connection error: ' . $curlError];
                }

                if ($httpCode === 200 || $httpCode === 201) {
                    return ['success' => true, 'message' => 'Connection successful'];
                } else {
                    return ['success' => false, 'message' => 'API returned error code: ' . $httpCode];
                }
            } catch (\Exception $e) {
                return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
            }
        }
    }


    /**
     * Get API settings - Static configuration
     */
    private function getApiSettings()
    {
        // Static configuration - can be moved to config file or environment variables
        return [
            'whatsapp_enabled' => 1, // Set to 1 to enable, 0 to disable
            'whatsapp_api_url' => 'https://api.net.pk/dashboard/', // Your WhatsApp API base URL
            'whatsapp_api_key' => '', // Your API key - keep secure
            'whatsapp_phone_id' => '', // Your WhatsApp phone/account ID
            'whatsapp_webhook_url' => '', // Webhook URL for receiving messages
            'whatsapp_webhook_secret' => '', // Webhook secret for verification
        ];
    }

    /**
     * Send WhatsApp message via API
     */
    private function sendWhatsAppMessage($phone, $message, $apiSettings)
    {
        try {
            $url = ($apiSettings['whatsapp_api_url'] ?? '') . '/api/send/whatsapp';
            $apiKey = $apiSettings['whatsapp_api_key'] ?? '';
            $whatsappAccount = $apiSettings['whatsapp_phone_id'] ?? '';

            if (empty($apiKey)) {
                return ['success' => false, 'message' => 'WhatsApp API key not configured'];
            }

            if (empty($whatsappAccount)) {
                return ['success' => false, 'message' => 'WhatsApp account ID not configured'];
            }

            // Clean and format phone number
            $phone = preg_replace('/[^0-9]/', '', $phone); // Remove all non-numeric characters

            // Remove leading zero if present
            if (substr($phone, 0, 1) === '0') {
                $phone = substr($phone, 1);
            }

            // Add country code if not present (assuming Pakistan +92)
            if (strlen($phone) === 10) {
                $phone = '+92' . $phone; // Add Pakistan country code
            }

            // Clean and format account number (same logic)
            $whatsappAccount = preg_replace('/[^0-9]/', '', $whatsappAccount);
            if (substr($whatsappAccount, 0, 1) === '0') {
                $whatsappAccount = substr($whatsappAccount, 1);
            }
            if (strlen($whatsappAccount) === 10) {
                $whatsappAccount = '92' . $whatsappAccount;
            }

            // Define the API endpoint and payload
            $data = [
                "secret" => $apiKey,
                "account" => $whatsappAccount,
                "recipient" => $phone,
                "type" => "text",
                "message" => $message
            ];

            // Initialize cURL session
            $ch = curl_init();

            // Set cURL options
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/x-www-form-urlencoded'
            ]);

            // Execute the request
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);

            // Close cURL session
            curl_close($ch);

            // Handle cURL errors
            if ($curlError) {
                return ['success' => false, 'message' => 'cURL Error: ' . $curlError];
            }

            // Handle the response
            if ($httpCode === 200) {
                $responseData = json_decode($response, true);

                // Check if API returned success in response
                if (isset($responseData['status']) && $responseData['status'] === 'success') {
                    return [
                        'success' => true,
                        'response' => $responseData,
                        'message_id' => $responseData['message_id'] ?? null
                    ];
                } elseif (isset($responseData['error'])) {
                    return ['success' => false, 'message' => 'API Error: ' . $responseData['error']];
                } else {
                    return [
                        'success' => true,
                        'response' => $responseData,
                        'message_id' => $responseData['message_id'] ?? null
                    ];
                }
            } else {
                // Log error for debugging
                Yii::error('WhatsApp API Error - Code: ' . $httpCode . ', Response: ' . $response);
                return ['success' => false, 'message' => 'API returned error code ' . $httpCode];
            }
        } catch (\Exception $e) {
            Yii::error('WhatsApp Send Exception: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Log WhatsApp message to database
     */
    private function logWhatsAppMessage($phone, $message, $status, $messageId = null, $error = null, $recipientName = null)
    {
        try {
            // Create table if it doesn't exist
            $this->createWhatsAppMessagesTableIfNotExists();

            Yii::$app->db->createCommand()->insert('whatsapp_messages', [
                'phone' => $phone,
                'recipient_name' => $recipientName,
                'message' => $message,
                'status' => $status,
                'message_id' => $messageId,
                'error' => $error,
                'created_by' => $this->current_user_id,
                'created_at' => date('Y-m-d H:i:s'),
            ])->execute();
        } catch (\Exception $e) {
            Yii::error('Failed to log WhatsApp message: ' . $e->getMessage());
        }
    }

    /**
     * Create whatsapp_messages table if it doesn't exist
     */
    private function createWhatsAppMessagesTableIfNotExists()
    {
        try {
            $tableExists = Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM information_schema.tables 
                WHERE table_schema = DATABASE() 
                AND table_name = 'whatsapp_messages'
            ")->queryScalar();

            if (!$tableExists) {
                Yii::$app->db->createCommand("
                    CREATE TABLE IF NOT EXISTS `whatsapp_messages` (
                        `id` INT(11) NOT NULL AUTO_INCREMENT,
                        `phone` VARCHAR(20) NOT NULL,
                        `recipient_name` VARCHAR(255) NULL,
                        `message` TEXT NOT NULL,
                        `status` ENUM('sent', 'failed', 'pending') DEFAULT 'pending',
                        `message_id` VARCHAR(255) NULL,
                        `error` TEXT NULL,
                        `created_by` INT(11) NULL,
                        `created_at` DATETIME NOT NULL,
                        PRIMARY KEY (`id`),
                        KEY `idx_phone` (`phone`),
                        KEY `idx_status` (`status`),
                        KEY `idx_created_at` (`created_at`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
                ")->execute();
            }
        } catch (\Exception $e) {
            Yii::error('Failed to create whatsapp_messages table: ' . $e->getMessage());
        }
    }

    /**
     * Process incoming WhatsApp message from webhook
     */
    private function processIncomingMessage($message)
    {
        try {
            $phone = $message['from'] ?? '';
            $text = $message['text']['body'] ?? '';
            $messageId = $message['id'] ?? '';
            $timestamp = $message['timestamp'] ?? time();

            // Log incoming message
            Yii::info('Incoming WhatsApp message from ' . $phone . ': ' . $text, 'whatsapp');

            // You can add custom processing here:
            // - Auto-reply logic
            // - Save to chat_messages table
            // - Trigger notifications
            // etc.

            return true;
        } catch (\Exception $e) {
            Yii::error('Failed to process incoming message: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get contacts list
     */
    private function getContacts()
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT id, 
                       CONCAT(first_name, ' ', last_name) as name,
                       phone,
                       email
                FROM system_users
                WHERE status = 'Active'
                AND phone IS NOT NULL
                AND phone != ''
                ORDER BY first_name, last_name
            ")->queryAll();
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get students list
     */
    private function getStudents()
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT student_id as id,
                       CONCAT(first_name, ' ', last_name) as name,
                       mobile_number as phone,
                       email
                FROM students
                WHERE status = 'Active'
                AND mobile_number IS NOT NULL
                AND mobile_number != ''
                ORDER BY first_name, last_name
            ")->queryAll();
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get parents list (from students table)
     */
    private function getParents()
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT DISTINCT parent_mobile_number as phone,
                       CONCAT('Parent of ', first_name, ' ', last_name) as name,
                       parent_email as email,
                       student_id as id
                FROM students
                WHERE status = 'Active'
                AND parent_mobile_number IS NOT NULL
                AND parent_mobile_number != ''
                ORDER BY first_name, last_name
            ")->queryAll();
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get staff list
     */
    private function getStaff()
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT id,
                       CONCAT(first_name, ' ', last_name) as name,
                       phone,
                       email
                FROM system_users
                WHERE status = 'Active'
                AND role_id IN (SELECT id FROM roles WHERE role_type = 'Staff')
                AND phone IS NOT NULL
                AND phone != ''
                ORDER BY first_name, last_name
            ")->queryAll();
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get phone numbers by IDs
     */
    private function getPhoneNumbersByIds($ids)
    {
        if (empty($ids)) {
            return [];
        }

        try {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $results = Yii::$app->db->createCommand("
                SELECT id, 
                       CONCAT(first_name, ' ', last_name) as name,
                       phone
                FROM system_users
                WHERE id IN ($placeholders)
                AND phone IS NOT NULL
                AND phone != ''
            ")->bindValues($ids)->queryAll();

            $phoneNumbers = [];
            foreach ($results as $row) {
                $phone = preg_replace('/[^0-9]/', '', $row['phone']);
                if (!empty($phone)) {
                    $phoneNumbers[] = [
                        'phone' => $phone,
                        'name' => $row['name'] ?? 'Unknown'
                    ];
                }
            }

            return $phoneNumbers;
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get phone numbers by type
     */
    private function getPhoneNumbersByType($type)
    {
        $phoneNumbers = [];

        switch ($type) {
            case 'students':
                $data = $this->getStudents();
                break;
            case 'parents':
                $data = $this->getParents();
                break;
            case 'staff':
                $data = $this->getStaff();
                break;
            case 'contacts':
            default:
                $data = $this->getContacts();
                break;
        }

        foreach ($data as $row) {
            $phone = $row['phone'] ?? '';
            $phone = preg_replace('/[^0-9]/', '', $phone);
            if (!empty($phone)) {
                $phoneNumbers[] = [
                    'phone' => $phone,
                    'name' => $row['name'] ?? 'Unknown'
                ];
            }
        }

        return $phoneNumbers;
    }

    /**
     * Get total sent messages count
     */
    private function getTotalSentMessages()
    {
        try {
            return (int)Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM whatsapp_messages
            ")->queryScalar();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get total success messages count
     */
    private function getTotalSuccessMessages()
    {
        try {
            return (int)Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM whatsapp_messages
                WHERE status = 'sent'
            ")->queryScalar();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get total failed messages count
     */
    private function getTotalFailedMessages()
    {
        try {
            return (int)Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM whatsapp_messages
                WHERE status = 'failed'
            ")->queryScalar();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get sent today count
     */
    private function getSentTodayCount()
    {
        try {
            return (int)Yii::$app->db->createCommand("
                SELECT COUNT(*) FROM whatsapp_messages
                WHERE DATE(created_at) = CURDATE()
            ")->queryScalar();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get recent messages
     */
    private function getRecentMessages($limit = 10)
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT * FROM whatsapp_messages
                ORDER BY created_at DESC
                LIMIT :limit
            ")->bindValue(':limit', $limit)->queryAll();
        } catch (\Exception $e) {
            return [];
        }
    }
}