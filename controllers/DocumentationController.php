<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

class DocumentationController extends Controller
{
    public $school_id;
    private $documentsPath = "school_documentation/";
    private $allowedFileTypes = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'jpg', 'jpeg', 'png', 'gif', 'zip', 'rar', 'mp4', 'avi', 'mov'];
    private $maxFileSize = 52428800; // 50MB

    public function init()
    {
        parent::init();
        $school_id = Yii::$app->Component->School_id();
        $this->school_id = $school_id;

        // Ensure upload directory exists
        $uploadPath = Yii::getAlias('@webroot') . '/' . $this->documentsPath;
        if (!is_dir($uploadPath)) {
            FileHelper::createDirectory($uploadPath, 0777);
        }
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
                    'delete-document' => ['post'],
                    'delete-folder' => ['post'],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        $actions = 'documentation/' . $action->id;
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

    /**
     * Check user permissions for module access
     */
    private function check_permissions($id)
    {
        $permissions = Yii::$app->Component->CheckStudentPermissions($id);

        if ($permissions['can_view'] == '0') {
            Yii::$app->session->setFlash('toast', 'You do not have Permission for this action');
            return $this->redirect(['site/index']);
        }
        return $permissions;
    }

    /**
     * Main documentation index - Folder view with documents
     */
    public function actionIndex()
    {
        $permissions = $this->check_permissions(115);
        $folder_id = Yii::$app->request->get('folder_id', null);

        // Get search and filter parameters
        $search = Yii::$app->request->get('search', '');
        $selectedDocType = Yii::$app->request->get('doc_type', '');
        $dateFrom = Yii::$app->request->get('date_from', '');
        $dateTo = Yii::$app->request->get('date_to', '');

        // Get current user info for role-based filtering
        $current_user = Yii::$app->session->get('user_array');
        $current_user_id = $current_user['id'] ?? null;
        $current_user_role_id = $current_user['role_id'] ?? null;

        // If role_id not in session, query from database
        if ($current_user_id && !$current_user_role_id) {
            $user_info = Yii::$app->db->createCommand(
                "SELECT role_id FROM system_users WHERE id = :user_id"
            )->bindValue(':user_id', $current_user_id)->queryOne();
            $current_user_role_id = $user_info['role_id'] ?? null;
        }

        // Check if user is admin (role_id 1 = Super Admin, 2 = Admin typically)
        $is_admin = in_array($current_user_role_id, [1, 2]);

        // Get all folders with document counts (filtered by access)
        // Show root folders (parent_id IS NULL) or folders within current folder
        $folderQuery = "
            SELECT f.*, 
                COUNT(DISTINCT d.id) as doc_count,
                SUM(d.file_size) as total_size
            FROM documentation_folders f
            LEFT JOIN documentations d ON f.id = d.folder_id 
                AND d.school_id = :school_id
                AND (d.document_type = 'general' OR d.document_type IS NULL";

        if ($current_user_id) {
            $folderQuery .= " OR (d.document_type = 'role_based' AND d.assigned_user_id = :current_user_id)";
        }
        $folderQuery .= ")
            WHERE f.school_id = :school_id";

        // Filter by parent folder - show root folders or sub-folders of current folder
        if ($folder_id) {
            $folderQuery .= " AND f.parent_id = :folder_id";
        } else {
            $folderQuery .= " AND (f.parent_id IS NULL OR f.parent_id = 0)";
        }

        // Filter folders: 
        // - Admins can see all folders
        // - General folders visible to all
        // - Role-based folders: 
        //   * Public: visible to all users with same role_id
        //   * Private: visible only to assigned user or folder creator
        if ($is_admin) {
            // Admins can see all folders - no additional filter needed
        } elseif ($current_user_id) {
            $folderConditions = [];

            // General folders: 
            // - Public: visible to all
            // - Private: visible only to creator
            $generalConditions = [
                "(f.document_type = 'general' AND (f.visibility = 'public' OR f.visibility IS NULL))",
                "(f.document_type = 'general' AND f.visibility = 'private' AND f.created_by = :current_user_id)",
                "(f.document_type IS NULL AND (f.visibility = 'public' OR f.visibility IS NULL))",
                "(f.document_type IS NULL AND f.visibility = 'private' AND f.created_by = :current_user_id)"
            ];
            $folderConditions = array_merge($folderConditions, $generalConditions);

            // Role-based folders
            $roleBasedConditions = [];

            // Public role-based folders: visible to users with same role_id
            if ($current_user_role_id) {
                $roleBasedConditions[] = "(f.visibility = 'public' AND f.role_id = :current_user_role_id)";
            }

            // Private role-based folders: visible only to assigned user or creator
            $roleBasedConditions[] = "(f.visibility = 'private' AND (f.assigned_user_id = :current_user_id OR f.created_by = :current_user_id))";

            // Role-based folders with NULL visibility: treat as private (backward compatibility)
            $roleBasedConditions[] = "(f.visibility IS NULL AND (f.assigned_user_id = :current_user_id OR f.created_by = :current_user_id))";

            if (!empty($roleBasedConditions)) {
                $folderConditions[] = "(f.document_type = 'role_based' AND (" . implode(' OR ', $roleBasedConditions) . "))";
            }

            $folderQuery .= " AND (" . implode(' OR ', $folderConditions) . ")";
        } else {
            // Guests can only see public general folders
            $folderQuery .= " AND ((f.document_type = 'general' OR f.document_type IS NULL) AND (f.visibility = 'public' OR f.visibility IS NULL))";
        }

        $folderQuery .= " GROUP BY f.id ORDER BY f.created_at DESC";

        $folderParams = [':school_id' => $this->school_id];
        // Add current_user_id if it's used in the query (LEFT JOIN or folder filtering)
        if ($current_user_id) {
            // Always add if used in LEFT JOIN (for document counting)
            if (strpos($folderQuery, ':current_user_id') !== false) {
                $folderParams[':current_user_id'] = $current_user_id;
            }
            // Add role_id param if it's used in the query (when role_id exists and we're checking public visibility)
            if ($current_user_role_id && strpos($folderQuery, ':current_user_role_id') !== false) {
                $folderParams[':current_user_role_id'] = $current_user_role_id;
            }
        }
        if ($folder_id) {
            $folderParams[':folder_id'] = $folder_id;
        }

        $folders = Yii::$app->db->createCommand($folderQuery)->bindValues($folderParams)->queryAll();

        // Build query with filters
        $query = "SELECT d.*, 
                         CONCAT(u.first_name, ' ', u.last_name) as uploaded_by_name
                  FROM documentations d
                  LEFT JOIN system_users u ON d.created_by = u.id
                  WHERE d.school_id = :school_id";
        $params = [':school_id' => $this->school_id];

        // Filter by document_type: 
        // - General documents:
        //   * Public: visible to all users
        //   * Private: visible only to document creator
        // - Role-based documents:
        //   * Public: visible to all users with same role_id
        //   * Private: visible only to assigned user or document creator
        $documentConditions = [];

        // General documents
        if ($current_user_id) {
            // Public general documents or documents created by current user
            $documentConditions[] = "(d.document_type = 'general' AND (d.visibility = 'public' OR d.visibility IS NULL))";
            $documentConditions[] = "(d.document_type = 'general' AND d.visibility = 'private' AND d.created_by = :current_user_id)";
            $documentConditions[] = "(d.document_type IS NULL AND (d.visibility = 'public' OR d.visibility IS NULL))";
            $documentConditions[] = "(d.document_type IS NULL AND d.visibility = 'private' AND d.created_by = :current_user_id)";
            // Add current_user_id to params for general private documents
            $params[':current_user_id'] = $current_user_id;
        } else {
            // Guests can only see public general documents
            $documentConditions[] = "((d.document_type = 'general' OR d.document_type IS NULL) AND (d.visibility = 'public' OR d.visibility IS NULL))";
        }

        // Role-based documents
        if ($current_user_id) {
            if ($is_admin) {
                // Admins can see all role-based documents
                $documentConditions[] = "d.document_type = 'role_based'";
            } else {
                // Build role-based document conditions
                $roleBasedConditions = [];

                // Public role-based documents: visible to users with same role_id
                if ($current_user_role_id) {
                    $roleBasedConditions[] = "(d.visibility = 'public' AND d.role_id = :current_user_role_id)";
                    $params[':current_user_role_id'] = $current_user_role_id;
                }

                // Private role-based documents: visible only to assigned user or creator
                $roleBasedConditions[] = "(d.visibility = 'private' AND (d.assigned_user_id = :current_user_id OR d.created_by = :current_user_id))";

                // Role-based documents with NULL visibility: treat as private (backward compatibility)
                $roleBasedConditions[] = "(d.visibility IS NULL AND (d.assigned_user_id = :current_user_id OR d.created_by = :current_user_id))";

                if (!empty($roleBasedConditions)) {
                    $documentConditions[] = "(d.document_type = 'role_based' AND (" . implode(' OR ', $roleBasedConditions) . "))";
                }

                // Ensure current_user_id is in params (might already be added for general documents)
                if (!isset($params[':current_user_id'])) {
                    $params[':current_user_id'] = $current_user_id;
                }
            }
        }

        if (!empty($documentConditions)) {
            $query .= " AND (" . implode(' OR ', $documentConditions) . ")";
        }

        // Folder filter
        if ($folder_id) {
            $query .= " AND d.folder_id = :folder_id";
            $params[':folder_id'] = $folder_id;
        } else {
            $query .= " AND (d.folder_id IS NULL OR d.folder_id = 0)";
        }

        // Search filter
        if (!empty($search)) {
            $query .= " AND (d.title LIKE :search OR d.description LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        // File type filter
        if (!empty($selectedDocType)) {
            $query .= " AND d.file_type = :file_type";
            $params[':file_type'] = $selectedDocType;
        }

        // Date range filters
        if (!empty($dateFrom)) {
            $query .= " AND DATE(d.created_at) >= :date_from";
            $params[':date_from'] = $dateFrom;
        }
        if (!empty($dateTo)) {
            $query .= " AND DATE(d.created_at) <= :date_to";
            $params[':date_to'] = $dateTo;
        }

        $query .= " ORDER BY d.created_at DESC";
        $documents = Yii::$app->db->createCommand($query)->bindValues($params)->queryAll();

        // Get current folder info
        $currentFolder = null;
        if ($folder_id) {
            $currentFolder = Yii::$app->db->createCommand(
                "SELECT * FROM documentation_folders WHERE id = :id AND school_id = :school_id"
            )->bindValues([':id' => $folder_id, ':school_id' => $this->school_id])->queryOne();
        }

        // Get statistics
        $stats = $this->getStatistics();

        // Get document types for filter
        $docTypes = Yii::$app->db->createCommand(
            "SELECT DISTINCT file_type as doc_type, COUNT(*) as count 
             FROM documentations 
             WHERE school_id = :school_id AND file_type IS NOT NULL 
             GROUP BY file_type 
             ORDER BY file_type ASC"
        )->bindValue(':school_id', $this->school_id)->queryAll();

        return $this->render('index', [
            'can' => $permissions,
            'folders' => $folders,
            'documents' => $documents,
            'currentFolder' => $currentFolder,
            'stats' => $stats,
            'docTypes' => $docTypes,
            'printDesigns' => [], // Empty array for backward compatibility
            'search' => $search,
            'selectedDocType' => $selectedDocType,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }


    /**
     * Create new folder
     */
    public function actionCreateFolder()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $data = Yii::$app->request->post();
        $session_id = Yii::$app->Component->ActiveSession();

        // Handle role-based folder creation
        $document_type = $data['document_type'] ?? 'general';
        $folder_name = '';

        if ($document_type === 'role_based') {
            // For role-based, use selected user's name as folder name
            $user_id = $data['user_id'] ?? null;
            if (!$user_id) {
                return ['success' => false, 'message' => 'User selection is required for role-based documents'];
            }

            // Get user's full name
            $user = Yii::$app->db->createCommand(
                "SELECT CONCAT(first_name, ' ', last_name) as full_name 
                 FROM system_users 
                 WHERE id = :user_id AND school_id = :school_id"
            )->bindValues([
                ':user_id' => $user_id,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$user) {
                return ['success' => false, 'message' => 'User not found'];
            }

            $folder_name = trim($user['full_name']);
        } else {
            // For general documents, use provided folder name
            if (empty($data['folder_name'])) {
                return ['success' => false, 'message' => 'Folder name is required'];
            }
            $folder_name = trim($data['folder_name']);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $insertData = [
                'folder_name' => $folder_name,
                'description' => trim($data['description'] ?? ''),
                'color' => $data['color'] ?? '#3498db',
                'icon' => $data['icon'] ?? 'fa-folder',
                'school_id' => $this->school_id,
                'session_id' => $session_id,
                'created_by' => Yii::$app->session->get('user_array')['id'] ?? null,
                'created_at' => date('Y-m-d H:i:s'),
                'parent_id' => $data['parent_id'] ?? null
            ];

            // Add role-based fields if applicable
            if ($document_type === 'role_based') {
                $insertData['document_type'] = 'role_based';
                $insertData['role_id'] = $data['role_id'] ?? null;
                $insertData['assigned_user_id'] = $data['user_id'] ?? null;
                $insertData['visibility'] = $data['visibility'] ?? 'public';
            } else {
                $insertData['document_type'] = 'general';
                $insertData['visibility'] = $data['visibility'] ?? 'public';
            }

            Yii::$app->db->createCommand()->insert('documentation_folders', $insertData)->execute();

            $folder_id = Yii::$app->db->getLastInsertID();
            $transaction->commit();

            return [
                'success' => true,
                'message' => 'Folder created successfully!',
                'folder_id' => $folder_id
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return ['success' => false, 'message' => 'Failed to create folder: ' . $e->getMessage()];
        }
    }

    /**
     * Upload document
     */
    public function actionUploadDocument()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $data = Yii::$app->request->post();
        $session_id = Yii::$app->Component->ActiveSession();
        $file = UploadedFile::getInstanceByName('file');

        if (!$file) {
            return ['success' => false, 'message' => 'No file uploaded'];
        }

        if (empty($data['title'])) {
            return ['success' => false, 'message' => 'Document title is required'];
        }

        // Validate file
        if (!$this->validateFile($file)) {
            return ['success' => false, 'message' => 'Invalid file type or size. Max: 50MB. Allowed: PDF, DOC, XLS, images, videos, archives'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Generate unique filename
            $fileName = $this->generateFileName($file);

            // Save file
            $filePath = Yii::getAlias('@webroot') . '/' . $this->documentsPath . $fileName;
            if (!$file->saveAs($filePath)) {
                throw new \Exception('Failed to save file');
            }

            // Prepare insert data
            $insertData = [
                'title' => trim($data['title']),
                'description' => trim($data['description'] ?? ''),
                'folder_id' => $data['folder_id'] ?? null,
                'file' => $fileName,
                'file_size' => $file->size,
                'file_type' => strtolower($file->extension),
                'school_id' => $this->school_id,
                'session_id' => $session_id,
                'created_by' => Yii::$app->session->get('user_array')['id'] ?? null,
                'created_at' => date('Y-m-d H:i:s')
            ];

            // Add document_type and role-based fields if applicable
            $document_type = $data['document_type'] ?? 'general';
            $insertData['document_type'] = $document_type;

            if ($document_type === 'role_based') {
                $insertData['role_id'] = $data['role_id'] ?? null;
                $insertData['assigned_user_id'] = $data['user_id'] ?? null;
                $insertData['visibility'] = $data['visibility'] ?? 'public';
            } else {
                $insertData['visibility'] = 'public';
            }

            // Insert to database
            Yii::$app->db->createCommand()->insert('documentations', $insertData)->execute();

            $doc_id = Yii::$app->db->getLastInsertID();
            $transaction->commit();

            return [
                'success' => true,
                'message' => 'Document uploaded successfully!',
                'document_id' => $doc_id
            ];
        } catch (\Exception $e) {
            $transaction->rollBack();
            // Delete file if database insert failed
            if (isset($filePath) && file_exists($filePath)) {
                @unlink($filePath);
            }
            return ['success' => false, 'message' => 'Failed to upload document: ' . $e->getMessage()];
        }
    }

    /**
     * Delete document
     */
    public function actionDeleteDocument()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $id = Yii::$app->request->post('id');
        if (!$id) {
            return ['success' => false, 'message' => 'Document ID is required'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $document = Yii::$app->db->createCommand(
                'SELECT * FROM documentations WHERE id = :id AND school_id = :school_id'
            )->bindValues([':id' => $id, ':school_id' => $this->school_id])->queryOne();

            if (!$document) {
                return ['success' => false, 'message' => 'Document not found'];
            }

            // Delete physical file
            $this->deleteFile($document['file']);

            // Delete from database
            Yii::$app->db->createCommand()->delete(
                'documentations',
                ['id' => $id, 'school_id' => $this->school_id]
            )->execute();

            $transaction->commit();
            return ['success' => true, 'message' => 'Document deleted successfully!'];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return ['success' => false, 'message' => 'Failed to delete document: ' . $e->getMessage()];
        }
    }

    /**
     * Delete folder
     */
    public function actionDeleteFolder()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $id = Yii::$app->request->post('id');
        if (!$id) {
            return ['success' => false, 'message' => 'Folder ID is required'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Check if folder has documents
            $docCount = Yii::$app->db->createCommand(
                'SELECT COUNT(*) FROM documentations WHERE folder_id = :id AND school_id = :school_id'
            )->bindValues([':id' => $id, ':school_id' => $this->school_id])->queryScalar();

            if ($docCount > 0) {
                return [
                    'success' => false,
                    'message' => 'Cannot delete folder. It contains ' . $docCount . ' document(s). Please move or delete the documents first.'
                ];
            }

            // Delete folder
            $result = Yii::$app->db->createCommand()->delete(
                'documentation_folders',
                ['id' => $id, 'school_id' => $this->school_id]
            )->execute();

            if ($result) {
                $transaction->commit();
                return ['success' => true, 'message' => 'Folder deleted successfully!'];
            }

            return ['success' => false, 'message' => 'Folder not found'];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return ['success' => false, 'message' => 'Failed to delete folder: ' . $e->getMessage()];
        }
    }

    /**
     * Update folder
     */
    public function actionUpdateFolder()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $data = Yii::$app->request->post();
        $id = $data['id'] ?? null;

        if (!$id) {
            return ['success' => false, 'message' => 'Folder ID is required'];
        }

        if (empty($data['folder_name'])) {
            return ['success' => false, 'message' => 'Folder name is required'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $result = Yii::$app->db->createCommand()->update('documentation_folders', [
                'folder_name' => trim($data['folder_name']),
                'description' => trim($data['description'] ?? ''),
                'color' => $data['color'] ?? '#3498db',
                'icon' => $data['icon'] ?? 'fa-folder',
                'updated_at' => date('Y-m-d H:i:s')
            ], ['id' => $id, 'school_id' => $this->school_id])->execute();

            if ($result) {
                $transaction->commit();
                return ['success' => true, 'message' => 'Folder updated successfully!'];
            }

            return ['success' => false, 'message' => 'Folder not found'];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return ['success' => false, 'message' => 'Failed to update folder: ' . $e->getMessage()];
        }
    }

    /**
     * Update document
     */
    public function actionUpdateDocument()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $data = Yii::$app->request->post();
        $id = $data['id'] ?? null;

        if (!$id) {
            return ['success' => false, 'message' => 'Document ID is required'];
        }

        if (empty($data['title'])) {
            return ['success' => false, 'message' => 'Document title is required'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $result = Yii::$app->db->createCommand()->update('documentations', [
                'title' => trim($data['title']),
                'description' => trim($data['description'] ?? ''),
                'updated_at' => date('Y-m-d H:i:s')
            ], ['id' => $id, 'school_id' => $this->school_id])->execute();

            if ($result) {
                $transaction->commit();
                return ['success' => true, 'message' => 'Document updated successfully!'];
            }

            return ['success' => false, 'message' => 'Document not found'];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return ['success' => false, 'message' => 'Failed to update document: ' . $e->getMessage()];
        }
    }

    /**
     * Move document to folder
     */
    public function actionMoveDocument()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $doc_id = Yii::$app->request->post('doc_id');
        $folder_id = Yii::$app->request->post('folder_id');

        if (!$doc_id) {
            return ['success' => false, 'message' => 'Document ID is required'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $result = Yii::$app->db->createCommand()->update(
                'documentations',
                ['folder_id' => $folder_id ?: null],
                ['id' => $doc_id, 'school_id' => $this->school_id]
            )->execute();

            if ($result) {
                $transaction->commit();
                return ['success' => true, 'message' => 'Document moved successfully!'];
            }

            return ['success' => false, 'message' => 'Document not found'];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return ['success' => false, 'message' => 'Failed to move document: ' . $e->getMessage()];
        }
    }

    /**
     * Validate uploaded file
     */
    private function validateFile($file)
    {
        // Check file size
        if ($file->size > $this->maxFileSize) {
            return false;
        }

        // Check file type
        if (!in_array(strtolower($file->extension), $this->allowedFileTypes)) {
            return false;
        }

        return true;
    }

    /**
     * Generate unique filename
     */
    private function generateFileName($file)
    {
        $extension = strtolower($file->extension);
        $baseName = pathinfo($file->name, PATHINFO_FILENAME);
        $baseName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $baseName);
        return time() . '_' . uniqid() . '_' . substr($baseName, 0, 50) . '.' . $extension;
    }

    /**
     * Delete physical file
     */
    private function deleteFile($fileName)
    {
        $filePath = Yii::getAlias('@webroot') . '/' . $this->documentsPath . $fileName;
        if (file_exists($filePath)) {
            @unlink($filePath);
        }
    }

    /**
     * Get statistics
     */
    private function getStatistics()
    {
        $stats = [
            'total' => 0,
            'total_folders' => 0,
            'total_documents' => 0,
            'total_size' => 0,
            'total_size_bytes' => 0,
            'this_month' => 0,
            'this_month_docs' => 0,
            'by_type' => []
        ];

        // Total folders
        $stats['total_folders'] = (int)Yii::$app->db->createCommand(
            'SELECT COUNT(*) FROM documentation_folders WHERE school_id = :school_id'
        )->bindValue(':school_id', $this->school_id)->queryScalar();

        // Total documents
        $stats['total_documents'] = (int)Yii::$app->db->createCommand(
            'SELECT COUNT(*) FROM documentations WHERE school_id = :school_id'
        )->bindValue(':school_id', $this->school_id)->queryScalar();

        // Set total as total_documents for backward compatibility
        $stats['total'] = $stats['total_documents'];

        // This month's documents
        $stats['this_month_docs'] = (int)Yii::$app->db->createCommand(
            'SELECT COUNT(*) FROM documentations 
             WHERE school_id = :school_id 
             AND MONTH(created_at) = MONTH(CURRENT_DATE()) 
             AND YEAR(created_at) = YEAR(CURRENT_DATE())'
        )->bindValue(':school_id', $this->school_id)->queryScalar();

        // Set this_month for backward compatibility
        $stats['this_month'] = $stats['this_month_docs'];

        // Documents by file type
        $stats['by_type'] = Yii::$app->db->createCommand(
            'SELECT file_type as doc_type, COUNT(*) as count 
             FROM documentations 
             WHERE school_id = :school_id 
             GROUP BY file_type 
             ORDER BY count DESC'
        )->bindValue(':school_id', $this->school_id)->queryAll();

        // Total storage size
        $totalSize = Yii::$app->db->createCommand(
            'SELECT SUM(file_size) FROM documentations WHERE school_id = :school_id'
        )->bindValue(':school_id', $this->school_id)->queryScalar();
        $stats['total_size_bytes'] = (int)($totalSize ?? 0);
        $stats['total_size'] = $this->formatBytes($totalSize ?? 0);

        return $stats;
    }

    /**
     * Format bytes to human readable
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    /**
     * Get roles list for role-based document assignment
     */
    public function actionGetRoles()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $roles = Yii::$app->db->createCommand(
                "SELECT id, name, description 
                 FROM roles 
                 WHERE active = 1 
                 ORDER BY name ASC"
            )->queryAll();

            return [
                'success' => true,
                'roles' => $roles
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to fetch roles: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get users by role for role-based document assignment
     */
    public function actionGetUsersByRole()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $role_id = Yii::$app->request->get('role_id');

        if (!$role_id) {
            return [
                'success' => false,
                'message' => 'Role ID is required'
            ];
        }

        try {
            $users = Yii::$app->db->createCommand(
                "SELECT su.id, 
                        CONCAT(su.first_name, ' ', su.last_name) as full_name,
                        su.first_name,
                        su.last_name,
                        su.email,
                        su.phone
                 FROM system_users su
                 WHERE su.role_id = :role_id
                 AND su.school_id = :school_id
                 ORDER BY su.first_name ASC, su.last_name ASC"
            )->bindValues([
                ':role_id' => $role_id,
                ':school_id' => $this->school_id
            ])->queryAll();

            return [
                'success' => true,
                'users' => $users
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to fetch users: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Download document
     */
    public function actionDownload()
    {
        $id = Yii::$app->request->get('id');
        $permissions = $this->check_permissions(115);

        if (!$id) {
            Yii::$app->session->setFlash('toast', 'Document ID is required!');
            return $this->redirect(['documentation/index']);
        }

        $document = Yii::$app->db->createCommand(
            'SELECT * FROM documentations WHERE id = :id AND school_id = :school_id'
        )->bindValues([':id' => $id, ':school_id' => $this->school_id])->queryOne();

        if (!$document) {
            Yii::$app->session->setFlash('toast', 'Document not found!');
            return $this->redirect(['documentation/index']);
        }

        $filePath = Yii::getAlias('@webroot') . '/' . $this->documentsPath . $document['file'];

        if (!file_exists($filePath)) {
            Yii::$app->session->setFlash('toast', 'File not found!');
            return $this->redirect(['documentation/index']);
        }

        // Return file for download
        return Yii::$app->response->sendFile($filePath, $document['title'] . '.' . $document['file_type']);
    }
}
