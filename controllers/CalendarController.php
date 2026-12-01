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

class CalendarController extends Controller
{
    public $school_id;
    public $role_id;
    public $session_id;
    public function init()
    {
        parent::init();
        $school_id = Yii::$app->Component->School_id();
        $role_id = Yii::$app->Component->CheckRole();
        $session_id = Yii::$app->Component->ActiveSession();
        $this->school_id = $school_id;
        $this->role_id = $role_id;
        $this->session_id = $session_id;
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
        // $this->enableCsrfValidation = false;
        // return parent::beforeAction($action);
        $actions = 'calendar/' . $action->id;
        if (Yii::$app->session->has('user_array') == NULL)
            $this->redirect(['site/index']);
        else if (Yii::$app->Permissions->checkMethod($actions)) {
            $this->enableCsrfValidation = false;
            return parent::beforeAction($action);
        } else {
            Yii::$app->session->setFlash('toast', 'Unauthorized access... Please contact support team.');
            $this->redirect(['site/index']);
        }
    }
    private function check_permissions($id, $sub_id, $flag)
    {
        $permissions = Yii::$app->Component->CheckPermissions($id, $sub_id)[0];
        if ($flag == 'view') {
            if ($permissions['can_view'] == '0') {
                Yii::$app->session->setFlash('toast', 'You do not have Permission for this action');
                return $this->redirect(['site/index']);
            }
        } else if ($flag == 'add' || $flag == 'edit') {
            if ($permissions['can_edit'] == '0' || $permissions['can_add'] == '0') {
                Yii::$app->session->setFlash('toast', 'You do not have Permission for this action');
                return $this->redirect(['site/index']);
            }
        }

        return $permissions;
    }
    public function actionIndex()
    {
        $role_id = Yii::$app->Component->CheckRole();
        $permissions = $this->check_permissions(120, null, 'view');

        return $this->render('index', [
            'can' => $permissions,
        ]);
    }

    /**
     * Get calendar events (meetings) as JSON for current user
     */
    public function actionGetevents()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $db = Yii::$app->db;
            $current_user_id = Yii::$app->session->get('user_array')['id'];

