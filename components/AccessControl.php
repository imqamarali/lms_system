<?php

namespace app\components;

use Yii;
use yii\base\ActionEvent;
use yii\base\Component;

/**
 * Role check that runs before every controller action (see config/web.php).
 *
 * A route that has no rule below is open to Super Admin only, so new actions
 * must be added here before other roles can use them. Checks inside the
 * actions themselves still apply on top of this one.
 *
 * A rule is one of the constants below, or a list of grants. Any single grant
 * is enough. A grant is [module id, feature ids|null, flag|null]:
 *  - null features accepts any permission row of the module;
 *  - null flag derives view / write / delete from the action name.
 */
class AccessControl extends Component
{
    const PUBLIC_ROUTE = 'public';
    const LOGIN = 'login';
    const STAFF = 'staff';
    const SUPER = 'super';
    const REPORT = 'report';

    const ROLE_SUPER_ADMIN = 1;
    const ROLE_STUDENT = 4;

    /** Staff modules students may use, when their permission rows also allow it. */
    const STUDENT_CONTROLLERS = ['documentation', 'calendar', 'chatting', 'onlineclass', 'students', 'onlinepayments'];

    /** Noticeboard: its module row must not grant create, edit or delete. */
    const FEATURE_ONLY_MODULES = [127];

    private $permissionRows = [];
    private $reportRows = [];
    private $rules;

    public static function handle(ActionEvent $event)
    {
        $class = get_class($event->action->controller);
        if (strpos($class, 'app\\controllers\\') !== 0) {
            return;
        }

        $user = Yii::$app->session->get('user_array');
        $role = isset($user['role_id']) ? (int) $user['role_id'] : null;
        $access = Yii::$app->AccessControl;
        if ($access->isAllowed($access->controllerKey($class), $event->action->id, $role)) {
            return;
        }

        $event->isValid = false;
        $message = $role === null
            ? 'Please login to access this page'
            : 'You do not have permission to access this feature';
        if ($role !== null) {
            Yii::warning("Access denied: {$event->action->uniqueId}, role $role, user " . ($user['id'] ?? '?'), __METHOD__);
        }

        $response = Yii::$app->response;
        if (Yii::$app->request->isAjax) {
            $response->format = \yii\web\Response::FORMAT_JSON;
            $response->statusCode = $role === null ? 401 : 403;
            $response->data = ['success' => false, 'message' => $message];
            return;
        }
        Yii::$app->session->setFlash('toast', $message);
        $response->redirect(['site/index']);
    }

    public function controllerKey($class)
    {
        $name = substr($class, strrpos($class, '\\') + 1);
        return strtolower(preg_replace('/Controller$/', '', $name));
    }

    public function isAllowed($controller, $actionId, $role)
    {
        // Route ids come from the URL; compare without hyphens so that
        // delete-class and deleteclass share one rule.
        $action = strtolower(str_replace('-', '', $actionId));
        $rules = $this->rules()[$controller] ?? [];
        $rule = $rules[$action] ?? $rules['*'] ?? self::SUPER;

        if ($rule === self::PUBLIC_ROUTE) {
            return true;
        }
        if ($role === null) {
            return false;
        }
        if ($role === self::ROLE_SUPER_ADMIN || $rule === self::LOGIN) {
            return true;
        }
        if ($rule === self::STAFF) {
            return $role !== self::ROLE_STUDENT;
        }
        if ($rule === self::SUPER) {
            return false;
        }
        if ($role === self::ROLE_STUDENT && !in_array($controller, self::STUDENT_CONTROLLERS, true)) {
            return false;
        }
        if ($rule === self::REPORT) {
            return in_array("$controller/$action", $this->reportLinks($role), true);
        }

        foreach ($rule as $grant) {
            if ($this->hasGrant($role, $grant[0], $grant[1] ?? null, $grant[2] ?? $this->flagFor($action))) {
                return true;
            }
        }
        return false;
    }

