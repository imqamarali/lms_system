<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use Exception;

/**
 * TrigeersController handles trigger-based notifications and forecasting
 */
class TrigeersController extends Controller
{
    public function beforeAction($action)
    {
        if (Yii::$app->session->has('user_array') == NULL) {
            $this->redirect(['site/index']);
            return false;
        }

        $this->enableCsrfValidation = true;
        return parent::beforeAction($action);
    }

    public function actionForecast()
    {
        return $this->render('forecast');
    }

    public function actionForecastData()
    {
        if (!Yii::$app->request->isPost) {
            \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $connection = Yii::$app->getDb();
        $filterDate = Yii::$app->request->post('filter_date', 'today');
        $dateFrom = Yii::$app->request->post('date_from', date('Y-m-d'));
        $dateTo = Yii::$app->request->post('date_to', date('Y-m-d'));

        try {
            // Base SQL for fetching memberships with due dates
            $baseSql = "SELECT 
                mp.id AS membership_id,
                mp.plotno,
                CONCAT(acc.name, ' | ', acc.code) AS account,
                m.id AS member_id,
                m.name AS member_name,
                m.phone,
                m.email,
                m.cnic,
                COALESCE(SUM(CASE WHEN pp_plan.paid < pp_plan.amount THEN (pp_plan.amount - pp_plan.paid) ELSE 0 END), 0) AS total_overdue,
                MIN(CASE WHEN pp_plan.paid < pp_plan.amount THEN pp_plan.date END) AS next_due_date,
                DATEDIFF(MIN(CASE WHEN pp_plan.paid < pp_plan.amount THEN pp_plan.date END), CURDATE()) as due_days
            FROM memberplot mp
            LEFT JOIN members m ON m.id = mp.member_id
            LEFT JOIN accounts acc ON mp.id = acc.ref AND acc.type = 1
            LEFT JOIN payment_plan pp_plan 
                ON acc.id = pp_plan.referanceid 
                AND pp_plan.pfor = 2 
                AND pp_plan.paid < pp_plan.amount
            WHERE mp.status = 'Approved' 
            AND acc.type = 1
            AND mp.payment_type != 'Lumpsum'
            GROUP BY mp.id, mp.plotno
            HAVING total_overdue > 0";

            // Get data for each trigger day (0, 3, 5, 10)
            $triggers = [];
            $triggerDays = [0, 3, 5, 10];
            $totalMemberships = 0;
            $totalAmount = 0;

            foreach ($triggerDays as $day) {
                $sql = $baseSql . " AND due_days = {$day} ORDER BY total_overdue DESC";
                $results = $connection->createCommand($sql)->queryAll();

                // Get last triggered date for each membership
                foreach ($results as &$row) {
                    $lastTriggered = $connection->createCommand(
                        "SELECT MAX(created_at) as last_triggered 
                         FROM batch_memberships 
                         WHERE membership_id = :membership_id"
                    )->bindValue(':membership_id', $row['membership_id'])->queryOne();

                    $row['last_triggered'] = $lastTriggered['last_triggered']
                        ? date('Y-m-d H:i', strtotime($lastTriggered['last_triggered']))
                        : 'Never';

                    $totalMemberships++;
                    $totalAmount += $row['total_overdue'];
                }

                $triggers[$day] = $results;
            }

            // Calculate summary
            $summary = [
                'total_memberships' => $totalMemberships,
                'total_amount' => $totalAmount,
                'today_count' => count($triggers[0]),
                'day3_count' => count($triggers[3]),
                'day5_count' => count($triggers[5]),
                'day10_count' => count($triggers[10]),
            ];

            \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return [
                'success' => true,
                'triggers' => $triggers,
                'summary' => $summary,
                'filter_applied' => $filterDate
            ];
        } catch (Exception $e) {
            \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return [
                'success' => false,
                'message' => 'Error loading forecast: ' . $e->getMessage()
            ];
        }
    }

    public function actionMemberships()
    {
        return $this->render('memberships');
    }
}
