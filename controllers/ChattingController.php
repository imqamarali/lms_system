<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

class ChattingController extends Controller
{
    public $school_id;
    public $current_user_id;

    public function init()
    {
        parent::init();
        $this->school_id = Yii::$app->Component->School_id();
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
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        $actions = 'chatting/' . $action->id;
        if (Yii::$app->session->has('user_array') == NULL) {
            $this->redirect(['site/index']);
            return false;
        } else if (Yii::$app->Permissions->checkMethod($actions)) {
            $this->enableCsrfValidation = true;
            return parent::beforeAction($action);
        } else {
            Yii::$app->session->setFlash('toast', 'Unauthorized access... Please contact support team.');
            $this->redirect(['site/index']);
            return false;
        }
    }

    // Main chat interface
    public function actionIndex()
    {
        // Update user status to online
        $this->updateUserStatus(true);

        // Get filter parameters
        $role_id = Yii::$app->request->get('role_id', '');
        $class_id = Yii::$app->request->get('class_id', '');
        $section_id = Yii::$app->request->get('section_id', '');

        // Get all users in the school (potential contacts) with last message
        $users = $this->getFilteredUsers($role_id, $class_id, $section_id);

        // Get roles, classes, and sections for filters
        $roles = Yii::$app->db->createCommand("
            SELECT DISTINCT r.id, r.name 
            FROM roles r
            INNER JOIN system_users su ON su.role_id = r.id
            WHERE su.school_id = :school_id 
            AND su.status = 'Active'
            ORDER BY r.name ASC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        $classes = Yii::$app->db->createCommand("
            SELECT DISTINCT c.id, c.class_name 
            FROM classes c
            INNER JOIN students s ON s.class_id = c.id
            INNER JOIN system_users su ON su.referance = s.student_id
            WHERE c.school_id = :school_id 
            AND su.school_id = :school_id
            AND su.status = 'Active'
            ORDER BY c.class_name ASC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        $sections = [];
        if ($class_id) {
            $sections = Yii::$app->db->createCommand("
                SELECT DISTINCT sec.id, sec.section_name 
                FROM sections sec
                INNER JOIN students s ON s.section_id = sec.id
                INNER JOIN system_users su ON su.referance = s.student_id
                WHERE sec.school_id = :school_id 
                AND su.school_id = :school_id
                AND s.class_id = :class_id
                AND su.status = 'Active'
                ORDER BY sec.section_name ASC
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':class_id' => $class_id
            ])->queryAll();
        }

        return $this->render('index', [
            'users' => $users,
            'current_user_id' => $this->current_user_id,
            'roles' => $roles,
            'classes' => $classes,
            'sections' => $sections,
            'selected_role' => $role_id,
            'selected_class' => $class_id,
            'selected_section' => $section_id
        ]);
    }

    // Get filtered users
    private function getFilteredUsers($role_id = '', $class_id = '', $section_id = '')
    {
        $whereConditions = [
            'su.school_id = :school_id',
            'su.id != :current_user',
            "su.status = 'Active'"
        ];
        $params = [
            ':school_id' => $this->school_id,
            ':current_user' => $this->current_user_id
        ];

        // Add role filter
        if (!empty($role_id)) {
            $whereConditions[] = 'su.role_id = :role_id';
            $params[':role_id'] = $role_id;
        }

        // Add class/section filter (for students)
        if (!empty($class_id) || !empty($section_id)) {
            $whereConditions[] = 'su.referance IS NOT NULL';
            if (!empty($class_id)) {
                $whereConditions[] = 's.class_id = :class_id';
                $params[':class_id'] = $class_id;
            }
            if (!empty($section_id)) {
                $whereConditions[] = 's.section_id = :section_id';
                $params[':section_id'] = $section_id;
            }
        }

        $whereClause = implode(' AND ', $whereConditions);

        // Build query with optional student join
        $joinClause = '';
        if (!empty($class_id) || !empty($section_id)) {
            $joinClause = 'LEFT JOIN students s ON su.referance = s.student_id';
        }

        $query = "
            SELECT su.id, 
                   CONCAT(su.first_name, ' ', su.last_name) as name,
                   su.profile_picture, 
                   su.role_id,
                   r.name as role_name,
                   cus.is_online, 
                   cus.last_seen,
                   (SELECT COUNT(*) FROM chat_messages 
                    WHERE receiver_id = :current_user 
                    AND sender_id = su.id 
                    AND is_read = 0 
                    AND is_deleted_by_receiver = 0) as unread_count,
                   (SELECT cm.message 
                    FROM chat_messages cm 
                    WHERE (cm.sender_id = :current_user AND cm.receiver_id = su.id)
                       OR (cm.sender_id = su.id AND cm.receiver_id = :current_user)
                    ORDER BY cm.created_at DESC 
                    LIMIT 1) as last_message,
                   (SELECT cm.created_at 
                    FROM chat_messages cm 
                    WHERE (cm.sender_id = :current_user AND cm.receiver_id = su.id)
                       OR (cm.sender_id = su.id AND cm.receiver_id = :current_user)
                    ORDER BY cm.created_at DESC 
                    LIMIT 1) as last_message_time,
                   (SELECT cm.sender_id 
                    FROM chat_messages cm 
                    WHERE (cm.sender_id = :current_user AND cm.receiver_id = su.id)
                       OR (cm.sender_id = su.id AND cm.receiver_id = :current_user)
                    ORDER BY cm.created_at DESC 
                    LIMIT 1) as last_sender_id
            FROM system_users su
            LEFT JOIN chat_user_status cus ON su.id = cus.user_id
            LEFT JOIN roles r ON (su.role_id = r.id)
            {$joinClause}
            WHERE {$whereClause}
            ORDER BY last_message_time DESC, cus.is_online DESC, cus.last_seen DESC
        ";

        return Yii::$app->db->createCommand($query)->bindValues($params)->queryAll();
    }

    // AJAX endpoint to get filtered users
    public function actionGetFilteredUsers()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $role_id = $data['role_id'] ?? '';
            $class_id = $data['class_id'] ?? '';
            $section_id = $data['section_id'] ?? '';

            $users = $this->getFilteredUsers($role_id, $class_id, $section_id);

            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'users' => $users
            ];
        }
    }

    // AJAX endpoint to get classes for students
    public function actionGetClasses()
    {
        if (Yii::$app->request->isPost) {
            $classes = Yii::$app->db->createCommand("
                SELECT DISTINCT c.id, c.class_name 
                FROM classes c
                INNER JOIN students s ON s.class_id = c.id
                INNER JOIN system_users su ON su.referance = s.student_id
                WHERE c.school_id = :school_id 
                AND su.school_id = :school_id
                AND su.status = 'Active'
                ORDER BY c.class_name ASC
            ")->bindValue(':school_id', $this->school_id)->queryAll();

            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'classes' => $classes
            ];
        }
    }

    // AJAX endpoint to get sections based on class
    public function actionGetSections()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $class_id = $data['class_id'] ?? '';

            $sections = [];
            if (!empty($class_id)) {
                $sections = Yii::$app->db->createCommand("
                    SELECT DISTINCT sec.id, sec.section_name 
                    FROM sections sec
                    INNER JOIN students s ON s.section_id = sec.id
                    INNER JOIN system_users su ON su.referance = s.student_id
                    WHERE sec.school_id = :school_id 
                    AND su.school_id = :school_id
                    AND s.class_id = :class_id
                    AND su.status = 'Active'
                    ORDER BY sec.section_name ASC
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':class_id' => $class_id
                ])->queryAll();
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'sections' => $sections
            ];
        }
    }

    // Get conversation messages
    public function actionGetMessages()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $other_user_id = $data['user_id'];
            $last_message_id = $data['last_message_id'] ?? 0;

            // Get or create conversation
            $conversation = $this->getOrCreateConversation($this->current_user_id, $other_user_id);

            // Get messages
            $messages = Yii::$app->db->createCommand("
                SELECT m.*,
                    CONCAT(su.first_name, ' ', su.last_name) as sender_name,
                    su.profile_picture as sender_photo
                FROM chat_messages m
                LEFT JOIN system_users su ON m.sender_id = su.id
                WHERE m.conversation_id = :conversation_id
                AND m.id > :last_message_id
                AND ((m.sender_id = :current_user AND m.is_deleted_by_sender = 0)
                    OR (m.receiver_id = :current_user AND m.is_deleted_by_receiver = 0))
                ORDER BY m.created_at ASC
            ")->bindValues([
                ':conversation_id' => $conversation['id'],
                ':last_message_id' => $last_message_id,
                ':current_user' => $this->current_user_id
            ])->queryAll();

            // Mark messages as read
            if (!empty($messages)) {
                Yii::$app->db->createCommand()->update('chat_messages', [
                    'is_read' => 1,
                    'read_at' => date('Y-m-d H:i:s')
                ], [
                    'conversation_id' => $conversation['id'],
                    'receiver_id' => $this->current_user_id,
                    'is_read' => 0
                ])->execute();
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'success' => true,
                'messages' => $messages,
                'conversation_id' => $conversation['id']
            ];
        }
    }

    // Send message
    public function actionSendMessage()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $receiver_id = $data['receiver_id'];
            $message = trim($data['message']);

            if (empty($message)) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Message cannot be empty'];
            }

            $transaction = Yii::$app->db->beginTransaction();

            try {
                // Get or create conversation
                $conversation = $this->getOrCreateConversation($this->current_user_id, $receiver_id);

                // Check if WhatsApp API is enabled and send message
                $whatsappSent = false;
                $whatsappStatus = null;
                $whatsappEnabled = false;
                $whatsappError = null;

                $apiSettings = $this->getApiSettings();
                if (!empty($apiSettings['whatsapp_enabled'])) {
                    $whatsappEnabled = true;

                    // Get receiver's phone number
                    $receiverPhone = Yii::$app->db->createCommand("
                        SELECT phone FROM system_users WHERE id = :id
                    ")->bindValue(':id', $receiver_id)->queryScalar();

                    if ($receiverPhone) {
                        $whatsappResult = $this->sendWhatsAppMessage($receiverPhone, $message, $apiSettings);
                        $whatsappSent = $whatsappResult['success'];
                        $whatsappStatus = $whatsappSent ? 'sent' : 'failed';
                        $whatsappError = !$whatsappSent ? ($whatsappResult['message'] ?? 'Unknown error') : null;
                    } else {
                        $whatsappStatus = 'no_phone';
                        $whatsappError = 'Receiver has no phone number';
                    }
                }

                // Insert message
                Yii::$app->db->createCommand()->insert('chat_messages', [
                    'conversation_id' => $conversation['id'],
                    'sender_id' => $this->current_user_id,
                    'receiver_id' => $receiver_id,
                    'message' => $message,
                    'message_type' => 'text',
                    'whatsapp_sent' => $whatsappSent ? 1 : 0,
                    'whatsapp_status' => $whatsappStatus,
                    'school_id' => $this->school_id,
                    'created_at' => date('Y-m-d H:i:s'),
                ])->execute();

                $message_id = Yii::$app->db->getLastInsertID();

                // Update conversation last message
                Yii::$app->db->createCommand()->update('chat_conversations', [
                    'last_message_id' => $message_id,
                    'last_message_time' => date('Y-m-d H:i:s')
                ], ['id' => $conversation['id']])->execute();

                $transaction->commit();

                // Get the inserted message
                $insertedMessage = Yii::$app->db->createCommand("
                    SELECT m.*, CONCAT(su.first_name, ' ', su.last_name) as sender_name
                    FROM chat_messages m
                    LEFT JOIN system_users su ON m.sender_id = su.id
                    WHERE m.id = :id
                ")->bindValue(':id', $message_id)->queryOne();

                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'message' => $insertedMessage,
                    'whatsapp_enabled' => $whatsappEnabled,
                    'whatsapp_sent' => $whatsappSent,
                    'whatsapp_error' => $whatsappError
                ];
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }
    }

    // Helper: Get API settings
    private function getApiSettings()
    {
        try {
            $settings = Yii::$app->db->createCommand("SELECT settings_data FROM api_settings WHERE id = 1")->queryScalar();
            return $settings ? json_decode($settings, true) : [];
        } catch (\Exception $e) {
            return [];
        }
    }

    // Helper: Send WhatsApp message
    private function sendWhatsAppMessage($phone, $message, $apiSettings)
    {
        try {
            $url = $apiSettings['whatsapp_api_url'] ?? '';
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
            $url = "$url/api/send/whatsapp";
            $data = [
                "secret" => $apiKey,
                "account" => (require \Yii::getAlias('@app/config/secrets.php'))['whatsappAccount'],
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
                    return ['success' => true, 'response' => $responseData];
                } elseif (isset($responseData['error'])) {
                    return ['success' => false, 'message' => 'API Error: ' . $responseData['error']];
                } else {
                    return ['success' => true, 'response' => $responseData];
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

    // Get unread message count
    public function actionGetUnreadCount()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $other_user_id = $data['user_id'] ?? null;

            if ($other_user_id) {
                $count = Yii::$app->db->createCommand("
                    SELECT COUNT(*) FROM chat_messages
                    WHERE receiver_id = :current_user
                    AND sender_id = :other_user
                    AND is_read = 0
                    AND is_deleted_by_receiver = 0
                ")->bindValues([
                    ':current_user' => $this->current_user_id,
                    ':other_user' => $other_user_id
                ])->queryScalar();
            } else {
                $count = Yii::$app->db->createCommand("
                    SELECT COUNT(*) FROM chat_messages
                    WHERE receiver_id = :current_user
                    AND is_read = 0
                    AND is_deleted_by_receiver = 0
                ")->bindValue(':current_user', $this->current_user_id)->queryScalar();
            }

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['count' => (int)$count];
        }
    }

    // Get new messages for notifications (polling endpoint)
    public function actionGetNewMessages()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $last_message_id = $data['last_message_id'] ?? 0;

            try {
                // Get new unread messages for current user since last check
                $messages = Yii::$app->db->createCommand("
                    SELECT m.id, 
                           m.message, 
                           m.sender_id,
                           m.created_at,
                           CONCAT(su.first_name, ' ', su.last_name) as sender_name,
                           su.profile_picture as sender_photo
                    FROM chat_messages m
                    LEFT JOIN system_users su ON m.sender_id = su.id
                    WHERE m.receiver_id = :current_user
                    AND m.id > :last_message_id
                    AND m.is_read = 0
                    AND m.is_deleted_by_receiver = 0
                    ORDER BY m.created_at DESC
                    LIMIT 10
                ")->bindValues([
                    ':current_user' => $this->current_user_id,
                    ':last_message_id' => $last_message_id
                ])->queryAll();

                // Get the highest message ID to track
                $lastId = $last_message_id;
                if (!empty($messages)) {
                    $lastId = max(array_column($messages, 'id'));
                }

                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => true,
                    'messages' => array_reverse($messages), // Reverse to show oldest first
                    'last_message_id' => $lastId
                ];
            } catch (\Exception $e) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return [
                    'success' => false,
                    'message' => $e->getMessage()
                ];
            }
        }
    }

    // Get user info for chat modal
    public function actionGetUserInfo()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $user_id = $data['user_id'] ?? null;

            if (!$user_id) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'User ID required'];
            }

            try {
                $user = Yii::$app->db->createCommand("
                    SELECT su.id,
                           CONCAT(su.first_name, ' ', su.last_name) as name,
                           su.profile_picture,
                           su.role_id,
                           cus.is_online,
                           cus.last_seen
                    FROM system_users su
                    LEFT JOIN chat_user_status cus ON su.id = cus.user_id
                    WHERE su.id = :user_id
                    AND su.school_id = :school_id
                ")->bindValues([
                    ':user_id' => $user_id,
                    ':school_id' => $this->school_id
                ])->queryOne();

                if ($user) {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return [
                        'success' => true,
                        'user' => $user
                    ];
                } else {
                    Yii::$app->response->format = Response::FORMAT_JSON;
                    return ['success' => false, 'message' => 'User not found'];
                }
            } catch (\Exception $e) {
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }
    }

    // Mark messages as read
    public function actionMarkAsRead()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $sender_id = $data['sender_id'];

            Yii::$app->db->createCommand()->update('chat_messages', [
                'is_read' => 1,
                'read_at' => date('Y-m-d H:i:s')
            ], [
                'sender_id' => $sender_id,
                'receiver_id' => $this->current_user_id,
                'is_read' => 0
            ])->execute();

            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true];
        }
    }

    // Delete message
    public function actionDeleteMessage()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $message_id = $data['message_id'];

            $message = Yii::$app->db->createCommand("
                SELECT * FROM chat_messages WHERE id = :id
            ")->bindValue(':id', $message_id)->queryOne();

            if ($message) {
                $field = ($message['sender_id'] == $this->current_user_id) ?
                    'is_deleted_by_sender' : 'is_deleted_by_receiver';

                Yii::$app->db->createCommand()->update('chat_messages', [
                    $field => 1
                ], ['id' => $message_id])->execute();

                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true];
            }
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return ['success' => false];
    }

    // Get user online status
    public function actionGetUserStatus()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $user_id = $data['user_id'];

            $status = Yii::$app->db->createCommand("
                SELECT is_online, last_seen FROM chat_user_status
                WHERE user_id = :user_id
            ")->bindValue(':user_id', $user_id)->queryOne();

            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'is_online' => $status['is_online'] ?? 0,
                'last_seen' => $status['last_seen'] ?? null
            ];
        }
    }

    // Update typing status
    public function actionTyping()
    {
        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            // Can be used for real-time typing indicators
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['success' => true];
        }
    }

    // Helper: Get or create conversation between two users
    private function getOrCreateConversation($user1_id, $user2_id)
    {
        // Ensure consistent ordering (lower ID first)
        if ($user1_id > $user2_id) {
            $temp = $user1_id;
            $user1_id = $user2_id;
            $user2_id = $temp;
        }

        $conversation = Yii::$app->db->createCommand("
            SELECT * FROM chat_conversations
            WHERE user1_id = :user1 AND user2_id = :user2 AND school_id = :school_id
        ")->bindValues([
            ':user1' => $user1_id,
            ':user2' => $user2_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$conversation) {
            Yii::$app->db->createCommand()->insert('chat_conversations', [
                'user1_id' => $user1_id,
                'user2_id' => $user2_id,
                'school_id' => $this->school_id,
                'created_at' => date('Y-m-d H:i:s'),
            ])->execute();

            $conversation = Yii::$app->db->createCommand("
                SELECT * FROM chat_conversations
                WHERE user1_id = :user1 AND user2_id = :user2 AND school_id = :school_id
            ")->bindValues([
                ':user1' => $user1_id,
                ':user2' => $user2_id,
                ':school_id' => $this->school_id
            ])->queryOne();
        }

        return $conversation;
    }

    // Helper: Update user online status
    private function updateUserStatus($is_online = true)
    {
        $existing = Yii::$app->db->createCommand("
            SELECT id FROM chat_user_status 
            WHERE user_id = :user_id AND school_id = :school_id
        ")->bindValues([
            ':user_id' => $this->current_user_id,
            ':school_id' => $this->school_id
        ])->queryScalar();

        if ($existing) {
            Yii::$app->db->createCommand()->update('chat_user_status', [
                'is_online' => $is_online ? 1 : 0,
                'last_seen' => date('Y-m-d H:i:s')
            ], ['id' => $existing])->execute();
        } else {
            Yii::$app->db->createCommand()->insert('chat_user_status', [
                'user_id' => $this->current_user_id,
                'is_online' => $is_online ? 1 : 0,
                'last_seen' => date('Y-m-d H:i:s'),
                'school_id' => $this->school_id
            ])->execute();
        }
    }

    // Set user offline on page unload
    public function actionSetOffline()
    {
        $this->updateUserStatus(false);
        Yii::$app->response->format = Response::FORMAT_JSON;
        return ['success' => true];
    }

    // Upload file (images, documents, voice notes)
    public function actionUploadFile()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        Yii::$app->response->headers->set('Content-Type', 'application/json; charset=UTF-8');

        if (Yii::$app->request->isPost) {
            $data = Yii::$app->request->post();
            $receiver_id = $data['receiver_id'] ?? null;
            $message = $data['message'] ?? '';

            if (!$receiver_id) {
                return ['success' => false, 'message' => 'Receiver ID is required'];
            }

            // Create uploads directory if it doesn't exist
            $uploadDir = Yii::getAlias('@webroot/uploads/chat_files');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Handle file upload
            $file = UploadedFile::getInstanceByName('file');
            if (!$file) {
                // Try voice upload
                $file = UploadedFile::getInstanceByName('voice');
            }

            if ($file) {
                // Generate unique filename
                $filename = time() . '_' . uniqid() . '.' . $file->extension;
                $filePath = $uploadDir . '/' . $filename;

                // Save file
                if ($file->saveAs($filePath)) {
                    $fileUrl = Yii::$app->request->baseUrl . '/uploads/chat_files/' . $filename;

                    // Determine file type
                    $fileType = $this->getFileType($file->extension);

                    // Create message with file attachment
                    $messageText = $message ?: $this->getFileMessage($fileType, $file->name);
                    $fullMessage = $messageText . "\n[FILE:" . $fileUrl . "]";

                    // Get or create conversation
                    $conversation = $this->getOrCreateConversation($this->current_user_id, $receiver_id);

                    // Insert message
                    Yii::$app->db->createCommand()->insert('chat_messages', [
                        'conversation_id' => $conversation['id'],
                        'sender_id' => $this->current_user_id,
                        'receiver_id' => $receiver_id,
                        'message' => $fullMessage,
                        'file_url' => $fileUrl,
                        'file_type' => $fileType,
                        'is_read' => 0,
                        'created_at' => date('Y-m-d H:i:s'),
                        'school_id' => $this->school_id
                    ])->execute();

                    $message_id = Yii::$app->db->getLastInsertID();

                    // Update conversation
                    Yii::$app->db->createCommand()->update('chat_conversations', [
                        'last_message_id' => $message_id,
                        'last_message_time' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    ], ['id' => $conversation['id']])->execute();

                    return [
                        'success' => true,
                        'message' => [
                            'id' => $message_id,
                            'sender_id' => $this->current_user_id,
                            'receiver_id' => $receiver_id,
                            'message' => $fullMessage,
                            'file_url' => $fileUrl,
                            'file_type' => $fileType,
                            'is_read' => 0,
                            'created_at' => date('Y-m-d H:i:s')
                        ]
                    ];
                } else {
                    return ['success' => false, 'message' => 'Failed to save file'];
                }
            } else {
                return ['success' => false, 'message' => 'No file uploaded'];
            }
        }

        return ['success' => false, 'message' => 'Invalid request'];
    }

    // Helper: Get file type based on extension
    private function getFileType($extension)
    {
        $extension = strtolower($extension);

        $imageExt = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg'];
        $videoExt = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'];
        $audioExt = ['mp3', 'wav', 'ogg', 'webm', 'm4a'];
        $documentExt = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt'];

        if (in_array($extension, $imageExt)) return 'image';
        if (in_array($extension, $videoExt)) return 'video';
        if (in_array($extension, $audioExt)) return 'audio';
        if (in_array($extension, $documentExt)) return 'document';

        return 'file';
    }

    // Helper: Get message text based on file type
    private function getFileMessage($fileType, $fileName)
    {
        switch ($fileType) {
            case 'image':
                return '📷 Photo';
            case 'video':
                return '🎥 Video';
            case 'audio':
                return '🎤 Voice message';
            case 'document':
                return '📄 ' . $fileName;
            default:
                return '📎 ' . $fileName;
        }
    }
}