    private function flagFor($action)
    {
        if (preg_match('/^(delete|remove|truncate|revert|cleanup)/', $action)) {
            return 'delete';
        }
        if (preg_match('/^(save|add|create|update|edit|upload|process|generate|approve|reject|submit|toggle|publish|bulkupdate|unlock|send|move|enroll|resolve|sync)/', $action)) {
            return 'write';
        }
        return 'view';
    }

    private function hasGrant($role, $moduleId, $features, $flag)
    {
        foreach ($this->permissionRows($role) as $row) {
            if ((int) $row['module_id'] !== $moduleId || !$row['can_view']) {
                continue;
            }
            // A row without a feature grants the module as a whole, except where
            // the module lists its rights feature by feature.
            if ($row['feature_id'] === null && $features !== null && in_array($moduleId, self::FEATURE_ONLY_MODULES, true)) {
                continue;
            }
            if ($features !== null && $row['feature_id'] !== null && !in_array((int) $row['feature_id'], $features, true)) {
                continue;
            }
            if ($flag === 'view'
                || ($flag === 'write' && ($row['can_add'] || $row['can_edit']))
                || ($flag === 'delete' && $row['can_delete'])) {
                return true;
            }
        }
        return false;
    }

    private function permissionRows($role)
    {
        if (!isset($this->permissionRows[$role])) {
            $this->permissionRows[$role] = Yii::$app->db->createCommand(
                'SELECT p.module_id, p.feature_id, p.can_view, p.can_add, p.can_edit, p.can_delete
                 FROM permissions p
                 INNER JOIN modules m ON m.id = p.module_id
                 INNER JOIN roles r ON r.id = p.role_id AND r.active = 1
                 LEFT JOIN modules_features f ON f.id = p.feature_id
                 WHERE p.role_id = :role AND p.is_active = 1 AND (p.feature_id IS NULL OR f.is_active = 1)',
                [':role' => $role]
            )->queryAll();
        }
        return $this->permissionRows[$role];
    }

    private function reportLinks($role)
    {
        if (!isset($this->reportRows[$role])) {
            $this->reportRows[$role] = Yii::$app->db->createCommand(
                'SELECT DISTINCT rep.link FROM reports rep
                 INNER JOIN reports_permissions p ON p.report_id = rep.id AND p.feature_id = rep.feature_id
                 INNER JOIN roles r ON r.id = p.role_id AND r.active = 1
                 WHERE p.role_id = :role AND p.is_active = 1 AND p.can_view = 1 AND rep.link IS NOT NULL',
                [':role' => $role]
            )->queryColumn();
        }
        return $this->reportRows[$role];
    }

    private function rules()
    {
        if ($this->rules === null) {
            $this->rules = $this->buildRules();
        }
        return $this->rules;
    }

    private function group(array $groups)
    {
        $rules = [];
        foreach ($groups as [$rule, $actions]) {
            foreach (preg_split('/\s+/', trim($actions)) as $action) {
                $rules[$action] = $rule;
            }
        }
        return $rules;
    }

