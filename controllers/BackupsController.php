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

class BackupsController extends Controller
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
    
    public function beforeAction($action)
    {

        $actions = 'documentation/' . $action->id;
        if (Yii::$app->session->has('user_array') == NULL)
            $this->redirect(['site/index']);
        else if (Yii::$app->Permissions->checkMethod($actions)) {
            $this->enableCsrfValidation = true;
            return parent::beforeAction($action);
        } else {
            Yii::$app->session->setFlash('toast', 'Unauthorized access... Please contact support team.');
            $this->redirect(['site/index']);
        }
    }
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
     * Sends a backup. The folder itself refuses web requests, so this is the only
     * way to fetch one; AccessControl limits this controller to Super Admin.
     */
    public function actionDownload($file)
    {
        $name = basename($file);
        $path = Yii::getAlias('@webroot/database_backups/') . $name;
        if (strtolower(pathinfo($name, PATHINFO_EXTENSION)) !== 'sql' || !is_file($path)) {
            throw new NotFoundHttpException('Backup not found.');
        }
        return Yii::$app->response->sendFile($path, $name, ['mimeType' => 'application/octet-stream']);
    }

    public function actionIndex()
    {
        $saveBackup = Yii::$app->request->get('create') === '1';
        $deleteFile = Yii::$app->request->get('delete');
    
        $backupPath = Yii::getAlias('@webroot/database_backups/');
    
        if (!is_dir($backupPath)) {
            mkdir($backupPath, 0755, true);
        }
    
        // Handle deletion via AJAX
        if ($deleteFile) {
            $fullPath = $backupPath . basename($deleteFile); // sanitize filename
            if (file_exists($fullPath) && pathinfo($fullPath, PATHINFO_EXTENSION) === 'sql') {
                unlink($fullPath);
                return $this->asJson(['status' => 'success']);
            } else {
                return $this->asJson(['status' => 'error', 'message' => 'File not found or invalid.']);
            }
        }
    
        // Handle backup creation via AJAX
        if ($saveBackup) {
            try {
                $db = Yii::$app->db;
                $dsn = $db->dsn;
                preg_match('/host=([^;]+)/', $dsn, $hostMatch);
                preg_match('/dbname=([^;]+)/', $dsn, $dbMatch);
                $host = $hostMatch[1];
                $dbname = $dbMatch[1];
                $username = $db->username;
                $password = $db->password;
    
                $filename = 'backup_' . date('Ymd_His') . '.sql';
                $fullPath = $backupPath . $filename;
    
                $command = "mysqldump -h " . escapeshellarg($host) .
                           " -u " . escapeshellarg($username) .
                           " -p" . escapeshellarg($password) .
                           " " . escapeshellarg($dbname) .
                           " > " . escapeshellarg($fullPath);
    
                exec($command, $output, $returnCode);
    
                if ($returnCode === 0) {
                    return $this->asJson([
                        'status' => 'success',
                        'message' => 'Backup created successfully.',
                        'file' => $filename,
                        'path' => \yii\helpers\Url::to(['backups/download', 'file' => $filename])
                    ]);
                } else {
                    throw new \Exception("mysqldump failed.");
                }
            } catch (\Exception $e) {
                return $this->asJson([
                    'status' => 'error',
                    'message' => 'Failed to create backup: ' . $e->getMessage()
                ]);
            }
        }
    
        // List backups in DESC order
        $files = glob($backupPath . '*.sql');
        usort($files, function ($a, $b) {
            return filemtime($b) - filemtime($a); // DESC by modification time
        });
    
        $backups = [];
        foreach ($files as $filePath) {
            $file = basename($filePath);
            $backups[] = [
                'name' => $file,
                'size' => round(filesize($filePath) / 1024, 2),
                'created' => date("Y-m-d H:i:s", filemtime($filePath)),
                'url' => \yii\helpers\Url::to(['backups/download', 'file' => $file])
            ];
        }
    
        return $this->render('index', [
            'backups' => $backups
        ]);
    }



}