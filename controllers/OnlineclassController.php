<?php

namespace app\controllers;

date_default_timezone_set('Asia/Karachi'); // Set the timezone to Asia/Karachi
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\data\Pagination;


class OnlineclassController extends Controller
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

        $actions = 'onlineclass/' . $action->id;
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
        
        if ($flag === 'view') {
            if ($permissions['can_view'] == '0') {
                
                Yii::$app->session->setFlash('toast', 'You do not have Permission for this action');
                return $this->redirect(['site/index']);echo json_encode($permissions['can_view']);exit;
            }
        } else if ($flag == 'add' || $flag == 'edit') {
            if ($permissions['can_edit'] == '0' || $permissions['can_add'] == '0') {
                Yii::$app->session->setFlash('toast', 'You do not have Permission for this action');
                return $this->redirect(['site/index']);
            }
        }

        return $permissions;
    }

    /**
     * Fetch meeting by id ensuring it belongs to the current school.
     */
    private function findMeetingById($meetingId)
    {
        if (empty($meetingId)) {
            return null;
        }

        return Yii::$app->db->createCommand("
            SELECT *
            FROM meetings
            WHERE id = :meeting_id
              AND school_id = :school_id
        ")->bindValues([
            ':meeting_id' => $meetingId,
            ':school_id' => $this->school_id
        ])->queryOne();
    }

    /**
     * Fetch meeting by room code ensuring it belongs to the current school.
     */
    private function findMeetingByRoom($roomCode)
    {
        if (empty($roomCode)) {
            return null;
        }

        return Yii::$app->db->createCommand("
            SELECT *
            FROM meetings
            WHERE room_code = :room_code
              AND school_id = :school_id
        ")->bindValues([
            ':room_code' => $roomCode,
            ':school_id' => $this->school_id
        ])->queryOne();
    }

    /**
     * Fetch recording with its meeting ensuring it belongs to the current school.
     */
    private function findRecordingById($recordingId)
    {
        if (empty($recordingId)) {
            return null;
        }

        return Yii::$app->db->createCommand("
            SELECT r.*, m.school_id, m.title AS meeting_title
            FROM meeting_recordings r
            JOIN meetings m ON m.id = r.meeting_id
            WHERE r.id = :recording_id
              AND m.school_id = :school_id
        ")->bindValues([
            ':recording_id' => $recordingId,
            ':school_id' => $this->school_id
        ])->queryOne();
    }

    // TRUNCATE TABLE meeting_members;
    // TRUNCATE TABLE notifications;
    // TRUNCATE TABLE meeting_logs;
    // TRUNCATE TABLE meetings;

    public function actionIndex()
    {
        $roleId = Yii::$app->Component->CheckRole();
        $permissions = $this->check_permissions(30, null, 'view');
        if(!isset($permission['can_add']) )
        {
            Yii::$app->session->setFlash('toast', 'You do not have Permission for this action');
            return $this->redirect(['site/index']);
        }
        $request = Yii::$app->request;
        $db = Yii::$app->db;

        // Get current user ID
        $currentUserId = Yii::$app->user->id;

        $whereClauses = ['m.school_id = :school_id'];
        $params = [
            ':school_id' => $this->school_id
        ];

        // Filter: Show only meetings where current user is an allowed member
        $whereClauses[] = "
            EXISTS (
                SELECT 1 FROM meeting_members mm
                WHERE mm.meeting_id = m.id
                AND mm.user_id = :current_user_id
                AND mm.is_allowed = 1
            )
        ";
        $params[':current_user_id'] = $currentUserId;

        // --- Handle POST requests ---
        if ($request->isPost) {
            if ($request->post('update_permissions')) {
                $permissionsData = $request->post('permissions', []);
                foreach ($permissionsData as $memberId => $perm) {
                    $db->createCommand()->update('meeting_members', [
                        'can_speak' => !empty($perm['can_speak']) ? 1 : 0,
                        'can_share_video' => !empty($perm['can_share_video']) ? 1 : 0,
                        'can_share_screen' => !empty($perm['can_share_screen']) ? 1 : 0,
                    ], ['id' => $memberId])->execute();
                }

                Yii::$app->session->setFlash('toast', 'Permissions updated!');
                return $this->redirect(['onlineclass/index']);
            } elseif ($request->post('for') === 'search') {
                $hostName = trim($request->post('host_name'));
                $meetingCode = trim($request->post('meeting_code'));
                $memberName = trim($request->post('member_name'));
                $date = trim($request->post('date'));

                if ($hostName) {
                    $whereClauses[] = "CONCAT(u.first_name, ' ', u.last_name) LIKE :host_name";
                    $params[':host_name'] = "%$hostName%";
                }
                if ($meetingCode) {
                    $whereClauses[] = " room_code = :room_code";
                    $params['room_code'] = $meetingCode;
                }

                if ($memberName) {
                    $whereClauses[] = "
                        EXISTS (
                            SELECT 1 FROM meeting_members mm2
                            JOIN system_users su ON su.id = mm2.user_id
                            WHERE mm2.meeting_id = m.id
                            AND CONCAT(su.first_name, ' ', su.last_name) LIKE :member_name
                        )
                    ";
                    $params[':member_name'] = "%$memberName%";
                }

                if ($date) {
                    $whereClauses[] = "DATE(m.start_datetime) = :date";
                    $params[':date'] = $date;
                }
            }
        }

        $whereSql = implode(' AND ', $whereClauses);

        $countSql = "
            SELECT COUNT(*) FROM meetings m
            INNER JOIN system_users u ON u.id = m.host_id
            WHERE $whereSql
        ";
        $count = $db->createCommand($countSql, $params)->queryScalar();

        $pagination = new \yii\data\Pagination([
            'totalCount' => $count,
            'defaultPageSize' => 10,
        ]);

        $meetingSql = "
            SELECT m.*, CONCAT(u.first_name, ' ', u.last_name) AS host_name
            FROM meetings m
            INNER JOIN system_users u ON u.id = m.host_id
            WHERE $whereSql
            ORDER BY m.start_datetime DESC
            LIMIT :limit OFFSET :offset
        ";

        $meetings = $db->createCommand($meetingSql, $params + [
            ':limit' => $pagination->limit,
            ':offset' => $pagination->offset,
        ])->queryAll();

        // --- Attach members and recordings to each meeting ---
        foreach ($meetings as &$meeting) {
            $memberSql = "
                SELECT mm.*, CONCAT(su.first_name, ' ', su.last_name) AS name, su.email,
                (SELECT name from roles WHERE id = su.role_id) as role_name
                FROM meeting_members mm
                INNER JOIN system_users su ON su.id = mm.user_id
                WHERE mm.meeting_id = :meeting_id
            ";
            $meeting['members'] = $db->createCommand($memberSql, [
                ':meeting_id' => $meeting['id'],
            ])->queryAll();

            // Get recordings count
            $recordingsSql = "
                SELECT COUNT(*) as count FROM meeting_recordings 
                WHERE meeting_id = :meeting_id
            ";
            $recordingsCount = $db->createCommand($recordingsSql, [
                ':meeting_id' => $meeting['id'],
            ])->queryScalar();
            $meeting['recordings_count'] = $recordingsCount;
        }

        return $this->render('index', [
            'meetings' => $meetings,
            'pages' => $pagination,
            'can' => $permissions,
        ]);
    }


    /**
     * Create or update a meeting
     * 
     * Meeting Requirements:
     * - Must have at least one Super Admin (role_id = 1) as host
     * - Must have at least one Teacher (role_id = 2)
     * - Must have at least one Student (role_id = 4)
     * 
     * This ensures every meeting has proper supervision and participation
     * from all required stakeholders in the educational system.
     * 
     * @param string|null $id Meeting ID for editing existing meeting
     * @return mixed
     */
    public function actionNew_meeting($id = null)
    {
        $request = Yii::$app->request;
        $db = Yii::$app->db;
        $id = null;
        $permissions = $this->check_permissions(30, null, 'add');

        if ($request->isPost) {
            if (!empty($request->post('show_edit'))) {
                $id = $request->post('id');
            } else {
                $id = $request->post('id');
                $isUpdate = !empty($id);

                // Process members array from form submission
                $rawMembers = $request->post('members', []);
                $members = [];

                // Debug: Log the raw members data
                Yii::info('Raw members data: ' . json_encode($rawMembers), __METHOD__);

                // The form sends data as an array of member objects
                // Each member object contains: user_id, permissions_template_id, can_speak, etc.
                if (is_array($rawMembers)) {
                    foreach ($rawMembers as $memberData) {
                        if (is_array($memberData) && isset($memberData['user_id'])) {
                            $members[] = $memberData;
                        }
                    }
                }

                // Debug: Log the processed members data
                Yii::info('Processed members data: ' . json_encode($members), __METHOD__);

                // Validate that at least one member is added for new meetings
                if (!$isUpdate && count($members) == 0) {
                    Yii::$app->session->setFlash('toast', 'Error: Please add at least one member to the meeting.');
                    return $this->redirect(['onlineclass/new_meeting']);
                }

                $hostId = $request->post('host_id', Yii::$app->user->id);

                // Validate that the host is one of the selected members
                $hostInMembers = false;
                foreach ($members as $member) {
                    if ($member['user_id'] == $hostId) {
                        $hostInMembers = true;
                        break;
                    }
                }

                // If host is not in members list, add them
                if (!$hostInMembers && !empty($members)) {
                    // Get host user details
                    $hostUser = $db->createCommand("
                        SELECT id, CONCAT(first_name, ' ', last_name) AS name, email,
                               (SELECT name FROM roles WHERE id = role_id) AS role_name
                        FROM system_users
                        WHERE id = :host_id
                          AND school_id = :school_id
                    ")->bindValues([
                        ':host_id' => $hostId,
                        ':school_id' => $this->school_id
                    ])->queryOne();

                    if ($hostUser) {
                        // Add host as first member with full permissions
                        array_unshift($members, [
                            'user_id' => $hostId,
                            'permissions_template_id' => 1, // Default template
                            'can_speak' => '1',
                            'can_share_video' => '1',
                            'can_share_screen' => '1'
                        ]);
                    }
                }

                // Meeting data
                $meetingData = [
                    'title' => $request->post('title'),
                    'description' => $request->post('description'),
                    'host_id' => $hostId,
                    'room_code' => $request->post('room_code'),
                    'start_datetime' => $request->post('start_datetime'),
                    'end_datetime' => $request->post('end_datetime'),
                    'status' => $request->post('status', 'scheduled'),
                    'meeting_type' => $request->post('meeting_type', 'single'),
                    'auto_start' => $request->post('auto_start', 0),
                    'recurrence_end' => $request->post('recurrence_end'),
                    'cancellation_reason' => $request->post('cancellation_reason'),
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                if ($isUpdate) {
                    $existingMeeting = $this->findMeetingById($id);
                    if (!$existingMeeting) {
                        Yii::$app->session->setFlash('toast', 'Meeting not found or access denied.');
                        return $this->redirect(['onlineclass/index']);
                    }

                    $db->createCommand()->update('meetings', $meetingData, [
                        'id' => $id,
                        'school_id' => $this->school_id
                    ])->execute();

                    // Clear related data
                    $db->createCommand()->delete('meeting_members', ['meeting_id' => $id])->execute();
                    $db->createCommand()->delete('notifications', ['meeting_id' => $id])->execute();
                    // $db->createCommand()->delete('meeting_logs', ['meeting_id' => $id])->execute();

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Updated meeting: ' . $meetingData['title'],
                        'update',
                        $id,
                        'online_class',
                        ['room_code' => $meetingData['room_code'], 'start_time' => $meetingData['start_datetime'], 'members_count' => count($members)]
                    );

                    Yii::$app->session->setFlash('toast', 'Meeting updated successfully.');
                } else {
                    $id = Yii::$app->security->generateRandomString(36);
                    $meetingData['id'] = $id;
                    $meetingData['school_id'] = $this->school_id;
                    $meetingData['created_at'] = date('Y-m-d H:i:s');
                    $db->createCommand()->insert('meetings', $meetingData)->execute();

                    // Log activity
                    Yii::$app->Component->Activitylog(
                        'Created new meeting: ' . $meetingData['title'],
                        'create',
                        $id,
                        'online_class',
                        ['room_code' => $meetingData['room_code'], 'start_time' => $meetingData['start_datetime'], 'members_count' => count($members)]
                    );

                    Yii::$app->session->setFlash('toast', 'Meeting created successfully.');
                }

                $now = date('Y-m-d H:i:s');

                foreach ($members as $member) {
                    $memberId = $member['user_id'] ?? null;
                    $templateId = $member['permissions_template_id'] ?? null;

                    if (!$memberId || !$templateId) {
                        Yii::warning("Skipping member due to missing data: " . json_encode($member), __METHOD__);
                        continue;
                    }

                    // Handle checkbox values - they're only present if checked
                    $canSpeak = isset($member['can_speak']) && $member['can_speak'] == '1' ? 1 : 0;
                    $canShareVideo = isset($member['can_share_video']) && $member['can_share_video'] == '1' ? 1 : 0;
                    $canShareScreen = isset($member['can_share_screen']) && $member['can_share_screen'] == '1' ? 1 : 0;

                    try {
                        // Insert into meeting_members
                        $memberIdString = Yii::$app->security->generateRandomString(36);
                        $db->createCommand()->insert('meeting_members', [
                            'id' => $memberIdString,
                            'meeting_id' => $id,
                            'user_id' => $memberId,
                            'permissions_template_id' => $templateId,
                            'can_speak' => $canSpeak,
                            'can_share_video' => $canShareVideo,
                            'can_share_screen' => $canShareScreen,
                            'invited_by' => Yii::$app->user->id,
                            'joined_at' => null,
                            'is_allowed' => 1, // Default to allowed
                        ])->execute();

                        // Insert into notifications
                        $db->createCommand()->insert('notifications', [
                            'id' => Yii::$app->security->generateRandomString(36),
                            'user_id' => $memberId,
                            'meeting_id' => $id,
                            'message' => "You are invited to the meeting: " . $meetingData['title'],
                            'send_at' => $now,
                            'sent' => 0,
                        ])->execute();

                        Yii::info("Successfully added member: User ID $memberId to meeting $id", __METHOD__);
                    } catch (\Exception $e) {
                        Yii::error("Failed to add member $memberId to meeting $id: " . $e->getMessage(), __METHOD__);
                        // Continue with other members even if one fails
                    }
                }

                // Add success message with member count
                $memberCount = count($members);
                $message = $isUpdate ? "Meeting updated successfully with $memberCount members." : "Meeting created successfully with $memberCount members.";

                // Add warning if no members were added
                if ($memberCount == 0) {
                    $message .= " Warning: No members were added to this meeting.";
                }

                Yii::$app->session->setFlash('toast', $message);

                return $this->redirect(['onlineclass/index']);
            }
        }


        $meeting = null;
        $members = [];

        if ($id) {
            $meeting = $this->findMeetingById($id);
            if (!$meeting) {
                Yii::$app->session->setFlash('toast', 'Meeting not found or access denied.');
                return $this->redirect(['onlineclass/index']);
            }

            $members = $db->createCommand("
                SELECT mm.*, CONCAT(su.first_name, ' ', su.last_name) AS name, su.email, 
                (SELECT name from roles WHERE id = su.role_id) as role_name
                FROM meeting_members mm
                JOIN system_users su ON su.id = mm.user_id
                WHERE mm.meeting_id = :meeting_id
            ", [':meeting_id' => $meeting['id']])->queryAll();

            $meeting['members'] = $members;
        }

        // Get all available users for host selection (Super Admins and Teachers)
        $availableHosts = $db->createCommand("
            SELECT id, CONCAT(first_name, ' ', last_name) AS name, 
                   (SELECT name FROM roles WHERE id = role_id) AS role_name
            FROM system_users 
            WHERE role_id IN (1, 2) 
              AND school_id = :school_id
            ORDER BY role_id, first_name ASC
        ")->bindValue(':school_id', $this->school_id)->queryAll();

        $roles = (new \yii\db\Query())->from('roles')->all();
        $users = (new \yii\db\Query())
            ->from('system_users')
            ->where(['school_id' => $this->school_id])
            ->all();
        $templates = (new \yii\db\Query())->from('permissions_template')->all();

        return $this->render('new_meeting', [
            'meeting' => $meeting,
            'members' => $members,
            'users' => $users,
            'roles' => $roles,
            'templates' => $templates,
            'availableHosts' => $availableHosts,
        ]);
    }

    public function actionGetmembers()
    {
        Yii::$app->response->format = Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', 'text/html; charset=utf-8');

        try {
            $request = Yii::$app->request;

            if (!$request->isPost) {
                return '<tr><td style="text-align:center" colspan="8">Invalid request method.</td></tr>';
            }

            $db = Yii::$app->db;
            $templates = $db->createCommand("SELECT * FROM permissions_template")->queryAll();

            $postData = Yii::$app->request->post();
            $role = $postData['role'] ?? '';
            $class_id = $postData['class_id'] ?? '';
            $section_id = $postData['section_id'] ?? '';
            $members = [];

            if (empty($role)) {
                return '<tr><td style="text-align:center" colspan="8">Please select a role type first.</td></tr>';
            }

            if ($role == 4) { // Student role
                if (!empty($class_id) && !empty($section_id)) {
                    // Get students from specific class and section
                    $members = $db->createCommand("
                        SELECT 
                            su.id, 
                            CONCAT(su.first_name, ' ', su.last_name) AS name,
                            r.name as role_name,
                            su.email,
                            su.referance
                        FROM system_users su
                        INNER JOIN students s ON s.student_id = su.referance AND s.school_id = :school_id
                        INNER JOIN roles r ON su.role_id = r.id
                        WHERE su.role_id = :role_id 
                        AND s.class_id = :class_id 
                        AND s.section_id = :section_id
                        AND su.school_id = :school_id
                        ORDER BY s.roll_no ASC
                    ")->bindValues([
                        ':role_id' => $role,
                        ':class_id' => $class_id,
                        ':section_id' => $section_id,
                        ':school_id' => $this->school_id
                    ])->queryAll();
                } else {
                    // Get all students
                    $members = $db->createCommand("
                        SELECT 
                            su.id, 
                            CONCAT(su.first_name, ' ', su.last_name) AS name,
                            r.name as role_name,
                            su.email
                        FROM system_users su
                        INNER JOIN roles r ON su.role_id = r.id
                        WHERE su.role_id = :role_id
                        AND su.school_id = :school_id
                        ORDER BY su.first_name ASC
                    ")->bindValues([
                        ':role_id' => $role,
                        ':school_id' => $this->school_id
                    ])->queryAll();
                }
            } else {
                // Get all users from other roles (Super Admin, Admin, Teacher, etc.)
                $members = $db->createCommand("
                    SELECT 
                        su.id, 
                        CONCAT(su.first_name, ' ', su.last_name) AS name,
                        r.name as role_name,
                        su.email
                    FROM system_users su
                    INNER JOIN roles r ON su.role_id = r.id
                    WHERE su.role_id = :role_id
                    AND su.school_id = :school_id
                    ORDER BY su.first_name ASC
                ")->bindValues([
                    ':role_id' => $role,
                    ':school_id' => $this->school_id
                ])->queryAll();
            }

            if (empty($members)) {
                return '<tr><td style="text-align:center" colspan="8">No members found for the selected criteria.</td></tr>';
            }

            $html = '';
            foreach ($members as $index => $member) {
                $member_meeting = $db->createCommand(
                    "SELECT * FROM `meeting_members` 
                        WHERE user_id = '" . $member['id'] . "'"
                )->queryOne();

                // Determine role badge color
                $roleBadgeClass = 'label-info';
                if ($member['role_name'] == 'Super Admin') {
                    $roleBadgeClass = 'label-danger';
                } elseif ($member['role_name'] == 'Teacher') {
                    $roleBadgeClass = 'label-primary';
                }

                $memberEmail = isset($member['email']) ? htmlspecialchars($member['email']) : '';

                $html .= '<tr id="' . $member['id'] . '" class="member-row" data-role-id="' . $role . '" data-email="' . $memberEmail . '">';
                $html .= '<td>';
                $html .= '<span class="label ' . $roleBadgeClass . '">' . substr($member['role_name'], 0, 3) . '</span>';
                $html .= '<input type="hidden" name="members[' . $index . '][user_id]" value="' . $member['id'] . '">';
                $html .= '<input type="hidden" class="role-id-field" value="' . $role . '">';
                $html .= '</td>';
                $html .= '<td>';
                $html .= '<strong>' . htmlspecialchars($member['name']) . '</strong>';
                $html .= '<br><small class="text-muted">' . htmlspecialchars($member['role_name']) . '</small>';
                $html .= '</td>';
                $html .= '<td>';
                $html .= '<select name="members[' . $index . '][permissions_template_id]" class="form-control input-sm" onchange="setPermissions(this)">';

                foreach ($templates as $template) {
                    $selected = (!empty($member_meeting) && $member_meeting['permissions_template_id'] == $template['id']) ? 'selected' : '';
                    $html .= '<option value="' . $template['id'] . '" ' . $selected . ' ';
                    $html .= 'data-can_speak="' . $template['can_speak'] . '" ';
                    $html .= 'data-can_video="' . $template['can_share_video'] . '" ';
                    $html .= 'data-can_screen="' . $template['can_share_screen'] . '">';
                    $html .= htmlspecialchars($template['name']);
                    $html .= '</option>';
                }

                $html .= '</select>';
                $html .= '</td>';
                $html .= '<td style="text-align: center;">';
                $html .= '<div class="checkbox">';
                $html .= '<label>';
                $checked = (!empty($member_meeting) && $member_meeting['can_speak']) ? 'checked' : '';
                $html .= '<input type="checkbox" name="members[' . $index . '][can_speak]" value="1" ' . $checked . '>';
                $html .= '</label>';
                $html .= '</div>';
                $html .= '</td>';
                $html .= '<td style="text-align: center;">';
                $html .= '<div class="checkbox">';
                $html .= '<label>';
                $checked = (!empty($member_meeting) && $member_meeting['can_share_video']) ? 'checked' : '';
                $html .= '<input type="checkbox" name="members[' . $index . '][can_share_video]" value="1" ' . $checked . '>';
                $html .= '</label>';
                $html .= '</div>';
                $html .= '</td>';
                $html .= '<td style="text-align: center;">';
                $html .= '<div class="checkbox">';
                $html .= '<label>';
                $checked = (!empty($member_meeting) && $member_meeting['can_share_screen']) ? 'checked' : '';
                $html .= '<input type="checkbox" name="members[' . $index . '][can_share_screen]" value="1" ' . $checked . '>';
                $html .= '</label>';
                $html .= '</div>';
                $html .= '</td>';
                $html .= '<td style="text-align: center;">';
                $html .= '<div class="radio">';
                $html .= '<label>';
                $html .= '<input type="radio" name="host_user_id" value="' . $member['id'] . '">';
                $html .= '<i class="fa fa-crown text-warning"></i>';
                $html .= '</label>';
                $html .= '</div>';
                $html .= '</td>';
                $html .= '<td style="text-align: center;">';
                $html .= '<button type="button" onclick="removeMember(this)" class="btn btn-danger btn-xs">';
                $html .= '<i class="fa fa-trash"></i>';
                $html .= '</button>';
                $html .= '</td>';
                $html .= '</tr>';
            }

            return $html;
        } catch (\Exception $e) {
            Yii::error('Error in actionGetmembers: ' . $e->getMessage());
            return '<tr><td style="text-align:center" colspan="8">Error loading members: ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
        }
    }


    public function actionChangepermission()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $id = Yii::$app->request->post('member_id');
        $permission = Yii::$app->request->post('permission');
        $value = Yii::$app->request->post('value');

        $meetingExists = Yii::$app->db->createCommand("
            SELECT COUNT(*) FROM meeting_members WHERE id = :id
        ", [':id' => $id])->queryScalar();

        if ($meetingExists) {
            $update = Yii::$app->db->createCommand()->update('meeting_members', [
                $permission => $value,
            ], ['id' => $id])->execute();

            if ($update) {
                return ['status' => 'success'];
            }
        }

        return ['status' => 'error'];
    }
    // SELECT `id`, `peer_id`, `title`, `description`, `host_id`, `room_code`, `start_datetime`, `end_datetime`, `status`, `created_at` FROM `meetings` WHERE 1;
    // SELECT `id`, `meeting_id`, `user_id`, `peer_id`, `permissions_template_id`, `can_speak`, `can_share_video`, `can_share_screen`, `is_allowed`, `invited_by`, `joined_at` FROM `meeting_members` WHERE 1


    public function actionRoom()
    {
        $db = Yii::$app->db;
        $permissions = $this->check_permissions(30, null, 'view');
        $userId = Yii::$app->user->id ?? $_SESSION['user_array']['id'] ?? null;
        $room_id = null;

        // Accept both POST and GET parameters
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            if (isset($postData['for']) && $postData['for'] === 'joining' && isset($postData['id'])) {
                $room_id = $postData['id'];
            } elseif (isset($postData['id'])) {
                $room_id = $postData['id'];
            }
        }

        // Also check GET parameters
        if ($room_id === null) {
            $room_id = Yii::$app->request->get('id');
        }

        if ($room_id === null || $userId === null) {
            Yii::$app->session->setFlash('toast', 'Invalid Meeting ID or User not authenticated...');
            return $this->redirect(['onlineclass/index']);
        }

        $meeting = $db->createCommand("
            SELECT m.*, CONCAT(u.first_name, ' ', u.last_name) AS host_name
            FROM meetings m
            LEFT JOIN system_users u ON u.id = m.host_id
            WHERE m.id = :meeting_id 
              AND m.school_id = :school_id
              AND m.status IN ('scheduled', 'ongoing')
        ", [
            ':meeting_id' => $room_id,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$meeting) {
            Yii::$app->session->setFlash('toast', "Invalid meeting link or meeting is not active.");
            return $this->redirect(['onlineclass/index']);
        }

        // Check if user is authorized (either host or invited member)
        $isHost = ($meeting['host_id'] == $userId);
        $isMember = $db->createCommand("
            SELECT COUNT(*) FROM meeting_members 
            WHERE meeting_id = :meeting_id AND user_id = :user_id
        ", [
            ':meeting_id' => $meeting['id'],
            ':user_id' => $userId
        ])->queryScalar();

        if (!$isHost && !$isMember) {
            Yii::$app->session->setFlash('toast', "You are not authorized to join this meeting.");
            return $this->redirect(['onlineclass/index']);
        }

        // Time validation (optional - uncomment if needed)
        $currentTime = date('Y-m-d H:i:s');
        // Allow joining 15 minutes before start time
        $allowJoinTime = date('Y-m-d H:i:s', strtotime($meeting['start_datetime'] . ' - 15 minutes'));
        if ($currentTime < $allowJoinTime) {
            $minutesUntilStart = round((strtotime($meeting['start_datetime']) - strtotime($currentTime)) / 60);
            Yii::$app->session->setFlash('toast', "Meeting starts in {$minutesUntilStart} minutes. You can join 15 minutes before start time.");
            return $this->redirect(['onlineclass/index']);
        }

        $allowEndTime = date('Y-m-d H:i:s', strtotime($meeting['end_datetime']));
        if ($currentTime > $allowEndTime) {
            Yii::$app->session->setFlash('toast', "Meeting has ended. You cannot join an ended meeting.");
            return $this->redirect(['onlineclass/index']);
        }

        // Auto-update meeting status to 'ongoing' when someone joins
        if ($meeting['status'] === 'scheduled') {
            $db->createCommand()->update(
                'meetings',
                ['status' => 'ongoing'],
                ['id' => $meeting['id']]
            )->execute();
            $meeting['status'] = 'ongoing';
        }

        // Log activity - user joining meeting
        $userName = Yii::$app->session->get('user_array')['first_name'] . ' ' . Yii::$app->session->get('user_array')['last_name'];
        Yii::$app->Component->Activitylog(
            'Joined meeting: ' . $meeting['title'],
            'view',
            $meeting['id'],
            'online_class',
            ['room_code' => $meeting['room_code'], 'user_name' => $userName, 'is_host' => $isHost]
        );

        // Get meeting members with their permissions
        $members = $db->createCommand("
            SELECT mm.*, 
                   pt.name AS permission_label,
                   mm.can_speak, mm.can_share_video, mm.can_share_screen,
                   CONCAT(su.first_name, ' ', su.last_name) AS name, 
                   su.email, 
                   (SELECT name FROM roles WHERE id = su.role_id) AS role_name
            FROM meeting_members mm
            LEFT JOIN permissions_template pt ON mm.permissions_template_id = pt.id
            LEFT JOIN system_users su ON su.id = mm.user_id
            WHERE mm.meeting_id = :meeting_id AND mm.is_allowed = 1
        ", [':meeting_id' => $meeting['id']])->queryAll();

        // If user is host but not in members list, add them with full permissions
        if ($isHost) {
            $hostInMembers = false;
            foreach ($members as $member) {
                if ($member['user_id'] == $userId) {
                    $hostInMembers = true;
                    break;
                }
            }

            if (!$hostInMembers) {
                $hostUser = $db->createCommand("
                    SELECT id, CONCAT(first_name, ' ', last_name) AS name, email,
                           (SELECT name FROM roles WHERE id = role_id) AS role_name
                    FROM system_users WHERE id = :host_id
                ", [':host_id' => $userId])->queryOne();

                if ($hostUser) {
                    $members[] = [
                        'user_id' => $userId,
                        'name' => $hostUser['name'],
                        'email' => $hostUser['email'],
                        'role_name' => $hostUser['role_name'],
                        'permission_label' => 'Host (Full Access)',
                        'can_speak' => 1,
                        'can_share_video' => 1,
                        'can_share_screen' => 1,
                    ];
                }
            }
        }

        $meeting['members'] = $members;

        // Load meeting settings (specific or global defaults)
        $meetingSettings = $db->createCommand("
            SELECT * FROM meeting_settings WHERE meeting_id = :meeting_id
        ", [':meeting_id' => $meeting['id']])->queryOne();

        // If no specific settings, load global defaults
        if (!$meetingSettings) {
            $meetingSettings = $db->createCommand("
                SELECT * FROM meeting_settings WHERE meeting_id = 'global'
            ")->queryOne();
        }

        // If still no settings, use hardcoded defaults
        if (!$meetingSettings) {
            $meetingSettings = $this->getDefaultSettings();
        }

        return $this->render('room', [
            'can' => $permissions,
            'meeting' => $meeting,
            'settings' => $meetingSettings,
        ]);
    }

    public function actionRegisterpeer()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $data = json_decode(Yii::$app->request->getRawBody(), true);

        if (!isset($data['room'], $data['peer_id']) || !isset($_SESSION['user_array']['id'])) {
            return ['status' => 'error', 'message' => 'Missing data or not authenticated'];
        }

        $room = preg_replace("/[^a-zA-Z0-9]/", '', $data['room']);
        $peerId = $data['peer_id'];
        $userId = $_SESSION['user_array']['id'];
        $userName = $_SESSION['user_array']['first_name'] . ' ' . $_SESSION['user_array']['last_name'];
        $videoEnabled = isset($data['video_enabled']) ? (int)$data['video_enabled'] : 1;
        $audioEnabled = isset($data['audio_enabled']) ? (int)$data['audio_enabled'] : 1;

        $meeting = $this->findMeetingByRoom($room);
        if (!$meeting) {
            return ['status' => 'error', 'message' => 'Meeting not found'];
        }

        try {
            // Remove existing peer registration for this user in this room
            Yii::$app->db->createCommand()->delete('meeting_peers', ['room_code' => $room, 'user_id' => $userId])->execute();

            // Insert new peer registration with status
            Yii::$app->db->createCommand()->insert('meeting_peers', [
                'room_code' => $room,
                'user_id' => $userId,
                'peer_id' => $peerId,
                'user_name' => $userName,
                'video_enabled' => $videoEnabled,
                'audio_enabled' => $audioEnabled,
                'is_joined' => 1,
                'joined_at' => new \yii\db\Expression('NOW()'),
                'last_activity' => new \yii\db\Expression('NOW()'),
                'created_at' => new \yii\db\Expression('NOW()')
            ])->execute();

            Yii::$app->db->createCommand()->insert('meeting_logs', [
                'room_code' => $room,
                'user_id' => $userId,
                'peer_id' => $peerId,
                'join_time' => new \yii\db\Expression('NOW()'),
                'leave_time' => null
            ])->execute();

            return ['status' => 'ok'];
        } catch (\Exception $e) {
            Yii::error('Error in actionRegisterpeer: ' . $e->getMessage(), __METHOD__);
            return ['status' => 'error', 'message' => 'Failed to register peer: ' . $e->getMessage()];
        }
    }

    public function actionUnregisterpeer()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $data = json_decode(Yii::$app->request->getRawBody(), true);

        if (!isset($data['room'], $data['peer_id'])) {
            return ['status' => 'error', 'message' => 'Missing required parameters'];
        }

        $room = preg_replace("/[^a-zA-Z0-9]/", '', $data['room']);
        $peerId = $data['peer_id'];

        $meeting = $this->findMeetingByRoom($room);
        if (!$meeting) {
            return ['status' => 'error', 'message' => 'Meeting not found'];
        }

        try {
            // Update is_joined status to 0 instead of deleting
            $updated = Yii::$app->db->createCommand()
                ->update('meeting_peers', [
                    'is_joined' => 0,
                    'last_activity' => new \yii\db\Expression('NOW()')
                ], [
                    'room_code' => $room,
                    'peer_id' => $peerId
                ])
                ->execute();

            return $updated ? ['status' => 'ok'] : ['status' => 'error', 'message' => 'Failed to unregister peer'];
        } catch (\Exception $e) {
            Yii::error('Error in actionUnregisterpeer: ' . $e->getMessage(), __METHOD__);
            return ['status' => 'error', 'message' => 'Failed to unregister peer: ' . $e->getMessage()];
        }
    }

    public function actionLeavelog()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $data = json_decode(Yii::$app->request->getRawBody(), true);

        if (!isset($data['room'], $data['peer_id'])) {
            return ['status' => 'error', 'message' => 'Missing parameters'];
        }

        $room = preg_replace("/[^a-zA-Z0-9]/", '', $data['room']);
        $peerId = $data['peer_id'];

        $meeting = $this->findMeetingByRoom($room);
        if (!$meeting) {
            return ['status' => 'error', 'message' => 'Meeting not found'];
        }

        try {
            // Update leave_time in meeting_logs
            $updated = Yii::$app->db->createCommand()
                ->update('meeting_logs', ['leave_time' => new \yii\db\Expression('NOW()')], [
                    'room_code' => $room,
                    'peer_id' => $peerId,
                    'leave_time' => null
                ])
                ->execute();

            // Update is_joined status to 0 in meeting_peers (don't delete)
            Yii::$app->db->createCommand()
                ->update('meeting_peers', [
                    'is_joined' => 0,
                    'last_activity' => new \yii\db\Expression('NOW()')
                ], [
                    'room_code' => $room,
                    'peer_id' => $peerId
                ])
                ->execute();

            return $updated ? ['status' => 'ok'] : ['status' => 'error', 'message' => 'Leave not logged'];
        } catch (\Exception $e) {
            Yii::error('Error in actionLeavelog: ' . $e->getMessage(), __METHOD__);
            return ['status' => 'error', 'message' => 'Failed to log leave: ' . $e->getMessage()];
        }
    }

    public function actionPeers($room, $meeting_id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $room = preg_replace("/[^a-zA-Z0-9]/", '', $room);

        try {
            $meeting = $this->findMeetingById($meeting_id);
            if (!$meeting || $meeting['room_code'] !== $room) {
                return ['error' => 'Meeting not found'];
            }

            // Get all meeting members with their current status
            $participants = Yii::$app->db->createCommand("
                SELECT 
                    mm.user_id,
                    mm.meeting_id,
                    mm.can_speak,
                    mm.can_share_video,
                    mm.can_share_screen,
                    mm.is_allowed,
                    CONCAT(u.first_name, ' ', u.last_name) as name,
                    u.first_name,
                    u.last_name,
                    u.email,
                    mp.peer_id,
                    mp.video_enabled,
                    mp.audio_enabled,
                    mp.is_joined,
                    mp.joined_at,
                    mp.last_activity,
                    mp.created_at
                FROM meeting_members mm
                LEFT JOIN system_users u ON mm.user_id = u.id
                LEFT JOIN meeting_peers mp ON mm.user_id = mp.user_id AND mp.room_code = :room
                WHERE mm.meeting_id = :meeting_id AND mm.is_allowed = 1
                ORDER BY mm.id ASC
            ")
                ->bindValue(':room', $room)
                ->bindValue(':meeting_id', $meeting_id)
                ->queryAll();

            // Format the response
            $formattedPeers = [];
            foreach ($participants as $participant) {
                $peerData = [
                    'id' => $participant['peer_id'] ?: 'user_' . $participant['user_id'],
                    'user_id' => (int)$participant['user_id'],
                    'name' => trim($participant['name']),
                    'email' => $participant['email'],
                    'meeting_id' => (int)$participant['meeting_id'],
                    'videoEnabled' => $participant['video_enabled'] !== null ? (bool)$participant['video_enabled'] : (bool)$participant['can_share_video'],
                    'audioEnabled' => $participant['audio_enabled'] !== null ? (bool)$participant['audio_enabled'] : (bool)$participant['can_speak'],
                    'is_joined' => (bool)$participant['is_joined'],
                    'joined_at' => $participant['joined_at'] ?: null,
                    'last_activity' => $participant['last_activity'] ?: null,
                    'permissions' => [
                        'can_speak' => (bool)$participant['can_speak'],
                        'can_share_video' => (bool)$participant['can_share_video'],
                        'can_share_screen' => (bool)$participant['can_share_screen']
                    ]
                ];

                $formattedPeers[] = $peerData;
            }

            return $formattedPeers;
        } catch (\Exception $e) {
            Yii::error('Error in actionPeers: ' . $e->getMessage(), __METHOD__);
            return ['error' => 'Failed to fetch participants: ' . $e->getMessage()];
        }
    }

    public function actionUpdateparticipantstatus()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $data = json_decode(Yii::$app->request->getRawBody(), true);

        if (!isset($data['room'], $data['peer_id'], $data['videoEnabled'], $data['audioEnabled'])) {
            return ['status' => 'error', 'message' => 'Missing required parameters'];
        }

        $room = preg_replace("/[^a-zA-Z0-9]/", '', $data['room']);
        $peerId = $data['peer_id'];
        $videoEnabled = $data['videoEnabled'] ? 1 : 0;
        $audioEnabled = $data['audioEnabled'] ? 1 : 0;

        $meeting = $this->findMeetingByRoom($room);
        if (!$meeting) {
            return ['status' => 'error', 'message' => 'Meeting not found'];
        }

        // Update participant status in meeting_peers table
        $updated = Yii::$app->db->createCommand()
            ->update('meeting_peers', [
                'video_enabled' => $videoEnabled,
                'audio_enabled' => $audioEnabled,
                'last_activity' => new \yii\db\Expression('NOW()')
            ], [
                'room_code' => $room,
                'peer_id' => $peerId
            ])
            ->execute();

        return $updated ? ['status' => 'ok'] : ['status' => 'error', 'message' => 'Failed to update status'];
    }

    public function actionMuteall()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $rawBody = Yii::$app->request->getRawBody();
        $data = json_decode($rawBody, true);

        if (!isset($data['room'])) {
            return ['status' => 'error', 'message' => 'Missing room parameter'];
        }

        $room = preg_replace("/[^a-zA-Z0-9]/", '', $data['room']);

        $meeting = $this->findMeetingByRoom($room);
        if (!$meeting) {
            return ['status' => 'error', 'message' => 'Meeting not found'];
        }

        // Example: Update a 'muted' flag for all peers in the room (you need this column in your DB)
        $result = Yii::$app->db->createCommand()
            ->update('meeting_peers', ['muted' => 1], ['room_code' => $room])
            ->execute();

        if ($result !== false) {
            return ['status' => 'ok', 'message' => 'All participants muted'];
        } else {
            return ['status' => 'error', 'message' => 'Failed to mute participants'];
        }
    }

    public function actionRemoveparticipant()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $rawBody = Yii::$app->request->getRawBody();
        $data = json_decode($rawBody, true);

        if (!isset($data['room']) || !isset($data['peer_id'])) {
            return ['status' => 'error', 'message' => 'Missing room or peer_id parameter'];
        }

        $room = preg_replace("/[^a-zA-Z0-9]/", '', $data['room']);
        $peerId = $data['peer_id'];

        $meeting = $this->findMeetingByRoom($room);
        if (!$meeting) {
            return ['status' => 'error', 'message' => 'Meeting not found'];
        }

        // Delete participant by peer_id in the given room
        $deleted = Yii::$app->db->createCommand()
            ->delete('meeting_peers', ['room_code' => $room, 'peer_id' => $peerId])
            ->execute();

        if ($deleted) {
            // Optionally, notify other participants about removal here (e.g. via WebSocket)

            return ['status' => 'ok', 'message' => 'Participant removed'];
        } else {
            return ['status' => 'error', 'message' => 'Participant not found or could not be removed'];
        }
    }

    public function actionGetparticipantstatus()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $room = Yii::$app->request->get('room');

        if (!$room) {
            return ['success' => false, 'message' => 'Missing room parameter'];
        }

        $room = preg_replace("/[^a-zA-Z0-9]/", '', $room);

        try {
            // Get meeting ID from room code
            $meeting = Yii::$app->db->createCommand("
                SELECT id, host_id FROM meetings 
                WHERE room_code = :room_code 
                  AND school_id = :school_id
                  AND status IN ('scheduled', 'ongoing')
            ")->bindValues([
                ':room_code' => $room,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$meeting) {
                return ['success' => false, 'message' => 'Meeting not found'];
            }

            // Get currently active participants from meeting_peers table
            // Active means they have a record and last_activity is within last 30 seconds
            $activePeers = Yii::$app->db->createCommand("
                SELECT 
                    mp.user_id,
                    mp.peer_id,
                    mp.video_enabled,
                    mp.audio_enabled,
                    mp.last_activity,
                    CONCAT(su.first_name, ' ', su.last_name) AS name,
                    su.email
                FROM meeting_peers mp
                LEFT JOIN system_users su ON su.id = mp.user_id
                WHERE mp.room_code = :room_code
                AND mp.last_activity >= DATE_SUB(NOW(), INTERVAL 30 SECOND)
                ORDER BY mp.joined_at ASC
            ", [':room_code' => $room])->queryAll();

            // Format participants data
            $participants = [];
            foreach ($activePeers as $peer) {
                $participants[] = [
                    'id' => (int)$peer['user_id'],
                    'name' => $peer['name'] ?? 'Unknown User',
                    'email' => $peer['email'] ?? '',
                    'isHost' => ((int)$peer['user_id'] === (int)$meeting['host_id']),
                    'videoEnabled' => (bool)$peer['video_enabled'],
                    'audioEnabled' => (bool)$peer['audio_enabled'],
                    'peerId' => $peer['peer_id'],
                    'lastActivity' => $peer['last_activity']
                ];
            }

            return [
                'success' => true,
                'participants' => $participants,
                'count' => count($participants)
            ];
        } catch (\Exception $e) {
            Yii::error('Error getting participant status: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error retrieving participant status',
                'error' => $e->getMessage()
            ];
        }
    }

    public function actionCheckrecordingstatus()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $room = Yii::$app->request->get('room');

        if (!$room) {
            return ['success' => false, 'message' => 'Missing room parameter'];
        }

        $room = preg_replace("/[^a-zA-Z0-9]/", '', $room);

        try {
            // Check if HOST has joined by looking at meeting_peers table
            $meeting = Yii::$app->db->createCommand("
                SELECT id, host_id 
                FROM meetings 
                WHERE room_code = :room_code 
                  AND school_id = :school_id
                  AND status IN ('scheduled', 'ongoing')
            ")->bindValues([
                ':room_code' => $room,
                ':school_id' => $this->school_id
            ])->queryOne();

            $hostJoined = false;
            $recordingStarted = false;

            if ($meeting) {
                // Check if host is in meeting_peers (active within last 30 seconds)
                $hostPeer = Yii::$app->db->createCommand("
                    SELECT user_id 
                    FROM meeting_peers 
                    WHERE room_code = :room_code 
                    AND user_id = :host_id
                    AND last_activity >= DATE_SUB(NOW(), INTERVAL 30 SECOND)
                    LIMIT 1
                ", [
                    ':room_code' => $room,
                    ':host_id' => $meeting['host_id']
                ])->queryOne();

                $hostJoined = !empty($hostPeer);

                // Also check recording status if column exists
                $recordingCheck = Yii::$app->db->createCommand("
                    SELECT recording_started 
                    FROM meetings 
                    WHERE room_code = :room_code
                ", [':room_code' => $room])->queryOne();

                if ($recordingCheck && isset($recordingCheck['recording_started'])) {
                    $recordingStarted = (bool)$recordingCheck['recording_started'];
                }
            }

            return [
                'success' => true,
                'recording_started' => $recordingStarted,
                'host_joined' => $hostJoined,
                'room' => $room
            ];
        } catch (\Exception $e) {
            // If error, allow join (fail open)
            Yii::error('Error checking recording status: ' . $e->getMessage());
            return [
                'success' => true,
                'recording_started' => false,
                'host_joined' => true, // Allow join on error
                'room' => $room
            ];
        }
    }

    public function actionStartrecording()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $data = json_decode(Yii::$app->request->getRawBody(), true);

        if (!isset($data['room'])) {
            return ['success' => false, 'message' => 'Missing room parameter'];
        }

        $room = preg_replace("/[^a-zA-Z0-9]/", '', $data['room']);

        try {
            $meeting = $this->findMeetingByRoom($room);
            if (!$meeting) {
                return [
                    'success' => false,
                    'message' => 'Meeting not found'
                ];
            }

            // Mark recording as started in meetings table
            $updated = Yii::$app->db->createCommand()
                ->update(
                    'meetings',
                    ['recording_started' => 1],
                    ['room_code' => $room, 'status' => ['scheduled', 'ongoing'], 'school_id' => $this->school_id]
                )->execute();

            if ($updated > 0) {
                return [
                    'success' => true,
                    'message' => 'Recording status updated',
                    'updated' => $updated
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Meeting not found or already updated'
                ];
            }
        } catch (\Exception $e) {
            Yii::error('Error starting recording: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error starting recording',
                'error' => $e->getMessage()
            ];
        }
    }


    public function actionUploadrecording()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $room = Yii::$app->request->post('room');
        $room = preg_replace("/[^a-zA-Z0-9]/", '', $room);

        $meeting = $this->findMeetingByRoom($room);
        if (!$meeting) {
            return ['success' => false, 'error' => 'Meeting not found'];
        }

        $uploadDir = Yii::getAlias('@webroot/meeting/');

        // Create directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0775, true)) {
                Yii::error("Failed to create upload directory: $uploadDir");
                return ['success' => false, 'error' => 'Unable to create upload directory. Please contact administrator.'];
            }

            // Set permissions explicitly
            @chmod($uploadDir, 0775);
        }

        // Check if directory is writable
        if (!is_writable($uploadDir)) {
            Yii::error("Upload directory is not writable: $uploadDir");
            return ['success' => false, 'error' => 'Upload directory is not writable. Please contact administrator.'];
        }

        if (isset($_FILES['recording']) && $_FILES['recording']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['recording']['tmp_name'];
            $originalName = basename($_FILES['recording']['name']);
            $fileSize = $_FILES['recording']['size'];

            // Check file size (max 500MB)
            if ($fileSize > 500 * 1024 * 1024) {
                return ['success' => false, 'error' => 'File is too large. Maximum size is 500MB.'];
            }

            // Get original filename to determine extension
            $originalName = basename($_FILES['recording']['name']);
            $fileExtension = pathinfo($originalName, PATHINFO_EXTENSION);

            // Default to mp4 if no extension or unsupported extension
            if (empty($fileExtension) || !in_array(strtolower($fileExtension), ['mp4', 'webm'])) {
                $fileExtension = 'mp4';
            }

            // Create unique filename with proper extension
            $fileName = 'recording_' . $room . '_' . time() . '.' . $fileExtension;
            $filePath = $uploadDir . $fileName;

            // Attempt to move file
            if (@move_uploaded_file($tmpName, $filePath)) {
                // Set file permissions
                @chmod($filePath, 0644);

                $fileUrl = '/web/meeting/' . $fileName;

                // Find meeting by room_code
                if ($meeting) {
                    // Save recording info to database
                    try {
                        Yii::$app->db->createCommand()->insert('meeting_recordings', [
                            'id' => Yii::$app->security->generateRandomString(36),
                            'meeting_id' => $meeting['id'],
                            'file_name' => $fileName,
                            'file_path' => $fileUrl,
                            'file_size' => $fileSize,
                            'recorded_by' => Yii::$app->user->id,
                            'recorded_at' => date('Y-m-d H:i:s'),
                            'duration' => null,
                        ])->execute();

                        Yii::info("Recording saved successfully: $fileName (Size: " . round($fileSize / 1024 / 1024, 2) . " MB)");

                        // Log activity
                        Yii::$app->Component->Activitylog(
                            'Uploaded meeting recording: ' . $fileName,
                            'create',
                            $meeting['id'],
                            'online_class',
                            ['file_name' => $fileName, 'file_size_mb' => round($fileSize / 1024 / 1024, 2), 'room_code' => $room]
                        );

                        return [
                            'success' => true,
                            'file' => $fileUrl,
                            'message' => 'Recording saved successfully',
                            'file_size' => $fileSize
                        ];
                    } catch (\Exception $e) {
                        Yii::error("Failed to save recording to database: " . $e->getMessage());

                        // File was saved but database failed - still return success
                        return [
                            'success' => true,
                            'file' => $fileUrl,
                            'warning' => 'Recording saved but failed to log to database'
                        ];
                    }
                } else {
                    Yii::warning("Meeting not found for room code: $room");
                    return [
                        'success' => true,
                        'file' => $fileUrl,
                        'warning' => 'Recording saved but meeting not found in database'
                    ];
                }
            } else {
                $error = error_get_last();
                Yii::error("Failed to move uploaded file: " . ($error ? $error['message'] : 'Unknown error'));

                return [
                    'success' => false,
                    'error' => 'Failed to save recording file. Please check server permissions.'
                ];
            }
        } else {
            $errorMsg = 'No recording file uploaded';
            if (isset($_FILES['recording']['error'])) {
                switch ($_FILES['recording']['error']) {
                    case UPLOAD_ERR_INI_SIZE:
                    case UPLOAD_ERR_FORM_SIZE:
                        $errorMsg = 'File is too large';
                        break;
                    case UPLOAD_ERR_PARTIAL:
                        $errorMsg = 'File upload was interrupted';
                        break;
                    case UPLOAD_ERR_NO_FILE:
                        $errorMsg = 'No file was uploaded';
                        break;
                    default:
                        $errorMsg = 'Upload error occurred';
                }
            }

            return ['success' => false, 'error' => $errorMsg];
        }
    }

    public function actionGetrecordings()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $meetingId = Yii::$app->request->get('meeting_id');

        if (!$meetingId) {
            return ['success' => false, 'error' => 'Meeting ID required'];
        }

        $meeting = null;
        $meeting = $this->findMeetingById($meetingId);
        if (!$meeting) {
            return ['success' => false, 'error' => 'Meeting not found'];
        }

        $recordings = Yii::$app->db->createCommand("
            SELECT r.*, 
                   CONCAT(u.first_name, ' ', u.last_name) AS recorded_by_name,
                   m.title AS meeting_title
            FROM meeting_recordings r
            LEFT JOIN system_users u ON u.id = r.recorded_by
            LEFT JOIN meetings m ON m.id = r.meeting_id
            WHERE r.meeting_id = :meeting_id
            ORDER BY r.recorded_at DESC
        ", [':meeting_id' => $meetingId])->queryAll();

        return ['success' => true, 'recordings' => $recordings];
    }

    public function actionRecordings()
    {
        $permissions = $this->check_permissions(30, null, 'view');
        $meetingId = Yii::$app->request->get('meeting_id');
        $db = Yii::$app->db;

        if (!$meetingId) {
            Yii::$app->session->setFlash('toast', 'Meeting ID required');
            return $this->redirect(['onlineclass/index']);
        }

        // Get meeting info
        $meeting = $db->createCommand("
            SELECT m.*, CONCAT(u.first_name, ' ', u.last_name) AS host_name
            FROM meetings m
            LEFT JOIN system_users u ON u.id = m.host_id
            WHERE m.id = :meeting_id
              AND m.school_id = :school_id
        ", [
            ':meeting_id' => $meetingId,
            ':school_id' => $this->school_id
        ])->queryOne();

        if (!$meeting) {
            Yii::$app->session->setFlash('toast', 'Meeting not found');
            return $this->redirect(['onlineclass/index']);
        }

        // Get all recordings
        $recordings = $db->createCommand("
            SELECT r.*, 
                   CONCAT(u.first_name, ' ', u.last_name) AS recorded_by_name
            FROM meeting_recordings r
            LEFT JOIN system_users u ON u.id = r.recorded_by
            WHERE r.meeting_id = :meeting_id
            ORDER BY r.recorded_at DESC
        ", [':meeting_id' => $meetingId])->queryAll();

        // Check if user is admin
        $userArray = Yii::$app->session->get('user_array');
        $isAdmin = ($userArray && $userArray['role_id'] == 1);

        return $this->render('recordings', [
            'meeting' => $meeting,
            'recordings' => $recordings,
            'can' => $permissions,
            'isAdmin' => $isAdmin,
        ]);
    }

    /**
     * Add a comment to a recording
     */
    public function actionAddcomment()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only POST requests allowed'
            ]);
        }

        // Debug logging
        Yii::info('AddComment called with POST data: ' . json_encode($_POST));

        $recordingId = Yii::$app->request->post('recording_id');
        $commentText = Yii::$app->request->post('comment_text');
        $timestampSeconds = Yii::$app->request->post('timestamp_seconds', 0);
        $colorScheme = Yii::$app->request->post('color_scheme', 'default');

        if (!$recordingId || !$commentText) {
            return $this->asJson([
                'success' => false,
                'message' => 'Recording ID and comment text are required'
            ]);
        }

        $recording = $this->findRecordingById($recordingId);
        if (!$recording) {
            return $this->asJson([
                'success' => false,
                'message' => 'Recording not found'
            ]);
        }

        // Get current user
        $userArray = Yii::$app->session->get('user_array');
        if (!$userArray) {
            return $this->asJson([
                'success' => false,
                'message' => 'User not logged in'
            ]);
        }

        $userId = $userArray['id'];

        try {
            $recording = $this->findRecordingById($recordingId);
            if (!$recording) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Recording not found'
                ]);
            }

            $db = Yii::$app->db;

            // Check if table exists, create if not
            $tableExists = $db->createCommand("SHOW TABLES LIKE 'video_comments'")->queryScalar();
            if (!$tableExists) {
                // Create the video_comments table
                $db->createCommand("
                    CREATE TABLE `video_comments` (
                        `id` int(11) NOT NULL AUTO_INCREMENT,
                        `recording_id` varchar(255) NOT NULL,
                        `user_id` int(11) NOT NULL,
                        `comment_text` text NOT NULL,
                        `timestamp_seconds` int(11) DEFAULT 0,
                        `color_scheme` varchar(50) DEFAULT 'default',
                        `created_at` datetime NOT NULL,
                        `updated_at` datetime NOT NULL,
                        PRIMARY KEY (`id`),
                        KEY `recording_id` (`recording_id`),
                        KEY `user_id` (`user_id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                ")->execute();

                Yii::info('Created video_comments table');
            }

            $result = $db->createCommand()->insert('video_comments', [
                'recording_id' => $recordingId,
                'user_id' => $userId,
                'comment_text' => $commentText,
                'timestamp_seconds' => (int)$timestampSeconds,
                'color_scheme' => $colorScheme,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ])->execute();

            if ($result) {
                $commentId = $db->getLastInsertID();
                return $this->asJson([
                    'success' => true,
                    'message' => 'Comment added successfully',
                    'comment_id' => $commentId
                ]);
            } else {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Failed to add comment'
                ]);
            }
        } catch (\Exception $e) {
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get comments for a recording
     */
    public function actionGetcomments()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $recordingId = Yii::$app->request->get('recording_id');

        // Debug logging
        Yii::info('GetComments called with recording_id: ' . $recordingId);

        if (!$recordingId) {
            return $this->asJson([
                'success' => false,
                'message' => 'Recording ID is required'
            ]);
        }

        $recording = $this->findRecordingById($recordingId);
        if (!$recording) {
            return $this->asJson([
                'success' => false,
                'message' => 'Recording not found'
            ]);
        }

        try {
            $db = Yii::$app->db;

            // Check if table exists
            $tableExists = $db->createCommand("SHOW TABLES LIKE 'video_comments'")->queryScalar();
            if (!$tableExists) {
                // Return empty comments if table doesn't exist
                return $this->asJson([
                    'success' => true,
                    'comments' => [],
                    'debug' => 'Table does not exist'
                ]);
            }

            $comments = $db->createCommand("
                SELECT c.*, 
                       CONCAT(u.first_name, ' ', u.last_name) AS author_name,
                       u.username AS author_username
                FROM video_comments c
                LEFT JOIN system_users u ON u.id = c.user_id
                WHERE c.recording_id = :recording_id
                ORDER BY c.created_at ASC
            ", [':recording_id' => $recordingId])->queryAll();

            Yii::info('Found ' . count($comments) . ' comments for recording_id: ' . $recordingId);

            return $this->asJson([
                'success' => true,
                'comments' => $comments,
                'debug' => 'Found ' . count($comments) . ' comments'
            ]);
        } catch (\Exception $e) {
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Delete a comment
     */
    public function actionDeletecomment()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only POST requests allowed'
            ]);
        }

        // Debug logging
        Yii::info('DeleteComment called with POST data: ' . json_encode($_POST));

        $commentId = Yii::$app->request->post('comment_id');

        if (!$commentId) {
            return $this->asJson([
                'success' => false,
                'message' => 'Comment ID is required'
            ]);
        }

        // Get current user
        $userArray = Yii::$app->session->get('user_array');
        if (!$userArray) {
            return $this->asJson([
                'success' => false,
                'message' => 'User not logged in'
            ]);
        }

        $userId = $userArray['id'];
        $userRole = $userArray['role_id'];

        try {
            $db = Yii::$app->db;

            // Check if table exists
            $tableExists = $db->createCommand("SHOW TABLES LIKE 'video_comments'")->queryScalar();
            if (!$tableExists) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Comments table does not exist'
                ]);
            }

            // Check if user can delete this comment (admin or comment owner)
            $comment = $db->createCommand("
                SELECT c.*, r.meeting_id
                FROM video_comments c
                JOIN meeting_recordings r ON r.id = c.recording_id
                JOIN meetings m ON m.id = r.meeting_id
                WHERE c.id = :comment_id
                  AND m.school_id = :school_id
            ")->bindValues([
                ':comment_id' => $commentId,
                ':school_id' => $this->school_id
            ])->queryOne();

            if (!$comment) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Comment not found'
                ]);
            }

            // Allow deletion if user is admin (role_id = 1) or comment owner
            if ($userRole != 1 && $comment['user_id'] != $userId) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'You can only delete your own comments'
                ]);
            }

            $result = $db->createCommand()->delete('video_comments', [
                'id' => $commentId
            ])->execute();

            if ($result) {
                return $this->asJson([
                    'success' => true,
                    'message' => 'Comment deleted successfully'
                ]);
            } else {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Failed to delete comment'
                ]);
            }
        } catch (\Exception $e) {
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Send a chat message
     */
    public function actionSendmessage()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only POST requests allowed'
            ]);
        }

        $requestData = json_decode(Yii::$app->request->getRawBody(), true);

        $room = $requestData['room'] ?? null;
        $userId = $requestData['user_id'] ?? null;
        $userName = $requestData['user_name'] ?? null;
        $message = $requestData['message'] ?? null;
        $replyTo = $requestData['reply_to'] ?? null;

        // Debug logging
        Yii::info('SendMessage called with room: ' . $room . ', userId: ' . $userId . ', userName: ' . $userName . ', message: ' . $message);

        if (!$room || !$userId || !$userName || !$message) {
            return $this->asJson([
                'success' => false,
                'message' => 'Missing required fields'
            ]);
        }

        $room = preg_replace("/[^a-zA-Z0-9]/", '', $room);

        $meeting = $this->findMeetingByRoom($room);
        if (!$meeting) {
            return $this->asJson([
                'success' => false,
                'message' => 'Meeting not found'
            ]);
        }

        try {
            $db = Yii::$app->db;

            // Check if table exists, create if not
            $tableExists = $db->createCommand("SHOW TABLES LIKE 'meeting_chat'")->queryScalar();
            if (!$tableExists) {
                // Create the meeting_chat table
                $db->createCommand("
                    CREATE TABLE `meeting_chat` (
                        `id` int(11) NOT NULL AUTO_INCREMENT,
                        `room_code` varchar(255) NOT NULL,
                        `user_id` int(11) NOT NULL,
                        `user_name` varchar(255) NOT NULL,
                        `message` text NOT NULL,
                        `reply_to` int(11) DEFAULT NULL,
                        `timestamp` datetime NOT NULL,
                        PRIMARY KEY (`id`),
                        KEY `room_code` (`room_code`),
                        KEY `user_id` (`user_id`),
                        KEY `timestamp` (`timestamp`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                ")->execute();

                Yii::info('Created meeting_chat table');
            }

            $result = $db->createCommand()->insert('meeting_chat', [
                'room_code' => $room,
                'user_id' => $userId,
                'user_name' => $userName,
                'message' => $message,
                'reply_to' => $replyTo,
                'timestamp' => date('Y-m-d H:i:s')
            ])->execute();

            if ($result) {
                $messageId = $db->getLastInsertID();

                // Return the complete message data
                $messageData = [
                    'id' => $messageId,
                    'room_code' => $room,
                    'user_id' => $userId,
                    'user_name' => $userName,
                    'message' => $message,
                    'reply_to' => $replyTo,
                    'timestamp' => date('Y-m-d H:i:s')
                ];

                return $this->asJson([
                    'success' => true,
                    'message' => $messageData
                ]);
            } else {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Failed to send message'
                ]);
            }
        } catch (\Exception $e) {
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get chat messages for a room
     */
    public function actionGetmessages()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $room = Yii::$app->request->get('room');
        $lastMessageId = Yii::$app->request->get('last_message_id', 0);
        $loadAll = Yii::$app->request->get('load_all', false);

        // Debug logging
        Yii::info('GetMessages called with room: ' . $room . ', lastMessageId: ' . $lastMessageId . ', loadAll: ' . ($loadAll ? 'true' : 'false'));

        if (!$room) {
            return $this->asJson([
                'success' => false,
                'message' => 'Room code is required'
            ]);
        }

        try {
            $db = Yii::$app->db;

            // Check if table exists
            $tableExists = $db->createCommand("SHOW TABLES LIKE 'meeting_chat'")->queryScalar();
            if (!$tableExists) {
                // Return empty messages if table doesn't exist
                return $this->asJson([
                    'success' => true,
                    'messages' => []
                ]);
            }

            // Build query based on load_all parameter
            if ($loadAll) {
                // Load all messages for the room
                $messages = $db->createCommand("
                    SELECT * FROM meeting_chat 
                    WHERE room_code = :room_code
                    ORDER BY timestamp ASC
                ", [
                    ':room_code' => $room
                ])->queryAll();
            } else {
                // Load only new messages since last_message_id
                $messages = $db->createCommand("
                    SELECT * FROM meeting_chat 
                    WHERE room_code = :room_code AND id > :last_message_id
                    ORDER BY timestamp ASC
                ", [
                    ':room_code' => $room,
                    ':last_message_id' => $lastMessageId
                ])->queryAll();
            }

            return $this->asJson([
                'success' => true,
                'messages' => $messages
            ]);
        } catch (\Exception $e) {
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Check if admin is present in the meeting
     */
    public function actionCheckadmin()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $room = Yii::$app->request->get('room');

        if (!$room) {
            return $this->asJson([
                'success' => false,
                'message' => 'Room code is required'
            ]);
        }

        try {
            $db = Yii::$app->db;

            $meeting = $this->findMeetingByRoom($room);
            if (!$meeting) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Meeting not found'
                ]);
            }

            // Check if there are any admin users (role_id = 1) currently in the meeting
            $adminCount = $db->createCommand("
                SELECT COUNT(*) 
                FROM meeting_peers mp
                INNER JOIN system_users su ON su.id = mp.user_id
                WHERE mp.room_code = :room_code AND su.role_id = 1
            ", [
                ':room_code' => $room
            ])->queryScalar();

            return $this->asJson([
                'success' => true,
                'admin_present' => $adminCount > 0,
                'admin_count' => $adminCount
            ]);
        } catch (\Exception $e) {
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * End meeting for all participants
     */
    public function actionEndmeeting()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only POST requests allowed'
            ]);
        }

        $requestData = json_decode(Yii::$app->request->getRawBody(), true);
        $room = $requestData['room'] ?? null;
        $reason = $requestData['reason'] ?? 'manual';

        if (!$room) {
            return $this->asJson([
                'success' => false,
                'message' => 'Room code is required'
            ]);
        }

        try {
            $db = Yii::$app->db;
            $meeting = $this->findMeetingByRoom($room);
            if (!$meeting) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Meeting not found'
                ]);
            }

            // Update meeting status to ended
            $db->createCommand()->update('meetings', [
                'status' => 'ended',
                'end_datetime' => date('Y-m-d H:i:s')
            ], ['room_code' => $room, 'school_id' => $this->school_id])->execute();

            // Log the meeting end
            $db->createCommand()->insert('meeting_logs', [
                'room_code' => $room,
                'user_id' => Yii::$app->user->id,
                'peer_id' => 'system',
                'join_time' => null,
                'leave_time' => date('Y-m-d H:i:s'),
                'action' => 'meeting_ended',
                'reason' => $reason
            ])->execute();

            Yii::info("Meeting ended for room: $room, reason: $reason");

            // Get meeting details for activity log
            if ($meeting) {
                // Log activity
                Yii::$app->Component->Activitylog(
                    'Ended meeting: ' . $meeting['title'],
                    'update',
                    $meeting['id'],
                    'online_class',
                    ['room_code' => $room, 'end_reason' => $reason]
                );
            }

            return $this->asJson([
                'success' => true,
                'message' => 'Meeting ended successfully'
            ]);
        } catch (\Exception $e) {
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Helper function to safely delete a file
     */
    private function deleteRecordingFile($filePath, $fileName)
    {
        // Construct the full file path
        // filePath from database is like "/web/meeting/filename.webm"
        // We need to remove "/web" and use the rest with @webroot
        $relativePath = str_replace('/web', '', $filePath);
        $fullPath = Yii::getAlias('@webroot') . $relativePath;

        Yii::info("Attempting to delete file: $fullPath (from DB path: $filePath)");

        if (file_exists($fullPath)) {
            if (unlink($fullPath)) {
                Yii::info("Successfully deleted file: $fullPath");
                return ['success' => true, 'file' => $fileName];
            } else {
                $error = error_get_last();
                $errorMsg = $error ? $error['message'] : 'Unknown error';
                Yii::error("Failed to delete file: $fullPath. Error: $errorMsg");
                return ['success' => false, 'error' => "Failed to delete file: $errorMsg"];
            }
        } else {
            Yii::warning("File does not exist: $fullPath");
            return ['success' => true, 'warning' => 'File does not exist'];
        }
    }

    /**
     * Delete a single recording
     */
    public function actionDeleterecording()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only POST requests allowed'
            ]);
        }

        // Check permissions for deletion
        $permissions = $this->check_permissions(30, null, 'edit');

        // Check if user is admin
        $userArray = Yii::$app->session->get('user_array');
        if (!$userArray || $userArray['role_id'] != 1) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only administrators can delete recordings'
            ]);
        }

        $recordingId = Yii::$app->request->post('recording_id');

        if (!$recordingId) {
            return $this->asJson([
                'success' => false,
                'message' => 'Recording ID is required'
            ]);
        }

        // Debug logging
        Yii::info("Attempting to delete recording with ID: $recordingId");

        try {
            $db = Yii::$app->db;

            // Get recording details
            $recording = $this->findRecordingById($recordingId);

            Yii::info("Recording query result: " . json_encode($recording));

            if (!$recording) {
                Yii::warning("Recording not found with ID: $recordingId");
                return $this->asJson([
                    'success' => false,
                    'message' => 'Recording not found'
                ]);
            }

            // Delete file from filesystem
            $fileDeletion = $this->deleteRecordingFile($recording['file_path'], $recording['file_name']);
            if (!$fileDeletion['success']) {
                Yii::warning("File deletion failed: " . $fileDeletion['error']);
            }

            // Delete related comments
            $db->createCommand()->delete('video_comments', ['recording_id' => $recordingId]);

            // Delete recording from database
            $deleted = $db->createCommand()->delete('meeting_recordings', ['id' => $recordingId])->execute();

            Yii::info("Delete query executed, affected rows: $deleted");

            if ($deleted > 0) {
                Yii::info("Recording deleted: {$recording['file_name']} (ID: $recordingId)");

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Deleted meeting recording: ' . $recording['file_name'],
                    'delete',
                    $recordingId,
                    'online_class',
                    ['file_name' => $recording['file_name'], 'meeting_id' => $recording['meeting_id']]
                );

                return $this->asJson([
                    'success' => true,
                    'message' => 'Recording and file deleted successfully'
                ]);
            } else {
                Yii::warning("No rows affected when deleting recording ID: $recordingId");
                return $this->asJson([
                    'success' => false,
                    'message' => 'Failed to delete recording from database - recording not found or already deleted'
                ]);
            }
        } catch (\Exception $e) {
            Yii::error("Error deleting recording: " . $e->getMessage());
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Delete recordings by date
     */
    public function actionDeleterecordingsbydate()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only POST requests allowed'
            ]);
        }

        // Check permissions for deletion
        $permissions = $this->check_permissions(30, null, 'edit');

        // Check if user is admin
        $userArray = Yii::$app->session->get('user_array');
        if (!$userArray || $userArray['role_id'] != 1) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only administrators can delete recordings'
            ]);
        }

        $meetingId = Yii::$app->request->post('meeting_id');
        $date = Yii::$app->request->post('date');

        if (!$meetingId || !$date) {
            return $this->asJson([
                'success' => false,
                'message' => 'Meeting ID and date are required'
            ]);
        }

        $meeting = $this->findMeetingById($meetingId);
        if (!$meeting) {
            return $this->asJson([
                'success' => false,
                'message' => 'Meeting not found'
            ]);
        }

        $meeting = $this->findMeetingById($meetingId);
        if (!$meeting) {
            return $this->asJson([
                'success' => false,
                'message' => 'Meeting not found'
            ]);
        }

        try {
            $db = Yii::$app->db;
            $deletedCount = 0;
            $deletedFiles = [];

            // Get recordings for the specified date
            $recordings = $db->createCommand("
                SELECT * FROM meeting_recordings 
                WHERE meeting_id = :meeting_id 
                AND DATE(recorded_at) = :date
            ", [
                ':meeting_id' => $meetingId,
                ':date' => $date
            ])->queryAll();

            foreach ($recordings as $recording) {
                // Delete file from filesystem using helper function
                $fileDeletion = $this->deleteRecordingFile($recording['file_path'], $recording['file_name']);
                if ($fileDeletion['success']) {
                    $deletedFiles[] = $recording['file_name'];
                } else {
                    Yii::warning("File deletion failed: " . $fileDeletion['error']);
                }

                // Delete related comments
                $db->createCommand()->delete('video_comments', ['recording_id' => $recording['id']])->execute();

                // Delete recording from database
                $deleted = $db->createCommand()->delete('meeting_recordings', ['id' => $recording['id']])->execute();
                if ($deleted > 0) {
                    $deletedCount++;
                }
            }

            Yii::info("Deleted $deletedCount recordings for date: $date");

            return $this->asJson([
                'success' => true,
                'message' => "Successfully deleted $deletedCount recordings and their files",
                'deleted_count' => $deletedCount,
                'deleted_files' => $deletedFiles
            ]);
        } catch (\Exception $e) {
            Yii::error("Error deleting recordings by date: " . $e->getMessage());
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Test file deletion functionality (for debugging)
     */
    public function actionTestfiledeletion()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // Check if user is admin
        $userArray = Yii::$app->session->get('user_array');
        if (!$userArray || $userArray['role_id'] != 1) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only administrators can test file deletion'
            ]);
        }

        $recordingId = Yii::$app->request->get('recording_id');
        if (!$recordingId) {
            return $this->asJson([
                'success' => false,
                'message' => 'Recording ID is required'
            ]);
        }

        try {
            $db = Yii::$app->db;

            // Get recording details
            $recording = $this->findRecordingById($recordingId);

            if (!$recording) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Recording not found'
                ]);
            }

            // Test file deletion
            $fileDeletion = $this->deleteRecordingFile($recording['file_path'], $recording['file_name']);

            return $this->asJson([
                'success' => true,
                'message' => 'File deletion test completed',
                'recording' => $recording,
                'deletion_result' => $fileDeletion
            ]);
        } catch (\Exception $e) {
            return $this->asJson([
                'success' => false,
                'message' => 'Test failed: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Cancel a meeting with reason
     */
    public function actionCancelmeeting()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only POST requests allowed'
            ]);
        }

        $meetingId = Yii::$app->request->post('meeting_id');
        $cancellationReason = Yii::$app->request->post('cancellation_reason');

        if (!$meetingId || !$cancellationReason) {
            return $this->asJson([
                'success' => false,
                'message' => 'Meeting ID and cancellation reason are required'
            ]);
        }

        try {
            $db = Yii::$app->db;

            // Check if meeting exists and is not already cancelled
            $meeting = $this->findMeetingById($meetingId);

            if (!$meeting) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Meeting not found'
                ]);
            }

            if ($meeting['status'] === 'cancelled') {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Meeting is already cancelled'
                ]);
            }

            // Update meeting status
            $db->createCommand()->update('meetings', [
                'status' => 'cancelled',
                'cancellation_reason' => $cancellationReason,
                'cancelled_at' => date('Y-m-d H:i:s'),
                'cancelled_by' => Yii::$app->user->id,
                'updated_at' => date('Y-m-d H:i:s')
            ], ['id' => $meetingId, 'school_id' => $this->school_id])->execute();

            // Log the cancellation
            $db->createCommand()->insert('meeting_logs', [
                'room_code' => $meeting['room_code'],
                'user_id' => Yii::$app->user->id,
                'peer_id' => 'system',
                'action' => 'meeting_cancelled',
                'reason' => $cancellationReason,
                'created_at' => date('Y-m-d H:i:s')
            ])->execute();

            Yii::info("Meeting cancelled: {$meeting['title']} (ID: $meetingId) - Reason: $cancellationReason");

            // Log activity
            Yii::$app->Component->Activitylog(
                'Cancelled meeting: ' . $meeting['title'],
                'delete',
                $meetingId,
                'online_class',
                ['room_code' => $meeting['room_code'], 'cancellation_reason' => $cancellationReason]
            );

            return $this->asJson([
                'success' => true,
                'message' => 'Meeting cancelled successfully'
            ]);
        } catch (\Exception $e) {
            Yii::error("Error cancelling meeting: " . $e->getMessage());
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Reschedule a meeting to a new date
     */
    public function actionReschedulemeeting()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only POST requests allowed'
            ]);
        }

        $meetingId = Yii::$app->request->post('meeting_id');
        $newDate = Yii::$app->request->post('new_date');

        if (!$meetingId || !$newDate) {
            return $this->asJson([
                'success' => false,
                'message' => 'Meeting ID and new date are required'
            ]);
        }

        try {
            $db = Yii::$app->db;

            // Get meeting details
            $meeting = $this->findMeetingById($meetingId);

            if (!$meeting) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Meeting not found'
                ]);
            }

            // Calculate new start and end times
            $originalStart = new \DateTime($meeting['start_datetime']);
            $originalEnd = new \DateTime($meeting['end_datetime']);
            $newStart = new \DateTime($newDate);
            $newEnd = new \DateTime($newDate);

            // Preserve the time from original meeting
            $newStart->setTime($originalStart->format('H'), $originalStart->format('i'));
            $newEnd->setTime($originalEnd->format('H'), $originalEnd->format('i'));

            // Update meeting times
            $db->createCommand()->update('meetings', [
                'start_datetime' => $newStart->format('Y-m-d H:i:s'),
                'end_datetime' => $newEnd->format('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ], ['id' => $meetingId, 'school_id' => $this->school_id])->execute();

            // Log the reschedule
            $db->createCommand()->insert('meeting_logs', [
                'room_code' => $meeting['room_code'],
                'user_id' => Yii::$app->user->id,
                'peer_id' => 'system',
                'action' => 'meeting_rescheduled',
                'reason' => "Rescheduled from {$meeting['start_datetime']} to {$newStart->format('Y-m-d H:i:s')}",
                'created_at' => date('Y-m-d H:i:s')
            ])->execute();

            Yii::info("Meeting rescheduled: {$meeting['title']} (ID: $meetingId) - New time: {$newStart->format('Y-m-d H:i:s')}");

            // Log activity
            Yii::$app->Component->Activitylog(
                'Rescheduled meeting: ' . $meeting['title'],
                'update',
                $meetingId,
                'online_class',
                ['old_time' => $meeting['start_datetime'], 'new_time' => $newStart->format('Y-m-d H:i:s'), 'room_code' => $meeting['room_code']]
            );

            return $this->asJson([
                'success' => true,
                'message' => 'Meeting rescheduled successfully',
                'new_start_time' => $newStart->format('Y-m-d H:i:s')
            ]);
        } catch (\Exception $e) {
            Yii::error("Error rescheduling meeting: " . $e->getMessage());
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Auto-start meetings (called by cron job or manual trigger)
     */
    public function actionAutostartmeetings()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $db = Yii::$app->db;
            $currentTime = date('Y-m-d H:i:s');

            // Find meetings that should auto-start
            $meetings = $db->createCommand("
                SELECT * FROM meetings 
                WHERE status = 'scheduled' 
                AND auto_start = 1 
                AND start_datetime <= :current_time
                AND start_datetime >= DATE_SUB(:current_time, INTERVAL 5 MINUTE)
                AND school_id = :school_id
            ", [
                ':current_time' => $currentTime,
                ':school_id' => $this->school_id
            ])->queryAll();

            $startedCount = 0;
            foreach ($meetings as $meeting) {
                // Update meeting status to ongoing
                $db->createCommand()->update('meetings', [
                    'status' => 'ongoing',
                    'updated_at' => date('Y-m-d H:i:s')
                ], ['id' => $meeting['id'], 'school_id' => $this->school_id])->execute();

                // Log auto-start
                $db->createCommand()->insert('meeting_logs', [
                    'room_code' => $meeting['room_code'],
                    'user_id' => $meeting['host_id'],
                    'peer_id' => 'system',
                    'action' => 'meeting_auto_started',
                    'reason' => 'Auto-started at scheduled time',
                    'created_at' => date('Y-m-d H:i:s')
                ])->execute();

                $startedCount++;
                Yii::info("Auto-started meeting: {$meeting['title']} (ID: {$meeting['id']})");
            }

            return $this->asJson([
                'success' => true,
                'message' => "Auto-started $startedCount meetings",
                'started_count' => $startedCount
            ]);
        } catch (\Exception $e) {
            Yii::error("Error auto-starting meetings: " . $e->getMessage());
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Create recurring meetings based on daily/weekly schedule
     */
    public function actionCreaterecurringmeetings()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $db = Yii::$app->db;
            $currentDate = date('Y-m-d');

            // Find recurring meetings that need instances created
            $recurringMeetings = $db->createCommand("
                SELECT * FROM meetings 
                WHERE meeting_type IN ('daily', 'weekly')
                AND status = 'scheduled'
                AND recurrence_end >= :current_date
                AND start_datetime <= :current_date
                AND school_id = :school_id
            ", [
                ':current_date' => $currentDate,
                ':school_id' => $this->school_id
            ])->queryAll();

            $createdCount = 0;
            foreach ($recurringMeetings as $meeting) {
                // Check if today's instance already exists
                $existingInstance = $db->createCommand("
                    SELECT COUNT(*) FROM meetings 
                    WHERE room_code = :room_code 
                    AND DATE(start_datetime) = :current_date
                    AND id != :original_id
                    AND school_id = :school_id
                ", [
                    ':room_code' => $meeting['room_code'],
                    ':current_date' => $currentDate,
                    ':original_id' => $meeting['id'],
                    ':school_id' => $this->school_id
                ])->queryScalar();

                if ($existingInstance == 0) {
                    // Create new instance for today
                    $originalStart = new \DateTime($meeting['start_datetime']);
                    $originalEnd = new \DateTime($meeting['end_datetime']);
                    $newStart = new \DateTime($currentDate);
                    $newEnd = new \DateTime($currentDate);

                    // Preserve the time
                    $newStart->setTime($originalStart->format('H'), $originalStart->format('i'));
                    $newEnd->setTime($originalEnd->format('H'), $originalEnd->format('i'));

                    $newMeetingId = Yii::$app->security->generateRandomString(36);
                    $db->createCommand()->insert('meetings', [
                        'id' => $newMeetingId,
                        'title' => $meeting['title'],
                        'description' => $meeting['description'],
                        'host_id' => $meeting['host_id'],
                        'room_code' => $meeting['room_code'],
                        'start_datetime' => $newStart->format('Y-m-d H:i:s'),
                        'end_datetime' => $newEnd->format('Y-m-d H:i:s'),
                        'status' => 'scheduled',
                        'meeting_type' => 'single', // Individual instance
                        'auto_start' => $meeting['auto_start'],
                        'parent_meeting_id' => $meeting['id'],
                        'school_id' => $this->school_id,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s')
                    ])->execute();

                    // Copy meeting members
                    $members = $db->createCommand("
                        SELECT * FROM meeting_members WHERE meeting_id = :meeting_id
                    ", [':meeting_id' => $meeting['id']])->queryAll();

                    foreach ($members as $member) {
                        $db->createCommand()->insert('meeting_members', [
                            'id' => Yii::$app->security->generateRandomString(36),
                            'meeting_id' => $newMeetingId,
                            'user_id' => $member['user_id'],
                            'permissions_template_id' => $member['permissions_template_id'],
                            'can_speak' => $member['can_speak'],
                            'can_share_video' => $member['can_share_video'],
                            'can_share_screen' => $member['can_share_screen'],
                            'is_allowed' => $member['is_allowed'],
                            'invited_by' => $member['invited_by'],
                            'joined_at' => null
                        ])->execute();
                    }

                    $createdCount++;
                    Yii::info("Created recurring meeting instance: {$meeting['title']} for $currentDate");
                }
            }

            return $this->asJson([
                'success' => true,
                'message' => "Created $createdCount recurring meeting instances",
                'created_count' => $createdCount
            ]);
        } catch (\Exception $e) {
            Yii::error("Error creating recurring meetings: " . $e->getMessage());
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Toggle auto-start setting for a meeting
     */
    public function actionToggleautostart()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only POST requests allowed'
            ]);
        }

        $meetingId = Yii::$app->request->post('meeting_id');
        $autoStart = Yii::$app->request->post('auto_start');

        if (!$meetingId || !isset($autoStart)) {
            return $this->asJson([
                'success' => false,
                'message' => 'Meeting ID and auto-start setting are required'
            ]);
        }

        try {
            $db = Yii::$app->db;

            // Check if meeting exists
            $meeting = $this->findMeetingById($meetingId);

            if (!$meeting) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Meeting not found'
                ]);
            }

            // Update auto-start setting
            $db->createCommand()->update('meetings', [
                'auto_start' => (int)$autoStart,
                'updated_at' => date('Y-m-d H:i:s')
            ], ['id' => $meetingId, 'school_id' => $this->school_id])->execute();

            // Log the change
            $db->createCommand()->insert('meeting_logs', [
                'room_code' => $meeting['room_code'],
                'user_id' => Yii::$app->user->id,
                'peer_id' => 'system',
                'action' => 'auto_start_toggled',
                'reason' => 'Auto-start ' . ($autoStart ? 'enabled' : 'disabled'),
                'created_at' => date('Y-m-d H:i:s')
            ])->execute();

            Yii::info("Auto-start toggled for meeting: {$meeting['title']} (ID: $meetingId) - Auto-start: " . ($autoStart ? 'enabled' : 'disabled'));

            return $this->asJson([
                'success' => true,
                'message' => 'Auto-start setting updated successfully'
            ]);
        } catch (\Exception $e) {
            Yii::error("Error toggling auto-start: " . $e->getMessage());
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get meeting history/logs
     */
    public function actionMeetinghistory()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $meetingId = Yii::$app->request->get('meeting_id');

        if (!$meetingId) {
            return $this->asJson([
                'success' => false,
                'message' => 'Meeting ID is required'
            ]);
        }

        try {
            $db = Yii::$app->db;

            // Get meeting details
            $meeting = $this->findMeetingById($meetingId);

            if (!$meeting) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Meeting not found'
                ]);
            }

            // Get meeting logs
            $logs = $db->createCommand("
                SELECT * FROM meeting_logs 
                WHERE room_code = :room_code 
                ORDER BY created_at DESC
                LIMIT 50
            ", [':room_code' => $meeting['room_code']])->queryAll();

            return $this->asJson([
                'success' => true,
                'meeting' => $meeting,
                'history' => $logs
            ]);
        } catch (\Exception $e) {
            Yii::error("Error getting meeting history: " . $e->getMessage());
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Delete all recordings for a meeting
     */
    public function actionDeleteallrecordings()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only POST requests allowed'
            ]);
        }

        // Check permissions for deletion
        $permissions = $this->check_permissions(30, null, 'edit');

        // Check if user is admin
        $userArray = Yii::$app->session->get('user_array');
        if (!$userArray || $userArray['role_id'] != 1) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only administrators can delete recordings'
            ]);
        }

        $meetingId = Yii::$app->request->post('meeting_id');

        if (!$meetingId) {
            return $this->asJson([
                'success' => false,
                'message' => 'Meeting ID is required'
            ]);
        }

        try {
            $db = Yii::$app->db;
            $deletedCount = 0;
            $deletedFiles = [];

            // Get all recordings for the meeting
            $recordings = $db->createCommand("
                SELECT * FROM meeting_recordings WHERE meeting_id = :meeting_id
            ", [':meeting_id' => $meetingId])->queryAll();

            foreach ($recordings as $recording) {
                // Delete file from filesystem using helper function
                $fileDeletion = $this->deleteRecordingFile($recording['file_path'], $recording['file_name']);
                if ($fileDeletion['success']) {
                    $deletedFiles[] = $recording['file_name'];
                } else {
                    Yii::warning("File deletion failed: " . $fileDeletion['error']);
                }

                // Delete related comments
                $db->createCommand()->delete('video_comments', ['recording_id' => $recording['id']])->execute();

                // Delete recording from database
                $deleted = $db->createCommand()->delete('meeting_recordings', ['id' => $recording['id']])->execute();
                if ($deleted > 0) {
                    $deletedCount++;
                }
            }

            Yii::info("Deleted all $deletedCount recordings for meeting: $meetingId");

            // Log activity
            Yii::$app->Component->Activitylog(
                'Deleted all recordings for meeting: ' . ($meeting['title'] ?? 'Meeting'),
                'delete',
                $meetingId,
                'online_class',
                ['deleted_count' => $deletedCount, 'deleted_files' => $deletedFiles]
            );

            return $this->asJson([
                'success' => true,
                'message' => "Successfully deleted all $deletedCount recordings",
                'deleted_count' => $deletedCount,
                'deleted_files' => $deletedFiles
            ]);
        } catch (\Exception $e) {
            Yii::error("Error deleting all recordings: " . $e->getMessage());
            return $this->asJson([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * WebRTC Signaling endpoint - exchange offers, answers, and ICE candidates
     */
    public function actionWebrtcsignal()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only POST requests allowed'
            ]);
        }

        $data = json_decode(Yii::$app->request->getRawBody(), true);
        $db = Yii::$app->db;

        $room = isset($data['room']) ? preg_replace("/[^a-zA-Z0-9]/", '', $data['room']) : null;
        if (empty($room)) {
            return $this->asJson([
                'success' => false,
                'message' => 'Room code is required'
            ]);
        }

        $meeting = $this->findMeetingByRoom($room);
        if (!$meeting) {
            return $this->asJson([
                'success' => false,
                'message' => 'Meeting not found'
            ]);
        }

        try {
            // Check if webrtc_signals table exists, create if not
            $tableExists = $db->createCommand("SHOW TABLES LIKE 'webrtc_signals'")->queryScalar();
            if (!$tableExists) {
                $db->createCommand("
                    CREATE TABLE `webrtc_signals` (
                        `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
                        `room_code` VARCHAR(50) NOT NULL,
                        `from_peer_id` VARCHAR(100) NOT NULL,
                        `to_peer_id` VARCHAR(100) NOT NULL,
                        `signal_type` ENUM('offer', 'answer', 'ice-candidate') NOT NULL,
                        `signal_data` TEXT NOT NULL,
                        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        `read` TINYINT(1) DEFAULT 0,
                        INDEX `idx_room_to_peer` (`room_code`, `to_peer_id`, `read`),
                        INDEX `idx_created_at` (`created_at`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                ")->execute();
            }

            $action = $data['action'] ?? '';

            if ($action === 'send') {
                // Store signal for the target peer
                $db->createCommand()->insert('webrtc_signals', [
                    'room_code' => $room,
                    'from_peer_id' => $data['from'],
                    'to_peer_id' => $data['to'],
                    'signal_type' => $data['type'],
                    'signal_data' => json_encode($data['data']),
                    'created_at' => new \yii\db\Expression('NOW()'),
                    'read' => 0
                ])->execute();

                return $this->asJson([
                    'success' => true,
                    'message' => 'Signal sent'
                ]);
            } elseif ($action === 'receive') {
                // Get unread signals for this peer
                $signals = $db->createCommand("
                    SELECT * FROM webrtc_signals
                    WHERE room_code = :room
                    AND to_peer_id = :peer_id
                    AND `read` = 0
                    ORDER BY created_at ASC
                ", [
                    ':room' => $room,
                    ':peer_id' => $data['peer_id']
                ])->queryAll();

                // Mark signals as read
                if (!empty($signals)) {
                    $signalIds = array_column($signals, 'id');
                    $db->createCommand()->update('webrtc_signals', [
                        'read' => 1
                    ], ['in', 'id', $signalIds])->execute();
                }

                // Format signals
                $formattedSignals = [];
                foreach ($signals as $signal) {
                    $formattedSignals[] = [
                        'from' => $signal['from_peer_id'],
                        'type' => $signal['signal_type'],
                        'data' => json_decode($signal['signal_data'], true)
                    ];
                }

                return $this->asJson([
                    'success' => true,
                    'signals' => $formattedSignals
                ]);
            }

            return $this->asJson([
                'success' => false,
                'message' => 'Invalid action'
            ]);
        } catch (\Exception $e) {
            Yii::error('WebRTC signaling error: ' . $e->getMessage(), __METHOD__);
            return $this->asJson([
                'success' => false,
                'message' => 'Signaling error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Clean up old WebRTC signals (called periodically)
     */
    public function actionCleanupsignals()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $db = Yii::$app->db;

            // Delete signals older than 5 minutes
            $deleted = $db->createCommand("
                DELETE FROM webrtc_signals
                WHERE created_at < DATE_SUB(NOW(), INTERVAL 5 MINUTE)
            ")->execute();

            return $this->asJson([
                'success' => true,
                'deleted_count' => $deleted
            ]);
        } catch (\Exception $e) {
            return $this->asJson([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get meeting settings
     */
    public function actionGetsettings()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $meetingId = Yii::$app->request->get('meeting_id');

        if (!$meetingId) {
            return $this->asJson([
                'success' => false,
                'message' => 'Meeting ID is required'
            ]);
        }

        try {
            $db = Yii::$app->db;

            // Check if table exists, create if not
            $tableExists = $db->createCommand("SHOW TABLES LIKE 'meeting_settings'")->queryScalar();
            if (!$tableExists) {
                $this->createMeetingSettingsTable();
            }

            $meeting = $this->findMeetingById($meetingId);
            if (!$meeting) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Meeting not found'
                ]);
            }

            // Get settings for this meeting
            $settings = $db->createCommand("
                SELECT * FROM meeting_settings WHERE meeting_id = :meeting_id
            ", [':meeting_id' => $meetingId])->queryOne();

            if ($settings) {
                return $this->asJson([
                    'success' => true,
                    'settings' => $settings
                ]);
            } else {
                // Return default settings
                return $this->asJson([
                    'success' => true,
                    'settings' => $this->getDefaultSettings()
                ]);
            }
        } catch (\Exception $e) {
            Yii::error('Error getting settings: ' . $e->getMessage(), __METHOD__);
            return $this->asJson([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Update meeting settings
     */
    public function actionUpdatesettings()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only POST requests allowed'
            ]);
        }

        $meetingId = Yii::$app->request->post('meeting_id');

        if (!$meetingId) {
            return $this->asJson([
                'success' => false,
                'message' => 'Meeting ID is required'
            ]);
        }

        try {
            $db = Yii::$app->db;

            // Check if table exists, create if not
            $tableExists = $db->createCommand("SHOW TABLES LIKE 'meeting_settings'")->queryScalar();
            if (!$tableExists) {
                $this->createMeetingSettingsTable();
            }

            $meeting = $this->findMeetingById($meetingId);
            if (!$meeting) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Meeting not found'
                ]);
            }

            // Prepare settings data
            $settingsData = [
                'meeting_id' => $meetingId,
                'meeting_platform' => Yii::$app->request->post('meeting_platform', 'system'),
                'zoom_meeting_id' => Yii::$app->request->post('zoom_meeting_id'),
                'zoom_meeting_link' => Yii::$app->request->post('zoom_meeting_link'),
                'zoom_passcode' => Yii::$app->request->post('zoom_passcode'),
                'auto_record' => Yii::$app->request->post('auto_record', 0) ? 1 : 0,
                'recording_mode' => Yii::$app->request->post('recording_mode', 'manual'),
                'waiting_room' => Yii::$app->request->post('waiting_room', 0) ? 1 : 0,
                'mute_on_entry' => Yii::$app->request->post('mute_on_entry', 0) ? 1 : 0,
                'disable_video_on_entry' => Yii::$app->request->post('disable_video_on_entry', 0) ? 1 : 0,
                'allow_screen_share' => Yii::$app->request->post('allow_screen_share', 0) ? 1 : 0,
                'screen_share_permission' => Yii::$app->request->post('screen_share_permission', 'all'),
                'require_password' => Yii::$app->request->post('require_password', 0) ? 1 : 0,
                'meeting_password' => Yii::$app->request->post('meeting_password'),
                'enable_chat' => Yii::$app->request->post('enable_chat', 0) ? 1 : 0,
                'enable_breakout_rooms' => Yii::$app->request->post('enable_breakout_rooms', 0) ? 1 : 0,
                'enable_polls' => Yii::$app->request->post('enable_polls', 0) ? 1 : 0,
                'max_participants' => Yii::$app->request->post('max_participants', 100),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Check if settings exist
            $existingSettings = $db->createCommand("
                SELECT * FROM meeting_settings WHERE meeting_id = :meeting_id
            ", [':meeting_id' => $meetingId])->queryOne();

            if ($existingSettings) {
                // Track changed fields
                $changedFields = [];
                $fieldLabels = [
                    'meeting_platform' => 'Meeting Platform',
                    'auto_record' => 'Auto Record',
                    'recording_mode' => 'Recording Mode',
                    'waiting_room' => 'Waiting Room',
                    'mute_on_entry' => 'Mute on Entry',
                    'disable_video_on_entry' => 'Disable Video on Entry',
                    'allow_screen_share' => 'Allow Screen Share',
                    'screen_share_permission' => 'Screen Share Permission',
                    'require_password' => 'Require Password',
                    'meeting_password' => 'Meeting Password',
                    'enable_chat' => 'Enable Chat',
                    'enable_breakout_rooms' => 'Enable Breakout Rooms',
                    'enable_polls' => 'Enable Polls',
                    'max_participants' => 'Max Participants',
                ];

                foreach ($settingsData as $key => $newValue) {
                    if ($key === 'updated_at' || $key === 'meeting_id') continue;

                    if (isset($existingSettings[$key]) && $existingSettings[$key] != $newValue) {
                        $oldValue = $existingSettings[$key];
                        $label = $fieldLabels[$key] ?? $key;

                        // Format boolean values
                        if (in_array($key, ['auto_record', 'waiting_room', 'mute_on_entry', 'disable_video_on_entry', 'allow_screen_share', 'require_password', 'enable_chat', 'enable_breakout_rooms', 'enable_polls'])) {
                            $oldValue = $oldValue ? 'Enabled' : 'Disabled';
                            $newValue = $newValue ? 'Enabled' : 'Disabled';
                        }

                        $changedFields[$label] = ['old' => $oldValue, 'new' => $newValue];
                    }
                }

                // Update existing settings
                $db->createCommand()->update('meeting_settings', $settingsData, ['meeting_id' => $meetingId])->execute();
                Yii::info("Updated settings for meeting: $meetingId", __METHOD__);

                // Log activity with changed fields
                $activityDescription = 'Updated meeting settings';
                if (!empty($changedFields)) {
                    $fieldNames = array_keys($changedFields);
                    $activityDescription .= ': ' . implode(', ', $fieldNames);
                }

                Yii::$app->Component->Activitylog(
                    $activityDescription,
                    'update',
                    $meetingId,
                    'online_class',
                    ['changed_fields' => $changedFields]
                );
            } else {
                // Insert new settings
                $settingsData['id'] = Yii::$app->security->generateRandomString(36);
                $settingsData['created_at'] = date('Y-m-d H:i:s');
                $db->createCommand()->insert('meeting_settings', $settingsData)->execute();
                Yii::info("Created new settings for meeting: $meetingId", __METHOD__);

                // Log activity
                Yii::$app->Component->Activitylog(
                    'Created meeting settings',
                    'create',
                    $meetingId,
                    'online_class',
                    [
                        'platform' => $settingsData['meeting_platform'],
                        'auto_record' => $settingsData['auto_record'] ? 'Enabled' : 'Disabled',
                        'mute_on_entry' => $settingsData['mute_on_entry'] ? 'Enabled' : 'Disabled',
                        'max_participants' => $settingsData['max_participants']
                    ]
                );
            }

            return $this->asJson([
                'success' => true,
                'message' => 'Settings saved successfully'
            ]);
        } catch (\Exception $e) {
            Yii::error('Error updating settings: ' . $e->getMessage(), __METHOD__);
            return $this->asJson([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Create meeting settings table
     */
    private function createMeetingSettingsTable()
    {
        $db = Yii::$app->db;

        $db->createCommand("
            CREATE TABLE IF NOT EXISTS `meeting_settings` (
                `id` VARCHAR(36) PRIMARY KEY,
                `meeting_id` VARCHAR(36) NOT NULL,
                `meeting_platform` ENUM('system', 'zoom') DEFAULT 'system',
                `zoom_meeting_id` VARCHAR(255) DEFAULT NULL,
                `zoom_meeting_link` VARCHAR(500) DEFAULT NULL,
                `zoom_passcode` VARCHAR(100) DEFAULT NULL,
                `auto_record` TINYINT(1) DEFAULT 0,
                `recording_mode` ENUM('manual', 'auto', 'disabled') DEFAULT 'manual',
                `waiting_room` TINYINT(1) DEFAULT 0,
                `mute_on_entry` TINYINT(1) DEFAULT 0,
                `disable_video_on_entry` TINYINT(1) DEFAULT 0,
                `allow_screen_share` TINYINT(1) DEFAULT 1,
                `screen_share_permission` ENUM('all', 'host_only', 'host_and_teachers') DEFAULT 'all',
                `require_password` TINYINT(1) DEFAULT 0,
                `meeting_password` VARCHAR(100) DEFAULT NULL,
                `enable_chat` TINYINT(1) DEFAULT 1,
                `enable_breakout_rooms` TINYINT(1) DEFAULT 0,
                `enable_polls` TINYINT(1) DEFAULT 0,
                `max_participants` INT DEFAULT 100,
                `created_at` DATETIME NOT NULL,
                `updated_at` DATETIME NOT NULL,
                UNIQUE KEY `unique_meeting` (`meeting_id`),
                INDEX `idx_meeting_platform` (`meeting_platform`),
                INDEX `idx_created_at` (`created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ")->execute();

        Yii::info('Meeting settings table created successfully', __METHOD__);
    }

    /**
     * Get default settings
     */
    private function getDefaultSettings()
    {
        return [
            'meeting_platform' => 'system',
            'zoom_meeting_id' => null,
            'zoom_meeting_link' => null,
            'zoom_passcode' => null,
            'auto_record' => 0,
            'recording_mode' => 'manual',
            'waiting_room' => 0,
            'mute_on_entry' => 0,
            'disable_video_on_entry' => 0,
            'allow_screen_share' => 1,
            'screen_share_permission' => 'all',
            'require_password' => 0,
            'meeting_password' => null,
            'enable_chat' => 1,
            'enable_breakout_rooms' => 0,
            'enable_polls' => 0,
            'max_participants' => 100
        ];
    }

    /**
     * Get global default settings
     */
    public function actionGetglobalsettings()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        try {
            $db = Yii::$app->db;

            // Check if table exists, create if not
            $tableExists = $db->createCommand("SHOW TABLES LIKE 'meeting_settings'")->queryScalar();
            if (!$tableExists) {
                $this->createMeetingSettingsTable();
            }

            // Get global settings (meeting_id = 'global')
            $settings = $db->createCommand("
                SELECT * FROM meeting_settings WHERE meeting_id = 'global'
            ")->queryOne();

            if ($settings) {
                return $this->asJson([
                    'success' => true,
                    'settings' => $settings
                ]);
            } else {
                // Return default settings if no global settings exist
                return $this->asJson([
                    'success' => true,
                    'settings' => $this->getDefaultSettings()
                ]);
            }
        } catch (\Exception $e) {
            Yii::error('Error getting global settings: ' . $e->getMessage(), __METHOD__);
            return $this->asJson([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Verify meeting password
     */
    public function actionVerifypassword()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only POST requests allowed'
            ]);
        }

        $meetingId = Yii::$app->request->post('meeting_id');
        $password = Yii::$app->request->post('password');

        if (!$meetingId || !$password) {
            return $this->asJson([
                'success' => false,
                'message' => 'Meeting ID and password are required'
            ]);
        }

        try {
            $db = Yii::$app->db;

            $meeting = $this->findMeetingById($meetingId);
            if (!$meeting) {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Meeting not found'
                ]);
            }

            // Get meeting settings
            $settings = $db->createCommand("
                SELECT * FROM meeting_settings WHERE meeting_id = :meeting_id
            ", [':meeting_id' => $meetingId])->queryOne();

            // If no specific settings, check global
            if (!$settings) {
                $settings = $db->createCommand("
                    SELECT * FROM meeting_settings WHERE meeting_id = 'global'
                ")->queryOne();
            }

            // Check if password is required
            if (!$settings || !$settings['require_password']) {
                return $this->asJson([
                    'success' => true,
                    'message' => 'No password required'
                ]);
            }

            // Verify password
            if ($settings['meeting_password'] === $password) {
                // Store verified status in session
                Yii::$app->session->set('meeting_' . $meetingId . '_verified', true);

                return $this->asJson([
                    'success' => true,
                    'message' => 'Password verified'
                ]);
            } else {
                return $this->asJson([
                    'success' => false,
                    'message' => 'Incorrect password'
                ]);
            }
        } catch (\Exception $e) {
            Yii::error('Error verifying password: ' . $e->getMessage(), __METHOD__);
            return $this->asJson([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Save global default settings
     */
    public function actionSaveglobalsettings()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isPost) {
            return $this->asJson([
                'success' => false,
                'message' => 'Only POST requests allowed'
            ]);
        }

        try {
            $db = Yii::$app->db;

            // Check if table exists, create if not
            $tableExists = $db->createCommand("SHOW TABLES LIKE 'meeting_settings'")->queryScalar();
            if (!$tableExists) {
                $this->createMeetingSettingsTable();
            }

            // Prepare settings data
            $settingsData = [
                'meeting_id' => 'global',
                'meeting_platform' => Yii::$app->request->post('meeting_platform', 'system'),
                'zoom_meeting_id' => Yii::$app->request->post('zoom_meeting_id'),
                'zoom_meeting_link' => Yii::$app->request->post('zoom_meeting_link'),
                'zoom_passcode' => Yii::$app->request->post('zoom_passcode'),
                'auto_record' => Yii::$app->request->post('auto_record', 0) ? 1 : 0,
                'recording_mode' => Yii::$app->request->post('recording_mode', 'manual'),
                'waiting_room' => Yii::$app->request->post('waiting_room', 0) ? 1 : 0,
                'mute_on_entry' => Yii::$app->request->post('mute_on_entry', 0) ? 1 : 0,
                'disable_video_on_entry' => Yii::$app->request->post('disable_video_on_entry', 0) ? 1 : 0,
                'allow_screen_share' => Yii::$app->request->post('allow_screen_share', 0) ? 1 : 0,
                'screen_share_permission' => Yii::$app->request->post('screen_share_permission', 'all'),
                'require_password' => Yii::$app->request->post('require_password', 0) ? 1 : 0,
                'meeting_password' => Yii::$app->request->post('meeting_password'),
                'enable_chat' => Yii::$app->request->post('enable_chat', 0) ? 1 : 0,
                'enable_breakout_rooms' => Yii::$app->request->post('enable_breakout_rooms', 0) ? 1 : 0,
                'enable_polls' => Yii::$app->request->post('enable_polls', 0) ? 1 : 0,
                'max_participants' => Yii::$app->request->post('max_participants', 100),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Check if global settings exist
            $existingSettings = $db->createCommand("
                SELECT * FROM meeting_settings WHERE meeting_id = 'global'
            ")->queryOne();

            if ($existingSettings) {
                // Track changed fields
                $changedFields = [];
                $fieldLabels = [
                    'meeting_platform' => 'Meeting Platform',
                    'auto_record' => 'Auto Record',
                    'recording_mode' => 'Recording Mode',
                    'waiting_room' => 'Waiting Room',
                    'mute_on_entry' => 'Mute on Entry',
                    'disable_video_on_entry' => 'Disable Video on Entry',
                    'allow_screen_share' => 'Allow Screen Share',
                    'screen_share_permission' => 'Screen Share Permission',
                    'require_password' => 'Require Password',
                    'meeting_password' => 'Meeting Password',
                    'enable_chat' => 'Enable Chat',
                    'enable_breakout_rooms' => 'Enable Breakout Rooms',
                    'enable_polls' => 'Enable Polls',
                    'max_participants' => 'Max Participants',
                ];

                foreach ($settingsData as $key => $newValue) {
                    if ($key === 'updated_at' || $key === 'meeting_id') continue;

                    if (isset($existingSettings[$key]) && $existingSettings[$key] != $newValue) {
                        $oldValue = $existingSettings[$key];
                        $label = $fieldLabels[$key] ?? $key;

                        // Format boolean values
                        if (in_array($key, ['auto_record', 'waiting_room', 'mute_on_entry', 'disable_video_on_entry', 'allow_screen_share', 'require_password', 'enable_chat', 'enable_breakout_rooms', 'enable_polls'])) {
                            $oldValue = $oldValue ? 'Enabled' : 'Disabled';
                            $newValue = $newValue ? 'Enabled' : 'Disabled';
                        }

                        $changedFields[$label] = ['old' => $oldValue, 'new' => $newValue];
                    }
                }

                // Update existing global settings
                $db->createCommand()->update('meeting_settings', $settingsData, ['meeting_id' => 'global'])->execute();
                Yii::info("Updated global default settings", __METHOD__);

                // Log activity with changed fields
                $activityDescription = 'Updated global meeting settings';
                if (!empty($changedFields)) {
                    $fieldNames = array_keys($changedFields);
                    $activityDescription .= ': ' . implode(', ', $fieldNames);
                }

                Yii::$app->Component->Activitylog(
                    $activityDescription,
                    'update',
                    'global',
                    'online_class',
                    ['changed_fields' => $changedFields]
                );
            } else {
                // Insert new global settings
                $settingsData['id'] = Yii::$app->security->generateRandomString(36);
                $settingsData['created_at'] = date('Y-m-d H:i:s');
                $db->createCommand()->insert('meeting_settings', $settingsData)->execute();
                Yii::info("Created new global default settings", __METHOD__);

                // Log activity for create
                Yii::$app->Component->Activitylog(
                    'Created global meeting settings',
                    'create',
                    'global',
                    'online_class',
                    [
                        'platform' => $settingsData['meeting_platform'],
                        'auto_record' => $settingsData['auto_record'] ? 'Enabled' : 'Disabled',
                        'mute_on_entry' => $settingsData['mute_on_entry'] ? 'Enabled' : 'Disabled',
                        'max_participants' => $settingsData['max_participants']
                    ]
                );
            }

            return $this->asJson([
                'success' => true,
                'message' => 'Global settings saved successfully'
            ]);
        } catch (\Exception $e) {
            Yii::error('Error saving global settings: ' . $e->getMessage(), __METHOD__);
            return $this->asJson([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
}