    private function buildRules()
    {
        $hr = function (...$features) {
            return [[18, $features]];
        };
        $fee = function (...$features) {
            return [[2, $features]];
        };
        $academic = function (...$features) {
            return [[7, $features]];
        };
        $exam = function (...$features) {
            return [[126, $features]];
        };

        return [
            'site' => $this->group([
                [self::PUBLIC_ROUTE, 'index home login logout error captcha'],
                [self::LOGIN, 'student icons'],
                [self::STAFF, 'searchstd getstats getsections getstudents getdashboardstats getdashboardcharts'],
            ]),

            // Endpoint called by an outside service, which verifies its own token.
            'webhook' => ['metaleads' => self::PUBLIC_ROUTE],

            // StudentController checks the student role and its own permissions.
            'student' => ['*' => self::LOGIN],

            'config' => $this->group([
                [self::LOGIN, 'profile update'],
                [[[128, null]], 'session'],
                [[[15, null]], 'index'],
            ]),

            'support' => $this->group([
                [self::STAFF, 'index getcounts loadsection create update reply search'],
            ]),

            'chatting' => $this->group([
                [[[122, null, 'view'], [108, null, 'view']], 'getuserstatus setoffline'],
                [[[122, null, 'view']], 'index getfilteredusers getclasses getsections getmessages sendmessage getunreadcount
                    getnewmessages getuserinfo markasread deletemessage typing uploadfile'],
            ]),

            'calendar' => ['*' => [[120, null]]],
            'settings' => ['calendar' => [[120, null]]],
            'documentation' => ['*' => [[115, null]]],
            'imports' => ['*' => [[125, null]]],
            'recruitment' => ['*' => [[121, null]]],
            'onlinecourses' => ['*' => [[129, null]]],
            'crm' => [
                'metawebhook' => self::PUBLIC_ROUTE,
                'savemetaconfig' => self::SUPER,
                '*' => [[123, null]],
            ],
            'onlinepayments' => [
                'callback' => self::PUBLIC_ROUTE,
                'settings' => self::SUPER,
                'getgatewaysettings' => self::SUPER,
                'savegatewaysettings' => self::SUPER,
                'deletegatewaysetting' => self::SUPER,
                '*' => [[124, null]],
            ],
            'syllabus' => [
                'sampledata' => self::SUPER,
                'syllabussampledata' => self::SUPER,
                // Teachers get these through can_view on the matching feature.
                'create' => [[29, [9015], 'view']],
                'submitforapproval' => [[29, [9016], 'view']],
                'updateprogress' => [[29, [9020], 'view']],
                // This page also approves and rejects on POST.
                'approval' => [[29, [9019], 'write']],
                '*' => [[29, null]],
            ],

            'onlineclass' => $this->group([
                // Meeting participants of any role.
                [self::LOGIN, 'room registerpeer unregisterpeer leavelog peers updateparticipantstatus getparticipantstatus
                    checkrecordingstatus sendmessage getmessages checkadmin webrtcsignal verifypassword'],
                // Running meetings needs edit rights on the module.
                [[[30, null, 'write']], 'new_meeting getmembers changepermission muteall removeparticipant
                    startrecording uploadrecording endmeeting cancelmeeting reschedulemeeting autostartmeetings
                    createrecurringmeetings toggleautostart updatesettings getsettings'],
                [[[30, null, 'delete']], 'deleterecording deleterecordingsbydate deleteallrecordings'],
                [[[30, null, 'view']], 'index getrecordings recordings addcomment getcomments deletecomment meetinghistory'],
            ]),

            'noticeboard' => $this->group([
                [[[127, [9009], 'view']], 'dashboard'],
                [[[127, [9010], 'view']], 'index view'],
                [[[127, [9011]]], 'create'],
                [[[127, [9012, 9014], 'write']], 'edit togglepin togglestatus'],
                [[[127, [9013]]], 'delete'],
            ]),

            'students' => $this->group([
                [$academic(1), 'index student savestudent createlogin students_profile student_history upload_documents
                    import downloadcsv categories getprintdesigns printstudent printstudentpdf printstudentcard'],
                [$academic(3), 'attendance'],
                [[[7, [1, 3], 'write']], 'saveattendance'],
                [$academic(5), 'disabled'],
                [[[7, [1, 5], 'delete']], 'disablestudent'],
                [[[105, null]], 'myprofile'],
            ]),

            'academic' => $this->group([
                [$academic(1181), 'dashboard'],
                [$academic(2), 'attendancedashboard'],
                [$academic(1182), 'subjects'],
                [$academic(1183), 'classes classlessonplans assignstudents'],
                [$academic(1184), 'sections'],
                [$academic(1185), 'timetable overalltimetable todaystimetable periodwisereport'],
                [$academic(1186), 'assignclassteacher'],
                [$academic(1187), 'teacherstimetable classdetails'],
                [$academic(1188), 'subjectgroup'],
                [$academic(1189), 'promotestudents'],
                [$academic(1190), 'reports loadreport academicoverviewreport classessummaryreport studentdistributionreport
                    classtimetablereport teacherworkloadreport periodutilizationreport todaysschedulereport
                    subjectslistreport subjectteacherreport classessectionsreport'],
            ]),

            'fee' => $this->group([
                [$fee(8), 'index'],
                [$fee(8, 10), 'feedetails getpaymenthistory printreceiptpdf'],
                [$fee(10), 'collectfee revertpayment'],
                [$fee(9), 'configureclassfees configureclassfeesold savefeetypesconfig loadclassconfig saveclassconfig
                    previewgeneration generatemonthlyfees verifyfeegeneration'],
                [$fee(13), 'type cleanupduplicates'],
                [$fee(14), 'discount'],
                [$fee(16), 'settings checkfeesettings'],
                [[[2, [17], 'write']], 'markoverduefees'],
                [$fee(18), 'reminders sendreminder'],
                [$fee(19), 'truncatefees deleteallpayments'],
                [$fee(238), 'master group assigngroup'],
            ]),

            'humanresource' => $this->group([
                [[[18, null]], 'dashboard'],
                [$hr(169), 'index staff staff_profile createlogin updatebankdetails'],
                [[[18, [169], 'delete']], 'disablestaff'],
                [$hr(171), 'attendance'],
                [[[5, [26]]], 'studentattendance'],
                [[[5, [27]]], 'attendancereport'],
                [$hr(172), 'payroll generatepayroll savepayrollbulk updatepayrollstatus bulkupdatepayrollstatus unlockpayroll
                    deletepayroll payrolldetails getpayrollsettings savetaxslab deletetaxslab saveallowancetype
                    updateallowancetype deleteallowancetype savedeductiontype updatedeductiontype deletedeductiontype
                    savepayrollconfig calculatetax getpayrollbymonthyear payslippdf getallpayrolls
                    savepayrollapprovalconfig getpayrollperiods revertpayroll payslips printpayroll payrollapproval'],
                [$hr(174), 'newleave addleave getapplicants saveleaveapplication getavailedleaves'],
                [$hr(175), 'leavetypes saveleavetype deleteleavetype'],
                [$hr(173, 9007), 'leaverequests getpendingleaveapprovals saveleaveapproval'],
                [$hr(9007), 'leaveapprovals saveleaveapprovalconfig deleteleaveapprovalconfig getsystemusers'],
                [$hr(173, 174, 9007, 9008), 'leaves searchleaves getleavedetails'],
                [$hr(9008), 'deleteleave'],
            ]),

            'examination' => $this->group([
                [$exam(9001), 'dashboard getexamcalendar'],
                [$exam(9002, 9003), 'exams saveexam updateexamstatus deleteexam savepaper schedulepaper deletepaper examdetail'],
                [$exam(9004), 'results saveresult deleteresult publishresults'],
                [[[126, [9004], 'write']], 'revertpublishresults'],
                [$exam(9005), 'configuration saveexamtype deleteexamtype saveexampattern deleteexampattern
                    savegradingscheme deletegradingscheme savepassingcriteria deletepassingcriteria'],
                [$exam(9006), 'evaluations onlineexamination offlineexamination uploadanswersheet'],
                // Lookups shared by the examination pages and the rank report.
                [[[126, null], [116, [408]]], 'getexam getsections getstudents getsubjectgroupsubjects getresults rank
                    getexams getexamclasses'],
            ]),

            'reporting' => $this->group([
                [[[116, null]], 'index getreports'],
                [self::REPORT, 'student_report student_history student_classsection logindetails student_classsubject
                    attendance_report attendance_type_report daily_attendance_report staff_attendance_report
                    rank staff_report payroll onlineclasses activities fee_details'],
                [[[116, [408]]], 'getexams'],
                [[[116, [409]]], 'onlineclasses_data'],
                [[[116, [410, 411]]], 'activities_data'],
            ]),

            // Super Admin only: backups, modules, super, trigeers, whatsapp,
            // and every other route without a rule.
        ];
    }
}
