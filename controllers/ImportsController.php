<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

class ImportsController extends Controller
{
    public $school_id;
    public $session_id;
    public $user_id;
    public $role_id;

    // Module and Feature IDs
    const MODULE_IMPORTS = 125; // Using Import module for now
    const FEATURE_IMPORTS = 1181; // Using Dashboard feature for permissions

    // Import Types
    const TYPE_STUDENTS = 'students';
    const TYPE_STAFF = 'staff';
    const TYPE_CLASSES = 'classes';
    const TYPE_SECTIONS = 'sections';

    public function init()
    {
        parent::init();
        $this->school_id = Yii::$app->Component->School_id();
        $this->session_id = Yii::$app->Component->ActiveSession();
        $this->user_id = Yii::$app->session->get('user_array')['id'] ?? null;
        $this->role_id = Yii::$app->session->get('user_array')['role_id'] ?? null;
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
        ];
    }

    public function beforeAction($action)
    {
        // Check if user is logged in
        if (Yii::$app->session->has('user_array') == NULL) {
            Yii::$app->session->setFlash('toast', 'Please login to access this page');
            $this->redirect(['site/index']);
            return false;
        }

        $this->enableCsrfValidation = false;
        return parent::beforeAction($action);
    }

    // ========================================
    // DASHBOARD
    // ========================================

    /**
     * Import Dashboard - Main page
     */
    public function actionIndex()
    {
        // Get import statistics
        $stats = $this->getImportStats();

        // Get recent imports
        $recentImports = $this->getRecentImports();

        return $this->render('index', [
            'stats' => $stats,
            'recentImports' => $recentImports,
            'schoolId' => $this->school_id,
            'sessionId' => $this->session_id
        ]);
    }

    /**
     * Get import statistics
     */
    private function getImportStats()
    {
        try {
            return [
                'total_imports' => Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM import_history WHERE school_id = :school_id"
                )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0,

                'successful_imports' => Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM import_history WHERE school_id = :school_id AND status = 'completed'"
                )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0,

                'failed_imports' => Yii::$app->db->createCommand(
                    "SELECT COUNT(*) FROM import_history WHERE school_id = :school_id AND status = 'failed'"
                )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0,

                'students_imported' => Yii::$app->db->createCommand(
                    "SELECT COALESCE(SUM(records_imported), 0) FROM import_history 
                     WHERE school_id = :school_id AND import_type = 'students' AND status = 'completed'"
                )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0,

                'staff_imported' => Yii::$app->db->createCommand(
                    "SELECT COALESCE(SUM(records_imported), 0) FROM import_history 
                     WHERE school_id = :school_id AND import_type = 'staff' AND status = 'completed'"
                )->bindValue(':school_id', $this->school_id)->queryScalar() ?: 0,
            ];
        } catch (\Exception $e) {
            Yii::error("Error fetching import stats: " . $e->getMessage(), __METHOD__);
            return [
                'total_imports' => 0,
                'successful_imports' => 0,
                'failed_imports' => 0,
                'students_imported' => 0,
                'staff_imported' => 0,
            ];
        }
    }

    /**
     * Get recent imports
     */
    private function getRecentImports()
    {
        try {
            return Yii::$app->db->createCommand("
                SELECT 
                    ih.*,
                    CONCAT(su.first_name, ' ', su.last_name) as uploaded_by_name
                FROM import_history ih
                LEFT JOIN system_users su ON ih.uploaded_by = su.id
                WHERE ih.school_id = :school_id
                ORDER BY ih.created_at DESC
                LIMIT 20
            ")->bindValue(':school_id', $this->school_id)->queryAll();
        } catch (\Exception $e) {
            Yii::error("Error fetching recent imports: " . $e->getMessage(), __METHOD__);
            return [];
        }
    }

    // ========================================
    // STUDENT IMPORT
    // ========================================

    /**
     * Student Import Page
     */
    public function actionStudents()
    {
        return $this->render('students', [
            'schoolId' => $this->school_id,
            'sessionId' => $this->session_id
        ]);
    }

    /**
     * Upload and process student import file
     */
    public function actionUploadStudents()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $file = UploadedFile::getInstanceByName('import_file');

            if (!$file) {
                throw new \Exception('No file uploaded');
            }

            // Validate file type
            $allowedExtensions = ['csv', 'xls', 'xlsx'];
            $extension = strtolower($file->extension);

            if (!in_array($extension, $allowedExtensions)) {
                throw new \Exception('Invalid file type. Please upload CSV or Excel file.');
            }

            // Create uploads directory if not exists
            $uploadDir = Yii::getAlias('@app/runtime/imports');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Generate unique filename
            $filename = 'students_' . time() . '_' . uniqid() . '.' . $extension;
            $filepath = $uploadDir . '/' . $filename;

            // Save file
            if (!$file->saveAs($filepath)) {
                throw new \Exception('Failed to save uploaded file');
            }

            // Save a permanent copy of the file
            $savedDir = Yii::getAlias('@app/runtime/imports/saved');
            if (!is_dir($savedDir)) {
                mkdir($savedDir, 0777, true);
            }
            $savedFilename = 'import_students_' . date('Y-m-d_His') . '_' . uniqid() . '.' . $extension;
            $savedFilepath = $savedDir . '/' . $savedFilename;
            copy($filepath, $savedFilepath);

            // Store relative path for database
            $relativeFilePath = 'runtime/imports/saved/' . $savedFilename;

            // Parse file
            $data = $this->parseImportFile($filepath, $extension);

            if (empty($data)) {
                throw new \Exception('No valid data found in file');
            }

            // Create import history record
            $importId = $this->createImportHistory(
                self::TYPE_STUDENTS,
                $file->name, // Original filename
                $relativeFilePath,
                count($data),
                'pending'
            );

            return [
                'success' => true,
                'message' => 'File uploaded successfully',
                'data' => [
                    'import_id' => $importId,
                    'total_records' => count($data),
                    'preview' => array_slice($data, 0, 5),
                    'columns' => !empty($data) ? array_keys($data[0]) : []
                ]
            ];
        } catch (\Exception $e) {
            Yii::error("Upload error: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Process student import
     */
    public function actionProcessStudents()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $importId = Yii::$app->request->post('import_id');
            $mappings = Yii::$app->request->post('mappings', []);

            // Get import record
            $import = Yii::$app->db->createCommand(
                "SELECT * FROM import_history WHERE id = :id AND school_id = :school_id"
            )->bindValues([
                ':id' => $importId,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$import) {
                throw new \Exception('Import record not found');
            }

            // Parse file again
            if (empty($import['file_path'])) {
                throw new \Exception('File path not found in import record');
            }
            $filepath = Yii::getAlias('@app/' . $import['file_path']);
            $extension = pathinfo($import['file_path'], PATHINFO_EXTENSION);
            $data = $this->parseImportFile($filepath, $extension);

            // Update status to processing
            Yii::$app->db->createCommand()->update('import_history', [
                'status' => 'processing',
                'started_at' => date('Y-m-d H:i:s')
            ], ['id' => $importId])->execute();

            // Process records
            $result = $this->processStudentData($data, $mappings);

            // Update import history
            Yii::$app->db->createCommand()->update('import_history', [
                'status' => 'completed',
                'records_imported' => $result['imported'],
                'records_failed' => $result['failed'],
                'error_log' => json_encode($result['errors']),
                'completed_at' => date('Y-m-d H:i:s')
            ], ['id' => $importId])->execute();

            $transaction->commit();

            return [
                'success' => true,
                'message' => "Import completed! {$result['imported']} students imported, {$result['failed']} failed.",
                'data' => $result
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();

            // Update import as failed
            if (isset($importId)) {
                Yii::$app->db->createCommand()->update('import_history', [
                    'status' => 'failed',
                    'error_log' => json_encode(['error' => $e->getMessage()]),
                    'completed_at' => date('Y-m-d H:i:s')
                ], ['id' => $importId])->execute();
            }

            Yii::error("Import error: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Import failed: ' . $e->getMessage()
            ];
        }
    }

    // ========================================
    // HELPER METHODS
    // ========================================

    /**
     * Parse import file (CSV or Excel)
     */
    private function parseImportFile($filepath, $extension)
    {
        $data = [];

        if ($extension === 'csv') {
            // Parse CSV
            if (($handle = fopen($filepath, 'r')) !== false) {
                $headers = fgetcsv($handle);

                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) === count($headers)) {
                        $data[] = array_combine($headers, $row);
                    }
                }

                fclose($handle);
            }
        } else {
            // Parse Excel (requires PHPSpreadsheet)
            // For now, return error - will implement if library is available
            throw new \Exception('Excel import requires PHPSpreadsheet library. Please use CSV format.');
        }

        return $data;
    }

    /**
     * Process student data - Inserts into students, parents, guardians, miscellaneous tables
     */
    private function processStudentData($data, $mappings)
    {
        $imported = 0;
        $failed = 0;
        $errors = [];

        foreach ($data as $index => $row) {
            $transaction = Yii::$app->db->beginTransaction();

            try {
                // Map columns
                $mappedData = [];
                foreach ($mappings as $dbColumn => $fileColumn) {
                    if (isset($row[$fileColumn]) && $row[$fileColumn] !== '') {
                        $mappedData[$dbColumn] = trim($row[$fileColumn]);
                    }
                }

                // Validate required fields
                if (empty($mappedData['first_name'])) {
                    throw new \Exception('First name is required');
                }
                if (empty($mappedData['father_name'])) {
                    throw new \Exception('Father name is required');
                }
                if (empty($mappedData['father_phone'])) {
                    throw new \Exception('Father phone is required');
                }

                // Generate admission number if not provided
                if (empty($mappedData['admission_no'])) {
                    $mappedData['admission_no'] = $this->generateAdmissionNumber();
                }

                // Check for duplicate admission number
                $exists = Yii::$app->db->createCommand(
                    "SELECT student_id FROM students WHERE admission_no = :admission_no AND school_id = :school_id"
                )->bindValues([
                    ':admission_no' => $mappedData['admission_no'],
                    ':school_id' => $this->school_id
                ])->queryScalar();

                if ($exists) {
                    throw new \Exception('Duplicate admission number: ' . $mappedData['admission_no']);
                }

                // Prepare student data for students table
                $studentInsert = [
                    'admission_no' => $mappedData['admission_no'],
                    'roll_no' => $mappedData['roll_no'] ?? null,
                    'class_id' => $mappedData['class_id'] ?? null,
                    'section_id' => $mappedData['section_id'] ?? null,
                    'first_name' => $mappedData['first_name'],
                    'last_name' => $mappedData['last_name'] ?? '',
                    'gender' => $mappedData['gender'] ?? null,
                    'dob' => $mappedData['dob'] ?? null,
                    'religion' => $mappedData['religion'] ?? null,
                    'caste' => $mappedData['caste'] ?? null,
                    'mobile_number' => $mappedData['mobile_number'] ?? null,
                    'email' => $mappedData['email'] ?? null,
                    'admission_date' => $mappedData['admission_date'] ?? date('Y-m-d'),
                    'blood_group_id' => $mappedData['blood_group_id'] ?? null,
                    'height' => $mappedData['height'] ?? null,
                    'weight' => $mappedData['weight'] ?? null,
                    'measurement_date' => $mappedData['measurement_date'] ?? null,
                    'medical_history' => $mappedData['medical_history'] ?? null,
                    'category_id' => $mappedData['category_id'] ?? null,
                    'session_id' => $this->session_id,
                    'school_id' => $this->school_id
                ];

                // Insert student record
                Yii::$app->db->createCommand()->insert('students', $studentInsert)->execute();
                $studentId = Yii::$app->db->getLastInsertID();

                // Insert parent data
                Yii::$app->db->createCommand()->insert('parents', [
                    'student_id' => $studentId,
                    'father_name' => $mappedData['father_name'],
                    'father_phone' => $mappedData['father_phone'],
                    'father_occupation' => $mappedData['father_occupation'] ?? null,
                    'mother_name' => $mappedData['mother_name'] ?? null,
                    'mother_phone' => $mappedData['mother_phone'] ?? null,
                    'mother_occupation' => $mappedData['mother_occupation'] ?? null,
                    'school_id' => $this->school_id
                ])->execute();

                // Insert guardian data
                Yii::$app->db->createCommand()->insert('guardians', [
                    'student_id' => $studentId,
                    'guardian_name' => $mappedData['guardian_name'] ?? $mappedData['father_name'],
                    'guardian_is' => $mappedData['guardian_is'] ?? 'Father',
                    'relation' => $mappedData['guardian_relation'] ?? 'Father',
                    'guardian_phone' => $mappedData['guardian_phone'] ?? $mappedData['father_phone'],
                    'guardian_email' => $mappedData['guardian_email'] ?? null,
                    'guardian_occupation' => $mappedData['guardian_occupation'] ?? null,
                    'guardian_address' => $mappedData['guardian_address'] ?? null,
                    'school_id' => $this->school_id
                ])->execute();

                // Insert miscellaneous data if any fields present
                if (!empty($mappedData['bank_account_number']) || !empty($mappedData['previous_school']) || !empty($mappedData['national_id_number'])) {
                    Yii::$app->db->createCommand()->insert('miscellaneous', [
                        'student_id' => $studentId,
                        'bank_account_number' => $mappedData['bank_account_number'] ?? null,
                        'bank_name' => $mappedData['bank_name'] ?? null,
                        'ifsc_code' => $mappedData['ifsc_code'] ?? null,
                        'national_id_number' => $mappedData['national_id_number'] ?? null,
                        'previous_school' => $mappedData['previous_school'] ?? null,
                        'additional_note' => $mappedData['additional_note'] ?? null,
                        'school_id' => $this->school_id
                    ])->execute();
                }

                $transaction->commit();
                $imported++;
            } catch (\Exception $e) {
                $transaction->rollBack();
                $failed++;
                $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
            }
        }

        return [
            'imported' => $imported,
            'failed' => $failed,
            'errors' => $errors
        ];
    }

    /**
     * Generate admission number
     */
    private function generateAdmissionNumber()
    {
        $year = date('Y');
        $lastNumber = Yii::$app->db->createCommand(
            "SELECT admission_no FROM students WHERE school_id = :school_id AND admission_no LIKE :pattern ORDER BY student_id DESC LIMIT 1"
        )->bindValues([
            ':school_id' => $this->school_id,
            ':pattern' => $year . '%'
        ])->queryScalar();

        if ($lastNumber) {
            $number = intval(substr($lastNumber, -4)) + 1;
        } else {
            $number = 1;
        }

        return $year . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Create import history record
     */
    private function createImportHistory($type, $filename, $filePath, $totalRecords, $status)
    {
        Yii::$app->db->createCommand()->insert('import_history', [
            'import_type' => $type,
            'filename' => $filename,
            'file_path' => $filePath,
            'total_records' => $totalRecords,
            'records_imported' => 0,
            'records_failed' => 0,
            'status' => $status,
            'uploaded_by' => $this->user_id,
            'school_id' => $this->school_id,
            'session_id' => $this->session_id,
            'created_at' => date('Y-m-d H:i:s')
        ])->execute();

        return Yii::$app->db->getLastInsertID();
    }

    /**
     * Download saved import file
     */
    public function actionDownloadFile($id)
    {
        try {
            // Get import history record
            $import = Yii::$app->db->createCommand(
                "SELECT * FROM import_history WHERE id = :id AND school_id = :school_id"
            )->bindValues([
                ':id' => $id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$import) {
                throw new \Exception('Import record not found');
            }

            if (empty($import['file_path'])) {
                throw new \Exception('File not available for download');
            }

            $filePath = Yii::getAlias('@app/' . $import['file_path']);

            if (!file_exists($filePath)) {
                throw new \Exception('File not found on server');
            }

            // Send file for download
            return Yii::$app->response->sendFile($filePath, $import['filename']);
        } catch (\Exception $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
            return $this->redirect(['imports/index']);
        }
    }

    // ========================================
    // STAFF IMPORT
    // ========================================

    /**
     * Staff Import Page
     */
    public function actionStaff()
    {
        return $this->render('staff', [
            'schoolId' => $this->school_id,
            'sessionId' => $this->session_id
        ]);
    }

    /**
     * Upload and process staff import file
     */
    public function actionUploadStaff()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $file = UploadedFile::getInstanceByName('import_file');

            if (!$file) {
                throw new \Exception('No file uploaded');
            }

            // Validate file type
            $allowedExtensions = ['csv', 'xls', 'xlsx'];
            $extension = strtolower($file->extension);

            if (!in_array($extension, $allowedExtensions)) {
                throw new \Exception('Invalid file type. Please upload CSV or Excel file.');
            }

            // Create uploads directory if not exists
            $uploadDir = Yii::getAlias('@app/runtime/imports');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Generate unique filename
            $filename = 'staff_' . time() . '_' . uniqid() . '.' . $extension;
            $filepath = $uploadDir . '/' . $filename;

            // Save file
            if (!$file->saveAs($filepath)) {
                throw new \Exception('Failed to save uploaded file');
            }

            // Save a permanent copy of the file
            $savedDir = Yii::getAlias('@app/runtime/imports/saved');
            if (!is_dir($savedDir)) {
                mkdir($savedDir, 0777, true);
            }
            $savedFilename = 'import_staff_' . date('Y-m-d_His') . '_' . uniqid() . '.' . $extension;
            $savedFilepath = $savedDir . '/' . $savedFilename;
            copy($filepath, $savedFilepath);

            // Store relative path for database
            $relativeFilePath = 'runtime/imports/saved/' . $savedFilename;

            // Parse file
            $data = $this->parseImportFile($filepath, $extension);

            if (empty($data)) {
                throw new \Exception('No valid data found in file');
            }

            // Create import history record
            $importId = $this->createImportHistory(
                self::TYPE_STAFF,
                $file->name, // Original filename
                $relativeFilePath,
                count($data),
                'pending'
            );

            return [
                'success' => true,
                'message' => 'File uploaded successfully',
                'data' => [
                    'import_id' => $importId,
                    'total_records' => count($data),
                    'preview' => array_slice($data, 0, 5),
                    'columns' => !empty($data) ? array_keys($data[0]) : []
                ]
            ];
        } catch (\Exception $e) {
            Yii::error("Upload error: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Process staff import
     */
    public function actionProcessStaff()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $importId = Yii::$app->request->post('import_id');
            $mappings = Yii::$app->request->post('mappings', []);

            // Get import record
            $import = Yii::$app->db->createCommand(
                "SELECT * FROM import_history WHERE id = :id AND school_id = :school_id"
            )->bindValues([
                ':id' => $importId,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$import) {
                throw new \Exception('Import record not found');
            }

            // Parse file again
            if (empty($import['file_path'])) {
                throw new \Exception('File path not found in import record');
            }
            $filepath = Yii::getAlias('@app/' . $import['file_path']);
            $extension = pathinfo($import['file_path'], PATHINFO_EXTENSION);
            $data = $this->parseImportFile($filepath, $extension);

            // Update status to processing
            Yii::$app->db->createCommand()->update('import_history', [
                'status' => 'processing',
                'started_at' => date('Y-m-d H:i:s')
            ], ['id' => $importId])->execute();

            // Process records
            $result = $this->processStaffData($data, $mappings);

            // Update import history
            Yii::$app->db->createCommand()->update('import_history', [
                'status' => 'completed',
                'records_imported' => $result['imported'],
                'records_failed' => $result['failed'],
                'error_log' => json_encode($result['errors']),
                'completed_at' => date('Y-m-d H:i:s')
            ], ['id' => $importId])->execute();

            $transaction->commit();

            return [
                'success' => true,
                'message' => "Import completed! {$result['imported']} staff members imported, {$result['failed']} failed.",
                'data' => $result
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();

            // Update import as failed
            if (isset($importId)) {
                Yii::$app->db->createCommand()->update('import_history', [
                    'status' => 'failed',
                    'error_log' => json_encode(['error' => $e->getMessage()]),
                    'completed_at' => date('Y-m-d H:i:s')
                ], ['id' => $importId])->execute();
            }

            Yii::error("Import error: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Import failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Process staff data - Inserts into staff table
     */
    private function processStaffData($data, $mappings)
    {
        $imported = 0;
        $failed = 0;
        $errors = [];

        foreach ($data as $index => $row) {
            $transaction = Yii::$app->db->beginTransaction();

            try {
                // Map columns
                $mappedData = [];
                foreach ($mappings as $dbColumn => $fileColumn) {
                    if (isset($row[$fileColumn]) && $row[$fileColumn] !== '') {
                        $mappedData[$dbColumn] = trim($row[$fileColumn]);
                    }
                }

                // Validate required fields
                if (empty($mappedData['first_name'])) {
                    throw new \Exception('First name is required');
                }
                if (empty($mappedData['email'])) {
                    throw new \Exception('Email is required');
                }
                if (empty($mappedData['phone'])) {
                    throw new \Exception('Phone number is required');
                }

                // Validate email format
                if (!filter_var($mappedData['email'], FILTER_VALIDATE_EMAIL)) {
                    throw new \Exception('Invalid email format');
                }

                // Check for duplicate email
                $exists = Yii::$app->db->createCommand(
                    "SELECT staff_id FROM staff WHERE email = :email AND school_id = :school_id"
                )->bindValues([
                    ':email' => $mappedData['email'],
                    ':school_id' => $this->school_id
                ])->queryScalar();

                if ($exists) {
                    throw new \Exception('Duplicate email: ' . $mappedData['email']);
                }

                // Validate gender if provided
                if (!empty($mappedData['gender']) && !in_array($mappedData['gender'], ['Male', 'Female', 'Other'])) {
                    throw new \Exception('Invalid gender value. Use: Male, Female, or Other');
                }

                // Validate date format for DOB if provided
                if (!empty($mappedData['dob']) && !$this->isValidDate($mappedData['dob'])) {
                    throw new \Exception('Invalid date of birth format. Use: YYYY-MM-DD');
                }

                // Validate date format for DOJ if provided
                if (!empty($mappedData['doj']) && !$this->isValidDate($mappedData['doj'])) {
                    throw new \Exception('Invalid date of joining format. Use: YYYY-MM-DD');
                }

                // Prepare staff data
                $staffInsert = [
                    'role_id' => $mappedData['role_id'] ?? null,
                    'designation_id' => $mappedData['designation_id'] ?? null,
                    'department_id' => $mappedData['department_id'] ?? null,
                    'first_name' => $mappedData['first_name'],
                    'last_name' => $mappedData['last_name'] ?? '',
                    'father_name' => $mappedData['father_name'] ?? null,
                    'mother_name' => $mappedData['mother_name'] ?? null,
                    'email' => $mappedData['email'],
                    'gender' => $mappedData['gender'] ?? null,
                    'dob' => $mappedData['dob'] ?? null,
                    'doj' => $mappedData['doj'] ?? date('Y-m-d'),
                    'phone' => $mappedData['phone'],
                    'emergency_phone' => $mappedData['emergency_phone'] ?? null,
                    'religion' => $mappedData['religion'] ?? null,
                    'caste' => $mappedData['caste'] ?? null,
                    'blood_group' => $mappedData['blood_group'] ?? null,
                    'medical_history' => $mappedData['medical_history'] ?? null,
                    'marital_status' => $mappedData['marital_status'] ?? null,
                    'current_address' => $mappedData['current_address'] ?? null,
                    'permanent_address' => $mappedData['permanent_address'] ?? null,
                    'pan' => $mappedData['pan'] ?? null,
                    'qualification' => $mappedData['qualification'] ?? null,
                    'experience' => $mappedData['experience'] ?? null,
                    'basic_salary' => $mappedData['basic_salary'] ?? 0,
                    'note' => $mappedData['note'] ?? null,
                    'disable_id' => $mappedData['disable_id'] ?? null,
                    'school_id' => $this->school_id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                // Insert staff record
                Yii::$app->db->createCommand()->insert('staff', $staffInsert)->execute();
                $staffId = Yii::$app->db->getLastInsertID();

                $transaction->commit();
                $imported++;
            } catch (\Exception $e) {
                $transaction->rollBack();
                $failed++;
                $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
            }
        }

        return [
            'imported' => $imported,
            'failed' => $failed,
            'errors' => $errors
        ];
    }

    /**
     * Validate date format (YYYY-MM-DD)
     */
    private function isValidDate($date, $format = 'Y-m-d')
    {
        $d = \DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    // ========================================
    // CLASSES IMPORT
    // ========================================

    /**
     * Classes Import Page
     */
    public function actionClasses()
    {
        return $this->render('classes', [
            'schoolId' => $this->school_id,
            'sessionId' => $this->session_id
        ]);
    }

    /**
     * Upload and process classes import file
     */
    public function actionUploadClasses()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $file = UploadedFile::getInstanceByName('import_file');

            if (!$file) {
                throw new \Exception('No file uploaded');
            }

            // Validate file type
            $allowedExtensions = ['csv', 'xls', 'xlsx'];
            $extension = strtolower($file->extension);

            if (!in_array($extension, $allowedExtensions)) {
                throw new \Exception('Invalid file type. Please upload CSV or Excel file.');
            }

            // Create uploads directory if not exists
            $uploadDir = Yii::getAlias('@app/runtime/imports');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Generate unique filename
            $filename = 'classes_' . time() . '_' . uniqid() . '.' . $extension;
            $filepath = $uploadDir . '/' . $filename;

            // Save file
            if (!$file->saveAs($filepath)) {
                throw new \Exception('Failed to save uploaded file');
            }

            // Save a permanent copy
            $savedDir = Yii::getAlias('@app/runtime/imports/saved');
            if (!is_dir($savedDir)) {
                mkdir($savedDir, 0777, true);
            }
            $savedFilename = 'import_classes_' . date('Y-m-d_His') . '_' . uniqid() . '.' . $extension;
            $savedFilepath = $savedDir . '/' . $savedFilename;
            copy($filepath, $savedFilepath);

            // Store relative path for database
            $relativeFilePath = 'runtime/imports/saved/' . $savedFilename;

            // Parse file
            $data = $this->parseImportFile($filepath, $extension);

            if (empty($data)) {
                throw new \Exception('No valid data found in file');
            }

            // Create import history record
            $importId = $this->createImportHistory(
                self::TYPE_CLASSES,
                $file->name,
                $relativeFilePath,
                count($data),
                'pending'
            );

            return [
                'success' => true,
                'message' => 'File uploaded successfully',
                'data' => [
                    'import_id' => $importId,
                    'total_records' => count($data),
                    'preview' => array_slice($data, 0, 5),
                    'columns' => !empty($data) ? array_keys($data[0]) : []
                ]
            ];
        } catch (\Exception $e) {
            Yii::error("Upload error: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Process classes import
     */
    public function actionProcessClasses()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $importId = Yii::$app->request->post('import_id');
            $mappings = Yii::$app->request->post('mappings', []);

            // Get import record
            $import = Yii::$app->db->createCommand(
                "SELECT * FROM import_history WHERE id = :id AND school_id = :school_id"
            )->bindValues([
                ':id' => $importId,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$import) {
                throw new \Exception('Import record not found');
            }

            // Parse file again
            if (empty($import['file_path'])) {
                throw new \Exception('File path not found in import record');
            }
            $filepath = Yii::getAlias('@app/' . $import['file_path']);
            $extension = pathinfo($import['file_path'], PATHINFO_EXTENSION);
            $data = $this->parseImportFile($filepath, $extension);

            // Update status to processing
            Yii::$app->db->createCommand()->update('import_history', [
                'status' => 'processing',
                'started_at' => date('Y-m-d H:i:s')
            ], ['id' => $importId])->execute();

            // Process records
            $result = $this->processClassesData($data, $mappings);

            // Update import history
            Yii::$app->db->createCommand()->update('import_history', [
                'status' => 'completed',
                'records_imported' => $result['imported'],
                'records_failed' => $result['failed'],
                'error_log' => json_encode($result['errors']),
                'completed_at' => date('Y-m-d H:i:s')
            ], ['id' => $importId])->execute();

            $transaction->commit();

            return [
                'success' => true,
                'message' => "Import completed! {$result['imported']} classes imported, {$result['failed']} failed.",
                'data' => $result
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();

            // Update import as failed
            if (isset($importId)) {
                Yii::$app->db->createCommand()->update('import_history', [
                    'status' => 'failed',
                    'error_log' => json_encode(['error' => $e->getMessage()]),
                    'completed_at' => date('Y-m-d H:i:s')
                ], ['id' => $importId])->execute();
            }

            Yii::error("Import error: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Import failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Process classes data
     */
    private function processClassesData($data, $mappings)
    {
        $imported = 0;
        $failed = 0;
        $errors = [];

        foreach ($data as $index => $row) {
            $transaction = Yii::$app->db->beginTransaction();

            try {
                // Map columns
                $mappedData = [];
                foreach ($mappings as $dbColumn => $fileColumn) {
                    if (isset($row[$fileColumn]) && $row[$fileColumn] !== '') {
                        $mappedData[$dbColumn] = trim($row[$fileColumn]);
                    }
                }

                // Validate required field
                if (empty($mappedData['class_name'])) {
                    throw new \Exception('Class name is required');
                }

                // Check for duplicate class name
                $exists = Yii::$app->db->createCommand(
                    "SELECT id FROM classes WHERE class_name = :class_name AND school_id = :school_id"
                )->bindValues([
                    ':class_name' => $mappedData['class_name'],
                    ':school_id' => $this->school_id
                ])->queryScalar();

                if ($exists) {
                    throw new \Exception('Duplicate class name: ' . $mappedData['class_name']);
                }

                // Prepare class data
                $classInsert = [
                    'class_name' => $mappedData['class_name'],
                    'total_seats' => $mappedData['total_seats'] ?? null,
                    'assets' => $mappedData['assets'] ?? null,
                    'description' => $mappedData['description'] ?? null,
                    'school_id' => $this->school_id
                ];

                // Insert class record
                Yii::$app->db->createCommand()->insert('classes', $classInsert)->execute();

                $transaction->commit();
                $imported++;
            } catch (\Exception $e) {
                $transaction->rollBack();
                $failed++;
                $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
            }
        }

        return [
            'imported' => $imported,
            'failed' => $failed,
            'errors' => $errors
        ];
    }

    // ========================================
    // SECTIONS IMPORT
    // ========================================

    /**
     * Sections Import Page
     */
    public function actionSections()
    {
        return $this->render('sections', [
            'schoolId' => $this->school_id,
            'sessionId' => $this->session_id
        ]);
    }

    /**
     * Upload and process sections import file
     */
    public function actionUploadSections()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $file = UploadedFile::getInstanceByName('import_file');

            if (!$file) {
                throw new \Exception('No file uploaded');
            }

            // Validate file type
            $allowedExtensions = ['csv', 'xls', 'xlsx'];
            $extension = strtolower($file->extension);

            if (!in_array($extension, $allowedExtensions)) {
                throw new \Exception('Invalid file type. Please upload CSV or Excel file.');
            }

            // Create uploads directory if not exists
            $uploadDir = Yii::getAlias('@app/runtime/imports');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Generate unique filename
            $filename = 'sections_' . time() . '_' . uniqid() . '.' . $extension;
            $filepath = $uploadDir . '/' . $filename;

            // Save file
            if (!$file->saveAs($filepath)) {
                throw new \Exception('Failed to save uploaded file');
            }

            // Save a permanent copy
            $savedDir = Yii::getAlias('@app/runtime/imports/saved');
            if (!is_dir($savedDir)) {
                mkdir($savedDir, 0777, true);
            }
            $savedFilename = 'import_sections_' . date('Y-m-d_His') . '_' . uniqid() . '.' . $extension;
            $savedFilepath = $savedDir . '/' . $savedFilename;
            copy($filepath, $savedFilepath);

            // Store relative path for database
            $relativeFilePath = 'runtime/imports/saved/' . $savedFilename;

            // Parse file
            $data = $this->parseImportFile($filepath, $extension);

            if (empty($data)) {
                throw new \Exception('No valid data found in file');
            }

            // Create import history record
            $importId = $this->createImportHistory(
                self::TYPE_SECTIONS,
                $file->name,
                $relativeFilePath,
                count($data),
                'pending'
            );

            return [
                'success' => true,
                'message' => 'File uploaded successfully',
                'data' => [
                    'import_id' => $importId,
                    'total_records' => count($data),
                    'preview' => array_slice($data, 0, 5),
                    'columns' => !empty($data) ? array_keys($data[0]) : []
                ]
            ];
        } catch (\Exception $e) {
            Yii::error("Upload error: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Process sections import
     */
    public function actionProcessSections()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $importId = Yii::$app->request->post('import_id');
            $mappings = Yii::$app->request->post('mappings', []);

            // Get import record
            $import = Yii::$app->db->createCommand(
                "SELECT * FROM import_history WHERE id = :id AND school_id = :school_id"
            )->bindValues([
                ':id' => $importId,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$import) {
                throw new \Exception('Import record not found');
            }

            // Parse file again
            if (empty($import['file_path'])) {
                throw new \Exception('File path not found in import record');
            }
            $filepath = Yii::getAlias('@app/' . $import['file_path']);
            $extension = pathinfo($import['file_path'], PATHINFO_EXTENSION);
            $data = $this->parseImportFile($filepath, $extension);

            // Update status to processing
            Yii::$app->db->createCommand()->update('import_history', [
                'status' => 'processing',
                'started_at' => date('Y-m-d H:i:s')
            ], ['id' => $importId])->execute();

            // Process records
            $result = $this->processSectionsData($data, $mappings);

            // Update import history
            Yii::$app->db->createCommand()->update('import_history', [
                'status' => 'completed',
                'records_imported' => $result['imported'],
                'records_failed' => $result['failed'],
                'error_log' => json_encode($result['errors']),
                'completed_at' => date('Y-m-d H:i:s')
            ], ['id' => $importId])->execute();

            $transaction->commit();

            return [
                'success' => true,
                'message' => "Import completed! {$result['imported']} sections imported, {$result['failed']} failed.",
                'data' => $result
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();

            // Update import as failed
            if (isset($importId)) {
                Yii::$app->db->createCommand()->update('import_history', [
                    'status' => 'failed',
                    'error_log' => json_encode(['error' => $e->getMessage()]),
                    'completed_at' => date('Y-m-d H:i:s')
                ], ['id' => $importId])->execute();
            }

            Yii::error("Import error: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => 'Import failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Process sections data
     */
    private function processSectionsData($data, $mappings)
    {
        $imported = 0;
        $failed = 0;
        $errors = [];

        foreach ($data as $index => $row) {
            $transaction = Yii::$app->db->beginTransaction();

            try {
                // Map columns
                $mappedData = [];
                foreach ($mappings as $dbColumn => $fileColumn) {
                    if (isset($row[$fileColumn]) && $row[$fileColumn] !== '') {
                        $mappedData[$dbColumn] = trim($row[$fileColumn]);
                    }
                }

                // Validate required field
                if (empty($mappedData['section_name'])) {
                    throw new \Exception('Section name is required');
                }

                // Validate section_name length (max 10 characters)
                if (strlen($mappedData['section_name']) > 10) {
                    throw new \Exception('Section name exceeds 10 characters limit');
                }

                // Check for duplicate section name
                $exists = Yii::$app->db->createCommand(
                    "SELECT id FROM sections WHERE section_name = :section_name AND school_id = :school_id"
                )->bindValues([
                    ':section_name' => $mappedData['section_name'],
                    ':school_id' => $this->school_id
                ])->queryScalar();

                if ($exists) {
                    throw new \Exception('Duplicate section name: ' . $mappedData['section_name']);
                }

                // Prepare section data
                $sectionInsert = [
                    'section_name' => $mappedData['section_name'],
                    'description' => $mappedData['description'] ?? null,
                    'school_id' => $this->school_id
                ];

                // Insert section record
                Yii::$app->db->createCommand()->insert('sections', $sectionInsert)->execute();

                $transaction->commit();
                $imported++;
            } catch (\Exception $e) {
                $transaction->rollBack();
                $failed++;
                $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
            }
        }

        return [
            'imported' => $imported,
            'failed' => $failed,
            'errors' => $errors
        ];
    }
}