<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;

class OnlinepaymentsController extends Controller
{
    public $school_id;

    public function init()
    {
        parent::init();
        $school_id = Yii::$app->Component->School_id();
        $this->school_id = $school_id;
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
        // Build action path for permission check
        $actionPath = 'onlinepayments/' . $action->id;

        // Allow callback action without login (called by payment gateways)
        $publicActions = ['callback'];
        if (in_array($action->id, $publicActions)) {
            $this->enableCsrfValidation = false;
            return parent::beforeAction($action);
        }

        // Check if user is logged in
        if (Yii::$app->session->has('user_array') == NULL) {
            Yii::$app->session->setFlash('toast', 'Please login to access this page');
            $this->redirect(['site/index']);
            return false;
        }

        // Check if user has permission for this action
        if (Yii::$app->Permissions->checkMethod($actionPath)) {
            $this->enableCsrfValidation = false;
            return parent::beforeAction($action);
        } else {
            // User is logged in but doesn't have permission
            Yii::$app->session->setFlash('toast', 'You do not have permission to access this feature');
            $this->redirect(['site/index']);
            return false;
        }
    }

    /**
     * Online Payment Dashboard
     */
    public function actionDashboard()
    {
        // Check permissions - Module ID 124 (Online Payments), Feature ID 1 (Dashboard/View)
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access online payments');
            return $this->redirect(['site/index']);
        }

        $session_id = Yii::$app->Component->ActiveSession();

        if ($session_id == -1) {
            Yii::$app->session->setFlash('toast', 'No active session found');
            return $this->redirect(['students/index']);
        }

        $user_array = Yii::$app->session->get('user_array');
        $user_role_id = $user_array['role_id'] ?? null;

        // Get role name
        $roleName = null;
        if ($user_role_id) {
            $roleData = Yii::$app->db->createCommand(
                "SELECT name as role_name FROM roles WHERE id = :role_id"
            )->bindValue(':role_id', $user_role_id)->queryOne();
            $roleName = $roleData ? strtolower($roleData['role_name']) : null;
        }

        $isStudentRole = ($roleName === 'student' || $roleName === 'students');

        // Get student ID - Accept both GET and POST
        if ($isStudentRole) {
            // For student role, get from system_users.referance
            $studentData = Yii::$app->db->createCommand(
                "SELECT referance as student_id FROM system_users WHERE id = :user_id"
            )->bindValue(':user_id', $user_array['id'])->queryOne();
            $student_id = $studentData['student_id'] ?? null;
        } else {
            // For admin/staff, get from POST or GET parameter
            $student_id = Yii::$app->request->post('student_id') ?? Yii::$app->request->get('student_id');
        }

        if (!$student_id) {
            Yii::$app->session->setFlash('toast', 'Student ID is required');
            return $this->redirect(['students/index']);
        }

        // If student role, show coming soon message and redirect to dashboard
        if ($isStudentRole) {
            Yii::$app->session->setFlash('toast', 'Online payment is coming soon');
            return $this->redirect(['site/index']);
        }

        // Check if payment gateways are configured (for admin/staff only)
        $payment_gateways = $this->getEnabledPaymentGateways();
        if (empty($payment_gateways)) {
            Yii::$app->session->setFlash('error', 'No payment gateways are configured. Please configure payment gateways first.');
            return $this->redirect(['onlinepayments/settings']);
        }

        // Get student information
        $student = Yii::$app->db->createCommand("
            SELECT 
                std.student_id,
                std.admission_no,
                std.roll_no,
                CONCAT(std.first_name, ' ', std.last_name) as student_name,
                std.email,
                std.mobile_number,
                c.class_name,
                s.section_name
            FROM students std
            LEFT JOIN classes c ON std.class_id = c.id
            LEFT JOIN sections s ON std.section_id = s.id
            WHERE std.student_id = :student_id AND std.school_id = :school_id
        ")->bindValues([
            ':student_id' => $student_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$student) {
            Yii::$app->session->setFlash('toast', 'Student not found');
            return $this->redirect(['students/index']);
        }