            // Get meetings where current user is a member or host
            $meetings = $db->createCommand("
                SELECT DISTINCT
                    m.id,
                    m.title,
                    m.description,
                    m.start_datetime,
                    m.end_datetime,
                    m.status,
                    m.room_code,
                    m.meeting_type,
                    m.recurrence_end,
                    CONCAT(u.first_name, ' ', u.last_name) AS host_name,
                    CASE 
                        WHEN m.host_id = :user_id THEN 'host'
                        ELSE 'member'
                    END AS user_role
                FROM meetings m
                LEFT JOIN system_users u ON u.id = m.host_id
                LEFT JOIN meeting_members mm ON mm.meeting_id = m.id
                LEFT JOIN system_users mmu ON mmu.id = mm.user_id
                WHERE m.status IN ('scheduled', 'ongoing')
                AND (m.host_id = :user_id OR mm.user_id = :user_id)
                AND (COALESCE(m.school_id, u.school_id) = :school_id)
                ORDER BY m.start_datetime ASC
            ")->bindValues([
                ':user_id' => $current_user_id,
                ':school_id' => $this->school_id
            ])
                ->queryAll();

            // Format events for FullCalendar
            $events = [];
            foreach ($meetings as $meeting) {
                // Determine color based on status and user role
                $color = '#3a87ad'; // Default blue
                if ($meeting['status'] === 'ongoing') {
                    $color = $meeting['user_role'] === 'host' ? '#28a745' : '#87b87f'; // Dark green for host, light green for member
                } elseif ($meeting['status'] === 'scheduled') {
                    $color = $meeting['user_role'] === 'host' ? '#ff6b35' : '#ffb752'; // Dark orange for host, light orange for member
                }

                // Handle recurring daily meetings
                if ($meeting['meeting_type'] === 'daily' && !empty($meeting['recurrence_end'])) {
                    $startDate = new \DateTime($meeting['start_datetime']);
                    $endDate = new \DateTime($meeting['end_datetime']);
                    $recurrenceEnd = new \DateTime($meeting['recurrence_end'] . ' 23:59:59');
                    $duration = $endDate->getTimestamp() - $startDate->getTimestamp();

                    // Generate events for each day
                    $currentDate = clone $startDate;
                    while ($currentDate <= $recurrenceEnd) {
                        $eventStart = clone $currentDate;
                        $eventEnd = clone $currentDate;
                        $eventEnd->modify('+' . $duration . ' seconds');

                        $events[] = [
                            'id' => $meeting['id'],
                            'title' => $meeting['title'] . ' (Daily)',
                            'start' => $eventStart->format('Y-m-d H:i:s'),
                            'end' => $eventEnd->format('Y-m-d H:i:s'),
                            'description' => $meeting['description'],
                            'host_name' => $meeting['host_name'],
                            'room_code' => $meeting['room_code'],
                            'status' => $meeting['status'],
                            'user_role' => $meeting['user_role'],
                            'meeting_type' => $meeting['meeting_type'],
                            'recurrence_end' => $meeting['recurrence_end'],
                            'original_start' => $meeting['start_datetime'],
                            'backgroundColor' => $color,
                            'borderColor' => $color,
                            'allDay' => false
                        ];

                        $currentDate->modify('+1 day');
                    }
                } else {
                    // Single meeting or non-recurring
                    $events[] = [
                        'id' => $meeting['id'],
                        'title' => $meeting['title'],
                        'start' => $meeting['start_datetime'],
                        'end' => $meeting['end_datetime'],
                        'description' => $meeting['description'],
                        'host_name' => $meeting['host_name'],
                        'room_code' => $meeting['room_code'],
                        'status' => $meeting['status'],
                        'user_role' => $meeting['user_role'],
                        'meeting_type' => $meeting['meeting_type'],
                        'recurrence_end' => $meeting['recurrence_end'],
                        'backgroundColor' => $color,
                        'borderColor' => $color,
                        'allDay' => false
                    ];
                }
            }

            return $events;
        } catch (\Exception $e) {
            Yii::error('Error fetching calendar events: ' . $e->getMessage());
            return ['error' => 'Failed to fetch events'];
        }
    }

    /**
     * Get user's meetings for sidebar list
     */
    public function actionGetusermeetings()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $db = Yii::$app->db;
            $current_user_id = Yii::$app->session->get('user_array')['id'];

            // Get user's meetings with additional details
            $meetings = $db->createCommand("
                SELECT DISTINCT
                    m.id,
                    m.title,
                    m.description,
                    m.start_datetime,
                    m.end_datetime,
                    m.status,
                    m.room_code,
                    m.meeting_type,
                    m.recurrence_end,
                    CONCAT(u.first_name, ' ', u.last_name) AS host_name,
                    CASE 
                        WHEN m.host_id = :user_id THEN 'host'
                        ELSE 'member'
                    END AS user_role,
                    DATE(m.start_datetime) as meeting_date,
                    TIME(m.start_datetime) as meeting_time
                FROM meetings m
                LEFT JOIN system_users u ON u.id = m.host_id
                LEFT JOIN meeting_members mm ON mm.meeting_id = m.id
                LEFT JOIN system_users mmu ON mmu.id = mm.user_id
                WHERE m.status IN ('scheduled', 'ongoing')
                AND (m.host_id = :user_id OR mm.user_id = :user_id)
                AND (COALESCE(m.school_id, u.school_id) = :school_id)
                ORDER BY m.start_datetime ASC
            ")->bindValues([
                ':user_id' => $current_user_id,
                ':school_id' => $this->school_id
            ])
                ->queryAll();

            // Process meetings: expand daily recurring meetings
            $all_meetings = [];
            foreach ($meetings as $meeting) {
                if ($meeting['meeting_type'] === 'daily' && !empty($meeting['recurrence_end'])) {
                    // For daily meetings, add recurrence info but don't expand in sidebar
                    $meeting['is_recurring'] = true;
                    $all_meetings[] = $meeting;
                } else {
                    $meeting['is_recurring'] = false;
                    $all_meetings[] = $meeting;
                }
            }

            // Group meetings by date for sidebar display
            $grouped_meetings = [];
            foreach ($all_meetings as $meeting) {
                $date = $meeting['meeting_date'];
                if (!isset($grouped_meetings[$date])) {
                    $grouped_meetings[$date] = [];
                }
                $grouped_meetings[$date][] = $meeting;
            }

            return $grouped_meetings;
        } catch (\Exception $e) {
            Yii::error('Error fetching user meetings: ' . $e->getMessage());
            return ['error' => 'Failed to fetch user meetings'];
        }
    }
}
