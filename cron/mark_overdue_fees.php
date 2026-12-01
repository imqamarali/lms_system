#!/usr/bin/php
<?php
/**
 * Mark Overdue Fees Cron Job
 * 
 * Run this script daily to mark fees as overdue based on due date
 * 
 * Cron Schedule (Every day at 00:30):
 * 30 0 * * * /usr/bin/php /path/to/admin/cron/mark_overdue_fees.php
 * 
 * Or run manually:
 * php /path/to/admin/cron/mark_overdue_fees.php
 */

// Bootstrap Yii application
require(__DIR__ . '/../vendor/autoload.php');
require(__DIR__ . '/../vendor/yiisoft/yii2/Yii.php');

$config = require(__DIR__ . '/../config/web.php');

(new yii\web\Application($config))->runAction('fee/mark-overdue-fees');

echo "Overdue fees marked at " . date('Y-m-d H:i:s') . "\n";
?>