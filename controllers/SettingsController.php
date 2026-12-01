<?php

namespace app\controllers;

use Yii;
use yii\web\BadRequestHttpException;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\User;

session_start();

class SettingsController extends Controller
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

        $actions = 'settings/' . $action->id;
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

    public function actionCalendar()
    {

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            if (isset($postData['flag'])) {
            } else {
                $id = Yii::$app->request->post('id');

                if (empty($id)) {
                    return json_encode([
                        'success' => false,
                        'message' => 'Event ID is required.'
                    ]);
                }
                $event = Yii::$app->db->createCommand("
                            SELECT id, title, description, start_datetime, end_datetime, location, event_color 
                            FROM session_events
                            WHERE id = :id
                        ")
                    ->bindValue(':id', $id)
                    ->queryOne();
                if (!$event) {

                    return json_encode([
                        'success' => false,
                        'message' => 'Event not found.'
                    ]);
                }
                return json_encode([
                    'success' => false,

                    'event' => [
                        'id' => $event['id'],
                        'title' => $event['title'],
                        'description' => $event['description'],
                        'start_datetime' => $event['start_datetime'],
                        'end_datetime' => $event['end_datetime'],
                        'location' => $event['location'],
                        'event_color' => $event['event_color']
                    ]
                ]);
            }
        }
        $sql = "SELECT id, title, start_datetime, end_datetime, location, event_color 
                        FROM session_events
                        WHERE start_datetime >= CURDATE()";

        $events = Yii::$app->db->createCommand($sql)->queryAll();
        $response = '';

        $calendar_events = [];
        foreach ($events as $event) {
            $response .= '
                {
                    id: "' . $event["id"] . '",
                    title: "' . $event["title"] . '",
                    start: "' . date('Y-m-d', strtotime($event["start_datetime"])) . '",
                    end: "' . date('Y-m-d', strtotime($event["end_datetime"])) . '",
                    start1: "' . $event["start_datetime"] . '",
                    end1: "' . $event["end_datetime"] . '",
                    location: "' . $event['location'] . '",
                    color  : "#3fb50f"
                },
                ';

            // $calendar_events[] = [
            //     'id' => $event['id'],
            //     'title' => $event['title'],
            //     'start' => $event['start_datetime'],
            //     'end' => $event['end_datetime'],
            //     'location' => $event['location'],
            //     'color' => $event['event_color']
            // ];
        }
        return $this->render('calendar', ['events' => $response]);
    }
}