        // Get fee summary
        try {
            $fee_summary = Yii::$app->db->createCommand("
                SELECT 
                    COALESCE(SUM(fs.gross_amount), 0) as total_fee,
                    COALESCE(SUM(fs.paid_amount), 0) as total_paid,
                    COALESCE(SUM(fs.balance_amount), 0) as total_balance,
                    COALESCE(SUM(fs.discount_amount), 0) as total_discount,
                    COALESCE(SUM(fs.fine_amount), 0) as total_fine
                FROM fee_structure fs
                WHERE fs.student_id = :student_id 
                AND fs.session_id = :session_id
                AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)
            ")->bindValues([
                ':student_id' => $student_id,
                ':session_id' => $session_id
            ])->queryOne();
        } catch (\Exception $e) {
            Yii::error("Error fetching fee summary: " . $e->getMessage(), __METHOD__);
            $fee_summary = [
                'total_fee' => 0,
                'total_paid' => 0,
                'total_balance' => 0,
                'total_discount' => 0,
                'total_fine' => 0
            ];
        }

        // Get all fee structures (pending and upcoming)
        try {
            $all_fees = Yii::$app->db->createCommand("
                SELECT 
                    fs.fee_structure_id,
                    COALESCE(fm.name, fg.name, 'Fee Payment') as fee_type,
                    CASE
                        WHEN fs.fee_month IS NOT NULL AND fs.fee_month != '0000-00-00' 
                            THEN DATE_FORMAT(fs.fee_month, '%b-%Y')
                        WHEN fs.due_date IS NOT NULL AND fs.due_date != '0000-00-00'
                            THEN DATE_FORMAT(fs.due_date, '%b-%Y')
                        ELSE DATE_FORMAT(fs.created_at, '%b-%Y')
                    END as fee_month,
                    COALESCE(fs.gross_amount, 0) as gross_amount,
                    COALESCE(fs.paid_amount, 0) as paid_amount,
                    COALESCE(fs.balance_amount, 0) as balance_amount,
                    COALESCE(fs.discount_amount, 0) as discount_amount,
                    COALESCE(fs.fine_amount, 0) as fine_amount,
                    COALESCE(fs.payment_status, 'pending') as payment_status,
                    fs.due_date,
                    CASE
                        WHEN fs.due_date IS NOT NULL AND fs.due_date != '0000-00-00'
                            THEN DATEDIFF(CURDATE(), fs.due_date)
                        ELSE 0
                    END as days_overdue,
                    CASE
                        WHEN fs.balance_amount <= 0 OR fs.payment_status = 'paid' THEN 'paid'
                        WHEN fs.due_date IS NOT NULL AND fs.due_date != '0000-00-00' AND fs.due_date < CURDATE() AND fs.balance_amount > 0 THEN 'overdue'
                        WHEN fs.due_date IS NOT NULL AND fs.due_date != '0000-00-00' AND fs.due_date >= CURDATE() AND fs.balance_amount > 0 THEN 'upcoming'
                        ELSE 'pending'
                    END as fee_status
                FROM fee_structure fs
                LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
                LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
                WHERE fs.student_id = :student_id 
                AND fs.session_id = :session_id
                AND (fs.is_deleted = 0 OR fs.is_deleted IS NULL)
                ORDER BY
                    CASE
                        WHEN fs.fee_month IS NOT NULL AND fs.fee_month != '0000-00-00' THEN fs.fee_month
                        WHEN fs.due_date IS NOT NULL AND fs.due_date != '0000-00-00' THEN fs.due_date
                        ELSE fs.created_at
                    END ASC
            ")->bindValues([
                ':student_id' => $student_id,
                ':session_id' => $session_id
            ])->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching fees: " . $e->getMessage(), __METHOD__);
            $all_fees = [];
        }

        // Separate pending fees (unpaid only)
        $pending_fees = array_filter($all_fees, function ($fee) {
            return $fee['balance_amount'] > 0;
        });

        // Get recent transactions (handle missing gateway column gracefully)
        try {
            $recent_transactions = Yii::$app->db->createCommand("
                SELECT 
                    fp.payment_id,
                    fp.receipt_number,
                    fp.amount_paid,
                    fp.payment_date,
                    fp.payment_mode,
                    COALESCE(fp.transaction_id, '') as transaction_id,
                    fp.status,
                    COALESCE(fp.gateway, fp.payment_mode) as gateway,
                    COALESCE(fp.approval_status, 'approved') as approval_status,
                    fp.approved_by,
                    fp.approved_at
                FROM fee_payments fp
                WHERE fp.student_id = :student_id 
                AND fp.session_id = :session_id
                ORDER BY fp.payment_date DESC, fp.created_at DESC
                LIMIT 10
            ")->bindValues([
                ':student_id' => $student_id,
                ':session_id' => $session_id
            ])->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching recent transactions: " . $e->getMessage(), __METHOD__);
            $recent_transactions = [];
        }

        // Get pending approval transactions
        try {
            $pending_approvals = Yii::$app->db->createCommand("
                SELECT 
                    fp.payment_id,
                    fp.receipt_number,
                    fp.amount_paid,
                    fp.payment_date,
                    fp.payment_mode,
                    COALESCE(fp.transaction_id, '') as transaction_id,
                    fp.status,
                    COALESCE(fp.gateway, fp.payment_mode) as gateway,
                    fp.approval_status,
                    fp.created_at
                FROM fee_payments fp
                WHERE fp.student_id = :student_id 
                AND fp.session_id = :session_id
                AND fp.approval_status = 'pending_approval'
                ORDER BY fp.created_at DESC
            ")->bindValues([
                ':student_id' => $student_id,
                ':session_id' => $session_id
            ])->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching pending approvals: " . $e->getMessage(), __METHOD__);
            $pending_approvals = [];
        }

        // Log activity
        Yii::$app->Component->Activitylog(
            'Viewed online payment dashboard',
            'view',
            $student_id,
            'online_payments',
            [
                'student_name' => $student['student_name'],
                'total_balance' => $fee_summary['total_balance'],
                'pending_fee_count' => count($pending_fees),
                'available_gateways' => count($payment_gateways)
            ]
        );

        return $this->render('dashboard', [
            'student' => $student,
            'fee_summary' => $fee_summary,
            'all_fees' => $all_fees,
            'pending_fees' => $pending_fees,
            'recent_transactions' => $recent_transactions,
            'pending_approvals' => $pending_approvals,
            'payment_gateways' => $payment_gateways,
            'isStudentRole' => $isStudentRole
        ]);
    }

    /**
     * Get enabled payment gateways from API settings
     */
    private function getEnabledPaymentGateways()
    {
        try {
            $settings = Yii::$app->db->createCommand(
                "SELECT setting_key, setting_value FROM api_settings WHERE school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryAll();
        } catch (\Exception $e) {
            Yii::error("Failed to fetch API settings: " . $e->getMessage(), __METHOD__);
            return []; // Return empty array if table doesn't exist
        }

        $gateways = [];
        $enabled_gateways = [];

        if (empty($settings)) {
            Yii::warning("No API settings found for school_id: {$this->school_id}", __METHOD__);
            return [];
        }

        foreach ($settings as $setting) {
            $key = $setting['setting_key'] ?? '';
            $value = $setting['setting_value'] ?? '';

            // Check which gateways are enabled
            if ($key == 'stripe_enabled' && $value == '1') {
                $enabled_gateways['stripe'] = true;
            } elseif ($key == 'easypaisa_enabled' && $value == '1') {
                $enabled_gateways['easypaisa'] = true;
            } elseif ($key == 'jazzcash_enabled' && $value == '1') {
                $enabled_gateways['jazzcash'] = true;
            } elseif ($key == 'meezan_enabled' && $value == '1') {
                $enabled_gateways['meezan'] = true;
            }
        }

        // Build gateway list with details
        if (isset($enabled_gateways['stripe'])) {
            $gateways[] = [
                'id' => 'stripe',
                'name' => 'Stripe',
                'icon' => 'fa-cc-stripe',
                'color' => '#635bff',
                'description' => 'Pay with Credit/Debit Card'
            ];
        }

        if (isset($enabled_gateways['easypaisa'])) {
            $gateways[] = [
                'id' => 'easypaisa',
                'name' => 'EasyPaisa',
                'icon' => 'fa-mobile',
                'color' => '#00a651',
                'description' => 'Pay via EasyPaisa Mobile Account'
            ];
        }

        if (isset($enabled_gateways['jazzcash'])) {
            $gateways[] = [
                'id' => 'jazzcash',
                'name' => 'JazzCash',
                'icon' => 'fa-mobile-phone',
                'color' => '#ff6600',
                'description' => 'Pay via JazzCash Mobile Wallet'
            ];
        }

        if (isset($enabled_gateways['meezan'])) {
            $gateways[] = [
                'id' => 'meezan',
                'name' => 'Meezan Bank',
                'icon' => 'fa-bank',
                'color' => '#004b87',
                'description' => 'Pay via Meezan Bank Gateway'
            ];
        }

        return $gateways;
    }

    /**
     * AJAX: Get available payment gateways
     */
    public function actionGetGateways()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $gateways = $this->getEnabledPaymentGateways();

        return [
            'success' => true,
            'gateways' => $gateways,
            'count' => count($gateways)
        ];
    }

    /**
     * Initiate payment process
     */
    public function actionInitiate()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Check permissions - Module ID 124 (Online Payments), Feature ID 2 (Initiate/Add)
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_add'] == '0') {
            return ['success' => false, 'message' => 'You do not have permission to initiate payments'];
        }

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $data = Yii::$app->request->post();
        $student_id = $data['student_id'] ?? null;
        $gateway = $data['gateway'] ?? null;
        $amount = $data['amount'] ?? 0;
        $selected_fees = $data['selected_fees'] ?? [];

        // Validate input
        if (!$student_id) {
            return ['success' => false, 'message' => 'Student ID is required'];
        }

        if (!$gateway) {
            return ['success' => false, 'message' => 'Payment gateway must be selected'];
        }

        // Verify gateway is enabled
        $enabled_gateways = $this->getEnabledPaymentGateways();
        $gateway_ids = array_column($enabled_gateways, 'id');

        if (!in_array($gateway, $gateway_ids)) {
            return [
                'success' => false,
                'message' => 'Selected payment gateway is not configured or enabled',
                'redirect_config' => true
            ];
        }

        if ($amount <= 0) {
            return ['success' => false, 'message' => 'Payment amount must be greater than zero'];
        }

        if (empty($selected_fees) || !is_array($selected_fees)) {
            return ['success' => false, 'message' => 'Please select at least one fee to pay'];
        }

        // Verify student exists
        $studentExists = Yii::$app->db->createCommand(
            "SELECT student_id FROM students WHERE student_id = :id AND school_id = :school_id"
        )->bindValues([
            ':id' => $student_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$studentExists) {
            return ['success' => false, 'message' => 'Student not found'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Create payment record with security tracking
            Yii::$app->db->createCommand()->insert('online_payment_transactions', [
                'student_id' => $student_id,
                'amount' => $amount,
                'gateway' => $gateway,
                'status' => 'pending',
                'selected_fees' => json_encode($selected_fees),
                'ip_address' => Yii::$app->request->userIP,
                'user_agent' => Yii::$app->request->userAgent,
                'school_id' => $this->school_id,
                'session_id' => Yii::$app->Component->ActiveSession(),
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => Yii::$app->session->get('user_array')['id'] ?? null
            ])->execute();

            $transaction_id = Yii::$app->db->getLastInsertID();

            // Process based on gateway
            switch ($gateway) {
                case 'stripe':
                    $result = $this->processStripePayment($transaction_id, $amount, $student_id);
                    break;
                case 'easypaisa':
                    $result = $this->processEasyPaisaPayment($transaction_id, $amount, $student_id);
                    break;
                case 'jazzcash':
                    $result = $this->processJazzCashPayment($transaction_id, $amount, $student_id);
                    break;
                case 'meezan':
                    $result = $this->processMeezanPayment($transaction_id, $amount, $student_id);
                    break;
                default:
                    throw new \Exception('Invalid payment gateway');
            }

            $transaction->commit();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Initiated online payment via ' . ucfirst($gateway),
                'create',
                $student_id,
                'online_payments',
                [
                    'transaction_id' => $transaction_id,
                    'gateway' => $gateway,
                    'amount' => $amount,
                    'fee_count' => count($selected_fees)
                ]
            );

            return $result;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Payment initiation failed: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Payment initiation failed: ' . $e->getMessage()];
        }
    }

    /**
     * Process Stripe Payment
     */
    private function processStripePayment($transaction_id, $amount, $student_id)
    {
        // Get Stripe settings
        $settings = $this->getGatewaySettings('stripe');

        // Here you would integrate with Stripe API
        // For now, return a mock redirect URL
        return [
            'success' => true,
            'redirect_url' => Yii::$app->request->baseUrl . '/index.php?r=onlinepayments/stripe-checkout&transaction_id=' . $transaction_id,
            'gateway' => 'stripe'
        ];
    }

    /**
     * Process EasyPaisa Payment
     */
    private function processEasyPaisaPayment($transaction_id, $amount, $student_id)
    {
        $settings = $this->getGatewaySettings('easypaisa');

        if (empty($settings['merchant_id']) || empty($settings['merchant_key'])) {
            return [
                'success' => false,
                'message' => 'EasyPaisa is not properly configured. Please contact administrator.',
                'redirect_config' => true
            ];
        }

        return [
            'success' => true,
            'redirect_url' => Yii::$app->request->baseUrl . '/index.php?r=onlinepayments/easypaisa-checkout&transaction_id=' . $transaction_id,
            'gateway' => 'easypaisa'
        ];
    }

    /**
     * EasyPaisa Checkout Page
     */
    public function actionEasypaisaCheckout()
    {
        // Check permissions
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_add'] == '0') {
            Yii::$app->session->setFlash('toast', 'You do not have permission to process payments');
            return $this->redirect(['site/index']);
        }

        $transaction_id = Yii::$app->request->get('transaction_id');

        if (!$transaction_id) {
            Yii::$app->session->setFlash('toast', 'Invalid transaction ID');
            return $this->redirect(['students/index']);
        }

        // Get transaction details
        $transaction = Yii::$app->db->createCommand(
            "SELECT * FROM online_payment_transactions WHERE id = :id AND school_id = :school_id"
        )->bindValues([
            ':id' => $transaction_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$transaction || $transaction['status'] !== 'pending') {
            Yii::$app->session->setFlash('toast', 'Transaction not found or already processed');
            return $this->redirect(['students/index']);
        }

        // Get student details
        $student = Yii::$app->db->createCommand(
            "SELECT 
                s.student_id, 
                CONCAT(s.first_name, ' ', s.last_name) as student_name, 
                s.admission_no,
                s.email, 
                s.mobile_number,
                c.class_name,
                sec.section_name
             FROM students s
             LEFT JOIN classes c ON s.class_id = c.id
             LEFT JOIN sections sec ON s.section_id = sec.id
             WHERE s.student_id = :id AND s.school_id = :school_id"
        )->bindValues([
            ':id' => $transaction['student_id'],
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$student) {
            Yii::$app->session->setFlash('toast', 'Student not found');
            return $this->redirect(['students/index']);
        }

        // Get selected fees details
        $selected_fees = json_decode($transaction['selected_fees'], true);
        $fee_details = [];

        if (is_array($selected_fees) && !empty($selected_fees)) {
            foreach ($selected_fees as $fee_id) {
                $fee = Yii::$app->db->createCommand(
                    "SELECT 
                        fs.*, 
                        COALESCE(fm.name, 'Fee Payment') as fee_name
                     FROM fee_structure fs
                     LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
                     WHERE fs.fee_structure_id = :id"
                )->bindValue(':id', $fee_id)->queryOne();

                if ($fee) {
                    $fee_details[] = $fee;
                }
            }
        }

        return $this->render('easypaisa-checkout', [
            'transaction' => $transaction,
            'student' => $student,
            'fee_details' => $fee_details
        ]);
    }

    /**
     * Process JazzCash Payment
     */
    private function processJazzCashPayment($transaction_id, $amount, $student_id)
    {
        $settings = $this->getGatewaySettings('jazzcash');

        if (empty($settings['merchant_id']) || empty($settings['password'])) {
            return [
                'success' => false,
                'message' => 'JazzCash is not properly configured. Please contact administrator.',
                'redirect_config' => true
            ];
        }

        return [
            'success' => true,
            'redirect_url' => Yii::$app->request->baseUrl . '/index.php?r=onlinepayments/jazzcash-checkout&transaction_id=' . $transaction_id,
            'gateway' => 'jazzcash'
        ];
    }

    /**
     * JazzCash Checkout Page
     */
    public function actionJazzcashCheckout()
    {
        // Check permissions
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_add'] == '0') {
            Yii::$app->session->setFlash('toast', 'You do not have permission to process payments');
            return $this->redirect(['site/index']);
        }

        $transaction_id = Yii::$app->request->get('transaction_id');

        if (!$transaction_id) {
            Yii::$app->session->setFlash('toast', 'Invalid transaction ID');
            return $this->redirect(['students/index']);
        }

        // Get transaction details
        $transaction = Yii::$app->db->createCommand(
            "SELECT * FROM online_payment_transactions WHERE id = :id AND school_id = :school_id"
        )->bindValues([
            ':id' => $transaction_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$transaction || $transaction['status'] !== 'pending') {
            Yii::$app->session->setFlash('toast', 'Transaction not found or already processed');
            return $this->redirect(['students/index']);
        }

        // Get student details
        $student = Yii::$app->db->createCommand(
            "SELECT 
                s.student_id, 
                CONCAT(s.first_name, ' ', s.last_name) as student_name, 
                s.admission_no,
                s.email, 
                s.mobile_number,
                c.class_name,
                sec.section_name
             FROM students s
             LEFT JOIN classes c ON s.class_id = c.id
             LEFT JOIN sections sec ON s.section_id = sec.id
             WHERE s.student_id = :id AND s.school_id = :school_id"
        )->bindValues([
            ':id' => $transaction['student_id'],
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$student) {
            Yii::$app->session->setFlash('toast', 'Student not found');
            return $this->redirect(['students/index']);
        }

        // Get selected fees details
        $selected_fees = json_decode($transaction['selected_fees'], true);
        $fee_details = [];

        if (is_array($selected_fees) && !empty($selected_fees)) {
            foreach ($selected_fees as $fee_id) {
                $fee = Yii::$app->db->createCommand(
                    "SELECT 
                        fs.*, 
                        COALESCE(fm.name, 'Fee Payment') as fee_name
                     FROM fee_structure fs
                     LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
                     WHERE fs.fee_structure_id = :id"
                )->bindValue(':id', $fee_id)->queryOne();

                if ($fee) {
                    $fee_details[] = $fee;
                }
            }
        }

        return $this->render('jazzcash-checkout', [
            'transaction' => $transaction,
            'student' => $student,
            'fee_details' => $fee_details
        ]);
    }

    /**
     * Process Meezan Payment
     */
    private function processMeezanPayment($transaction_id, $amount, $student_id)
    {
        $settings = $this->getGatewaySettings('meezan');

        if (empty($settings['merchant_id']) || empty($settings['merchant_key'])) {
            return [
                'success' => false,
                'message' => 'Meezan Bank is not properly configured. Please contact administrator.',
                'redirect_config' => true
            ];
        }

        return [
            'success' => true,
            'redirect_url' => Yii::$app->request->baseUrl . '/index.php?r=onlinepayments/meezan-checkout&transaction_id=' . $transaction_id,
            'gateway' => 'meezan'
        ];
    }

    /**
     * Meezan Bank Checkout Page
     */
    public function actionMeezanCheckout()
    {
        // Check permissions
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_add'] == '0') {
            Yii::$app->session->setFlash('toast', 'You do not have permission to process payments');
            return $this->redirect(['site/index']);
        }

        $transaction_id = Yii::$app->request->get('transaction_id');

        if (!$transaction_id) {
            Yii::$app->session->setFlash('toast', 'Invalid transaction ID');
            return $this->redirect(['students/index']);
        }

        // Get transaction details
        $transaction = Yii::$app->db->createCommand(
            "SELECT * FROM online_payment_transactions WHERE id = :id AND school_id = :school_id"
        )->bindValues([
            ':id' => $transaction_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$transaction || $transaction['status'] !== 'pending') {
            Yii::$app->session->setFlash('toast', 'Transaction not found or already processed');
            return $this->redirect(['students/index']);
        }

        // Get student details
        $student = Yii::$app->db->createCommand(
            "SELECT 
                s.student_id, 
                CONCAT(s.first_name, ' ', s.last_name) as student_name, 
                s.admission_no,
                s.email, 
                s.mobile_number,
                c.class_name,
                sec.section_name
             FROM students s
             LEFT JOIN classes c ON s.class_id = c.id
             LEFT JOIN sections sec ON s.section_id = sec.id
             WHERE s.student_id = :id AND s.school_id = :school_id"
        )->bindValues([
            ':id' => $transaction['student_id'],
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$student) {
            Yii::$app->session->setFlash('toast', 'Student not found');
            return $this->redirect(['students/index']);
        }

        // Get selected fees details
        $selected_fees = json_decode($transaction['selected_fees'], true);
        $fee_details = [];

        if (is_array($selected_fees) && !empty($selected_fees)) {
            foreach ($selected_fees as $fee_id) {
                $fee = Yii::$app->db->createCommand(
                    "SELECT 
                        fs.*, 
                        COALESCE(fm.name, 'Fee Payment') as fee_name
                     FROM fee_structure fs
                     LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
                     WHERE fs.fee_structure_id = :id"
                )->bindValue(':id', $fee_id)->queryOne();

                if ($fee) {
                    $fee_details[] = $fee;
                }
            }
        }

        return $this->render('meezan-checkout', [
            'transaction' => $transaction,
            'student' => $student,
            'fee_details' => $fee_details
        ]);
    }

    /**
     * Get gateway settings
     */
    private function getGatewaySettings($gateway)
    {
        $prefix = $gateway . '_';
        $settings = [];

        $results = Yii::$app->db->createCommand(
            "SELECT setting_key, setting_value FROM api_settings 
             WHERE school_id = :school_id AND setting_key LIKE :prefix"
        )->bindValues([
            ':school_id' => $this->school_id,
            ':prefix' => $prefix . '%'
        ])->queryAll();

        foreach ($results as $row) {
            $key = str_replace($prefix, '', $row['setting_key']);
            $settings[$key] = $row['setting_value'];
        }

        return $settings;
    }

    /**
     * Payment callback handler
     */
    public function actionCallback()
    {
        // No permission check here as this is called by payment gateway
        // But we validate transaction belongs to correct school
        $transaction_id = Yii::$app->request->get('transaction_id');
        $status = Yii::$app->request->get('status', 'failed');

        if (!$transaction_id) {
            Yii::$app->session->setFlash('toast', 'Invalid transaction ID');
            return $this->redirect(['students/index']);
        }

        // Get transaction details to get student_id for redirect
        $transaction = Yii::$app->db->createCommand(
            "SELECT * FROM online_payment_transactions WHERE id = :id AND school_id = :school_id"
        )->bindValues([
            ':id' => $transaction_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$transaction) {
            Yii::$app->session->setFlash('toast', 'Transaction not found');
            return $this->redirect(['students/index']);
        }

        $student_id = $transaction['student_id'];

        if ($status === 'success') {
            // Check if already completed
            if ($transaction['status'] === 'completed') {
                Yii::$app->session->setFlash('toast', 'Payment already processed');
                return $this->redirect(['onlinepayments/dashboard', 'student_id' => $student_id]);
            }

            // Update transaction status to completed
            Yii::$app->db->createCommand()->update('online_payment_transactions', [
                'status' => 'completed',
                'completed_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ], ['id' => $transaction_id])->execute();

            try {
                // Process fee payment
                $this->processFeePayment($transaction_id);

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Online payment completed successfully via ' . ucfirst($transaction['gateway']),
                    'update',
                    $student_id,
                    'online_payments',
                    [
                        'transaction_id' => $transaction_id,
                        'gateway' => $transaction['gateway'],
                        'gateway_transaction_id' => $transaction['gateway_transaction_id'],
                        'amount' => $transaction['amount'],
                        'status' => 'completed',
                        'ip_address' => $transaction['ip_address']
                    ]
                );

                Yii::$app->session->setFlash('success', 'Payment successful! Your fee has been paid.');
            } catch (\Exception $e) {
                Yii::error("Error processing fee payment: " . $e->getMessage(), __METHOD__);
                Yii::$app->session->setFlash('warning', 'Payment received but error updating fee records. Please contact administrator.');
            }
        } else {
            // Update as failed only if not already completed
            if ($transaction['status'] !== 'completed') {
                Yii::$app->db->createCommand()->update('online_payment_transactions', [
                    'status' => 'failed',
                    'updated_at' => date('Y-m-d H:i:s')
                ], ['id' => $transaction_id])->execute();

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Online payment failed via ' . ucfirst($transaction['gateway']),
                    'update',
                    $student_id,
                    'online_payments',
                    [
                        'transaction_id' => $transaction_id,
                        'gateway' => $transaction['gateway'],
                        'amount' => $transaction['amount'],
                        'status' => 'failed'
                    ]
                );

                Yii::$app->session->setFlash('error', 'Payment failed. Please try again.');
            }
        }

        return $this->redirect(['onlinepayments/dashboard', 'student_id' => $student_id]);
    }

    /**
     * Process fee payment after successful transaction
     */
    private function processFeePayment($transaction_id)
    {
        // Get transaction details
        $transaction = Yii::$app->db->createCommand(
            "SELECT * FROM online_payment_transactions WHERE id = :id"
        )->bindValue(':id', $transaction_id)->queryOne();

        if (!$transaction) {
            Yii::error("Transaction not found: $transaction_id", __METHOD__);
            return;
        }

        $selected_fees = json_decode($transaction['selected_fees'], true);

        if (!is_array($selected_fees) || empty($selected_fees)) {
            Yii::error("Invalid or empty selected_fees for transaction: $transaction_id", __METHOD__);
            return;
        }

        $session_id = Yii::$app->Component->ActiveSession();

        if ($session_id == -1) {
            Yii::error("No active session for transaction: $transaction_id", __METHOD__);
            return;
        }

        // Determine approval status based on payment gateway
        // Card payments (stripe, meezan) require approval, mobile wallets are auto-approved
        $requires_approval = in_array($transaction['gateway'], ['stripe', 'meezan']);
        $approval_status = $requires_approval ? 'pending_approval' : 'approved';
        $payment_status = $requires_approval ? 'success' : 'success';

        // Process each selected fee in a transaction
        $db_transaction = Yii::$app->db->beginTransaction();
        try {
            foreach ($selected_fees as $fee_id) {
                $fee = Yii::$app->db->createCommand(
                    "SELECT * FROM fee_structure WHERE fee_structure_id = :id AND school_id = :school_id"
                )->bindValues([
                    ':id' => $fee_id,
                    ':school_id' => $this->school_id
                ])->queryOne();

                if ($fee && $fee['balance_amount'] > 0) {
                    $amount_to_pay = $fee['balance_amount'];
                    $balance_before = $fee['balance_amount'];

                    // Generate unique receipt number
                    $receipt_number = 'RCT-' . date('Ymd') . '-' . str_pad($transaction['student_id'], 6, '0', STR_PAD_LEFT) . '-' . uniqid();

                    // Create fee payment record for each fee with approval status
                    Yii::$app->db->createCommand()->insert('fee_payments', [
                        'receipt_number' => $receipt_number,
                        'transaction_id' => 'TXN-' . $transaction_id . '-' . $fee_id,
                        'student_id' => $transaction['student_id'],
                        'fee_structure_id' => $fee_id,
                        'payment_date' => date('Y-m-d'),
                        'payment_time' => date('H:i:s'),
                        'amount_paid' => $amount_to_pay,
                        'discount_applied' => 0,
                        'fine_applied' => $fee['fine_amount'] ?? 0,
                        'balance_before' => $balance_before,
                        'balance_after' => $requires_approval ? $balance_before : 0,
                        'payment_mode' => 'online',
                        'gateway' => $transaction['gateway'],
                        'reference_number' => $transaction['gateway_transaction_id'] ?? null,
                        'remarks' => 'Online payment via ' . ucfirst($transaction['gateway']) . ($requires_approval ? ' (Pending Approval)' : ''),
                        'session_id' => $session_id,
                        'school_id' => $this->school_id,
                        'status' => $payment_status,
                        'approval_status' => $approval_status,
                        'created_by' => $transaction['created_by'],
                        'created_at' => date('Y-m-d H:i:s')
                    ])->execute();

                    // Only update fee structure if auto-approved
                    if (!$requires_approval) {
                        $new_paid = $fee['paid_amount'] + $amount_to_pay;
                        $new_balance = 0;
                        $new_status = 'paid';

                        Yii::$app->db->createCommand()->update('fee_structure', [
                            'paid_amount' => $new_paid,
                            'balance_amount' => $new_balance,
                            'payment_status' => $new_status,
                            'last_payment_date' => date('Y-m-d'),
                            'updated_at' => date('Y-m-d H:i:s'),
                            'updated_by' => $transaction['created_by']
                        ], [
                            'fee_structure_id' => $fee_id,
                            'school_id' => $this->school_id
                        ])->execute();
                    }

                    Yii::info("Processed fee payment for fee_id: $fee_id, amount: $amount_to_pay, approval: $approval_status", __METHOD__);
                } else {
                    Yii::warning("Fee not found or already paid: $fee_id", __METHOD__);
                }
            }

            $db_transaction->commit();
            Yii::info("Successfully processed all fee payments for transaction: $transaction_id", __METHOD__);
        } catch (\Exception $e) {
            $db_transaction->rollBack();
            Yii::error("Failed to process fee payments for transaction $transaction_id: " . $e->getMessage(), __METHOD__);
            throw $e;
        }
    }

    /**
     * Approve Payment - Admin/Authorized role only
     */
    public function actionApprovepayment()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Check permissions - Module ID 124 (Online Payments), Feature ID 3 (Approve/Edit)
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_edit'] == '0') {
            return ['success' => false, 'message' => 'You do not have permission to approve payments'];
        }

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $user_array = Yii::$app->session->get('user_array');
        $user_role_id = $user_array['role_id'] ?? null;
        $user_id = $user_array['id'] ?? null;

        $payment_id = Yii::$app->request->post('payment_id');

        if (!$payment_id) {
            return ['success' => false, 'message' => 'Payment ID is required'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Get payment details
            $payment = Yii::$app->db->createCommand(
                "SELECT * FROM fee_payments WHERE payment_id = :id AND school_id = :school_id"
            )->bindValues([
                ':id' => $payment_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$payment) {
                return ['success' => false, 'message' => 'Payment not found'];
            }

            if ($payment['approval_status'] !== 'pending_approval') {
                return ['success' => false, 'message' => 'Payment is not pending approval'];
            }

            // Update payment approval status
            Yii::$app->db->createCommand()->update('fee_payments', [
                'approval_status' => 'approved',
                'approved_by' => $user_id,
                'approved_at' => date('Y-m-d H:i:s'),
                'remarks' => $payment['remarks'] . ' - Approved',
                'updated_at' => date('Y-m-d H:i:s')
            ], ['payment_id' => $payment_id])->execute();

            // Update fee structure to reflect the approved payment
            $fee = Yii::$app->db->createCommand(
                "SELECT * FROM fee_structure WHERE fee_structure_id = :id AND school_id = :school_id"
            )->bindValues([
                ':id' => $payment['fee_structure_id'],
                ':school_id' => $this->school_id
            ])->queryOne();

            if ($fee) {
                $new_paid = $fee['paid_amount'] + $payment['amount_paid'];
                $new_balance = $fee['balance_amount'] - $payment['amount_paid'];
                $new_status = $new_balance <= 0 ? 'paid' : 'partial';

                Yii::$app->db->createCommand()->update('fee_structure', [
                    'paid_amount' => $new_paid,
                    'balance_amount' => max(0, $new_balance),
                    'payment_status' => $new_status,
                    'last_payment_date' => date('Y-m-d'),
                    'updated_at' => date('Y-m-d H:i:s'),
                    'updated_by' => $user_id
                ], [
                    'fee_structure_id' => $payment['fee_structure_id'],
                    'school_id' => $this->school_id
                ])->execute();

                // Update payment balance_after
                Yii::$app->db->createCommand()->update('fee_payments', [
                    'balance_after' => max(0, $new_balance)
                ], ['payment_id' => $payment_id])->execute();
            }

            $transaction->commit();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Approved online payment',
                'update',
                $payment['student_id'],
                'online_payments',
                [
                    'payment_id' => $payment_id,
                    'receipt_number' => $payment['receipt_number'],
                    'amount' => $payment['amount_paid'],
                    'gateway' => $payment['gateway'],
                    'approved_by' => $user_array['first_name'] . ' ' . $user_array['last_name']
                ]
            );

            return [
                'success' => true,
                'message' => 'Payment approved successfully',
                'payment_id' => $payment_id
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Payment approval failed: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to approve payment: ' . $e->getMessage()];
        }
    }

    /**
     * Reject Payment - Admin/Authorized role only
     */
    public function actionRejectpayment()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Check permissions - Module ID 124 (Online Payments), Feature ID 4 (Reject/Delete)
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_delete'] == '0') {
            return ['success' => false, 'message' => 'You do not have permission to reject payments'];
        }

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $user_array = Yii::$app->session->get('user_array');
        $user_role_id = $user_array['role_id'] ?? null;
        $user_id = $user_array['id'] ?? null;

        $payment_id = Yii::$app->request->post('payment_id');
        $rejection_reason = Yii::$app->request->post('reason', 'Rejected by administrator');

        if (!$payment_id) {
            return ['success' => false, 'message' => 'Payment ID is required'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Get payment details
            $payment = Yii::$app->db->createCommand(
                "SELECT * FROM fee_payments WHERE payment_id = :id AND school_id = :school_id"
            )->bindValues([
                ':id' => $payment_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$payment) {
                return ['success' => false, 'message' => 'Payment not found'];
            }

            if ($payment['approval_status'] !== 'pending_approval') {
                return ['success' => false, 'message' => 'Payment is not pending approval'];
            }

            // Update payment approval status to rejected
            Yii::$app->db->createCommand()->update('fee_payments', [
                'approval_status' => 'rejected',
                'approved_by' => $user_id,
                'approved_at' => date('Y-m-d H:i:s'),
                'remarks' => $payment['remarks'] . ' - REJECTED: ' . $rejection_reason,
                'status' => 'failed',
                'updated_at' => date('Y-m-d H:i:s')
            ], ['payment_id' => $payment_id])->execute();

            $transaction->commit();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Rejected online payment',
                'update',
                $payment['student_id'],
                'online_payments',
                [
                    'payment_id' => $payment_id,
                    'receipt_number' => $payment['receipt_number'],
                    'amount' => $payment['amount_paid'],
                    'gateway' => $payment['gateway'],
                    'rejected_by' => $user_array['first_name'] . ' ' . $user_array['last_name'],
                    'reason' => $rejection_reason
                ]
            );

            return [
                'success' => true,
                'message' => 'Payment rejected successfully',
                'payment_id' => $payment_id
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Payment rejection failed: " . $e->getMessage(), __METHOD__);
            return ['success' => false, 'message' => 'Failed to reject payment: ' . $e->getMessage()];
        }
    }

    /**
     * SuperAdmin Dashboard - Comprehensive online payment overview
     */
    public function actionAdmindashboard()
    {
        // Check permissions - Module ID 124 (Online Payments), Feature ID 5 (Admin Dashboard)
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access admin dashboard');
            return $this->redirect(['site/index']);
        }

        $user_array = Yii::$app->session->get('user_array');
        $user_role_id = $user_array['role_id'] ?? null;

        $session_id = Yii::$app->Component->ActiveSession();

        // Get filter parameters
        $filter_status = Yii::$app->request->get('status', 'all');
        $filter_gateway = Yii::$app->request->get('gateway', 'all');
        $filter_approval = Yii::$app->request->get('approval', 'all');
        $filter_date_from = Yii::$app->request->get('date_from', date('Y-m-01')); // First day of current month
        $filter_date_to = Yii::$app->request->get('date_to', date('Y-m-d')); // Today

        // Get overall statistics
        try {
            $stats = [
                'total_transactions' => Yii::$app->db->createCommand("
                    SELECT COUNT(*) FROM online_payment_transactions 
                    WHERE school_id = :school_id AND session_id = :session_id
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $session_id
                ])->queryScalar(),

                'completed_transactions' => Yii::$app->db->createCommand("
                    SELECT COUNT(*) FROM online_payment_transactions 
                    WHERE school_id = :school_id AND session_id = :session_id AND status = 'completed'
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $session_id
                ])->queryScalar(),

                'pending_transactions' => Yii::$app->db->createCommand("
                    SELECT COUNT(*) FROM online_payment_transactions 
                    WHERE school_id = :school_id AND session_id = :session_id AND status = 'pending'
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $session_id
                ])->queryScalar(),

                'failed_transactions' => Yii::$app->db->createCommand("
                    SELECT COUNT(*) FROM online_payment_transactions 
                    WHERE school_id = :school_id AND session_id = :session_id AND status = 'failed'
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $session_id
                ])->queryScalar(),

                'total_amount' => Yii::$app->db->createCommand("
                    SELECT COALESCE(SUM(amount), 0) FROM online_payment_transactions 
                    WHERE school_id = :school_id AND session_id = :session_id AND status = 'completed'
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $session_id
                ])->queryScalar(),

                'pending_approvals_count' => Yii::$app->db->createCommand("
                    SELECT COUNT(*) FROM fee_payments 
                    WHERE school_id = :school_id AND session_id = :session_id AND approval_status = 'pending_approval'
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $session_id
                ])->queryScalar(),

                'pending_approvals_amount' => Yii::$app->db->createCommand("
                    SELECT COALESCE(SUM(amount_paid), 0) FROM fee_payments 
                    WHERE school_id = :school_id AND session_id = :session_id AND approval_status = 'pending_approval'
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $session_id
                ])->queryScalar(),

                'approved_amount' => Yii::$app->db->createCommand("
                    SELECT COALESCE(SUM(amount_paid), 0) FROM fee_payments 
                    WHERE school_id = :school_id AND session_id = :session_id 
                    AND payment_mode = 'online' AND approval_status = 'approved'
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $session_id
                ])->queryScalar(),

                'rejected_amount' => Yii::$app->db->createCommand("
                    SELECT COALESCE(SUM(amount_paid), 0) FROM fee_payments 
                    WHERE school_id = :school_id AND session_id = :session_id 
                    AND payment_mode = 'online' AND approval_status = 'rejected'
                ")->bindValues([
                    ':school_id' => $this->school_id,
                    ':session_id' => $session_id
                ])->queryScalar(),
            ];
        } catch (\Exception $e) {
            Yii::error("Error fetching statistics: " . $e->getMessage(), __METHOD__);
            $stats = [
                'total_transactions' => 0,
                'completed_transactions' => 0,
                'pending_transactions' => 0,
                'failed_transactions' => 0,
                'total_amount' => 0,
                'pending_approvals_count' => 0,
                'pending_approvals_amount' => 0,
                'approved_amount' => 0,
                'rejected_amount' => 0,
            ];
        }

        // Get gateway statistics
        try {
            $gateway_stats = Yii::$app->db->createCommand("
                SELECT 
                    gateway,
                    COUNT(*) as transaction_count,
                    COALESCE(SUM(amount), 0) as total_amount,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                    SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed_count
                FROM online_payment_transactions
                WHERE school_id = :school_id AND session_id = :session_id
                GROUP BY gateway
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $session_id
            ])->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching gateway statistics: " . $e->getMessage(), __METHOD__);
            $gateway_stats = [];
        }

        // Get configured gateways
        $configured_gateways = $this->getEnabledPaymentGateways();

        // Build WHERE clause for filtered transactions
        $where_conditions = ["school_id = :school_id", "session_id = :session_id"];
        $params = [':school_id' => $this->school_id, ':session_id' => $session_id];

        if ($filter_status !== 'all') {
            $where_conditions[] = "status = :status";
            $params[':status'] = $filter_status;
        }

        if ($filter_gateway !== 'all') {
            $where_conditions[] = "gateway = :gateway";
            $params[':gateway'] = $filter_gateway;
        }

        if (!empty($filter_date_from)) {
            $where_conditions[] = "DATE(created_at) >= :date_from";
            $params[':date_from'] = $filter_date_from;
        }

        if (!empty($filter_date_to)) {
            $where_conditions[] = "DATE(created_at) <= :date_to";
            $params[':date_to'] = $filter_date_to;
        }

        $where_clause = implode(' AND ', $where_conditions);

        // Get all online payment transactions with filters
        try {
            $all_transactions = Yii::$app->db->createCommand("
                SELECT 
                    opt.id,
                    opt.student_id,
                    opt.amount,
                    opt.gateway,
                    opt.status,
                    opt.gateway_transaction_id,
                    opt.ip_address,
                    opt.created_at,
                    opt.completed_at,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    s.admission_no,
                    s.roll_no,
                    c.class_name,
                    sec.section_name
                FROM online_payment_transactions opt
                LEFT JOIN students s ON opt.student_id = s.student_id
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN sections sec ON s.section_id = sec.id
                WHERE {$where_clause}
                ORDER BY opt.created_at DESC
                LIMIT 50
            ")->bindValues($params)->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching transactions: " . $e->getMessage(), __METHOD__);
            $all_transactions = [];
        }

        // Get recent successful payments (last 20)
        try {
            $recent_payments = Yii::$app->db->createCommand("
                SELECT 
                    fp.payment_id,
                    fp.receipt_number,
                    fp.student_id,
                    fp.amount_paid,
                    fp.payment_date,
                    fp.payment_mode,
                    fp.gateway,
                    fp.transaction_id,
                    fp.approval_status,
                    fp.approved_at,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    s.admission_no,
                    CONCAT(approver.first_name, ' ', approver.last_name) as approved_by_name
                FROM fee_payments fp
                LEFT JOIN students s ON fp.student_id = s.student_id
                LEFT JOIN system_users approver ON fp.approved_by = approver.id
                WHERE fp.school_id = :school_id 
                AND fp.session_id = :session_id
                AND fp.payment_mode = 'online'
                AND fp.status = 'success'
                ORDER BY fp.payment_date DESC, fp.created_at DESC
                LIMIT 20
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $session_id
            ])->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching recent payments: " . $e->getMessage(), __METHOD__);
            $recent_payments = [];
        }

        // Get pending approvals
        try {
            $pending_approvals = Yii::$app->db->createCommand("
                SELECT 
                    fp.payment_id,
                    fp.receipt_number,
                    fp.student_id,
                    fp.amount_paid,
                    fp.payment_date,
                    fp.gateway,
                    fp.transaction_id,
                    fp.created_at,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    s.admission_no,
                    c.class_name,
                    sec.section_name
                FROM fee_payments fp
                LEFT JOIN students s ON fp.student_id = s.student_id
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN sections sec ON s.section_id = sec.id
                WHERE fp.school_id = :school_id 
                AND fp.session_id = :session_id
                AND fp.approval_status = 'pending_approval'
                ORDER BY fp.created_at DESC
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $session_id
            ])->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching pending approvals: " . $e->getMessage(), __METHOD__);
            $pending_approvals = [];
        }

        // Log activity
        Yii::$app->Component->Activitylog(
            'Viewed online payments admin dashboard',
            'view',
            null,
            'online_payments_admin',
            [
                'total_transactions' => $stats['total_transactions'],
                'pending_approvals' => $stats['pending_approvals_count']
            ]
        );

        return $this->render('admin_dashboard', [
            'stats' => $stats,
            'gateway_stats' => $gateway_stats,
            'configured_gateways' => $configured_gateways,
            'all_transactions' => $all_transactions,
            'recent_payments' => $recent_payments,
            'pending_approvals' => $pending_approvals,
            'filter_status' => $filter_status,
            'filter_gateway' => $filter_gateway,
            'filter_approval' => $filter_approval,
            'filter_date_from' => $filter_date_from,
            'filter_date_to' => $filter_date_to,
        ]);
    }

    /**
     * View all pending approvals - Admin view
     */
    public function actionPendingapprovals()
    {
        // Check permissions - Module ID 124 (Online Payments), Feature ID 6 (Pending Approvals)
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'You do not have permission to view pending approvals');
            return $this->redirect(['site/index']);
        }

        $user_array = Yii::$app->session->get('user_array');
        $user_role_id = $user_array['role_id'] ?? null;

        $session_id = Yii::$app->Component->ActiveSession();

        // Get all pending approvals for the school
        try {
            $pending_payments = Yii::$app->db->createCommand("
                SELECT 
                    fp.payment_id,
                    fp.receipt_number,
                    fp.amount_paid,
                    fp.payment_date,
                    fp.payment_time,
                    fp.payment_mode,
                    COALESCE(fp.transaction_id, '') as transaction_id,
                    fp.status,
                    COALESCE(fp.gateway, fp.payment_mode) as gateway,
                    fp.approval_status,
                    fp.created_at,
                    fp.student_id,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    s.admission_no,
                    s.roll_no,
                    c.class_name,
                    sec.section_name,
                    fm.name as fee_name
                FROM fee_payments fp
                LEFT JOIN students s ON fp.student_id = s.student_id
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN sections sec ON s.section_id = sec.id
                LEFT JOIN fee_structure fs ON fp.fee_structure_id = fs.fee_structure_id
                LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
                WHERE fp.school_id = :school_id
                AND fp.session_id = :session_id
                AND fp.approval_status = 'pending_approval'
                ORDER BY fp.created_at DESC
            ")->bindValues([
                ':school_id' => $this->school_id,
                ':session_id' => $session_id
            ])->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching pending approvals: " . $e->getMessage(), __METHOD__);
            $pending_payments = [];
        }

        // Log activity
        Yii::$app->Component->Activitylog(
            'Viewed pending payment approvals',
            'view',
            null,
            'online_payments',
            [
                'pending_count' => count($pending_payments)
            ]
        );

        return $this->render('pending_approvals', [
            'pending_payments' => $pending_payments
        ]);
    }

    /**
     * Save or Update Payment Gateway Settings
     */
    public function actionSavegatewaysettings()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Check permissions - Module ID 124 (Online Payments), Feature ID 7 (Gateway Settings/Edit)
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_edit'] == '0') {
            return ['success' => false, 'message' => 'You do not have permission to modify gateway settings'];
        }

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $user_array = Yii::$app->session->get('user_array');
        $user_id = $user_array['id'] ?? null;
        $user_name = ($user_array['first_name'] ?? '') . ' ' . ($user_array['last_name'] ?? '');

        // Get all POST data
        $postData = Yii::$app->request->post();

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $saved_count = 0;
            $updated_count = 0;
            $created_count = 0;
            $changes = [];
            $gateway_updates = [];

            foreach ($postData as $key => $value) {
                // Skip CSRF token and other non-setting fields
                if ($key === '_csrf' || empty($key)) {
                    continue;
                }

                // Handle checkbox values
                $original_value = $value;
                if (strpos($key, '_enabled') !== false) {
                    $value = isset($postData[$key]) ? '1' : '0';
                }

                // Get existing value
                $existingData = Yii::$app->db->createCommand(
                    "SELECT id, setting_value FROM api_settings 
                     WHERE school_id = :school_id AND setting_key = :key"
                )->bindValues([
                    ':school_id' => $this->school_id,
                    ':key' => $key
                ])->queryOne();

                // Determine gateway name from key
                $gateway_name = ucfirst(explode('_', $key)[0]);

                if ($existingData) {
                    // Check if value actually changed
                    if ($existingData['setting_value'] !== $value) {
                        // Update existing setting
                        Yii::$app->db->createCommand()->update('api_settings', [
                            'setting_value' => $value,
                            'updated_at' => date('Y-m-d H:i:s'),
                            'updated_by' => $user_id
                        ], [
                            'id' => $existingData['id']
                        ])->execute();

                        // Track the change
                        $field_name = str_replace('_', ' ', ucwords(str_replace($gateway_name . '_', '', $key)));
                        $changes[] = [
                            'gateway' => $gateway_name,
                            'field' => $field_name,
                            'old_value' => $this->maskSensitiveValue($key, $existingData['setting_value']),
                            'new_value' => $this->maskSensitiveValue($key, $value),
                            'action' => 'updated'
                        ];

                        if (!isset($gateway_updates[$gateway_name])) {
                            $gateway_updates[$gateway_name] = 0;
                        }
                        $gateway_updates[$gateway_name]++;
                        $updated_count++;
                    }
                } else {
                    // Insert new setting
                    Yii::$app->db->createCommand()->insert('api_settings', [
                        'school_id' => $this->school_id,
                        'setting_key' => $key,
                        'setting_value' => $value,
                        'created_at' => date('Y-m-d H:i:s'),
                        'created_by' => $user_id
                    ])->execute();

                    // Track the new field
                    $field_name = str_replace('_', ' ', ucwords(str_replace($gateway_name . '_', '', $key)));
                    $changes[] = [
                        'gateway' => $gateway_name,
                        'field' => $field_name,
                        'value' => $this->maskSensitiveValue($key, $value),
                        'action' => 'created'
                    ];

                    if (!isset($gateway_updates[$gateway_name])) {
                        $gateway_updates[$gateway_name] = 0;
                    }
                    $gateway_updates[$gateway_name]++;
                    $created_count++;
                }

                $saved_count++;
            }

            $transaction->commit();

            // Prepare detailed log message
            $log_details = [
                'total_fields' => $saved_count,
                'updated_fields' => $updated_count,
                'created_fields' => $created_count,
                'gateways_affected' => array_keys($gateway_updates),
                'gateway_field_counts' => $gateway_updates,
                'changes' => $changes,
                'school_id' => $this->school_id,
                'updated_by' => $user_name,
                'timestamp' => date('Y-m-d H:i:s')
            ];

            // Log detailed activity
            Yii::$app->Component->Activitylog(
                'Updated payment gateway settings',
                'update',
                null,
                'payment_gateway_settings',
                $log_details
            );

            // Also log to Yii logger for detailed tracking
            Yii::info("Payment Gateway Settings Updated: " . json_encode($log_details, JSON_PRETTY_PRINT), __METHOD__);

            // Prepare summary for response
            $gateway_summary = [];
            foreach ($gateway_updates as $gateway => $count) {
                $gateway_summary[] = "$gateway ($count fields)";
            }

            return [
                'success' => true,
                'message' => "Payment gateway settings saved successfully!",
                'details' => [
                    'total_processed' => $saved_count,
                    'updated' => $updated_count,
                    'created' => $created_count,
                    'gateways' => implode(', ', array_keys($gateway_updates)),
                    'gateway_summary' => $gateway_summary,
                    'changes_count' => count($changes)
                ]
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Failed to save gateway settings: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to save settings: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Mask sensitive values for logging
     */
    private function maskSensitiveValue($key, $value)
    {
        $sensitive_keywords = ['key', 'secret', 'password', 'token', 'salt', 'hash'];

        foreach ($sensitive_keywords as $keyword) {
            if (stripos($key, $keyword) !== false) {
                if (strlen($value) <= 4) {
                    return '****';
                }
                return substr($value, 0, 4) . '****' . substr($value, -4);
            }
        }

        return $value;
    }

    /**
     * Filter Transactions (AJAX)
     */
    public function actionFilterTransactions()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Check permissions
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_view'] == '0') {
            return [
                'success' => false,
                'message' => 'You do not have permission to view transactions',
                'transactions' => []
            ];
        }

        $session_id = Yii::$app->Component->ActiveSession();

        // Get filter parameters
        $filter_status = Yii::$app->request->get('status', 'all');
        $filter_gateway = Yii::$app->request->get('gateway', 'all');
        $filter_date_from = Yii::$app->request->get('date_from', date('Y-m-01'));
        $filter_date_to = Yii::$app->request->get('date_to', date('Y-m-d'));

        // Build WHERE clause for filtered transactions
        $where_conditions = ["opt.school_id = :school_id", "opt.session_id = :session_id"];
        $params = [':school_id' => $this->school_id, ':session_id' => $session_id];

        if ($filter_status !== 'all') {
            $where_conditions[] = "opt.status = :status";
            $params[':status'] = $filter_status;
        }

        if ($filter_gateway !== 'all') {
            $where_conditions[] = "opt.gateway = :gateway";
            $params[':gateway'] = $filter_gateway;
        }

        if (!empty($filter_date_from)) {
            $where_conditions[] = "DATE(opt.created_at) >= :date_from";
            $params[':date_from'] = $filter_date_from;
        }

        if (!empty($filter_date_to)) {
            $where_conditions[] = "DATE(opt.created_at) <= :date_to";
            $params[':date_to'] = $filter_date_to;
        }

        $where_clause = implode(' AND ', $where_conditions);

        // Get filtered transactions
        try {
            $transactions = Yii::$app->db->createCommand("
                SELECT 
                    opt.id,
                    opt.student_id,
                    opt.amount,
                    opt.gateway,
                    opt.status,
                    opt.gateway_transaction_id,
                    opt.ip_address,
                    opt.created_at,
                    opt.completed_at,
                    CONCAT(s.first_name, ' ', s.last_name) as student_name,
                    s.admission_no,
                    s.roll_no,
                    c.class_name,
                    sec.section_name
                FROM online_payment_transactions opt
                LEFT JOIN students s ON opt.student_id = s.student_id
                LEFT JOIN classes c ON s.class_id = c.id
                LEFT JOIN sections sec ON s.section_id = sec.id
                WHERE {$where_clause}
                ORDER BY opt.created_at DESC
                LIMIT 100
            ")->bindValues($params)->queryAll();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Filtered online payment transactions',
                'view',
                null,
                'online_payments_admin',
                [
                    'filters' => [
                        'status' => $filter_status,
                        'gateway' => $filter_gateway,
                        'date_from' => $filter_date_from,
                        'date_to' => $filter_date_to
                    ],
                    'results_count' => count($transactions)
                ]
            );

            return [
                'success' => true,
                'transactions' => $transactions,
                'count' => count($transactions),
                'filters_applied' => [
                    'status' => $filter_status,
                    'gateway' => $filter_gateway,
                    'date_from' => $filter_date_from,
                    'date_to' => $filter_date_to
                ]
            ];
        } catch (\Exception $e) {
            Yii::error("Error filtering transactions: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Error filtering transactions: ' . $e->getMessage(),
                'transactions' => []
            ];
        }
    }

    /**
     * Get Payment Gateway Settings with structure for modal
     */
    public function actionGetgatewaysettings()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Check permissions - Module ID 124 (Online Payments), Feature ID 7 (Gateway Settings/View)
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_view'] == '0') {
            return [
                'success' => false,
                'message' => 'You do not have permission to view gateway settings',
                'data' => [],
                'structured' => []
            ];
        }

        try {
            $settings = Yii::$app->db->createCommand(
                "SELECT setting_key, setting_value 
                 FROM api_settings 
                 WHERE school_id = :school_id"
            )->bindValue(':school_id', $this->school_id)->queryAll();

            $data = [];
            foreach ($settings as $setting) {
                $data[$setting['setting_key']] = $setting['setting_value'];
            }

            // Structure the settings by gateway
            $structured = [
                'stripe' => [
                    'enabled' => $data['stripe_enabled'] ?? '0',
                    'publishable_key' => $data['stripe_publishable_key'] ?? '',
                    'secret_key' => $data['stripe_secret_key'] ?? '',
                    'webhook_secret' => $data['stripe_webhook_secret'] ?? '',
                ],
                'easypaisa' => [
                    'enabled' => $data['easypaisa_enabled'] ?? '0',
                    'merchant_id' => $data['easypaisa_merchant_id'] ?? '',
                    'merchant_key' => $data['easypaisa_merchant_key'] ?? '',
                    'store_id' => $data['easypaisa_store_id'] ?? '',
                ],
                'jazzcash' => [
                    'enabled' => $data['jazzcash_enabled'] ?? '0',
                    'merchant_id' => $data['jazzcash_merchant_id'] ?? '',
                    'password' => $data['jazzcash_password'] ?? '',
                    'salt' => $data['jazzcash_salt'] ?? '',
                ],
                'meezan' => [
                    'enabled' => $data['meezan_enabled'] ?? '0',
                    'merchant_id' => $data['meezan_merchant_id'] ?? '',
                    'merchant_key' => $data['meezan_merchant_key'] ?? '',
                    'terminal_id' => $data['meezan_terminal_id'] ?? '',
                ],
                'facebook' => [
                    'leads_enabled' => $data['facebook_leads_enabled'] ?? '0',
                    'verify_token' => $data['facebook_verify_token'] ?? '',
                    'page_id' => $data['facebook_page_id'] ?? '',
                    'app_id' => $data['facebook_app_id'] ?? '',
                    'app_secret' => $data['facebook_app_secret'] ?? '',
                    'access_token' => $data['facebook_access_token'] ?? '',
                    'api_version' => $data['facebook_api_version'] ?? '',
                    'default_assigned_to' => $data['facebook_default_assigned_to'] ?? '',
                    'default_lead_status' => $data['facebook_default_lead_status'] ?? '',
                    'default_lead_source' => $data['facebook_default_lead_source'] ?? '',
                    'default_lead_score' => $data['facebook_default_lead_score'] ?? '',
                    'notes_template' => $data['facebook_notes_template'] ?? '',
                ]
            ];

            return [
                'success' => true,
                'data' => $data,
                'structured' => $structured
            ];
        } catch (\Exception $e) {
            Yii::error("Failed to fetch gateway settings: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to fetch settings: ' . $e->getMessage(),
                'data' => [],
                'structured' => []
            ];
        }
    }

    /**
     * Delete a specific Payment Gateway Setting
     */
    public function actionDeletegatewaysetting()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Check permissions - Module ID 124 (Online Payments), Feature ID 7 (Gateway Settings/Delete)
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_delete'] == '0') {
            return ['success' => false, 'message' => 'You do not have permission to delete gateway settings'];
        }

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $setting_key = Yii::$app->request->post('setting_key');

        if (empty($setting_key)) {
            return ['success' => false, 'message' => 'Setting key is required'];
        }

        try {
            $deleted = Yii::$app->db->createCommand()->delete('api_settings', [
                'school_id' => $this->school_id,
                'setting_key' => $setting_key
            ])->execute();

            if ($deleted > 0) {
                // Log activity
                Yii::$app->Component->Activitylog(
                    "Deleted payment gateway setting: $setting_key",
                    'delete',
                    null,
                    'payment_gateway_settings',
                    [
                        'setting_key' => $setting_key,
                        'school_id' => $this->school_id
                    ]
                );

                return [
                    'success' => true,
                    'message' => 'Setting deleted successfully'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Setting not found'
                ];
            }
        } catch (\Exception $e) {
            Yii::error("Failed to delete gateway setting: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Failed to delete setting: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Gateway Settings Management Page
     */
    public function actionSettings()
    {
        // Check permissions - Module ID 124 (Online Payments), Feature ID 7 (Gateway Settings)
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'You do not have permission to access gateway settings');
            return $this->redirect(['site/index']);
        }

        $user_array = Yii::$app->session->get('user_array');
        $user_role_id = $user_array['role_id'] ?? null;

        return $this->render('/config/system_info');
    }

    /**
     * Stripe Checkout Page
     */
    public function actionStripeCheckout()
    {
        // Check permissions - Module ID 124 (Online Payments), Feature ID 2 (Process Payment)
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_add'] == '0') {
            Yii::$app->session->setFlash('toast', 'You do not have permission to process payments');
            return $this->redirect(['site/index']);
        }

        $transaction_id = Yii::$app->request->get('transaction_id');

        if (!$transaction_id) {
            Yii::$app->session->setFlash('toast', 'Invalid transaction ID');
            return $this->redirect(['students/index']);
        }

        // Get transaction details
        $transaction = Yii::$app->db->createCommand(
            "SELECT * FROM online_payment_transactions WHERE id = :id AND school_id = :school_id"
        )->bindValues([
            ':id' => $transaction_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$transaction) {
            Yii::$app->session->setFlash('toast', 'Transaction not found');
            return $this->redirect(['students/index']);
        }

        // Check if transaction is still pending
        if ($transaction['status'] !== 'pending') {
            Yii::$app->session->setFlash('toast', 'This transaction has already been processed');
            return $this->redirect(['onlinepayments/dashboard', 'student_id' => $transaction['student_id']]);
        }

        // Get student details with class and section
        $student = Yii::$app->db->createCommand(
            "SELECT 
                s.student_id, 
                CONCAT(s.first_name, ' ', s.last_name) as student_name, 
                s.email, 
                s.mobile_number,
                c.class_name,
                sec.section_name
             FROM students s
             LEFT JOIN classes c ON s.class_id = c.id
             LEFT JOIN sections sec ON s.section_id = sec.id
             WHERE s.student_id = :id AND s.school_id = :school_id"
        )->bindValues([
            ':id' => $transaction['student_id'],
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$student) {
            Yii::$app->session->setFlash('toast', 'Student not found');
            return $this->redirect(['students/index']);
        }

        // Get Stripe settings
        $settings = $this->getGatewaySettings('stripe');

        if (empty($settings['publishable_key'])) {
            Yii::$app->session->setFlash('error', 'Stripe is not properly configured');
            return $this->redirect(['onlinepayments/dashboard', 'student_id' => $transaction['student_id']]);
        }

        // Get selected fees details with fee group
        $selected_fees = json_decode($transaction['selected_fees'], true);
        $fee_details = [];

        if (is_array($selected_fees) && !empty($selected_fees)) {
            foreach ($selected_fees as $fee_id) {
                $fee = Yii::$app->db->createCommand(
                    "SELECT 
                        fs.*, 
                        COALESCE(fm.name, 'Fee Payment') as fee_name,
                        fg.name as fee_group_name
                     FROM fee_structure fs
                     LEFT JOIN fee_master fm ON fs.fee_master_id = fm.fee_master_id
                     LEFT JOIN fee_group fg ON fm.fee_group_id = fg.fee_group_id
                     WHERE fs.fee_structure_id = :id"
                )->bindValue(':id', $fee_id)->queryOne();

                if ($fee) {
                    $fee_details[] = $fee;
                }
            }
        }

        // Log activity
        Yii::$app->Component->Activitylog(
            'Accessed Stripe checkout page',
            'view',
            $student['student_id'],
            'stripe_checkout',
            [
                'transaction_id' => $transaction_id,
                'amount' => $transaction['amount']
            ]
        );

        return $this->render('stripe-checkout', [
            'transaction' => $transaction,
            'student' => $student,
            'settings' => $settings,
            'fee_details' => $fee_details
        ]);
    }

    /**
     * Process EasyPaisa Payment API
     */
    public function actionProcessEasypaisaPayment()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Check permissions
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;
        if (!$permissions || $permissions['can_add'] == '0') {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $rawBody = Yii::$app->request->getRawBody();
        $data = json_decode($rawBody, true);

        $transaction_id = $data['transaction_id'] ?? null;
        $mobile_number = $data['mobile_number'] ?? null;

        if (!$transaction_id || !$mobile_number) {
            return ['success' => false, 'message' => 'Missing required parameters'];
        }

        // Get settings
        $settings = $this->getGatewaySettings('easypaisa');

        /* PRODUCTION IMPLEMENTATION:
        // Use EasyPaisa API
        $easypaisa_url = 'https://easypay.easypaisa.com.pk/api/v1/transaction/initiate';
        
        $payload = [
            'storeId' => $settings['store_id'],
            'merchantId' => $settings['merchant_id'],
            'amount' => $data['amount'],
            'mobileAccountNo' => $mobile_number,
            'transactionId' => 'TXN-' . $transaction_id,
            'emailAddress' => $data['email'] ?? '',
        ];
        
        $hash = hash_hmac('sha256', json_encode($payload), $settings['merchant_key']);
        
        $ch = curl_init($easypaisa_url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: ' . $hash
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        $apiResult = json_decode($response, true);
        curl_close($ch);
        
        if ($apiResult['responseCode'] === '0000') {
            return [
                'success' => true,
                'transaction_ref' => $apiResult['transactionReference'],
                'message' => 'OTP sent to your mobile number'
            ];
        }
        */

        // TEMPORARY: Simulate successful API call for testing
        return [
            'success' => true,
            'transaction_ref' => 'EP-' . time() . '-' . $transaction_id,
            'message' => 'OTP sent successfully'
        ];
    }

    /**
     * Verify EasyPaisa OTP
     */
    public function actionVerifyEasypaisaOtp()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $rawBody = Yii::$app->request->getRawBody();
        $data = json_decode($rawBody, true);

        $transaction_ref = $data['transaction_ref'] ?? null;
        $otp = $data['otp'] ?? null;

        if (!$transaction_ref || !$otp) {
            return ['success' => false, 'message' => 'Missing parameters'];
        }

        // Get settings
        $settings = $this->getGatewaySettings('easypaisa');

        /* PRODUCTION IMPLEMENTATION:
        $easypaisa_url = 'https://easypay.easypaisa.com.pk/api/v1/transaction/verify';
        
        $payload = [
            'transactionReference' => $transaction_ref,
            'otp' => $otp
        ];
        
        // Call API...
        */

        // TEMPORARY: Simulate successful verification
        return [
            'success' => true,
            'message' => 'Payment verified successfully',
            'transaction_id' => 'EP-' . uniqid()
        ];
    }

    /**
     * Process JazzCash Payment API
     */
    public function actionProcessJazzcashPayment()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Check permissions
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;
        if (!$permissions || $permissions['can_add'] == '0') {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $rawBody = Yii::$app->request->getRawBody();
        $data = json_decode($rawBody, true);

        $transaction_id = $data['transaction_id'] ?? null;
        $mobile_number = $data['mobile_number'] ?? null;
        $cnic = $data['cnic'] ?? null;

        if (!$transaction_id || !$mobile_number || !$cnic) {
            return ['success' => false, 'message' => 'Missing required parameters'];
        }

        // Get settings
        $settings = $this->getGatewaySettings('jazzcash');

        /* PRODUCTION IMPLEMENTATION:
        // JazzCash API Integration
        $jazzcash_url = 'https://payments.jazzcash.com.pk/ApplicationAPI/API/Payment/DoMWalletTransaction';
        
        $dateTime = date('YmdHis');
        $expiryDateTime = date('YmdHis', strtotime('+1 hour'));
        
        $postData = [
            'pp_Version' => '1.1',
            'pp_TxnType' => 'MWALLET',
            'pp_MerchantID' => $settings['merchant_id'],
            'pp_Password' => $settings['password'],
            'pp_TxnRefNo' => 'TXN-' . $transaction_id,
            'pp_Amount' => $data['amount'] * 100, // Convert to paisa
            'pp_TxnCurrency' => 'PKR',
            'pp_TxnDateTime' => $dateTime,
            'pp_TxnExpiryDateTime' => $expiryDateTime,
            'pp_BillReference' => 'FEE-' . $transaction_id,
            'pp_Description' => 'School Fee Payment',
            'pp_MobileNumber' => $mobile_number,
            'pp_CNIC' => str_replace('-', '', $cnic),
            'pp_SecureHash' => ''
        ];
        
        // Generate secure hash
        $sortedValues = implode('&', $postData);
        $postData['pp_SecureHash'] = hash_hmac('sha256', $sortedValues, $settings['salt']);
        
        // Call JazzCash API
        $ch = curl_init($jazzcash_url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        $apiResult = json_decode($response, true);
        curl_close($ch);
        
        if ($apiResult['pp_ResponseCode'] === '000') {
            return [
                'success' => true,
                'transaction_ref' => $apiResult['pp_TxnRefNo']
            ];
        }
        */

        // TEMPORARY: Simulate successful API call
        return [
            'success' => true,
            'transaction_ref' => 'JC-' . time() . '-' . $transaction_id,
            'message' => 'USSD code sent to your mobile'
        ];
    }

    /**
     * Verify JazzCash Payment
     */
    public function actionVerifyJazzcashPayment()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $rawBody = Yii::$app->request->getRawBody();
        $data = json_decode($rawBody, true);

        $transaction_ref = $data['transaction_ref'] ?? null;

        if (!$transaction_ref) {
            return ['success' => false, 'message' => 'Missing transaction reference'];
        }

        /* PRODUCTION IMPLEMENTATION:
        // Call JazzCash inquiry API to verify payment status
        $jazzcash_url = 'https://payments.jazzcash.com.pk/ApplicationAPI/API/Payment/DoInquiryTransaction';
        
        $settings = $this->getGatewaySettings('jazzcash');
        // Build inquiry request...
        */

        // TEMPORARY: Simulate successful payment
        return [
            'success' => true,
            'message' => 'Payment completed successfully',
            'transaction_id' => 'JC-' . uniqid()
        ];
    }

    /**
     * Process Meezan Bank Payment API
     */
    public function actionProcessMeezanPayment()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Check permissions
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;
        if (!$permissions || $permissions['can_add'] == '0') {
            return ['success' => false, 'message' => 'Permission denied'];
        }

        $rawBody = Yii::$app->request->getRawBody();
        $data = json_decode($rawBody, true);

        $transaction_id = $data['transaction_id'] ?? null;
        $card_number = $data['card_number'] ?? null;

        if (!$transaction_id || !$card_number) {
            return ['success' => false, 'message' => 'Missing required parameters'];
        }

        // Get transaction
        $transaction = Yii::$app->db->createCommand(
            "SELECT * FROM online_payment_transactions 
             WHERE id = :id AND school_id = :school_id AND status = 'pending'"
        )->bindValues([
            ':id' => $transaction_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$transaction) {
            return ['success' => false, 'message' => 'Transaction not found'];
        }

        // Get settings
        $settings = $this->getGatewaySettings('meezan');

        /* PRODUCTION IMPLEMENTATION:
        // Meezan Bank Payment Gateway API
        $meezan_url = 'https://gateway.meezanbank.com/api/v1/payment/initiate';
        
        $payload = [
            'merchantId' => $settings['merchant_id'],
            'terminalId' => $settings['terminal_id'],
            'amount' => $data['amount'] * 100,
            'currency' => 'PKR',
            'cardNumber' => $card_number,
            'cardHolderName' => $data['card_holder_name'],
            'expiryMonth' => $data['expiry_month'],
            'expiryYear' => $data['expiry_year'],
            'cvv' => $data['cvv'],
            'orderId' => 'ORD-' . $transaction_id,
            'description' => 'School Fee Payment'
        ];
        
        $signature = hash_hmac('sha256', json_encode($payload), $settings['merchant_key']);
        
        $ch = curl_init($meezan_url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'X-Merchant-Signature: ' . $signature
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        $apiResult = json_decode($response, true);
        curl_close($ch);
        
        if ($apiResult['responseCode'] === '00') {
            if (isset($apiResult['requires3DSecure']) && $apiResult['requires3DSecure']) {
                return [
                    'success' => true,
                    'requires_3d_secure' => true,
                    'redirect_url' => $apiResult['redirectUrl']
                ];
            }
        }
        */

        // TEMPORARY: Simulate successful payment
        $meezan_transaction_id = 'MB-' . uniqid();

        // Update transaction
        Yii::$app->db->createCommand()->update('online_payment_transactions', [
            'status' => 'processing',
            'gateway_transaction_id' => $meezan_transaction_id,
            'updated_at' => date('Y-m-d H:i:s')
        ], ['id' => $transaction_id])->execute();

        return [
            'success' => true,
            'transaction_id' => $meezan_transaction_id,
            'message' => 'Payment processed successfully'
        ];
    }

    /**
     * Process Stripe Payment (Server-side)
     */
    public function actionProcessStripePayment()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Check permissions - Module ID 124 (Online Payments), Feature ID 2 (Process Payment)
        $permissions = Yii::$app->Component->CheckPermissions(124, null)[0] ?? null;

        if (!$permissions || $permissions['can_add'] == '0') {
            return ['success' => false, 'message' => 'You do not have permission to process payments'];
        }

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        // Get JSON input
        $rawBody = Yii::$app->request->getRawBody();
        $data = json_decode($rawBody, true);

        $payment_method_id = $data['payment_method_id'] ?? null;
        $transaction_id = $data['transaction_id'] ?? null;
        $amount = $data['amount'] ?? 0;

        if (!$payment_method_id || !$transaction_id) {
            return ['success' => false, 'message' => 'Missing required parameters'];
        }

        // Get transaction
        $transaction = Yii::$app->db->createCommand(
            "SELECT * FROM online_payment_transactions 
             WHERE id = :id AND school_id = :school_id AND status = 'pending'"
        )->bindValues([
            ':id' => $transaction_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$transaction) {
            return ['success' => false, 'message' => 'Transaction not found or already processed'];
        }

        // Get Stripe settings
        $settings = $this->getGatewaySettings('stripe');

        if (empty($settings['secret_key'])) {
            return ['success' => false, 'message' => 'Stripe configuration error'];
        }

        try {
            // In a real implementation, you would use Stripe PHP SDK here
            // For now, we'll simulate a successful payment

            // IMPORTANT: In production, uncomment and use this:
            /*
            require_once 'vendor/autoload.php';
            \Stripe\Stripe::setApiKey($settings['secret_key']);

            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount' => $amount * 100, // Convert to cents
                'currency' => 'pkr', // or your currency
                'payment_method' => $payment_method_id,
                'confirm' => true,
                'description' => 'School Fee Payment - Transaction #' . $transaction_id,
                'metadata' => [
                    'transaction_id' => $transaction_id,
                    'student_id' => $transaction['student_id'],
                    'school_id' => $this->school_id
                ]
            ]);

            if ($paymentIntent->status !== 'succeeded') {
                throw new \Exception('Payment failed');
            }

            $stripe_transaction_id = $paymentIntent->id;
            */

            // TEMPORARY: Simulate successful payment for testing
            $stripe_transaction_id = 'pi_test_' . uniqid();

            // Update transaction as processing
            Yii::$app->db->createCommand()->update('online_payment_transactions', [
                'status' => 'processing',
                'gateway_transaction_id' => $stripe_transaction_id,
                'updated_at' => date('Y-m-d H:i:s')
            ], ['id' => $transaction_id])->execute();

            // Log activity
            Yii::$app->Component->Activitylog(
                'Stripe payment processed successfully',
                'update',
                $transaction['student_id'],
                'stripe_payment',
                [
                    'transaction_id' => $transaction_id,
                    'stripe_transaction_id' => $stripe_transaction_id,
                    'amount' => $amount,
                    'payment_method' => $payment_method_id
                ]
            );

            return [
                'success' => true,
                'message' => 'Payment processed successfully',
                'transaction_id' => $stripe_transaction_id
            ];
        } catch (\Exception $e) {
            Yii::error("Stripe payment failed: " . $e->getMessage(), __METHOD__);

            // Update transaction as failed
            Yii::$app->db->createCommand()->update('online_payment_transactions', [
                'status' => 'failed',
                'updated_at' => date('Y-m-d H:i:s')
            ], ['id' => $transaction_id])->execute();

            return [
                'success' => false,
                'message' => 'Payment processing failed: ' . $e->getMessage()
            ];
        }
    }
}
